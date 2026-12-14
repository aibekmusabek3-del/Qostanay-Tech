<?php
if (!class_exists('WooCommerce')) {
    WP_CLI::error('WooCommerce is required.');
}
$json = file_get_contents(__DIR__.'/catalog.json');
$items = json_decode(preg_replace('/^\xEF\xBB\xBF/', '', $json), true);
if (!is_array($items) || count($items) !== 17) {
    WP_CLI::error('Invalid catalog.');
}
foreach ($items as $item) {
    $id = wc_get_product_id_by_sku($item['sku']);
    $p = $id ? wc_get_product($id) : new WC_Product_Simple();
    $p->set_name($item['name']);
    $p->set_sku($item['sku']);
    $p->set_regular_price($item['price']);
    $p->set_description($item['description']);
    $p->set_status('publish');
    $cats = array();
    foreach ($item['categories'] as $name) {
        $term = term_exists($name, 'product_cat');
        if (!$term) {
            $term = wp_insert_term($name, 'product_cat');
        }
        if (is_wp_error($term)) {
            WP_CLI::error($term->get_error_message());
        }
        $cats[] = (int)$term['term_id'];
    }
    $p->set_category_ids($cats);
    $p->save();
}
WP_CLI::success('17 products imported.');