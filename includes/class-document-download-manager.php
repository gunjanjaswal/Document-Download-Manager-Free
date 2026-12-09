<?php
/**
 * Main plugin class
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Document_Download_Manager {
    /**
     * The loader that's responsible for maintaining and registering all hooks
     */
    protected $admin;
    protected $public;

    /**
     * Define the core functionality of the plugin.
     */
    public function __construct() {
        $this->admin = new Document_Download_Manager_Admin();
        $this->public = new Document_Download_Manager_Public();
    }

    /**
     * Run the plugin.
     */
    public function run() {
        // Register admin hooks
        add_action('admin_menu', array($this->admin, 'add_admin_menu'));
        add_action('admin_init', array($this->admin, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this->admin, 'enqueue_styles'));
        add_action('admin_enqueue_scripts', array($this->admin, 'enqueue_scripts'));
        
        // Register public hooks
        add_action('wp_enqueue_scripts', array($this->public, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($this->public, 'enqueue_scripts'));
        
        // Add the file_id column on sites that updated without re-activating
        add_action('plugins_loaded', array(__CLASS__, 'maybe_upgrade_db'));
        
        // Register AJAX handlers and shortcodes through the public class
        $this->public->register_ajax_handlers();
        $this->public->register_shortcodes();
    }

    /**
     * Activate the plugin.
     */
    public static function activate() {
        global $wpdb;
        
        // Use a unique prefix for database tables
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        
        // First check if we have a cached result
        $cache_key = 'docdownman_table_exists_' . md5($table_name);
        $table_exists = wp_cache_get($cache_key, 'document-download-manager');
        
        // If not in cache, check if table exists using prepare to avoid SQL injection
        if (false === $table_exists) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Using caching to minimize DB calls
            $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name)) === $table_name;
            // Cache check result for better performance
            wp_cache_set($cache_key, $table_exists, 'document-download-manager', HOUR_IN_SECONDS);
        }
        
        // Create the table if it doesn't exist
        if (!$table_exists) {
            self::create_table();
            
            // Cache that we've created the table
            wp_cache_set('docdownman_table_created', true, 'document-download-manager', DAY_IN_SECONDS);
        }
        
        // Migrate options
        
        // No migration needed as we're using only the new prefix
        
        // No migration needed as we're using only the new prefix
    }

    /**
     * Create or update the downloads table. dbDelta only adds what is missing,
     * so this is safe to run on an existing table.
     */
    public static function create_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            file_id varchar(50) NOT NULL DEFAULT '',
            file_name varchar(255) NOT NULL,
            file_url varchar(255) NOT NULL,
            PRIMARY KEY  (id),
            KEY file_id (file_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        wp_cache_delete('docdownman_table_exists_' . md5($table_name), 'document-download-manager');
    }
    
    /**
     * After an update (activation does not run on updates): add the file_id column
     * and match older records to their document. Runs once per plugin version.
     */
    public static function maybe_upgrade_db() {
        if (get_option('docdownman_db_version') === DOCDOWNMAN_VERSION) {
            return;
        }
        
        self::create_table();

        // If the column could not be added (no ALTER rights, for example), leave the
        // version unsaved so the upgrade is tried again on the next request.
        global $wpdb;
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        if (!$wpdb->get_var($wpdb->prepare("SHOW COLUMNS FROM `{$table_name}` LIKE %s", 'file_id'))) {
            return;
        }

        self::backfill_file_ids();

        update_option('docdownman_db_version', DOCDOWNMAN_VERSION);
    }
    
    /**
     * Give older records a file_id where their file URL matches exactly one saved
     * document. Rows whose URL is used by several documents, or by none, are left alone.
     */
    private static function backfill_file_ids() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        $document_files = get_option('docdownman_document_files', array());
        if (!is_array($document_files)) {
            return;
        }
        
        $ids_by_url = array();
        foreach ($document_files as $file) {
            if (!empty($file['id']) && !empty($file['url'])) {
                $ids_by_url[$file['url']][$file['id']] = true;
            }
        }
        
        foreach ($ids_by_url as $url => $ids) {
            if (count($ids) !== 1) {
                continue;
            }
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- One-time upgrade; table name is built from $wpdb->prefix.
            $wpdb->query($wpdb->prepare("UPDATE {$table_name} SET file_id = %s WHERE file_id = '' AND file_url = %s", key($ids), $url));
        }
    }

    /**
     * Deactivate the plugin.
     */
    public static function deactivate() {
        // Nothing to do here for now
    }

    /**
     * Uninstall the plugin.
     */
    public static function uninstall() {
        global $wpdb;
        
        // Drop the downloads table
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        
        // Use WordPress schema API if available (WordPress 3.9+)
        if (function_exists('dbDelta')) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Necessary for plugin uninstall
            $wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $table_name));
        } else {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.DB.DirectDatabaseQuery.DirectQuery -- Necessary for plugin uninstall
            $wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $table_name));
        }
        
        // Clear any cached table existence checks
        $cache_key = 'docdownman_table_exists_' . md5($table_name);
        wp_cache_delete($cache_key, 'document-download-manager');
        
        // Delete options
        delete_option('docdownman_document_files');
        
        // Clear any cached data
        wp_cache_delete('docdownman_table_created', 'document-download-manager');
    }
}
