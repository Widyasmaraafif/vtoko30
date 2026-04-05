<?php

/**
 * Fuction yang digunakan di theme ini.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

add_action('after_setup_theme', 'velocitychild_theme_setup', 9);

function velocitychild_theme_setup() {
    //remove action from Parent Theme
    remove_action('justg_header', 'justg_header_menu');
    remove_action('justg_do_footer', 'justg_the_footer_open');
    remove_action('justg_do_footer', 'justg_the_footer_content');
    remove_action('justg_do_footer', 'justg_the_footer_close');
    remove_theme_support('widgets-block-editor');
}

if (!function_exists('justg_header_open')) {
    function justg_header_open()
    {
        echo '<header id="wrapper-header">';
        echo '<div id="wrapper-navbar" class="wrapper-fluid wrapper-navbar position-relative pb-0 p-md-0 p-2" itemscope itemtype="http://schema.org/WebSite">';
        echo '<div class="card rounded-0 border-light border-top-0 border-bottom-0 shadow container">';
    }
}
if (!function_exists('justg_header_close')) {
    function justg_header_close()
    {
        echo '</div>';
        echo '</div>';
        echo '</header>';
    }
}

///add action builder part

add_action('justg_header', 'justg_header_toko30');
function justg_header_toko30() {
    require_once(get_stylesheet_directory() . '/inc/part/header.php');
}

add_action('justg_do_footer', 'justg_footer_toko30');
function justg_footer_toko30() {
    do_action('justg_the_footer_content');
    require_once(get_stylesheet_directory() . '/inc/part/footer.php');
}

add_action('justg_before_wrapper_content', 'justg_before_wrapper_content');
function justg_before_wrapper_content()
{
    echo '<div class="px-2">';
    echo '<div class="card rounded-0 border-light border-top-0 border-bottom-0 shadow px-3 py-2 container">';
}

add_action('justg_after_wrapper_content', 'justg_after_wrapper_content');
function justg_after_wrapper_content()
{
    echo '</div>';
    echo '</div>';
}

if (!function_exists('justg_right_sidebar_check')) {
    function justg_right_sidebar_check()
    {
        if (is_singular('fl-builder-template')) {
            return;
        }
        if (!is_active_sidebar('main-sidebar')) {
            return;
        }
        // if (is_singular('product')) {
        //     return;
        // }
        if (is_tax(array('merk', 'category-product'))) {
            echo '<div class="left-sidebar widget-area pe-md-2 col-sm-12 col-md-3 order-md-1 order-4" id="left-sidebar" role="complementary">';
            echo '<aside class="mb-3 d-none d-md-block">';
            echo get_velocitytoko_part('public/templates/filter');
            echo '</aside>';
            echo '</div>';
            return;
        }
        echo '<div class="left-sidebar velocity-widget widget-area px-md-0 col-sm-12 col-md-3 order-3 order-md-1" id="left-sidebar" role="complementary">';
        do_action('justg_before_main_sidebar');
        dynamic_sidebar('main-sidebar');
        do_action('justg_after_main_sidebar');
        echo '</div>';
    }
}

function velocity_title()
{
    if (is_single() || is_page()) {
        return the_title('<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">', '</h1>');
    } elseif (is_archive()) {
        return the_archive_title('<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">', '</h1>');
        return category_description();
    } elseif (is_tag()) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . single_tag_title('', false) . '</h1>';
    } elseif (is_day()) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . sprintf(__('Daily Archives: <span>%s</span>', THEME_NS), get_the_date()) . '</h1>';
    } elseif (is_month()) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . sprintf(__('Monthly Archives: <span>%s</span>', THEME_NS), get_the_date('F Y')) . '</h1>';
    } elseif (is_year()) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . sprintf(__('Yearly Archives: <span>%s</span>', THEME_NS), get_the_date('Y')) . '</h1>';
    } elseif (is_tax()) {
        $object = get_queried_object();
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . $object->name . '</h1>';
    } elseif (is_post_type_archive()) {
        $object = get_queried_object();
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . $object->label . '</h1>';
    } elseif (is_author()) {
        //the_post();
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">' . get_the_author() . '</h1>';
        //rewind_posts();
    } elseif (isset($_GET['paged']) && !empty($_GET['paged'])) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">Blog Archives</h1>';
    } elseif (is_search()) {
        return '<h1 class="h4 fw-bold text-uppercase velocity-postheader velocity-judul colortheme">Search Results for: "' . get_search_query() . '"</h1>';
    }
}

/**
 * Override plugin templates to use theme templates.
 */
