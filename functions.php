<?php
if (!defined('ABSPATH')) exit;


/**
 * ANTAR Journey chapter image controls.
 * Edit these from Appearance > Customize > ANTAR Chapter Images.
 */
function antar_journey_customize_register($wp_customize) {
    $wp_customize->add_section('aj_chapter_images', array(
        'title'       => __('ANTAR Chapter Images', 'antar-journey'),
        'description' => __('Choose the photographs shown on the five chapter cards on your homepage. Leave a field unchanged to use the theme's default image.', 'antar-journey'),
        'priority'    => 35,
    ));

    $chapters = array(
        'calling'    => '01 — The Calling (Kainchi Dham)',
        'awakening'  => '02 — The Awakening (Varanasi)',
        'recharge'   => '03 — Recharge (Rishikesh)',
        'heart'      => '04 — The Heart (Ladakh)',
        'beyond'     => '05 — The Beyond (Kamakhya)',
    );

    foreach ($chapters as $key => $label) {
        $setting = 'aj_chapter_' . $key . '_image';
        $wp_customize->add_setting($setting, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control(new WP_Customize_Image_Control(
            $wp_customize,
            $setting,
            array(
                'label'    => __($label, 'antar-journey'),
                'section'  => 'aj_chapter_images',
                'settings' => $setting,
            )
        ));
    }
}
add_action('customize_register', 'antar_journey_customize_register');

function antar_journey_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array('primary' => __('Primary Menu', 'antar-journey')));
}
add_action('after_setup_theme', 'antar_journey_setup');

function antar_journey_assets() {
    wp_enqueue_style('antar-journey-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'antar_journey_assets');

function antar_journey_post_types() {
    register_post_type('aj_journey', array(
        'labels' => array('name'=>'Journeys','singular_name'=>'Journey','add_new_item'=>'Add New Journey','edit_item'=>'Edit Journey'),
        'public'=>true,'has_archive'=>true,'rewrite'=>array('slug'=>'journeys'),
        'menu_icon'=>'dashicons-location-alt','supports'=>array('title','editor','excerpt','thumbnail'),
        'show_in_rest'=>true
    ));
    register_post_type('aj_destination', array(
        'labels' => array('name'=>'Destinations','singular_name'=>'Destination','add_new_item'=>'Add New Destination','edit_item'=>'Edit Destination'),
        'public'=>true,'has_archive'=>true,'rewrite'=>array('slug'=>'destinations'),
        'menu_icon'=>'dashicons-palmtree','supports'=>array('title','editor','excerpt','thumbnail'),
        'show_in_rest'=>true
    ));
}
add_action('init','antar_journey_post_types');

function antar_journey_meta_boxes() {
    add_meta_box('aj_journey_details','Journey Details','antar_journey_details_box','aj_journey','normal','high');
    add_meta_box('aj_destination_details','Destination Details','antar_destination_details_box','aj_destination','normal','high');
}
add_action('add_meta_boxes','antar_journey_meta_boxes');

function antar_journey_details_box($post) {
    wp_nonce_field('aj_save_details','aj_details_nonce');
    $fields = array(
        'aj_destination'=>'Destination','aj_batch_dates'=>'Batch dates','aj_duration'=>'Duration (e.g. 3–5 days)',
        'aj_departure'=>'Departure city','aj_price'=>'Price (display text)','aj_group_size'=>'Group size',
        'aj_status'=>'Batch status','aj_highlights'=>'Highlights (one per line)','aj_itinerary'=>'Day-wise itinerary',
        'aj_inclusions'=>'Inclusions','aj_exclusions'=>'Exclusions','aj_enquiry_email'=>'Enquiry notification email (optional)'
    );
    echo '<table class="form-table">';
    foreach($fields as $key=>$label){
        $value = get_post_meta($post->ID,$key,true);
        echo '<tr><th><label for="'.esc_attr($key).'">'.esc_html($label).'</label></th><td>';
        if(in_array($key,array('aj_highlights','aj_itinerary','aj_inclusions','aj_exclusions'),true)){
            echo '<textarea class="large-text" rows="4" id="'.esc_attr($key).'" name="'.esc_attr($key).'">'.esc_textarea($value).'</textarea>';
        } else {
            echo '<input class="regular-text" type="text" id="'.esc_attr($key).'" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
        }
        echo '</td></tr>';
    }
    echo '</table><p>Use the Featured Image panel for the journey cover photograph. Keep dates and prices blank until confirmed.</p>';
}
function antar_destination_details_box($post) {
    wp_nonce_field('aj_save_details','aj_details_nonce');
    $fields = array('aj_region'=>'State / region','aj_significance'=>'Spiritual significance','aj_places'=>'Places to visit','aj_experiences'=>'Experiences');
    echo '<table class="form-table">';
    foreach($fields as $key=>$label){
        $value=get_post_meta($post->ID,$key,true);
        echo '<tr><th><label for="'.esc_attr($key).'">'.esc_html($label).'</label></th><td><textarea class="large-text" rows="3" id="'.esc_attr($key).'" name="'.esc_attr($key).'">'.esc_textarea($value).'</textarea></td></tr>';
    }
    echo '</table>';
}
function antar_journey_save_meta($post_id) {
    if(!isset($_POST['aj_details_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aj_details_nonce'])),'aj_save_details')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post',$post_id)) return;
    $keys=array('aj_destination','aj_batch_dates','aj_duration','aj_departure','aj_price','aj_group_size','aj_status','aj_highlights','aj_itinerary','aj_inclusions','aj_exclusions','aj_enquiry_email','aj_region','aj_significance','aj_places','aj_experiences');
    foreach($keys as $key){
        if(isset($_POST[$key])){
            $raw=wp_unslash($_POST[$key]);
            $value= in_array($key,array('aj_highlights','aj_itinerary','aj_inclusions','aj_exclusions','aj_significance','aj_places','aj_experiences'),true) ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
            update_post_meta($post_id,$key,$value);
        }
    }
}
add_action('save_post','antar_journey_save_meta');

function antar_journey_excerpt($post_id, $fallback='') {
    $excerpt=get_the_excerpt($post_id);
    return $excerpt ? $excerpt : $fallback;
}

function antar_journey_enquiry_handler() {
    if(!isset($_POST['aj_enquiry_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aj_enquiry_nonce'])),'aj_enquiry')) {
        wp_die('Security check failed. Please go back and try again.');
    }
    $name = isset($_POST['aj_name']) ? sanitize_text_field(wp_unslash($_POST['aj_name'])) : '';
    $phone = isset($_POST['aj_phone']) ? sanitize_text_field(wp_unslash($_POST['aj_phone'])) : '';
    $email = isset($_POST['aj_email']) ? sanitize_email(wp_unslash($_POST['aj_email'])) : '';
    $destination = isset($_POST['aj_destination']) ? sanitize_text_field(wp_unslash($_POST['aj_destination'])) : '';
    $city = isset($_POST['aj_city']) ? sanitize_text_field(wp_unslash($_POST['aj_city'])) : '';
    $travellers = isset($_POST['aj_travellers']) ? sanitize_text_field(wp_unslash($_POST['aj_travellers'])) : '';
    $dates = isset($_POST['aj_dates']) ? sanitize_text_field(wp_unslash($_POST['aj_dates'])) : '';
    $message = isset($_POST['aj_message']) ? sanitize_textarea_field(wp_unslash($_POST['aj_message'])) : '';
    if(!$name || !$phone || !$destination || !$city || !$travellers) {
        wp_safe_redirect(add_query_arg('enquiry','missing',wp_get_referer() ?: home_url('/'))); exit;
    }
    $to = get_option('admin_email');
    $subject = 'ANTAR Journey enquiry: '.$destination;
    $body = "New ANTAR Journey enquiry\n\nName: $name\nPhone: $phone\nEmail: $email\nDestination: $destination\nDeparture city: $city\nTravellers: $travellers\nPreferred dates: $dates\nMessage: $message\n";
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    if($email && is_email($email)) $headers[]='Reply-To: '.$name.' <'.$email.'>';
    $sent = wp_mail($to,$subject,$body,$headers);
    $status = $sent ? 'sent' : 'error';
    wp_safe_redirect(add_query_arg('enquiry',$status,wp_get_referer() ?: home_url('/'))); exit;
}
add_action('admin_post_nopriv_aj_enquiry','antar_journey_enquiry_handler');
add_action('admin_post_aj_enquiry','antar_journey_enquiry_handler');

