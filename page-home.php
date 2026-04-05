<?php

/**
 * Template Name: Home Template
 *
 * Template for displaying a page just with the header and footer area and a "naked" content area in between.
 * Good for landingpages and other types of pages where you want to add a lot of custom markup.
 *
 * @package justg
 */

get_header();
$container  = vtoko30theme_option('justg_container_type', 'container');
$sliders = vtoko30theme_option('slider_repeat', []);
?>
<div class="wrapper mt-3 mt-md-0" id="page-wrapper">
    <div class="" id="content">
        <div id="carouselExampleInterval" class="carousel slide border" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php $i = 0;
                if (is_array($sliders) && !empty($sliders)) :
                    foreach ($sliders as $slider) : $i++;
                        $active = $i == 1 ? 'active' : ''; ?>
                        <div class="carousel-item <?php echo $active; ?>" data-bs-interval="3000">
                            <div style="aspect-ratio: 960/350; width: 100%; overflow: hidden;">
                                <img class="d-block w-100 h-100 object-fit-cover" src="<?php echo $slider['imgslider']; ?>" alt="...">
                            </div>
                        </div>
                    <?php endforeach;
                endif; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <div class="row mx-md-auto pt-3">
            <?php do_action('justg_before_content'); ?>
            <main class="site-main" id="main" role="main">
                <h3 class="title-single-part"><?php echo get_option('blogname') . ' - ' . get_option('blogdescription'); ?></h3>
                <div class="produk-home ">
                    
                    <?php
                    echo do_shortcode('[wp_store_shop per_page="6"]');
                    ?>
                </div>

                <!-- Artikel section -->
                <?php $args = array(
                    'posts_per_page' => 3,
                    'showposts' => 3,
                    'post_type' => 'post',
                    'cat' => vtoko30theme_option('velocity_news'),
                );
                $wp_query = new WP_Query($args);
                if ($wp_query->have_posts()) : ?>
                    <div class="blog-home mt-4">
                        <?php if (!empty(vtoko30theme_option('velocity_judul_news'))) { ?>
                            <h3 class="title-single-part"><?php echo vtoko30theme_option('velocity_judul_news'); ?></h3>
                        <?php } ?>
                        <div class="row mx-0">
                            <?php while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
                                <article <?php post_class('row mx-0 border p-md-2 p-2 rounded mb-3 d-flex align-items-center'); ?> id="post-<?php the_ID(); ?>">
                                    <div class="col-md-2 p-md-2 p-0">
                                        <?php if (has_post_thumbnail()) { ?>
                                            <div class="ratio ratio-1x1">
                                                <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                                    <?php the_post_thumbnail('full', array('class' => 'w-100 mb-3')); ?>
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="col-md-10 p-md-2 py-2 px-0">
                                        <div class="judul-posts">
                                            <h6>
                                                <a class="colortheme text-uppercase" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php echo the_title(); ?></a>
                                            </h6>
                                        </div>
                                        <div class="entry-content d-flex align-items-center">
                                            <?php $content = get_the_content();
                                            $trimmed_content = wp_trim_words($content, 30);
                                            echo $trimmed_content; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif;
                wp_reset_query(); ?>
            </main><!-- #main -->
            <?php do_action('justg_after_content'); ?>
        </div>
    </div><!-- #content -->

</div><!-- #page-wrapper -->

<?php
get_footer();