add_filter('template_include', 'vtoko30_override_plugin_templates', 20);
function vtoko30_override_plugin_templates($template) {
    if (is_singular('store_product')) {
        $new_template = get_stylesheet_directory() . '/single-store_product.php';
        if (file_exists($new_template)) {
            return $new_template;
        }
    }
    if (is_post_type_archive('store_product')) {
        $new_template = get_stylesheet_directory() . '/archive-store_product.php';
        if (file_exists($new_template)) {
            return $new_template;
        }
    }
    if (is_tax('store_product_cat')) {
        $new_template = get_stylesheet_directory() . '/taxonomy-store_product_cat.php';
        if (file_exists($new_template)) {
            return $new_template;
        }
    }
    return $template;
}

if (!function_exists('vtoko30theme_option')) {
    function vtoko30theme_option($option, $default = '')
    {
        $settings = get_option('wp_store_settings', []);
        
        // Cek apakah ada di settings plugin VD Store
        if (isset($settings[$option]) && !empty($settings[$option])) {
            return $settings[$option];
        }

        // Jika tidak ada, fallback ke velocitytheme_option (Customizer)
        if (function_exists('velocitytheme_option')) {
            return velocitytheme_option($option, $default);
        }

        return $default;
    }
}

add_action('vtoko30_style_settings', 'vtoko30_display_style_settings');
function vtoko30_display_style_settings() {
    $sliders = vtoko30theme_option('slider_repeat', []);
    if (!is_array($sliders)) {
        $sliders = [];
    }
    $custom_logo = vtoko30theme_option('custom_logo');
    $velocity_news = vtoko30theme_option('velocity_news');
    $velocity_judul_news = vtoko30theme_option('velocity_judul_news');
    $body_bg_color = vtoko30theme_option('body_bg_color', '#ffffff');
    $body_bg_image = vtoko30theme_option('body_bg_image');
    $body_bg_repeat = vtoko30theme_option('body_bg_repeat', 'no-repeat');
    $body_bg_position = vtoko30theme_option('body_bg_position', 'center top');
    $body_bg_size = vtoko30theme_option('body_bg_size', 'cover');
    $body_bg_attachment = vtoko30theme_option('body_bg_attachment', 'scroll');
    $theme_primary = vtoko30theme_option('theme_primary', '#2563eb');
    ?>
    <div x-data="{ 
        sliders: <?php echo esc_attr(json_encode($sliders)); ?>,
        custom_logo: '<?php echo esc_attr($custom_logo); ?>',
        custom_logo_url: '<?php echo esc_attr($custom_logo ? wp_get_attachment_image_url($custom_logo, 'thumbnail') : ''); ?>',
        body_bg_image: '<?php echo esc_attr($body_bg_image); ?>',
        body_bg_image_url: '<?php echo esc_attr($body_bg_image ? wp_get_attachment_image_url($body_bg_image, 'thumbnail') : ''); ?>',
        addSlider() {
            this.sliders.push({ imgslider: '', imgurl: '' });
        },
        removeSlider(index) {
            this.sliders.splice(index, 1);
        },
        selectLogo() {
            const frame = wp.media({
                title: 'Pilih Logo Web',
                button: { text: 'Gunakan Logo' },
                multiple: false
            });
            frame.on('select', () => {
                const attachment = frame.state().get('selection').first().toJSON();
                this.custom_logo = attachment.id;
                this.custom_logo_url = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            });
            frame.open();
        },
        selectBgImage() {
            const frame = wp.media({
                title: 'Pilih Background Web',
                button: { text: 'Gunakan Gambar' },
                multiple: false
            });
            frame.on('select', () => {
                const attachment = frame.state().get('selection').first().toJSON();
                this.body_bg_image = attachment.id;
                this.body_bg_image_url = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            });
            frame.open();
        },
        selectSliderImage(index) {
            const frame = wp.media({
                title: 'Pilih Gambar Slider',
                button: { text: 'Gunakan Gambar' },
                multiple: false
            });
            frame.on('select', () => {
                const attachment = frame.state().get('selection').first().toJSON();
                this.sliders[index].imgslider = attachment.url;
                this.sliders[index].imgurl = attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            });
            frame.open();
        }
    }" class="wp-store-mt-4">

        <!-- <div class="wp-store-mb-6">
            <h4 class="wp-store-subtitle-small">Warna Utama</h4>
            <div class="wp-store-mt-2">
                <label class="wp-store-label">Primary Color</label>
                <input name="theme_primary" type="color" class="wp-store-input" value="<?php echo esc_attr($theme_primary); ?>" style="height: 40px; padding: 2px;">
                <p class="wp-store-helper">Warna utama untuk tema (tombol, link, dll).</p>
            </div>
        </div> -->

        <div class="wp-store-mb-6">
            <h4 class="wp-store-subtitle-small">Logo Web</h4>
            <div class="wp-store-flex wp-store-items-center wp-store-mt-2">
                <div class="wp-store-mr-4" style="width: 100px; height: 100px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; background: #f9f9f9; margin-right: 15px;">
                    <template x-if="custom_logo_url">
                        <img :src="custom_logo_url" style="max-width: 100%; max-height: 100%;">
                    </template>
                    <template x-if="!custom_logo_url">
                        <span class="dashicons dashicons-format-image" style="font-size: 40px; width: 40px; height: 40px; color: #ccc;"></span>
                    </template>
                </div>
                <div>
                    <input type="hidden" name="custom_logo" :value="custom_logo">
                    <button type="button" class="wp-store-btn wp-store-btn-secondary wp-store-btn-sm" @click="selectLogo()">Pilih Logo</button>
                    <button type="button" class="wp-store-btn wp-store-btn-danger wp-store-btn-sm" @click="custom_logo=''; custom_logo_url=''" x-show="custom_logo">Hapus</button>
                </div>
            </div>
        </div>

        <div class="wp-store-box-gray wp-store-mt-4">
            <h4 class="wp-store-subtitle-small">Background Website</h4>
            <div class="wp-store-grid-2 wp-store-mt-2">
                <div>
                    <label class="wp-store-label">Background Color</label>
                    <input name="body_bg_color" type="color" class="wp-store-input" value="<?php echo esc_attr($body_bg_color); ?>" style="height: 40px; padding: 2px;">
                </div>
                <div>
                    <label class="wp-store-label">Background Image</label>
                    <div class="wp-store-flex wp-store-items-center">
                        <div class="wp-store-mr-2" style="width: 50px; height: 50px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; background: #fff; margin-right: 10px;">
                            <template x-if="body_bg_image_url">
                                <img :src="body_bg_image_url" style="max-width: 100%; max-height: 100%;">
                            </template>
                            <template x-if="!body_bg_image_url">
                                <span class="dashicons dashicons-format-image" style="color: #ccc;"></span>
                            </template>
                        </div>
                        <input type="hidden" name="body_bg_image" :value="body_bg_image">
                        <button type="button" class="wp-store-btn wp-store-btn-secondary wp-store-btn-sm" @click="selectBgImage()">Pilih Gambar</button>
                        <button type="button" class="wp-store-btn wp-store-btn-danger wp-store-btn-sm" @click="body_bg_image=''; body_bg_image_url=''" x-show="body_bg_image">Hapus</button>
                    </div>
                </div>
            </div>
            <div class="wp-store-grid-4 wp-store-mt-4">
                <div>
                    <label class="wp-store-label">Background Repeat</label>
                    <select name="body_bg_repeat" class="wp-store-input">
                        <option value="no-repeat" <?php selected($body_bg_repeat, 'no-repeat'); ?>>No Repeat</option>
                        <option value="repeat" <?php selected($body_bg_repeat, 'repeat'); ?>>Repeat All</option>
                        <option value="repeat-x" <?php selected($body_bg_repeat, 'repeat-x'); ?>>Repeat Horizontal</option>
                        <option value="repeat-y" <?php selected($body_bg_repeat, 'repeat-y'); ?>>Repeat Vertical</option>
                    </select>
                </div>
                <div>
                    <label class="wp-store-label">Background Position</label>
                    <select name="body_bg_position" class="wp-store-input">
                        <option value="left top" <?php selected($body_bg_position, 'left top'); ?>>Left Top</option>
                        <option value="center top" <?php selected($body_bg_position, 'center top'); ?>>Center Top</option>
                        <option value="right top" <?php selected($body_bg_position, 'right top'); ?>>Right Top</option>
                        <option value="left center" <?php selected($body_bg_position, 'left center'); ?>>Left Center</option>
                        <option value="center center" <?php selected($body_bg_position, 'center center'); ?>>Center Center</option>
                        <option value="right center" <?php selected($body_bg_position, 'right center'); ?>>Right Center</option>
                        <option value="left bottom" <?php selected($body_bg_position, 'left bottom'); ?>>Left Bottom</option>
                        <option value="center bottom" <?php selected($body_bg_position, 'center bottom'); ?>>Center Bottom</option>
                        <option value="right bottom" <?php selected($body_bg_position, 'right bottom'); ?>>Right Bottom</option>
                    </select>
                </div>
                <div>
                    <label class="wp-store-label">Background Size</label>
                    <select name="body_bg_size" class="wp-store-input">
                        <option value="auto" <?php selected($body_bg_size, 'auto'); ?>>Auto</option>
                        <option value="cover" <?php selected($body_bg_size, 'cover'); ?>>Cover</option>
                        <option value="contain" <?php selected($body_bg_size, 'contain'); ?>>Contain</option>
                    </select>
                </div>
                <div>
                    <label class="wp-store-label">Background Attachment</label>
                    <select name="body_bg_attachment" class="wp-store-input">
                        <option value="scroll" <?php selected($body_bg_attachment, 'scroll'); ?>>Scroll</option>
                        <option value="fixed" <?php selected($body_bg_attachment, 'fixed'); ?>>Fixed</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="wp-store-mb-6">
            <h4 class="wp-store-subtitle-small">Slider Toko</h4>
            <p class="wp-store-helper wp-store-mb-4">Tambahkan gambar slider untuk halaman utama.</p>
            <div class="wp-store-mt-2">
                <template x-for="(slider, index) in sliders" :key="index">
                    <div class="wp-store-flex wp-store-items-center wp-store-mb-4 p-3 border rounded" style="background: #fdfdfd; border: 1px solid #eee; margin-bottom: 10px; display: flex; align-items: center; gap: 15px;">
                        <div style="width: 80px; height: 60px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; background: #fff;">
                            <template x-if="slider.imgslider">
                                <img :src="slider.imgslider" style="max-width: 100%; max-height: 100%;">
                            </template>
                            <template x-if="!slider.imgslider">
                                <span class="dashicons dashicons-format-image" style="color: #ccc;"></span>
                            </template>
                        </div>
                        <div style="flex-grow: 1;">
                            <input type="hidden" name="slider_repeat_img[]" :value="slider.imgslider">
                            <button type="button" class="wp-store-btn wp-store-btn-secondary wp-store-btn-sm" @click="selectSliderImage(index)">Pilih Gambar</button>
                            <button type="button" class="wp-store-btn wp-store-btn-danger wp-store-btn-sm" @click="removeSlider(index)">Hapus</button>
                        </div>
                    </div>
                </template>
                <button type="button" class="wp-store-btn wp-store-btn-secondary wp-store-btn-sm" @click="addSlider()">+ Tambah Slider</button>
            </div>
        </div>

        <div class="wp-store-grid-2 wp-store-mt-4">
            <div>
                <label class="wp-store-label">Judul Artikel Utama</label>
                <input name="velocity_judul_news" type="text" class="wp-store-input" value="<?php echo esc_attr($velocity_judul_news); ?>" placeholder="Contoh: Artikel Terbaru">
            </div>
            <div>
                <label class="wp-store-label">Kategori Artikel Utama (ID)</label>
                <input name="velocity_news" type="text" class="wp-store-input" value="<?php echo esc_attr($velocity_news); ?>" placeholder="Contoh: 1,2,3">
                <p class="wp-store-helper">Masukkan ID kategori yang ingin ditampilkan di home.</p>
            </div>
        </div>

    </div>
    <?php
}

