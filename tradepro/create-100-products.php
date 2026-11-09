<?php
require_once( dirname( __FILE__ ) . '/../../../wp-load.php' );

if ( !isset($_GET['secret']) || $_GET['secret'] !== 'make100' ) {
    die('Unauthorized');
}

$terms = get_terms([
    'taxonomy' => 'pcategory',
    'hide_empty' => false,
]);

if (empty($terms) || is_wp_error($terms)) {
    die('No pcategory terms found');
}

$term_ids = array_map(function($term) {
    return $term->term_id;
}, $terms);

// Ensure at least 100 products exist
for ($i = 1; $i <= 100; $i++) {
    $post_id = wp_insert_post([
        'post_title' => 'Sample Product ' . $i,
        'post_content' => 'This is a description for sample product ' . $i,
        'post_type' => 'products',
        'post_status' => 'publish'
    ]);
    
    if (!is_wp_error($post_id)) {
        wp_set_object_terms($post_id, $term_ids, 'pcategory');
        update_post_meta($post_id, 'tp_price', rand(20, 150) . '.' . rand(10, 99));
    }
}

echo "100 products successfully created!";
