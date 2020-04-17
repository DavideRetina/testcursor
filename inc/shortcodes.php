<?php
function post_list_shortcode($atts, $content = null){
  $atts = shortcode_atts(
    array(
      'taxonomy' => 'category',
      'max' => '',
      'category_name' => '',
      'category_id' => '',
      'category__in' => '',
      'category__not_in' => '',
      'post_status' => 'public',
      'offset'=>0,
      'post_type'=>'post',
      'post__not_in'=> '',
      'post__in'=>null,
      'orderby' => 'date',
      'order' => 'DESC',
      'container_custom_classes' => 'shortcode post-list',
      'container_custom_id' => '',
      'item_custom_classes' => 'item-list',
      'template' => 'shortcode-loop',
      'background_image' => false
    ),
    $atts,
      'elenco_post'
    );
   $term = get_term_by( 'name',$atts['category_name'], $atts['taxonomy'] );
   $status = explode(',',$atts['post_status']);
   $post_type = explode(',',$atts['post_type']);
   $category__in = explode(',',$atts['category__in']);
   $category__not_in = explode(',',$atts['category__not_in']);
   $post__not_in = explode(',',$atts['post__not_in']);
   $post__in = explode(',',$atts['post__in']);
   $args = array(
     'posts_per_page'=>($atts['max'])?$atts['max']:9999,
     'category_name'=>$atts['category_name'],
     'category_id'=>$atts['category_id'],
     'orderby'=>$atts['orderby'],
     'order'=>$atts['order'],
     'post_status' =>$status,
     'post_type'=>$post_type?$post_type:'post',
     'post__not_in'=> $post__not_in,
     'tax_query' => array(
       'relation' => 'and',
        array(
            'taxonomy' => $atts['taxonomy'],
            'field'    => 'term_id',
            'terms'    => $category__in,
            'operator' => 'IN',
        ),

         array(
             'taxonomy' => $atts['taxonomy'],
             'field'    => 'term_id',
             'terms'    => $category__not_in,
             'operator' => 'not IN',
         ),
       ),


   );

   if(strlen($atts['post__in']))
      $args['post__in']=$post__in;

   $content = '';
   $query = new WP_Query( $args );
     // Check that we have query results.
   $content='';
   $content .='<div id="'.$atts['container_custom_id'].'" class="shortcode post-list '.$atts['container_custom_classes'].'">';
   if ( $query->have_posts() ) {
     //$content .='<div class="row">';
     // Start looping over the query results.
     if( '' != locate_template( 'template-parts/'.$atts['template'].'.php' ) ):
       while ( $query->have_posts() ) {
            $query->the_post();
            $terms = wp_get_post_terms( get_the_ID(), $atts['taxonomy']);
            $term =(($terms[0]));

            $color =  get_field('colore',$term);
            ob_start();
            include(locate_template('template-parts/'.$atts['template'].'.php' ));
            $content .= ob_get_clean();
         // Contents of the queried post results go here.
       }
       else:
         echo 'verificare che il template template-parts/'.$atts['template'].' esista';
       //$content .='</div><!-- end loop row -->';
     endif;
   }
   $content .='</div><!-- end loop container -->';
   return $content;
}
add_shortcode('post_list_shortcode', 'post_list_shortcode');

function get_categories_with_image($atts, $content = null){
  $atts = shortcode_atts( array(
    'max' => '5',
    'taxonomy' => 'category',
    'category_name' => '',
    'parent' => '0',
    'hide_empty' => false,
    'exclude' => null,
    'include' => null,
    'fields' => 'all',
    'template' => 'shortcode-category-loop',
    'image_size' => 'thumbnail',
    'background_image' => false,

    'container_custom_classes' => 'shortcode cat-list',
    ), $atts, 'categories_list_shortcode' );

  $exclude = explode(',',$atts['exclude']);
  $include = explode(',',$atts['include']);
  $args=array(
  	'taxonomy' => $atts['taxonomy'],
  	'fields' => $atts['fields'],
  	'hide_empty' => $atts['hide_empty'],
  	'include' =>$include,
  	'exclude' =>$exclude,
    'parent' => $atts['parent'],
  );

  $terms = get_terms( $args );
  var_dump($terms);
  $content = '<div  class="custom-shortcode '.$atts['container_custom_classes'].' ">';
  foreach( $terms as $term ) :
    $inhome= get_field('evidenza',$term);
    $image =  get_field('immagine',$term);
    $color =  get_field('colore',$term);
    $image_size =  $atts['image_size'];
  //  if($inhome):
      //var_dump(get_field('immagine',$term));
      if( '' != locate_template( 'template-parts/'.$atts['template'].'.php' ) ):
        include(locate_template('template-parts/'.$atts['template'].'.php' ));
      else:
        echo 'verificare che il template template-parts/'.$atts['template'].' esista';
      endif;

    //endif;
    endforeach;
    $content .='</div>';
 return $content;
}
//add_action('init', 'retina_shortcodes_init');
add_shortcode('categories_list_shortcode', 'get_categories_with_image');


add_shortcode( 'my-login-form', 'my_login_form_shortcode' );

function my_login_form_shortcode($attr) {
	if ( is_user_logged_in() )
		return '';
    $html='  <div class="login-form">';

    $html .=  '<div class="login-form-intro"><h3>';
    $html .=    __('Non sei autorizzato, devi effettuare il login','bootstrap-child');
    $html .=  '</h3></div>';
    $html .=  '<div class="login-form-content">';
    $html .=      wp_login_form(array( 'echo' => false )  );
    $html .='  </div>
            </div>
          ';
	return $html;
}
