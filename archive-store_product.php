<?php

/**
 * The template for displaying archive product
 *
 * @package velocity toko
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

get_header();

$container = vtoko30theme_option('justg_container_type', 'container');
?>

<div class="wrapper" id="archive-wrapper">

    <div class="<?php echo esc_attr($container); ?>" id="content" tabindex="-1">

        <div class="row">

            <main class="site-main col-12" id="main">

                <header class="page-header block-primary">
                    <?php
                    justg_breadcrumb();
                    velocity_title();
                    ?>
                </header><!-- .page-header -->

                <div class="wps-archive-content">
                    <?php echo do_shortcode('[wp_store_shop_with_filters per_page="6"]'); ?>
                </div>

            </main><!-- #main -->

        </div><!-- .row -->

    </div><!-- #content -->

</div><!-- #archive-wrapper -->

<?php
get_footer();
