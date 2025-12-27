<?php
function contact_messages_menu() {
    add_menu_page(
        'Contact Messages',
        'Messages',
        'manage_options',
        'contact-messages',
        'render_contact_messages_page',
        'dashicons-email'
    );
}
add_action('admin_menu','contact_messages_menu');

function render_contact_messages_page() {
    global $wpdb;
    $table = $wpdb->prefix . 'contact_messages';
    $messages = $wpdb->get_results("SELECT * FROM $table ORDER BY id DESC");
    ?>

    <div class="wrap">
      <h1>رسائل التواصل</h1>
      <table class="widefat fixed striped">
        <thead>
          <tr>
            <th>الاسم</th>
            <th>البريد</th>
            <th>الرسالة</th>
            <th>التاريخ</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($messages as $msg): ?>
          <tr>
            <td><?= esc_html($msg->fname.' '.$msg->lname); ?></td>
            <td><?= esc_html($msg->email); ?></td>
            <td><?= esc_html($msg->message); ?></td>
            <td><?= esc_html($msg->created_at); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

<?php }