add_filter('wp_store_save_settings', 'vtoko30_save_custom_settings', 10, 2);
function vtoko30_save_custom_settings($settings, $params) {
    if (isset($params['slider_repeat_img']) && is_array($params['slider_repeat_img'])) {
        $sliders = [];
        foreach ($params['slider_repeat_img'] as $img) {
            if (!empty($img)) {
                $sliders[] = ['imgslider' => sanitize_text_field($img)];
            }
        }
        $settings['slider_repeat'] = $sliders;
    }
    if (isset($params['custom_logo'])) {
        $settings['custom_logo'] = sanitize_text_field($params['custom_logo']);
    }
    if (isset($params['velocity_judul_news'])) {
        $settings['velocity_judul_news'] = sanitize_text_field($params['velocity_judul_news']);
    }
    if (isset($params['velocity_news'])) {
        $settings['velocity_news'] = sanitize_text_field($params['velocity_news']);
    }
    if (isset($params['body_bg_color'])) {
        $settings['body_bg_color'] = sanitize_hex_color($params['body_bg_color']);
    }
    if (isset($params['body_bg_image'])) {
        $settings['body_bg_image'] = sanitize_text_field($params['body_bg_image']);
    }
    if (isset($params['body_bg_repeat'])) {
        $settings['body_bg_repeat'] = sanitize_text_field($params['body_bg_repeat']);
    }
    if (isset($params['body_bg_position'])) {
        $settings['body_bg_position'] = sanitize_text_field($params['body_bg_position']);
    }
    if (isset($params['body_bg_size'])) {
        $settings['body_bg_size'] = sanitize_text_field($params['body_bg_size']);
    }
    if (isset($params['body_bg_attachment'])) {
        $settings['body_bg_attachment'] = sanitize_text_field($params['body_bg_attachment']);
    }
    if (isset($params['theme_primary'])) {
        $settings['theme_primary'] = sanitize_hex_color($params['theme_primary']);
    }
    return $settings;
}

