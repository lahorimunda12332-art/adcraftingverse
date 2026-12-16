<?php
if (!defined('ABSPATH')) { exit; }
function acv_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>60,'width'=>220,'flex-height'=>true,'flex-width'=>true));
    register_nav_menus(array('primary'=>'Primary Navigation'));
}
add_action('after_setup_theme','acv_theme_setup');
function acv_theme_assets() {
    wp_enqueue_style('acv-fonts','https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap',array(),null);
    wp_enqueue_style('acv-theme-style',get_stylesheet_uri(),array('acv-fonts'),'1.0.0');
    wp_enqueue_script('acv-three','https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',array(), 'r128', true);
    wp_enqueue_script('acv-theme-script',get_template_directory_uri().'/assets/js/site.js',array('acv-three'),'1.0.0',true);
}
add_action('wp_enqueue_scripts','acv_theme_assets');
function acv_theme_menu_fallback() {
    echo '<div class="acv-nav"><a href="'.esc_url(home_url('/')).'">Home</a><a href="'.esc_url(home_url('/#services')).'">Services</a><a href="'.esc_url(home_url('/#about')).'">About</a><a href="'.esc_url(home_url('/#process')).'">Process</a><a href="'.esc_url(home_url('/#contact')).'">Contact</a></div>';
}
