<?php

/**
 * The template for displaying all single store products
 *
 * @package velocity toko
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

$container = vtoko30theme_option('justg_container_type', 'container');
?>

<div class="wrapper" id="single-wrapper">

    <div class="<?php echo esc_attr($container); ?>" id="content" tabindex="-1">

        <div class="row">

            <?php do_action('justg_before_content'); ?>

            <main class="site-main" id="main" role="main">

                <?php
                while (have_posts()) :
                    the_post();
                    $id = get_the_ID();
                    the_content();
                    ?>
                    <div class="related-products mt-4">
                        <h3 class="title-single-part mb-3">Produk Terkait</h3>
                        <div class="row mx-0">
                            <?php
                            $terms = wp_get_post_terms($id, 'store_product_cat', ['fields' => 'ids']);
                            $args = [
                                'post_type' => 'store_product',
                                'posts_per_page' => 3,
                                'post_status' => 'publish',
                                'post__not_in' => [$id],
                            ];
                            if (!empty($terms)) {
                                $args['tax_query'] = [
                                    [
                                        'taxonomy' => 'store_product_cat',
                                        'field' => 'term_id',
                                        'terms' => $terms,
                                    ],
                                ];
                            }
                            $related_query = new WP_Query($args);
                            $currency = (get_option('wp_store_settings', [])['currency_symbol'] ?? 'Rp');
                            if ($related_query->have_posts()) :
                                while ($related_query->have_posts()) : $related_query->the_post();
                                    $rid = get_the_ID();
                                    $price = get_post_meta($rid, '_store_price', true);
                                    $image = get_the_post_thumbnail_url($rid, 'medium');
                                    $item = [
                                        'id' => $rid,
                                        'title' => get_the_title(),
                                        'link' => get_permalink(),
                                        'image' => $image ? $image : null,
                                        'price' => $price !== '' ? (float) $price : null,
                                        'stock' => null
                                    ];
                                    ?>
                                    <div class="col-md-4 mb-3 p-1">
                                        <?php echo \WpStore\Frontend\Template::render('components/product-card', ['item' => $item, 'currency' => $currency, 'view_label' => 'Detail']); ?>
                                    </div>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                echo '<div class="col-12 text-muted">Tidak ada produk terkait.</div>';
                            endif;
                            ?>
                        </div>
                    </div>
                <?php
                endwhile;
                ?>

            </main><!-- #main -->

            <?php do_action('justg_after_content'); ?>

        </div><!-- .row -->

    </div><!-- #content -->

</div><!-- #single-wrapper -->

<?php
get_footer();
