<?php

include ('inc/customizer/customizer.php');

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

 /* custom field nelle option/general della dashboard*/
 function register_fields()
 {
     register_setting('general', 'tagmanagerID', 'esc_attr');
     add_settings_field('tagmanagerID', '<label for="tagmanagerID">'.__('Tag Manager ID' , 'tagmanagerID' ).'</label>' , 'print_custom_field', 'general');
 }

 function print_custom_field()
 {
     $value = get_option( 'tagmanagerID', '' );
     echo '<input type="text" id="tagmanagerID" name="tagmanagerID" value="' . $value . '" />';
 }

 add_filter('admin_init', 'register_fields');
 /* FINE custom field nelle option/general della dashboard*/
 add_action( 'bootstrap_child_before_site', 'tagmanagerBodyScript' ,0);
 add_action( 'wp_head', 'tagmanagerHeadScript' ,0);
 function tagmanagerBodyScript(){
 	?>
 <!-- Google Tag Manager (noscript) -->
 <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo get_option( 'tagmanagerID', '' ); ?>"
 height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
 <!-- End Google Tag Manager (noscript) -->
 	<?php
 }
 function tagmanagerHeadScript(){
 ?>

 <!-- Google Tag Manager -->
 <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
 new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
 j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
 'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
 })(window,document,'script','dataLayer','<?php echo get_option( 'tagmanagerID', '' ); ?>');</script>
 <!-- End Google Tag Manager -->
 <?php
 }
 /* Aggiugno post type Slider
   add_action( 'init', 'create_posttype' );
   function create_posttype() {
    register_post_type( 'slider',
      array(
        'labels' => array(
          'name' => __( 'Sliders' ),
          'singular_name' => __( 'Slider' )
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'elenco-slides'),
        'show_in_rest' => true,// supporto per gutemberg
        //Aggiunti i support necessari al post type
        'supports' => array( 'title','excerpt','thumbnail', 'editor'),
      )
    );
   }
 */
 define( 'WPMS_ON', true );
 define( 'WPMS_SMTP_HOST', 'mail.smtp2go.com');
 define( 'WPMS_SMTP_PORT', '2525');
 define( 'WPMS_SSL', 'TLS');
 define( 'WPMS_SMTP_AUTH', true);
 define( 'WPMS_SMTP_USER', 'grupporetina.com');
 define( 'WPMS_SMTP_PASS', 'Retina@2020' );






 ?>