function antar_journey_form($selected='') {
    ob_start(); ?>
    <form class="aj-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="aj_enquiry">
      <?php wp_nonce_field('aj_enquiry','aj_enquiry_nonce'); ?>
      <div class="aj-form-grid">
        <div><label for="aj_name">Full name *</label><input id="aj_name" name="aj_name" required></div>
        <div><label for="aj_phone">Mobile number *</label><input id="aj_phone" name="aj_phone" type="tel" required></div>
        <div><label for="aj_email">Email address</label><input id="aj_email" name="aj_email" type="email"></div>
        <div><label for="aj_destination">Preferred destination *</label><select id="aj_destination" name="aj_destination" required>
          <option value="">Select destination</option>
          <?php foreach(array('Kashi','Kainchi Dham','Ayodhya','Rishikesh','Other / Not decided') as $d): ?>
          <option value="<?php echo esc_attr($d); ?>" <?php selected($selected,$d); ?>><?php echo esc_html($d); ?></option>
          <?php endforeach; ?>
        </select></div>
        <div><label for="aj_city">Departure city *</label><input id="aj_city" name="aj_city" required placeholder="e.g. Pune, Mumbai, Delhi"></div>
        <div><label for="aj_travellers">Number of travellers *</label><select id="aj_travellers" name="aj_travellers" required><option value="">Select</option><?php foreach(array('1','2','3','4','5','6+') as $n): ?><option><?php echo esc_html($n); ?></option><?php endforeach; ?></select></div>
        <div class="full"><label for="aj_dates">Preferred travel dates</label><input id="aj_dates" name="aj_dates" placeholder="e.g. January 2027"></div>
        <div class="full"><label for="aj_message">Additional message</label><textarea id="aj_message" name="aj_message" rows="4"></textarea></div>
      </div>
      <p class="aj-sample-note">By submitting, you agree that our team may contact you about your enquiry. Your details will be sent to the website administrator email configured in WordPress.</p>
      <button class="aj-button" type="submit">Submit Enquiry</button>
    </form>
    <?php return ob_get_clean();
}
add_shortcode('antar_journey_enquiry','antar_journey_form');

function antar_journey_admin_notice() {
    if(!current_user_can('manage_options')) return;
    if(isset($_GET['enquiry'])) {
        $status=sanitize_key(wp_unslash($_GET['enquiry']));
        $messages=array('sent'=>'Enquiry email sent. Check your website admin email.','error'=>'Email could not be sent. Please check your hosting email configuration.','missing'=>'Please complete all required fields.');
        if(isset($messages[$status])) echo '<div class="notice notice-info is-dismissible"><p>'.esc_html($messages[$status]).'</p></div>';
    }
}
add_action('admin_notices','antar_journey_admin_notice');
