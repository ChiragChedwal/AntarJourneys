<?php
if (!defined('ABSPATH')) exit;


/**
 * ANTAR Journey chapter image controls.
 * Edit these from Appearance > Customize > ANTAR Chapter Images.
 */
function antar_journey_customize_register($wp_customize) {
    $wp_customize->add_section('aj_chapter_images', array(
        'title'       => __('ANTAR Chapter Images', 'antar-journey'),
        'description' => __("Choose the photographs shown on the five chapter cards on your homepage. Leave a field unchanged to use the theme's default image.", 'antar-journey'),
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
