<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php blankslate_schema_type(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> >
    <?php wp_body_open(); ?>
    <div id="wrapper" class="hfeed">
            <header>
            <?php $header = get_field('header', 'Options'); ?>
      <div class="bs-header">
        <div class="header-wrap">
          <div class="humburger">
            <span class="menu"></span>
            <span class="menu1"></span>
          </div>
          <div class="image-wrap" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="100">
              <a href="<?php echo $header['header_logo_link']['url']; ?>"><img src="<?php echo $header['header_logo']['url']; ?>" alt="<?php echo $header['header_logo']['alt']; ?>" class="no-lazy" /></a>
          </div>
          <nav>
          <ul class="navbar" data-aos-offset="100" data-aos="fade-in" data-aos-duration="600" data-aos-delay="200">
          <?php
          $current_url = trailingslashit(home_url(add_query_arg([], $wp->request)));
          $home_url = trailingslashit(home_url());

          foreach ($header['nav'] as $nav) {
              $nav_url = isset($nav['link']['url']) ? trailingslashit($nav['link']['url']) : '';
              $nav_title = $nav['title'];
              $is_active = false;
              if ($nav_url === $home_url) {
                  $is_active = ($current_url === $home_url);
              } elseif ($nav_url && strpos($current_url, $nav_url) === 0) {
                  $is_active = true;
              }
              ?>
              <li class="nav-item <?php echo $is_active ? 'active' : ''; ?>">
                  <a href="<?php echo $nav_url ? esc_url($nav_url) : 'javascript:void(0)'; ?>" class="nav-links">
                      <?php echo esc_html($nav_title); ?>
                  </a>
              </li>
          <?php } ?>
          </ul>
          </nav>
          <a href="javascript:void(0);" class="border-btn" style="visibility: hidden;"> Login </a>
        </div>
      </div>
    </header>
    <?php
// Get template file name
$template_slug = get_page_template_slug();

// Map template slugs to your desired classes
$template_classes = [
    'home-template.php'    => 'typ-home',
    'about-us-template.php'   => 'typ-about',
    'what-we-do-template.php'   => 'typ-what',
    'contact-us.php' => 'typ-contact',
    'news-archive.php' => 'typ-news',
    'blogs-archive.php' => 'typ-blogs',
    'career-archive.php'      => 'typ-career',
];

// Default to empty
$extra_class = '';

// Assign class if match found
if ($template_slug && isset($template_classes[$template_slug])) {
    $extra_class = $template_classes[$template_slug];
}
?>
    <!-- <main id="content" class="lyt-main" role="main"> -->
    <main id="content" class="lyt-main <?php echo esc_attr($extra_class); ?>" role="main">