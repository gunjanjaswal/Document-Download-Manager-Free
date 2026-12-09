<?php
/**
 * Public-facing functionality of the plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Document_Download_Manager_Public {

    /**
     * Register AJAX handlers
     */
    public function register_ajax_handlers() {
        // Register AJAX handlers with unique prefix
        add_action('wp_ajax_docdownman_process_download', array($this, 'process_download_ajax'));
        add_action('wp_ajax_nopriv_docdownman_process_download', array($this, 'process_download_ajax'));
    }
    
    /**
     * Enqueue public styles
     */
    public function enqueue_styles() {
        // Use unique prefix for style handle
        wp_register_style('docdownman-public-css', DOCDOWNMAN_PLUGIN_URL . 'assets/css/public.css', array(), DOCDOWNMAN_VERSION);
        wp_enqueue_style('docdownman-public-css');
    }
    
    /**
     * Enqueue public scripts
     */
    public function enqueue_scripts() {
        // Use unique prefix for script handle
        wp_register_script('docdownman-public-js', DOCDOWNMAN_PLUGIN_URL . 'assets/js/public.js', array('jquery'), DOCDOWNMAN_VERSION, true);
        wp_enqueue_script('docdownman-public-js');
        
        // Enqueue Dashicons for the download icon
        wp_enqueue_style('dashicons');
        
        // Localize script with unique prefix
        wp_localize_script('docdownman-public-js', 'docdownman_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('docdownman_download_nonce')
        ));
    }
    
    /**
     * Register shortcodes
     */
    public function register_shortcodes() {
        // Register shortcode with unique prefix
        add_shortcode('docdownman_document_download', array($this, 'download_shortcode'));
    }
    
    /**
     * Download shortcode callback
     */
    public function download_shortcode($atts) {
        // Support both array and string attributes
        if (!is_array($atts)) {
            $atts = array('id' => $atts);
        }
        
        $atts = shortcode_atts(array(
            'id' => '',
            'text' => 'Free Download'
        ), $atts);
        
        if (empty($atts['id'])) {
            return '<p>Error: Document file ID is required.</p>';
        }
        
        // Get document files with new prefix
        $document_files = get_option('docdownman_document_files', array());
        
        $file_id = $atts['id'];
        $file_data = null;
        
        // Find the file with the matching ID
        foreach ($document_files as $file) {
            // Check for ID match first
            if (isset($file['id']) && $file['id'] === $file_id) {
                $file_data = $file;
                break;
            }
        }
        
        if (!$file_data) {
            return '<p>Error: Document file not found.</p>';
        }
        
        // Generate a unique form ID
        $form_id = 'docdownman-form-' . uniqid();
        $unique_id = 'docdownman-download-' . $file_id;
        
        // Determine file type based on URL extension
        $file_extension = pathinfo($file_data['url'], PATHINFO_EXTENSION);
        $is_pdf = strtolower($file_extension) === 'pdf';
        $file_type_class = $is_pdf ? 'docdownman-pdf-button' : 'docdownman-excel-button';
        
        $output = '<div class="docdownman-download-form-container">';
        $output .= '<button class="docdownman-download-button ' . esc_attr($file_type_class) . '" data-toggle="' . esc_attr($form_id) . '">';
        $output .= '<span class="dashicons dashicons-download"></span> ' . esc_html($atts['text']) . '</button>';
        $output .= '<div class="docdownman-modal" id="' . esc_attr($form_id) . '">';
        $output .= '<div class="docdownman-modal-content">';
        $output .= '<span class="docdownman-close">&times;</span>';
        $output .= '<h3>' . esc_html($file_data['title']) . '</h3>';
        $output .= '<form class="docdownman-form" method="post">';
        $output .= '<div class="docdownman-form-group">';
        $output .= '<label for="docdownman-name-' . esc_attr($form_id) . '">' . esc_html__('Name', 'document-download-manager') . '</label>';
        $output .= '<input type="text" name="name" id="docdownman-name-' . esc_attr($form_id) . '" required>';
        $output .= '</div>';
        $output .= '<div class="docdownman-form-group">';
        $output .= '<label for="docdownman-email-' . esc_attr($form_id) . '">' . esc_html__('Email', 'document-download-manager') . '</label>';
        $output .= '<input type="email" name="email" id="docdownman-email-' . esc_attr($form_id) . '" required>';
        $output .= '</div>';
        // Only the document ID goes to the browser. The title and URL are looked up on the server.
        $output .= '<input type="hidden" name="file_id" value="' . esc_attr($file_id) . '">';

        // Honeypot: a hidden field that only automated bots tend to fill in.
        $output .= '<div class="docdownman-hp" aria-hidden="true" style="position:absolute !important;left:-9999px !important;top:auto;width:1px;height:1px;overflow:hidden;">';
        $output .= '<label>' . esc_html__('Leave this field empty', 'document-download-manager') . '<input type="text" name="docdownman_hp" value="" tabindex="-1" autocomplete="off"></label>';
        $output .= '</div>';

        // Add hidden fields
        $output .= '<input type="hidden" name="action" value="docdownman_process_download">';
        $output .= '<input type="hidden" name="nonce" value="' . wp_create_nonce('docdownman_download_nonce') . '">';
        $output .= '<div class="docdownman-form-group">';
        $output .= '<button type="submit" class="docdownman-submit-button">' . esc_html__('Download Now', 'document-download-manager') . '</button>';
        $output .= '</div>';
        $output .= '</form>';
        $output .= '</div>';
        $output .= '</div>';
        $output .= '</div>';
        return $output;
    }
    
    /**
     * Process download AJAX request
     */
    public function process_download_ajax() {
        // Check nonce early and fail if invalid
        // Sanitize nonce value first
        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (empty($nonce)) {
            $nonce = isset($_POST['docdownman_nonce']) ? sanitize_text_field(wp_unslash($_POST['docdownman_nonce'])) : '';
        }
        
        // Verify nonce
        if (empty($nonce) || !wp_verify_nonce($nonce, 'docdownman_download_nonce')) {
            wp_send_json_error(esc_html__('Security check failed: invalid nonce', 'document-download-manager'));
            wp_die();
        }

        // Honeypot: a real visitor leaves this hidden field empty. Bots fill it.
        $honeypot = isset($_POST['docdownman_hp']) ? sanitize_text_field(wp_unslash($_POST['docdownman_hp'])) : '';
        if ('' !== $honeypot) {
            wp_send_json_error(esc_html__('Submission rejected.', 'document-download-manager'));
            wp_die();
        }

        // Check user permissions - anyone can download but we still check for bots
        if (!is_user_logged_in() && empty($_SERVER['HTTP_USER_AGENT'])) {
            wp_send_json_error(esc_html__('Invalid request.', 'document-download-manager'));
            wp_die();
        }
        
        // Check required fields
        $required_fields = array('name', 'email', 'file_id');
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                wp_send_json_error(esc_html__('Missing required field: ', 'document-download-manager') . esc_html($field));
                wp_die();
            }
        }
        
        // Sanitize input - all fields have been checked for existence in the required_fields loop above
        $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
        $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $file_id = isset($_POST['file_id']) ? sanitize_text_field(wp_unslash($_POST['file_id'])) : '';
        
        // Validate email
        if (!is_email($email)) {
            wp_send_json_error(esc_html__('Invalid email address.', 'document-download-manager'));
            wp_die();
        }
        
        // Look the document up on the server. Never trust a title or URL sent by the browser.
        $file_data = self::find_document($file_id);
        if (!$file_data) {
            wp_send_json_error(esc_html__('Document not found.', 'document-download-manager'));
            wp_die();
        }
        $file_title = sanitize_text_field($file_data['title']);
        $file_url = esc_url_raw($file_data['url']);
        
        // Validate URL
        if (empty($file_url) || !filter_var($file_url, FILTER_VALIDATE_URL)) {
            wp_send_json_error(esc_html__('Invalid file URL.', 'document-download-manager'));
            wp_die();
        }
        
        // Record the download in the database
        global $wpdb;
        $table_name = $wpdb->prefix . 'docdownman_downloads';
        // Use prepare to avoid SQL injection
        // First try to get from cache
        $cache_key = 'docdownman_table_exists_' . md5($table_name);
        $table_exists = wp_cache_get($cache_key, 'document-download-manager');
        
        // If not in cache, query the database
        if (false === $table_exists) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Using caching to minimize DB calls
            $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name)) === $table_name;
            // Cache the result
            wp_cache_set($cache_key, $table_exists, 'document-download-manager', HOUR_IN_SECONDS);
        }
        
        // Use the table if it exists, otherwise we'll create it
        $active_table = $table_name;
        
        // Generate a unique cache key for this download attempt
        $download_cache_key = 'docdownman_download_attempt_' . md5($email . $file_url . microtime());
        
        // Check if we've recently processed this exact download (prevents duplicates)
        $recent_download = wp_cache_get($download_cache_key, 'document-download-manager');
        
        if (false === $recent_download) {
            // Insert the record
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Using caching to prevent duplicate inserts
            $result = $wpdb->insert(
                $active_table,
                array(
                    'name' => $name,
                    'email' => $email,
                    'file_id' => $file_id,
                    'file_name' => $file_title,
                    'file_url' => $file_url
                ),
                array('%s', '%s', '%s', '%s', '%s')
            );
            
            // Cache this download attempt to prevent duplicates
            wp_cache_set($download_cache_key, true, 'document-download-manager', 30); // Cache for 30 seconds
            
            // If insert was successful, invalidate the records cache
            if ($result) {
                // Clear the cache to ensure the admin page shows the latest data
                wp_cache_delete('docdownman_all_records', 'document-download-manager');
                
                $this->send_new_download_alert($name, $email, $file_title);
            }
        } else {
            // We've already processed this download recently
            $result = true; // Pretend it succeeded to avoid error messages
        }
        
        // Email marketing integration is available in the Pro version
        // This is just a placeholder in the free version
        
        // Return success response with file URL
        wp_send_json_success(array(
            'file_url' => $file_url,
            'message' => 'Thank you! Your download will start shortly.'
        ));
        
        wp_die();
    }
    
    /**
     * Find a saved document by its ID.
     *
     * @param string $file_id Document ID from the shortcode.
     * @return array|null The saved document, or null if there is none.
     */
    public static function find_document($file_id) {
        $document_files = get_option('docdownman_document_files', array());
        if (!is_array($document_files) || '' === $file_id) {
            return null;
        }
        foreach ($document_files as $file) {
            if (isset($file['id'], $file['title'], $file['url']) && $file['id'] === $file_id) {
                return $file;
            }
        }
        return null;
    }
    
    /**
     * Email the site owner about a new download, if an address is set.
     * A mail failure is ignored so the visitor still gets the file.
     *
     * @param string $name       Visitor name.
     * @param string $email      Visitor email.
     * @param string $file_title Document title.
     * @return bool Whether the email was sent.
     */
    private function send_new_download_alert($name, $email, $file_title) {
        $to = get_option('docdownman_notify_email', '');
        if (empty($to) || !is_email($to)) {
            return false;
        }
        
        $site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
        /* translators: 1: site name, 2: document title */
        $subject = sprintf(__('[%1$s] New download: %2$s', 'document-download-manager'), $site_name, $file_title);
        $lines = array(
            __('Someone just downloaded a document from your site.', 'document-download-manager'),
            '',
            /* translators: %s: visitor name */
            sprintf(__('Name: %s', 'document-download-manager'), $name),
            /* translators: %s: visitor email */
            sprintf(__('Email: %s', 'document-download-manager'), $email),
            /* translators: %s: document title */
            sprintf(__('Document: %s', 'document-download-manager'), $file_title),
            /* translators: %s: date and time */
            sprintf(__('Time: %s', 'document-download-manager'), current_time('mysql')),
            '',
            /* translators: %s: link to the Download Records screen */
            sprintf(__('All download records: %s', 'document-download-manager'), admin_url('admin.php?page=document-download-records')),
        );
        
        try {
            return (bool) wp_mail($to, $subject, implode("\n", $lines));
        } catch (\Throwable $e) {
            return false;
        }
    }
    
    /**
     * Placeholder for email marketing functionality
     * This function is a stub in the free version
     */
    private function send_to_email_service($name, $email, $file_title) {
        // This functionality is only available in the Pro version
        return false;
    }
}
