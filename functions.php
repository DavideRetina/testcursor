<?php
add_action('wp_enqueue_scripts', 'wp_bootstrap_starter_child_enqueue_styles');
function wp_bootstrap_starter_child_enqueue_styles()
{
  wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
  wp_enqueue_script( 'child-slick', get_stylesheet_directory_uri() . '/assets/js/vendor/slick.min.js',array('jquery'));
  //wp_enqueue_script( 'child-salvattore', get_stylesheet_directory_uri() . '/assets/js/vendor/salvattore.min.js',array(),'',true);
  //wp_enqueue_script( 'child-match', get_stylesheet_directory_uri() . '/assets/js/jquery.matchHeight.js',array('jquery'));
  wp_enqueue_script( 'child-custom', get_stylesheet_directory_uri() . '/assets/js/custom.js',array('jquery'));
}


function admin_style() {
  wp_enqueue_style('admin-styles', get_stylesheet_directory_uri().'/admin.css');
}
add_action('admin_enqueue_scripts', 'admin_style');



/**
 * rimozione handheld_footer_bar di STOREFRONT
 *
 */
/*
 add_action( 'init', 'jk_remove_storefront_handheld_footer_bar' );

 function jk_remove_storefront_handheld_footer_bar() {
   remove_action( 'storefront_footer', 'storefront_handheld_footer_bar', 999 );
 }
 */

 ?>
