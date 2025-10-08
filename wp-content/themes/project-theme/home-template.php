<?php
/*
Template Name: Home Page
*/

get_header();

$banner     = get_field('banner') ?: [];
$who_we_are = get_field('who_we_are') ?: [];
$how_we_work = get_field('how_we_work') ?: [];
$priority   = get_field('priority') ?: [];
$why_choose = get_field('why_choose') ?: [];
$testimonials = get_field('testimonials') ?: [];
$clients    = get_field('clients') ?: [];
$cta        = get_field('cta') ?: [];
?>

<main class="home-page">
    <?php if (!empty($banner)) : ?>
    <section class="bs-banner">
        <div class="container">
            <?php if (!empty($banner['kicker'])): ?><p class="kicker"><?php echo esc_html($banner['kicker']); ?></p><?php endif; ?>
            <?php if (!empty($banner['title'])): ?><h1 class="title"><?php echo wp_kses_post($banner['title']); ?></h1><?php endif; ?>
            <?php if (!empty($banner['description'])): ?><p class="desc"><?php echo wp_kses_post($banner['description']); ?></p><?php endif; ?>
            <?php if (!empty($banner['button'])): ?>
                <a class="btn" href="<?php echo esc_url($banner['button']['url']); ?>" target="<?php echo esc_attr($banner['button']['target'] ?: '_self'); ?>"><?php echo esc_html($banner['button']['title']); ?></a>
            <?php endif; ?>
        </div>
        <?php if (!empty($banner['shape_image']['url'])): ?>
            <div class="shape"><img src="<?php echo esc_url($banner['shape_image']['url']); ?>" alt="<?php echo esc_attr($banner['shape_image']['alt']); ?>"/></div>
        <?php endif; ?>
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

        <?php if (!empty($who_we_are['service_cards'])): ?>
        <div class="container cards">
            <?php foreach($who_we_are['service_cards'] as $card): ?>
                <article class="service-card">
                    <?php if (!empty($card['icon']['url'])): ?><img class="icon" src="<?php echo esc_url($card['icon']['url']); ?>" alt="<?php echo esc_attr($card['icon']['alt']); ?>"><?php endif; ?>
                    <h3><?php echo esc_html($card['title']); ?></h3>
                    <p><?php echo esc_html($card['description']); ?></p>
                    <?php if (!empty($card['link']['url'])): ?><a class="arrow" href="<?php echo esc_url($card['link']['url']); ?>" target="<?php echo esc_attr($card['link']['target'] ?: '_self'); ?>"><?php echo esc_html($card['link']['title'] ?: 'Learn more'); ?></a><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if (!empty($how_we_work)) : ?>
    <section class="bs-section typ-how-we-work">
        <div class="container">
            <?php if (!empty($how_we_work['kicker'])): ?><p class="kicker"><?php echo esc_html($how_we_work['kicker']); ?></p><?php endif; ?>
            <?php if (!empty($how_we_work['title'])): ?><h2 class="title"><?php echo esc_html($how_we_work['title']); ?></h2><?php endif; ?>
            <?php if (!empty($how_we_work['steps'])): ?>
                <div class="steps">
                    <?php foreach($how_we_work['steps'] as $step): ?>
                        <div class="step">
                            <?php if (!empty($step['icon']['url'])): ?><img class="icon" src="<?php echo esc_url($step['icon']['url']); ?>" alt="<?php echo esc_attr($step['icon']['alt']); ?>"><?php endif; ?>
                            <h3><?php echo esc_html($step['title']); ?></h3>
                            <p><?php echo esc_html($step['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php $marque = $how_we_work['marque'] ?? [];
        if (!empty($marque)) : ?>
        <section>
            <div class="bs-marquee">
                <div class="sec-head typ-center">
                    <?php if (!empty($marque['title'])): ?>
                    <h3 class="sec-title"><span class="cm-line-break"><?php echo esc_html($marque['title']); ?></span></h3>
                    <?php endif; ?>
                </div>
                <div class="sec-cont">
                    <div class="marquee-swiper">
                        <div class="marquee-content">
                            <?php if (!empty($marque['marquee_list'])): foreach($marque['marquee_list'] as $marque_image): if ($marque_image): ?>
                                <div class="img-wrap"><img src="<?php echo esc_url($marque_image['image']['url']); ?>" alt="<?php echo esc_attr($marque_image['image']['alt']); ?>"></div>
                            <?php endif; endforeach; endif; ?>
                        </div>
                        <div class="marquee-content" aria-hidden="true">
                            <?php if (!empty($marque['marquee_list'])): foreach($marque['marquee_list'] as $marque_image): if ($marque_image): ?>
                                <div class="img-wrap"><img src="<?php echo esc_url($marque_image['image']['url']); ?>" alt="<?php echo esc_attr($marque_image['image']['alt']); ?>"></div>
                            <?php endif; endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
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

    <?php if (!empty($testimonials)) : ?>
    <section class="bs-section typ-testimonials">
        <div class="container grid">
            <div class="col intro">
                <?php if (!empty($testimonials['kicker'])): ?><p class="kicker"><?php echo esc_html($testimonials['kicker']); ?></p><?php endif; ?>
                <?php if (!empty($testimonials['title'])): ?><h2 class="title"><?php echo esc_html($testimonials['title']); ?></h2><?php endif; ?>
                <?php if (!empty($testimonials['description'])): ?><div class="desc"><?php echo wp_kses_post($testimonials['description']); ?></div><?php endif; ?>
            </div>
            <div class="col card">
                <?php $card = $testimonials['card'] ?? [];?>
                <?php if (!empty($card)) : ?>
                <div class="testimonial-card">
                    <div class="rating" aria-label="Rating: <?php echo esc_attr($card['rating']); ?> out of 5">
                        <?php for($i=1;$i<=5;$i++): ?><span class="star <?php echo ($card['rating'] >= $i ? 'full' : ($card['rating'] >= ($i-0.5) ? 'half' : '')); ?>">★</span><?php endfor; ?>
                    </div>
                    <div class="content"><?php echo esc_html($card['content']); ?></div>
                    <div class="author">
                        <?php if (!empty($card['avatar']['url'])): ?><img class="avatar" src="<?php echo esc_url($card['avatar']['url']); ?>" alt="<?php echo esc_attr($card['author']); ?>"><?php endif; ?>
                        <div>
                            <div class="name"><?php echo esc_html($card['author']); ?></div>
                            <div class="role"><?php echo esc_html($card['role']); ?></div>
                        </div>
                    </div>
                </div>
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