add_action('wp_head', 'vtoko30_output_custom_css', 100);
function vtoko30_output_custom_css() {
    $primary_color = vtoko30theme_option('theme_primary');
    if ($primary_color) {
        echo '<style id="vtoko30-custom-colors">
            :root {
                --velocitytoko-color-main: ' . $primary_color . ';
            }
        </style>';
    }

    $bg_color = vtoko30theme_option('body_bg_color');
    $bg_image_id = vtoko30theme_option('body_bg_image');
    $bg_repeat = vtoko30theme_option('body_bg_repeat');
    $bg_position = vtoko30theme_option('body_bg_position');
    $bg_size = vtoko30theme_option('body_bg_size');
    $bg_attachment = vtoko30theme_option('body_bg_attachment');

    $css = '';
    if ($bg_color) {
        $css .= 'background-color: ' . $bg_color . ' !important;';
    }
    if ($bg_image_id) {
        $bg_image_url = wp_get_attachment_image_url($bg_image_id, 'full');
        if ($bg_image_url) {
            $css .= 'background-image: url(' . esc_url($bg_image_url) . ') !important;';
            $css .= 'background-repeat: ' . $bg_repeat . ' !important;';
            $css .= 'background-position: ' . $bg_position . ' !important;';
            $css .= 'background-size: ' . $bg_size . ' !important;';
            $css .= 'background-attachment: ' . $bg_attachment . ' !important;';
        }
    }

    if ($css) {
        echo '<style id="vtoko30-custom-background">
            body, [data-bs-theme=light] body { ' . $css . ' }
        </style>';
    }
}