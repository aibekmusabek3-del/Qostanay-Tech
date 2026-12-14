<?php

defined('ABSPATH') || exit;

add_shortcode('qt_home', function () {
    ob_start();
    ?>

    <section class="qt-intro">
        <h1>Каталог электроники</h1>
        <p>Смартфоны, компьютеры и аксессуары.</p>
    </section>

    <nav class="qt-categories" aria-label="Категории товаров">
        <?php
        foreach ([
            'smartphones',
            'laptops',
            'audio',
            'gaming',
            'accessories'
        ] as $slug) {
            $term = get_term_by('slug', $slug, 'product_cat');

            if (!$term) {
                continue;
            }

            $url = get_term_link($term);

            if (is_wp_error($url)) {
                continue;
            }

            echo '<a class="qt-category" href="'
                . esc_url($url) . '">'
                . esc_html($term->name)
                . '</a>';
        }
        ?>
    </nav>

    <div class="qt-section-heading">
        <h2>Товары</h2>
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
            Весь каталог
        </a>
    </div>

    <?php
    echo do_shortcode(
        '[products columns="4" skus="QT-001,QT-005,QT-009,QT-013,QT-002,QT-006,QT-010,QT-017" orderby="post__in"]'
    );
    ?>

    <div class="qt-note">
        Qostanay Tech — учебный интернет-магазин.
        Реальная оплата не производится.
    </div>

    <?php
    return ob_get_clean();
});

add_filter('storefront_credit_link', '__return_false');

add_filter('gettext', function ($translated, $original, $domain) {
    $labels = [
        'Search products…' => 'Поиск товаров…',
        'Search products...' => 'Поиск товаров…',
        'Add to cart' => 'В корзину',
        'View cart' => 'Посмотреть корзину',
        'Checkout' => 'Оформление заказа',
        'My account' => 'Личный кабинет',
        'Shop' => 'Каталог',
        'Cart' => 'Корзина'
    ];

    return $labels[$original] ?? $translated;
}, 20, 3);
// Qostanay Tech PDF currency compatibility.
add_filter('wpo_wcpdf_get_html', function ($html, $document) {
    return str_ireplace(
        ['₸', '&#8376;', '&#x20B8;'],
        'KZT',
        $html
    );
}, 99, 2);

// Additional storefront translations.
add_filter('gettext', function ($translated, $original, $domain) {
    if (is_admin() && !wp_doing_ajax()) {
        return $translated;
    }

    if (!in_array($domain, [
        'woocommerce',
        'storefront',
        'ti-woocommerce-wishlist',
        'forminator'
    ], true)) {
        return $translated;
    }

    $labels = [
        'Add to Cart' => 'В корзину',
        'Add to cart' => 'В корзину',
        'Add Selected to Cart' => 'Выбранные в корзину',
        'Add All to Cart' => 'Всё в корзину',
        'Apply Action' => 'Применить',
        'Wishlist' => 'Избранное',
        'My Wishlist' => 'Избранное',
        'Remove' => 'Удалить',
        'View cart' => 'Перейти в корзину',
        'Continue shopping' => 'Продолжить покупки'
    ];

    return $labels[$original] ?? $translated;
}, 999, 3);

add_filter('tinvwl_wishlist_item_add_to_cart', function () {
    return 'В корзину';
}, 999);

add_filter('tinvwl_add_all_to_cart_text', function () {
    return 'Всё в корзину';
}, 999);

add_filter('tinvwl_add_selected_to_cart_text', function () {
    return 'Выбранные в корзину';
}, 999);
