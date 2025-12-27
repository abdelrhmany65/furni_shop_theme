<?php
function handle_contact_form() {

    if ( !isset($_POST['contact_submit']) ) return;

    if ( !isset($_POST['contact_nonce']) ||
         !wp_verify_nonce($_POST['contact_nonce'],'contact_form_action') ) {
        wp_die('Security check failed');
    }

    $fname   = sanitize_text_field($_POST['fname']);
    $lname   = sanitize_text_field($_POST['lname']);
    $email   = sanitize_email($_POST['email']);
    $message = sanitize_textarea_field($_POST['message']);

    if ( empty($fname) || empty($lname) || empty($email) || empty($message) ) {
        wp_redirect(add_query_arg('status','error', wp_get_referer()));
        exit;
    }

    global $wpdb;
    $table = $wpdb->prefix . 'contact_messages';

    $insert = $wpdb->insert($table, [
        'fname' => $fname,
        'lname' => $lname,
        'email' => $email,
        'message' => $message
    ]);

    if ($insert) {
        wp_redirect(add_query_arg('status','success', wp_get_referer()));
    } else {
        wp_redirect(add_query_arg('status','error', wp_get_referer()));
    }
    exit;
}
add_action('init','handle_contact_form');
