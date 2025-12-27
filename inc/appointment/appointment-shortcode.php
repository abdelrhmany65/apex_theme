<?php
// Shortcode
function apex_appointment_form_shortcode() {
    ob_start();
    ?>
    <div class="container-fluid appointment my-5 py-5">
      <div class="container py-5">
        <div class="row g-5">
          <div class="col-lg-5 col-md-6">
            <div class="border-start border-5 border-primary ps-4 mb-5">
              <h6 class="text-white text-uppercase mb-2">
                <?php echo esc_html(get_theme_mod('apex_appointment_small_title', 'Appointment')); ?>
              </h6>
              <h1 class="display-6 text-white mb-0">
                <?php echo esc_html(get_theme_mod('apex_appointment_big_title', 'A Company Involved In Service And Maintenance')); ?>
              </h1>
            </div>
            <p class="text-white mb-0">
              <?php echo esc_html(get_theme_mod('apex_appointment_desc', 'Default description...')); ?>
            </p>
          </div>
          <div class="col-lg-7 col-md-6">
              <form id="apex-appointment-ajax-form" method="post">
                  <input type="hidden" name="action" value="apex_submit_appointment">
                  
                  <?php wp_nonce_field( 'apex_appointment_nonce_action', 'apex_nonce_field' ); ?>

                  <div id="form-response" class="mt-3"></div>

              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="form-floating">
                    <input type="text" name="apex_name" class="form-control bg-dark border-0" required />
                    <label>Your Name</label>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-floating">
                    <input type="email" name="apex_email" class="form-control bg-dark border-0" required />
                    <label>Your Email</label>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-floating">
                    <input type="text" name="apex_mobile" class="form-control bg-dark border-0" required />
                    <label>Your Mobile</label>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-floating">
                    <input type="text" name="apex_service" class="form-control bg-dark border-0" />
                    <label>Service Type</label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <textarea name="apex_message" class="form-control bg-dark border-0" style="height:100px"></textarea>
                    <label>Message</label>
                  </div>
                </div>
                <div class="col-12">
                  <button class="btn btn-primary w-100 py-3" type="submit">
                    Get Appointment
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('apex_appointment_form', 'apex_appointment_form_shortcode');

function apex_handle_form_submission() {

    if ( ! isset($_POST['apex_nonce_field']) || ! wp_verify_nonce( $_POST['apex_nonce_field'], 'apex_appointment_nonce_action' ) ) {
        wp_send_json_error('Security check failed.');
    }

    if ( empty($_POST['apex_name']) || empty($_POST['apex_email']) ) {
        wp_send_json_error('Please fill in required fields.');
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'appointments';

    $inserted = $wpdb->insert(
        $table_name,
        array(
            'name'    => sanitize_text_field($_POST['apex_name']),
            'email'   => sanitize_email($_POST['apex_email']),
            'mobile'  => sanitize_text_field($_POST['apex_mobile']),
            'service' => sanitize_text_field($_POST['apex_service']),
            'message' => sanitize_textarea_field($_POST['apex_message']),
            'created_at' => current_time('mysql') 
        )
    );

    if ( $inserted ) {
        wp_send_json_success('Your appointment request has been sent successfully!');
    } else {
        wp_send_json_error('Database error, please try again.');
    }
}

add_action( 'wp_ajax_nopriv_apex_submit_appointment', 'apex_handle_form_submission' );
add_action( 'wp_ajax_apex_submit_appointment', 'apex_handle_form_submission' );