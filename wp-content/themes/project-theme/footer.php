<!-- Modal Section Start  -->
<!-- <?php if (is_front_page()) : ?> -->
    <!-- <?php include 'common/home-modal.php'; ?> -->
<!-- <?php endif; ?> -->
<!-- Modal Section End -->
</main>

    <footer>
        <?php $footer = get_field('footer', 'Options'); ?>
        <div class="bs-footer">
        <div class="footer-wrap">
            <div class="logo-wrap" data-aos-offset="10" data-aos="fade-in" data-aos-duration="600" data-aos-delay="50">
                <?php if (!empty($footer['footer_logo'])): ?>
                        <a href="<?php if($footer['footer_logo_link']) :?><?php echo $footer['footer_logo_link']['url'] ?><?php else :?>javascript:void(0)<?php endif;?>"><img src="<?php echo esc_url($footer['footer_logo']['url']); ?>" alt="footer-img" /></a><?php endif; ?>
            </div>
            <div class="list-wrap" data-aos-offset="10" data-aos="fade-in" data-aos-duration="600" data-aos-delay="100">
                <h6 class="title footer-toggle"><?php echo $footer['company']['title'] ?><span class="toggle-icon">+</span></h6>
                <ul class="footer-list">
                    <?php foreach ($footer['company']['nav'] as $index => $item) { ?>
                        <li class="footer-item" data-aos-offset="10" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $index * 100?>">
                            <a href="<?php if($item['link']) :?><?php echo $item['link']['url'] ?><?php else :?>javascript:void(0)<?php endif;?>" class="nav-links">
                                <?php echo $item['title'] ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <!-- <div class="list-wrap" data-aos-offset="10" data-aos="fade-in" data-aos-duration="600" data-aos-delay="150">
                <h6 class="title footer-toggle"><?php echo $footer['external']['title'] ?><span class="toggle-icon">+</span></h6>
                <ul class="footer-list">
                    <?php foreach ($footer['external']['nav'] as $index => $item) { ?>
                        <li class="footer-item" data-aos-offset="10" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $index * 100?>">
                            <a href="<?php if($item['link']) :?><?php echo $item['link']['url'] ?><?php else :?>javascript:void(0)<?php endif;?>" class="nav-links" target="_blank" rel="noopener">
                                <?php echo $item['title'] ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div> -->
            <div class="list-wrap" data-aos-offset="10" data-aos="fade-in" data-aos-duration="600" data-aos-delay="200">
                <h6 class="title footer-toggle"><?php echo $footer['legal']['title'] ?><span class="toggle-icon">+</span></h6>
                <ul class="footer-list">
                    <?php foreach ($footer['legal']['nav'] as $index => $item) { ?>
                        <li class="footer-item" data-aos-offset="10" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $index * 100?>">
                            <a href="<?php if($item['link']) :?><?php echo $item['link']['url'] ?><?php else :?>javascript:void(0)<?php endif;?>" class="nav-links">
                                <?php echo $item['title'] ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <div class="copyright-wrap" data-aos-offset="10" data-aos="fade-in" data-aos-duration="600" data-aos-delay="250">
            <?php if (!empty($footer['global_information']['copyright'])): ?>
                <ul class="info-list">
                    <?php foreach ($footer['global_information']['information'] as $index => $item) { ?>
                        <li class="footer-item typ-default" data-aos-offset="10" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo $index * 100?>">
                            <?php echo $item['title'] ?> <?php echo $item['value'] ?>
                        </li>
                    <?php } ?>
                </ul>
                <div class="copyright" data-aos-offset="10" data-aos="fade-up" data-aos-duration="600" data-aos-delay="">
                    <?php
                        if (!empty($footer['global_information']['copyright'])) {
                        echo str_replace(
                            ['[YEAR]', date('Y') - 1],
                            date('Y'),
                            $footer['global_information']['copyright']
                        );
                        }
                    ?>
                </div>
            <?php endif; ?>
        </div>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>

</html>