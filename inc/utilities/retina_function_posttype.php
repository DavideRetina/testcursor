<?php

/**
 * [create_posttype_multi description]
 * [crea piu post type con relativa tassonomia label:"Categoria" slug: cat-{$type}]
 * @method create_posttype_multi
 * @param  array                $post_types [lista dei post type da aggiungere]
 *
 *‘title’
 *‘editor’ (content)
 *‘author’
 *‘thumbnail’ (featured image) (current theme must also support Post Thumbnails)
 *‘excerpt’
 *‘trackbacks’
 *‘custom-fields’ (see Custom_Fields, aka meta-data)
 *‘comments’ (also will see comment count balloon on edit screen)
 *‘revisions’ (will store revisions)
 *‘page-attributes’ (template and menu order) (hierarchical must be true)
 *‘post-formats’ (see Post_Formats)
 *
 *
 */

function create_posttype_multi($post_types)
{
  if (count($post_types)) {
    foreach($post_types as $type):
      $type=sanitize_key($type);

        $args = array(
          'label' => ($type),
          'public' => true,
          'has_archive' => true,
          'supports' => array( 'title', 'thumbnail','excerpt','editor','revisions', 'custom-fields'),
          'show_in_rest' => true,
          //'taxonomy' => array($taxonomy,'post_tag'), //mi sa chew non serve a un cazzo
          'rewrite' => array('slug' => sprintf( 'elenco_%s', $type ) )
        );
        $args = apply_filters('retina_custom_posttype_args_filter', $args, 1);
        register_post_type($type, $args);
        retina_register_taxonomy ($type,$type);
    endforeach;
  }
}

/**
 * [retina_register_taxonomy ]
 * [registra una tassonomia "Categoria" slug: cat-{$type}]
 * @method retina_register_taxonomy
 * @param  array                   $taxonomies [nome tassonomia]
 * @param  string                  $post_types [slug del post-type]
 * @param  boolean                   $label    [description]
 */
function retina_register_taxonomy ($taxonomy,$type,$label=false)
{
  if($label){
    $label = __(sprintf( 'Categorie %s', $taxonomy ),'storefront-child');
  }else{
    $label = __('Categorie','storefront-child');
  }
  $args_tax= array(
    'label' => $label.'-'.$type,
    'show_in_quick_edit' => true,
    'hierarchical' => true,
    'show_ui' => true,
     'show_in_rest'      => true, // Needed for tax to appear in Gutenberg editor.
    'show_admin_column' => true,
    'update_count_callback' => '_update_post_term_count',
    'query_var'         => true,
    'rewrite'           => array( 'slug' => sprintf( 'lista-prodotti-%s', $taxonomy ) ),
  );
  $taxonomy='cat-'.$type.'-'.$taxonomy;
  $args_tax = apply_filters('retina_custom_posttype_tax_args_filter', $args_tax, 1);

  // var_dump($taxonomy);
  // var_dump($type);
  // var_dump($label);
  register_taxonomy($taxonomy,$type,$args_tax);
}







/**
 * [retina_add_taxonomy_to_posttype ]
 * [aggiunge NUOVE tassonomie ad un post-type esistente label:"Categoria {$taxonomy}" slug: cat-{ post_type}]
 * @method retina_add_taxonomy_to_posttype
 * @param  array                          $taxonomies [nome tassonomie]
 * @param  string                          $post_types [slug del post-type]
 * @param  boolean                          $customlabel [slug del post-type. Default: false]
 * TODO: verificare come collegare tassonomie esistenti a posttype esistenti  add
 */
function retina_add_taxonomy_to_posttype ($taxonomies, $post_type, $customlabel=false)
{
  if (count($taxonomies)) {
    if ($post_type) {
      foreach($taxonomies as $taxonomy):
        retina_register_taxonomy ($taxonomy,$post_type,$customlabel);
      endforeach;
    }
  }
  }

//  register_taxonomy_for_object_type( string $taxonomy, string $object_type );


// 2. Add existing taxonomies to post type
//add_action( 'init', 'wpshout_add_taxonomies_to_courses' );
function wpshout_add_taxonomies_to_realizzazioni()
{
	register_taxonomy_for_object_type( 'cat-product-privati', 'realizzazioni' );
	register_taxonomy_for_object_type( 'cat-product-contract', 'realizzazioni' );
	register_taxonomy_for_object_type( 'cat-product-contract', 'faq' );
	register_taxonomy_for_object_type( 'cat-product-privati', 'faq' );
	register_taxonomy_for_object_type( 'product_cat', 'faq' );
}
