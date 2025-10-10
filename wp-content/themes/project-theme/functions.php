<?php
function vendor_styles()
{
    wp_enqueue_style('vendor-styles', get_stylesheet_directory_uri() . '/styles/vendor.css', false);
}
add_action('wp_enqueue_scripts', 'vendor_styles');

/// check for webp support

// function webp_upload_mimes( $existing_mimes ) {
//     $existing_mimes['webp'] = 'image/webp';
//     return $existing_mimes;
// }
// add_filter( 'mime_types', 'webp_upload_mimes' );

//remove default emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

function custom_google_fonts_preconnect() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action('wp_head', 'custom_google_fonts_preconnect', 5);

function custom_add_google_fonts() {
    wp_enqueue_style(
        'custom-google-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'custom_add_google_fonts');

function starter_scripts() {
    wp_deregister_script( 'jquery' );
    wp_register_script( 'jquery', includes_url( '/js/jquery/jquery.min.js' ), false, NULL, true );
    wp_enqueue_script( 'jquery' );

    // wp_enqueue_style( 'starter-style', get_stylesheet_uri() );
    // wp_enqueue_script( 'includes', get_template_directory_uri() . '/js/min/includes.min.js', '', '', true );
}
add_action( 'wp_enqueue_scripts', 'starter_scripts' );

function custom_scripts()
{
    wp_enqueue_script('vendor_javascript', get_stylesheet_directory_uri() . '/js/vendor.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/vendor.js'), true);
    wp_script_add_data('vendor_javascript', 'async', true);
    wp_enqueue_script('custom_javascript', get_stylesheet_directory_uri() . '/js/custom.js', array('jquery'), filemtime(get_stylesheet_directory() . '/js/custom.js'), true);
    wp_script_add_data('custom_javascript', 'async', true);
}
add_action('wp_enqueue_scripts', 'custom_scripts');

// ENQUEUE SCRIPTS
add_action('wp_enqueue_scripts', function () {
    // News Archive Script
    if (is_page_template('news-archive.php')) {
        wp_enqueue_script('news-ajax', get_stylesheet_directory_uri() . '/js/news_ajax.js', ['jquery'], null, true);
        wp_localize_script('news-ajax', 'newsAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('news_nonce'),
            // 'exclude' => [],
            // 'total'   => 1,
        ]);
    }

    // Blogs Archive Script
    if (is_page_template('blogs-archive.php')) {
        wp_enqueue_script('blogs-ajax', get_stylesheet_directory_uri() . '/js/blogs_ajax.js', ['jquery'], null, true);
        wp_localize_script('blogs-ajax', 'blogsAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('blogs_nonce'),
            // 'exclude' => [],
            // 'total'   => 1,
        ]);
    }
    if (is_page_template('event-archive.php')) {
        wp_enqueue_script('event-ajax', get_stylesheet_directory_uri() . '/js/event_ajax.js', ['jquery'], null, true);
        wp_localize_script('event-ajax', 'eventAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('event_nonce'),
            // 'exclude' => [],
            // 'total'   => 1,
        ]);
    }
});

// AJAX HANDLER: Load More Blogs
add_action('wp_ajax_load_more_blogs', 'load_more_blogs');
add_action('wp_ajax_nopriv_load_more_blogs', 'load_more_blogs');

function load_more_blogs() {
    check_ajax_referer('blogs_nonce', '_ajax_nonce');

    $paged = max(1, intval($_POST['paged']));
    $per_page = max(1, intval($_POST['per_page']));

    $args = [
        'post_type' => 'post',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'post_status' => 'publish',
      ];

    $query = new WP_Query($args);
    ob_start();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $permalink = get_permalink();
            $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $title = get_the_title();
            ?>
            <div class="blog-card" data-id="<?php the_ID(); ?>" data-aos-offset="100" data-aos="fade-in" data-aos-duration="800" data-aos-delay="200">
                <a href="<?php the_permalink(); ?>" class="card-link"></a>
                <div class="image-wrap">
                    <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large'); ?>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <h3 class="card-title"><?php the_title(); ?></h3>
                    <p class="desc"><?php echo esc_html(get_the_excerpt()); ?></p>
                    <a href="<?php the_permalink(); ?>" class="btn">Read More</a>
                </div>
            </div>
            <?php
        }
        wp_reset_postdata();
    }
    wp_send_json_success(['html' => ob_get_clean(),'total_pages' => $query->max_num_pages,]);
}

// AJAX HANDLER: Load More News
add_action('wp_ajax_load_more_news', 'load_more_news');
add_action('wp_ajax_nopriv_load_more_news', 'load_more_news');

function load_more_news()
{
    check_ajax_referer('news_nonce', '_ajax_nonce');

    $paged = max(1, intval($_POST['paged']));
    $per_page = max(1, intval($_POST['per_page']));
    $highlighted = array_map('intval', (array)$_POST['highlighted']);

    $args = [
        'post_type' => 'news',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'post__not_in'   => $highlighted,
        'post_status' => 'publish',
      ];

    $query = new WP_Query($args);
    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $image_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $title    = get_the_title();
            $link = get_field('news_link', $news_id);

            $news_link = (!empty($link['url'])) ? $link['url'] : 'javascript:void(0)';
            $tags = get_the_tags();
            ?>
            <div class="swiper-slide1" data-id="<?php echo esc_attr(get_the_ID()); ?>" data-aos-offset="100" data-aos="fade-in" data-aos-duration="800" data-aos-delay="200">
                <a href="<?php echo esc_url($news_link); ?>" class="card-link" target="_blank" rel="noopener"></a>
                <?php if ($image_url): ?>
                    <img class="featured-img-abs" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                <?php endif; ?>
                <?php if ($tags): ?>
                    <ul class="tags-wrap">
                        <?php foreach ($tags as $tag): ?>
                            <li class="tags"><a href="<?php echo get_tag_link($tag->term_id); ?>"><?php echo esc_html($tag->name); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <div class="card-cont">
                    <h3 class="card-title"><?php echo esc_html($title); ?></h3>
                    <a href="<?php echo esc_url($news_link); ?>" class="btn" target="_blank" rel="noopener">READ</a>
                </div>
            </div>
            <?php
        }
        wp_reset_postdata();
    }
    wp_send_json_success(['html' => ob_get_clean()]);
}
