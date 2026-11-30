<?php

// API Modules
include_once(get_template_directory() . '/api/load-more-posts.php');
include_once(get_template_directory() . '/api/instagram.php');

// INSTAGRAM API
require get_theme_file_path('inc/instagram/ig-config.php');
require get_theme_file_path('inc/instagram/ig-oauth.php');
require get_theme_file_path('inc/instagram/ig-feed.php');

// Menus
function theme_menus()
{
  $locations = array(
    'main_menu_1' => "Main Menu 1",
    'main_menu_2' => "Main Menu 2",
    'footer' => "Footer",
    'legal' => "Legal",
  );
  register_nav_menus($locations);
}
add_action('init', 'theme_menus');

// Custom Walker for injecting mega menu images
class Mega_Menu_Walker extends Walker_Nav_Menu
{

  protected $mega_menu_parent_id = 51;

  protected function get_mega_menu_markup()
  {
    $component_path = get_template_directory() . '/components/mega-menu-images.php';

    if (!file_exists($component_path)) {
      return '';
    }

    ob_start();
    include $component_path;

    return ob_get_clean();
  }

  public function end_el(&$output, $item, $depth = 0, $args = array())
  {
    if ((int) $item->ID === (int) $this->mega_menu_parent_id && $depth === 0) {
      $output .= $this->get_mega_menu_markup();
    }

    parent::end_el($output, $item, $depth, $args);
  }
}


// Custom Post Types
function create_custom_post_types()
{

  // Name
  register_post_type(
    'product',
    array(
      'labels'      => array(
        'name'          => __('Products'),
        'singular_name' => __('Product'),
      ),
      'public'      => true,
      'has_archive' => true,
      'rewrite'     => array('slug' => 'product'),
      'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
      'menu_icon'   => 'dashicons-products',
    )
  );

  // Taxonomy - Categories
  register_taxonomy('product_categories', 'product', array(
    'labels' => array(
      'name'          => __('Product Categories'),
      'singular_name' => __('Product Category'),
      'search_items'  => __('Search Product Categories'),
      'all_items'     => __('All Product Categories'),
      'edit_item'     => __('Edit Product Category'),
      'update_item'   => __('Update Product Category'),
      'add_new_item'  => __('Add New Product Category'),
      'new_item_name' => __('New Product Category Name'),
      'menu_name'     => __('Categories'),
    ),
    'show_ui'           => true,
    'show_admin_column' => true,
    'query_var'         => true,
    'rewrite'           => array(
      'slug' => 'products',
      'hierarchical' => true
    ),
    'hierarchical'      => true,
  ));
}
add_action('init', 'create_custom_post_types');

// Admin filter dropdown for Product Categories on Products list
function product_categories_admin_filter_dropdown($post_type, $which)
{
  if ($post_type !== 'product') {
    return;
  }

  $taxonomy = 'product_categories';
  $taxonomy_obj = get_taxonomy($taxonomy);

  if (!$taxonomy_obj) {
    return;
  }

  $selected = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';

  wp_dropdown_categories(array(
    'show_option_all' => sprintf(__('All %s'), $taxonomy_obj->labels->name),
    'taxonomy'        => $taxonomy,
    'name'            => $taxonomy,
    'orderby'         => 'name',
    'selected'        => $selected,
    'hierarchical'    => true,
    'show_count'      => false,
    'hide_empty'      => false,
  ));
}
add_action('restrict_manage_posts', 'product_categories_admin_filter_dropdown', 10, 2);

// Apply selected Product Category filter in admin list
function product_categories_admin_filter_query($query)
{
  global $pagenow;

  if ($pagenow !== 'edit.php' || !is_admin() || !$query->is_main_query()) {
    return;
  }

  $taxonomy = 'product_categories';
  $q_vars   = &$query->query_vars;

  if (
    isset($q_vars['post_type']) && $q_vars['post_type'] === 'product'
    && !empty($q_vars[$taxonomy]) && is_numeric($q_vars[$taxonomy])
  ) {
    $term = get_term_by('id', (int) $q_vars[$taxonomy], $taxonomy);

    if ($term && !is_wp_error($term)) {
      $q_vars[$taxonomy] = $term->slug;
    }
  }
}
add_filter('parse_query', 'product_categories_admin_filter_query');

// Set posts per page for product archives
function set_products_per_page($query)
{
  if (!is_admin() && $query->is_main_query()) {
    if (is_post_type_archive('product') || is_tax('product_categories')) {
      $query->set('posts_per_page', 12);
    }
  }
}
add_action('pre_get_posts', 'set_products_per_page');

// Body class for Pages
function custom_body_classes($classes)
{
  if (is_page()) {
    $template_file = get_page_template_slug();

    if ($template_file) {
      //  Template file name (without extension)
      $classes[] = basename($template_file, '.php');
    }
  }

  return $classes;
}
add_filter('body_class', 'custom_body_classes');



// CSS
// function load_css()
// {
//   wp_enqueue_style('main', get_template_directory_uri() . '/src/css/main.css');
//   wp_enqueue_style('temp', get_template_directory_uri() . '/src/css/temp.css');
// }
// add_action('wp_enqueue_scripts', 'load_css');

