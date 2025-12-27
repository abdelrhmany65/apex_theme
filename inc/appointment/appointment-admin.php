<?php
function apex_register_appointment_menu() {
    add_menu_page(
        'Appointments',
        'Appointments',
        'manage_options',
        'apex-appointments',
        'apex_appointments_page',
        'dashicons-calendar-alt',
        20
    );
}
add_action('admin_menu', 'apex_register_appointment_menu');

function apex_appointments_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'appointments';

    if ( isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id']) ) {
        check_admin_referer('delete_appointment_' . $_GET['id']); 
        $wpdb->delete($table_name, array('id' => intval($_GET['id'])));
        echo '<div class="updated"><p>Appointment deleted successfully!</p></div>';
    }

    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");

    echo '<div class="wrap"><h1>Appointments List</h1>';
    echo '<table class="widefat fixed striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Service</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>';
    
    if ($results) {
        foreach ($results as $row) {
            $delete_url = wp_nonce_url(admin_url('admin.php?page=apex-appointments&action=delete&id=' . $row->id), 'delete_appointment_' . $row->id);
            echo "<tr>";
            echo '<td>' . esc_html($row->name) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->mobile) . '</td>';
            echo '<td>' . esc_html($row->service) . '</td>';
            echo '<td>' . esc_html($row->message) . '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '<td><a href="' . $delete_url . '" class="button button-link-delete" onclick="return confirm(\'Are you sure?\')">Delete</a></td>';
            echo "</tr>";
        }
    } else {
        echo '<tr><td colspan="7">No appointments found.</td></tr>';
    }
    
    echo '</tbody></table></div>';
}