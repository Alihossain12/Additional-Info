// Remove Additional Information tab from WooCommerce single product page
add_filter('woocommerce_product_tabs', 'remove_additional_information_tab', 98);

function remove_additional_information_tab($tabs) {
    unset($tabs['additional_information']); // Removes the tab
    return $tabs;
}