/**
 * Theme CSS
 *
 * Versioning with filemtime: ?ver= is the time the file was last changed.
 * nginx serves CSS with a 1-year "immutable" cache, so a fixed version
 * (e.g. the WordPress version, 7.1.5) leaves returning visitors on the old file.
 * With filemtime the URL changes only when the file changes, so every deploy
 * reaches everyone immediately and unchanged files stay cached for a year.
 */
function load_css()
{
  $files = array(
    'main' => '/src/css/main.css',
    'temp' => '/src/css/temp.css',
  );

  foreach ($files as $handle => $path) {
    $file = get_template_directory() . $path;

    wp_enqueue_style(
      $handle,
      get_template_directory_uri() . $path,
      array(),
      file_exists($file) ? filemtime($file) : null // fallback if the file is missing
    );
  }
}
add_action('wp_enqueue_scripts', 'load_css');

// Preload the main font. The URL must match the @font-face src exactly,
// otherwise the browser downloads the file twice.
add_action('wp_head', function () {
  $font = get_template_directory_uri() . '/assets/fonts/Inter_Tight/InterTight-VariableFont_wght.woff2';
  printf(
    '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
    esc_url($font)
  );
}, 1);


// Javascript
function load_js_libraries()
{
  wp_enqueue_script('barba', get_template_directory_uri() . '/src/js/libraries/barba.min.js', array(), false, true);
  wp_enqueue_script('Draggable', get_template_directory_uri() . '/src/js/libraries/Draggable.min.js', array(), false, true);
  wp_enqueue_script('gsap', get_template_directory_uri() . '/src/js/libraries/gsap.min.js', array(), false, true);
  wp_enqueue_script('imagesloaded', get_template_directory_uri() . '/src/js/libraries/imagesloaded.pkgd.min.js', array(), false, true);
  wp_enqueue_script('lenis', get_template_directory_uri() . '/src/js/libraries/lenis.min.js', array(), false, true);
  wp_enqueue_script('glide', get_template_directory_uri() . '/src/js/libraries/glide.min.js', array(), false, true);
  wp_enqueue_script('ScrollTrigger', get_template_directory_uri() . '/src/js/libraries/ScrollTrigger.min.js', array(), false, true);
  wp_enqueue_script('SplitText', get_template_directory_uri() . '/src/js/libraries/SplitText.min.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'load_js_libraries');


function load_js()
{
  // Global JS
  wp_enqueue_script('main', get_template_directory_uri() . '/dist/global.bundle.js', array(), false, true);



  // Page-specific bundles that actually exist in /dist (e.g. "home", "skinNutrition").
  // Barba only requests these on page transitions — requesting a missing bundle
  // returns a full WordPress 404 page (1-3s) and delays the hero animation.
  $page_bundles = array_map(
    fn($file) => basename($file, '.bundle.js'),
    glob(get_template_directory() . '/dist/*.bundle.js') ?: array()
  );

  // Localize the script with the WordPress AJAX object
  wp_localize_script('main', 'wordpressObject', array(
    'siteUrl' => home_url(),
    'themeUrl' => get_template_directory_uri(),
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'bundles' => array_values(array_diff($page_bundles, array('global')))
  ));

  // Home Page
  if (is_front_page()) {
    wp_enqueue_script('home', get_template_directory_uri() . '/dist/home.bundle.js', array(), null, true);
  }

  // Posts Page
  elseif (is_home()) {
    wp_enqueue_script('posts', get_template_directory_uri() . '/dist/posts.bundle.js', array(), null, true);
  }

  // Single
  elseif (is_singular('post')) {
    wp_enqueue_script('single', get_template_directory_uri() . '/dist/single.bundle.js', array(), null, true);
  }

  // Archive Product or Category Product
  elseif (is_post_type_archive('product') || is_tax('product_categories')) {
    wp_enqueue_script('archiveProduct', get_template_directory_uri() . '/dist/archiveProduct.bundle.js', array(), null, true);
  }

  // Single Product
  elseif (is_singular('product')) {
    wp_enqueue_script('singleProduct', get_template_directory_uri() . '/dist/singleProduct.bundle.js', array(), null, true);
  }


  // About
  elseif (is_page_template('about.php')) {
    wp_enqueue_script('about', get_template_directory_uri() . '/dist/about.bundle.js', array(), null, true);
  }

  // Skin Nutrition
  elseif (is_page_template('skin-nutrition.php') || is_page_template('ingredients.php') || is_page_template('synergy.php') || is_page_template('additive-free.php') || is_page_template('fresh-freeze.php') || is_page_template('advanced-fermentation.php')) {
    wp_enqueue_script('skinNutrition', get_template_directory_uri() . '/dist/skinNutrition.bundle.js', array(), null, true);
  }

  // Next Gen
  elseif (is_page_template('next-gen.php')) {
    wp_enqueue_script('nextGen', get_template_directory_uri() . '/dist/nextGen.bundle.js', array(), null, true);
  }


  // Contact
  elseif (is_page_template('contact.php')) {
    wp_enqueue_script('contact', get_template_directory_uri() . '/dist/contact.bundle.js', array(), null, true);
  }
}
add_action('wp_enqueue_scripts', 'load_js');

// Products Structured Data
add_filter('rank_math/schema/add_global_entities', function ($add) {
  return is_singular(['product', 'page']) ? true : $add;
});
