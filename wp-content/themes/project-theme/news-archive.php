<?php
/**
 * Template Name: News Archive
 * Description: News & Media archive page with highlighted news, grid, and global contact section.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) exit;

get_header();

class News_Archive
{
    private $highlighted_ids = [];
    private $paged;
    private $per_page = 9;

    public function render()
    {
        $acf = [
            'highlighted_news' => get_field('highlighted_news'),
            'section_title'    => get_field('section_title'),
            'section_subtitle' => get_field('section_subtitle'),
        ];
        $this->paged = max(1, get_query_var('paged') ?: get_query_var('page') ?: 1);
        $this->highlighted_ids = $acf['highlighted_news'] ? (array)$acf['highlighted_news'] : [];

        echo '<main>';
        $this->render_section_head($acf);
        $this->render_contact_section();
        echo '</main>';
    }

    private function render_section_head($acf)
    {
        ?>
        <section>
            <div class="cm-container">
                <div class="bs-section typ-blogs-news">
                    <div class="sec-head">
                        <div>
                            <h1 class="title" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100"><?php echo esc_html($acf['section_title'] ?: 'News & Media'); ?></h1>
                            <p class="sub-title" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200"><?php echo esc_html($acf['section_subtitle'] ?: 'See how we’re shaping the trading landscape.'); ?></p>
                        </div>
                        <?php $this->render_highlighted_news(); ?>
                    </div>
                    <?php $this->render_news_grid(); ?>
                </div>
            </div>
        </section>
        <?php
    }

    private function render_highlighted_news()
{
    if (empty($this->highlighted_ids)) return;
    echo '<div class="blogs-ban">';
    foreach ($this->highlighted_ids as $news_id) {
        $post = get_post($news_id);
        if (!$post) continue;
        $image_url = get_the_post_thumbnail_url($news_id, 'full');
        $title = get_the_title($news_id);
        $link = get_field('news_link', $news_id);
        $news_link = (!empty($link['url'])) ? $link['url'] : '';
        $link_target = (!empty($news_link)) ? ' target="_blank" rel="noopener"' : '';
        echo '<div class="news-blog1">';
        if ($image_url) {
            echo '<img class="featured-img-abs" src="' . esc_url($image_url) . '" alt="' . esc_attr($title) . '">';
        }
        echo '<div class="tags-wrap">';
        echo '<div class="tags">News</div>';
        echo '</div>';
        echo '<div class="card-cont">';
        echo '<h3 class="main-title"><a href="' . esc_url($news_link) . '" target="_blank" rel="noopener">' . esc_html($title) . '</a></h3>';
        echo '<a class="btn" href="' . esc_url($news_link) . '" target="_blank" rel="noopener">READ</a>';
        echo '</div>';
        echo '<a class="card-link" href="' . esc_url($news_link ?: 'javascript:void(0)') . '"' . $link_target . '></a>';
        echo '</div>';
    }
    echo '</div>';
}


    private function render_news_grid()
    {
        $args = [
            'post_type'      => 'news',
            'posts_per_page' => $this->per_page,
            'paged'          => $this->paged,
            'post__not_in'   => $this->highlighted_ids,
        ];
        $query = new WP_Query($args);
        $count_query = new WP_Query([
            'post_type'      => 'news',
            'posts_per_page' => -1,
            'post__not_in'   => $this->highlighted_ids,
            'post_status'    => 'publish'
        ]);
        $total_count = $count_query->post_count;
        $total_pages = ceil($total_count / $this->per_page);
        if ($query->have_posts()) {
            echo '<div class="swiper1"><div class="swiper-wrapper1">';
            $ids_on_page = [];
            $index = 1;
            while ($query->have_posts()) {
                $query->the_post();
                $ids_on_page[] = get_the_ID();
                $this->render_news_card(get_the_ID(), $index);
                $index++;
            }
            echo '</div>';
            $total_pages = $query->max_num_pages;
            if ($total_pages > 1) {
                echo '<div class="btn-wrap">';
                echo '<a href="" class="btn-solid view-more-news" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">';
                echo 'View More';
                echo '<span class="arrow-wrap">';
                echo '<i class="icon arrow arrow1"></i>';
                echo '<i class="icon arrow arrow2"></i>';
                echo '</span>';
                echo '</a>';
                echo '<div class="loader" style="display: none;"></div>';
                echo '</div>';
            }
            echo '<script>
             window.newsExclude = ' . json_encode(array_merge($this->highlighted_ids, $ids_on_page)) . ';
             window.highlightedIds = ' . json_encode($this->highlighted_ids) . ';
            window.newsTotalPages = ' . intval($total_pages) . ';
            </script>';
            echo '</div>';
            wp_reset_postdata();
        }
    }



    private function render_news_card($news_id, $index = 0)
    {
        $link      = get_field('news_link', $news_id);
        $news_link = (!empty($link['url'])) ? $link['url'] : '';
        $image_url = get_the_post_thumbnail_url($news_id, 'large');
        $title      = get_the_title($news_id);
        $tags       = get_the_tags($news_id);
        $delay = ($index % 3) * 100;
        $link_target = (!empty($news_link)) ? ' target="_blank" rel="noopener"' : '';
        echo '<div class="swiper-slide1" data-id="' . esc_attr($news_id) . '" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="' . esc_attr($delay) . '">';
        echo '<a class="card-link" href="' . esc_url($news_link ?: 'javascript:void(0)') . '"' . $link_target . '></a>';
        if ($image_url) {
            echo '<img class="featured-img-abs" src="' . esc_url($image_url) . '" alt="' . esc_attr($title) . '">';
        }
        if ($tags) {
            echo '<ul class="tags-wrap">';
            foreach ($tags as $tag) {
                echo '<li class="tags"><a href="' . get_tag_link($tag->term_id) . '">' . esc_html($tag->name) . '</a></li>';
            }
            echo '</ul>';
        }
        echo '<div class="card-cont">';
        echo '<h3 class="card-title">' . esc_html($title) . '</h3>';
        echo '<a href="' . esc_url($news_link) . '" class="btn" target="_blank" rel="noopener">READ</a>';
        echo '</div>';
        echo '</div>';
    }

    private function render_contact_section()
    {
        $contact = get_field('contact', 'Options');
        if (!$contact) return;
        ?>
        <section>
            <div class="bs-section typ-contact">
                <div class="cm-container">
                    <div class="sec-cont">
                        <div class="heading">
                            <h2 class="title" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100"><?php echo esc_html($contact['title']); ?></h2>
                            <p class="sub-title" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200"><?php echo esc_html($contact['subtitle']); ?></p>
                        </div>
                        <div class="data-wrap">
                            <div class="address-wrap">
                                <div class="card" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
                                    <h3 class="title">Address</h3>
                                    <address class="desc"><?php echo esc_html($contact['address']); ?></address>
                                </div>
                                <div class="card" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="400">
                                    <h3 class="title">Contact</h3>
                                    <a href="mailto:<?php echo esc_attr($contact['email']); ?>" class="mail"><?php echo esc_html($contact['email']); ?></a>
                                </div>
                            </div>
                            <?php if (!empty($contact['social_links'])): ?>
                            <ul class="social-media">
                                <?php if ($contact['social_links']['instagram']) : ?>
                                <li class="media-icon instagram" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="500">
                                    <a href="<?php if($contact['social_links']['instagram']) :?><?php echo esc_url($contact['social_links']['instagram']['url']); ?><?php else :?>javascript:void(0)<?php endif;?>" target="_blank">
                                    </a>
                                </li>
                                <?php endif ?>
                                <?php if ($contact['social_links']['facebook']) : ?>
                                    <li class="media-icon facebook" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="600">
                                        <a href="<?php if($contact['social_links']['facebook']) :?><?php echo esc_url($contact['social_links']['facebook']['url']); ?><?php else :?>javascript:void(0)<?php endif;?>" target="_blank">
                                        </a>
                                    </li>
                                <?php endif ?>
                                <?php if ($contact['social_links']['linkedin']) : ?>
                                <li class="media-icon linkedin" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="650">
                                    <a href="<?php if($contact['social_links']['linkedin']) :?><?php echo esc_url($contact['social_links']['linkedin']['url']); ?><?php else :?>javascript:void(0)<?php endif;?>" target="_blank">
                                    </a>
                                </li>
                                <?php endif ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="sec-get-data" data-aos-offset="100" data-aos="fade-up" data-aos-duration="600" data-aos-delay="250">
                        <h3 class="title">Subscribe to newsletter</h3>
                        <?php if (!empty($contact['newsletter_form_shortcode'])): ?>
                            <?php echo do_shortcode($contact['newsletter_form_shortcode']); ?>
                        <?php endif; ?>
                    </div>
                    <span class="absolute-image fade-up" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="350"></span>
                </div>
            </div>
        </section>
        <?php
    }
}

// Render the news archive page
$news = new News_Archive();
$news->render();

get_footer();