<?php
/*
Template Name: About Us Page
*/

get_header();

$banner       = get_field('banner') ?: [];
$who_we_are   = get_field('who_we_are') ?: [];
$team         = get_field('team') ?: [];
$quote_band   = get_field('quote_band') ?: [];
$priority     = get_field('priority') ?: [];
$why_choose   = get_field('why_choose') ?: [];
$clients      = get_field('clients') ?: [];
$cta          = get_field('cta') ?: [];
?>

<main class="about-page">
    <?php if (!empty($banner)) : ?>
    <section class="bs-banner">
        <div class="container">
            <?php if (!empty($banner['kicker'])): ?><p class="kicker"><?php echo esc_html($banner['kicker']); ?></p><?php endif; ?>
            <?php if (!empty($banner['title'])): ?><h1 class="title"><?php echo wp_kses_post($banner['title']); ?></h1><?php endif; ?>
            <?php if (!empty($banner['description'])): ?><p class="desc"><?php echo wp_kses_post($banner['description']); ?></p><?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($who_we_are)) : ?>
    <section class="bs-section who-we-are">
        <div class="container grid">
            <div class="col img">
                <?php if (!empty($who_we_are['left_image']['url'])): ?>
                    <img src="<?php echo esc_url($who_we_are['left_image']['url']); ?>" alt="<?php echo esc_attr($who_we_are['left_image']['alt']); ?>"/>
                <?php endif; ?>
            </div>
            <div class="col content">
                <?php if (!empty($who_we_are['kicker'])): ?><p class="kicker"><?php echo esc_html($who_we_are['kicker']); ?></p><?php endif; ?>
                <?php if (!empty($who_we_are['title'])): ?><h2 class="title"><?php echo wp_kses_post($who_we_are['title']); ?></h2><?php endif; ?>
                <?php if (!empty($who_we_are['description'])): ?><div class="desc"><?php echo wp_kses_post($who_we_are['description']); ?></div><?php endif; ?>

                <?php if (!empty($who_we_are['data_card'])): ?>
                <ul class="features">
                    <?php foreach($who_we_are['data_card'] as $feature): ?>
                        <li class="features-items">
                            <span class="counter-wrap"><span class="count-up" data-count="<?php echo esc_attr($feature['number']); ?>">0</span></span>
                            <span><?php echo esc_html($feature['data_item']); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($team['members'])) : ?>
    <section class="bs-section typ-team">
        <div class="container">
            <?php if (!empty($team['kicker'])): ?><p class="kicker"><?php echo esc_html($team['kicker']); ?></p><?php endif; ?>
            <?php if (!empty($team['title'])): ?><h2 class="title"><?php echo esc_html($team['title']); ?></h2><?php endif; ?>

            <div class="team-grid">
                <?php foreach($team['members'] as $member): ?>
                <article class="member">
                    <?php if (!empty($member['photo']['url'])): ?>
                        <img class="photo" src="<?php echo esc_url($member['photo']['url']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                    <?php endif; ?>
                    <div class="meta">
                        <h3 class="name"><?php echo esc_html($member['name']); ?></h3>
                        <?php if (!empty($member['role'])): ?><p class="role"><?php echo esc_html($member['role']); ?></p><?php endif; ?>
                        <?php $social = $member['social'] ?? []; ?>
                        <?php if (!empty($social)) : ?>
                        <div class="social">
                            <?php if (!empty($social['facebook'])): ?><a href="<?php echo esc_url($social['facebook']); ?>" aria-label="Facebook">f</a><?php endif; ?>
                            <?php if (!empty($social['twitter'])): ?><a href="<?php echo esc_url($social['twitter']); ?>" aria-label="Twitter">x</a><?php endif; ?>
                            <?php if (!empty($social['linkedin'])): ?><a href="<?php echo esc_url($social['linkedin']); ?>" aria-label="LinkedIn">in</a><?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($quote_band)) : ?>
    <section class="bs-section typ-quote-band">
        <div class="container">
            <div class="band">
                <div class="call-box">
                    <?php if (!empty($quote_band['call_box']['label'])): ?><span class="label"><?php echo esc_html($quote_band['call_box']['label']); ?></span><?php endif; ?>
                    <?php if (!empty($quote_band['call_box']['phone'])): ?><a class="phone" href="tel:<?php echo preg_replace('/[^0-9\+]/','', $quote_band['call_box']['phone']); ?>"><?php echo esc_html($quote_band['call_box']['phone']); ?></a><?php endif; ?>
                </div>
                <?php if (!empty($quote_band['quote'])): ?><blockquote class="quote">“<?php echo esc_html($quote_band['quote']); ?>”</blockquote><?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($priority)) : ?>
    <section class="bs-section typ-priority">
        <div class="container grid">
            <div class="col content">
                <?php if (!empty($priority['kicker'])): ?><p class="kicker"><?php echo esc_html($priority['kicker']); ?></p><?php endif; ?>
                <?php if (!empty($priority['title'])): ?><h2 class="title"><?php echo wp_kses_post($priority['title']); ?></h2><?php endif; ?>
                <?php if (!empty($priority['description'])): ?><div class="desc"><?php echo wp_kses_post($priority['description']); ?></div><?php endif; ?>
                <?php if (!empty($priority['button'])): ?><a class="btn" href="<?php echo esc_url($priority['button']['url']); ?>" target="<?php echo esc_attr($priority['button']['target'] ?: '_self'); ?>"><?php echo esc_html($priority['button']['title']); ?></a><?php endif; ?>
            </div>
            <div class="col images">
                <?php foreach(['image_1','image_2','image_3'] as $imgKey): if (!empty($priority[$imgKey]['url'])): ?>
                    <img src="<?php echo esc_url($priority[$imgKey]['url']); ?>" alt="<?php echo esc_attr($priority[$imgKey]['alt']); ?>"/>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($why_choose)) : ?>
    <section class="bs-section typ-why">
        <div class="container grid">
            <div class="col video">
                <?php if (!empty($why_choose['video_poster']['url'])): ?>
                    <a class="video-link" href="<?php echo esc_url($why_choose['video_url']); ?>">
                        <img src="<?php echo esc_url($why_choose['video_poster']['url']); ?>" alt="<?php echo esc_attr($why_choose['video_poster']['alt']); ?>"/>
                    </a>
                <?php endif; ?>
            </div>
            <div class="col content">
                <?php if (!empty($why_choose['kicker'])): ?><p class="kicker"><?php echo esc_html($why_choose['kicker']); ?></p><?php endif; ?>
                <?php if (!empty($why_choose['title'])): ?><h2 class="title"><?php echo wp_kses_post($why_choose['title']); ?></h2><?php endif; ?>
                <?php if (!empty($why_choose['description'])): ?><div class="desc"><?php echo wp_kses_post($why_choose['description']); ?></div><?php endif; ?>
                <?php if (!empty($why_choose['bullets'])): ?>
                    <ul class="bullets">
                        <?php foreach($why_choose['bullets'] as $b): ?><li><?php echo esc_html($b['text']); ?></li><?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($clients)) : ?>
    <section class="bs-section typ-clients">
        <div class="container logos">
            <?php foreach($clients as $client): if (!empty($client['logo']['url'])): ?>
                <img src="<?php echo esc_url($client['logo']['url']); ?>" alt="<?php echo esc_attr($client['logo']['alt']); ?>"/>
            <?php endif; endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($cta)) : ?>
    <section class="hp-cta">
        <div class="container">
            <?php if (!empty($cta['title'])): ?><h2 class="title"><?php echo wp_kses_post($cta['title']); ?></h2><?php endif; ?>
            <?php if (!empty($cta['button'])): ?><a class="btn" href="<?php echo esc_url($cta['button']['url']); ?>" target="<?php echo esc_attr($cta['button']['target'] ?: '_self'); ?>"><?php echo esc_html($cta['button']['title']); ?></a><?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php get_footer(); ?>


