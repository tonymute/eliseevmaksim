
    <header class="site-header">
        <div class="container">
            <h1 class="site-title">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <?php bloginfo('name');  ?>
                </a>
            </h1>
            <nav class="main-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'header-menu',
                ));
                ?>
            </nav>
            <div class="mobile__menu-icon" id="mobileMenuIcon">
    <div class="icon-menu"></div>
    <div class="icon-close"></div>
</div>
<div class="mobile__menu" id="mobileMenu">
<?php
                wp_nav_menu(array(
                    'theme_location' => 'header-menu',
                ));
                ?>
                <?php
                $telegram = get_field('telegram', 'option');
$phone = get_field('phone', 'option');
$email = get_field('email', 'option');
$insta = get_field('insta', 'option');
$whats_app = get_field('whats_app', 'option');
                ?>
                <div class="contact-info">
                        <?php if ($telegram) : ?>
                            <a class="contact-block" href="https://t.me/<?php echo esc_attr($telegram); ?>" target="_blank">
                                <img src="/wp-content/themes/site/assets/img/telegram.svg" alt="telegram">
                                eliseev_m_a
                            </a>
                        <?php endif; ?>
                        <?php if ($phone) : ?>
                            <a class="contact-block" href="tel:<?php echo esc_attr($phone); ?>">
                                <img src="/wp-content/themes/site/assets/img/phone.svg" alt="phone">
                                89811635279
                            </a>
                        <?php endif; ?>
                        <?php if ($whats_app) : ?>
                            <a class="contact-block" href="https://wa.me/<?php echo esc_attr($whats_app); ?>" target="_blank">
                                <img src="/wp-content/themes/site/assets/img/whatsapp.svg" alt="what's app">
                                89811635279
                            </a>
                        <?php endif; ?>
                        <?php if ($email) : ?>
                            <a class="contact-block" href="mailto:<?php echo esc_attr($email); ?>" target="_blank">
                                <img src="/wp-content/themes/site/assets/img/mail.svg" alt="email">
                                averina1302@yandex.ru
                            </a>
                        <?php endif; ?>
                        <?php if ($insta) : ?>
                            <a class="contact-block" href="https://instagram.com/<?php echo esc_attr($insta); ?>" target="_blank">
                                <img src="/wp-content/themes/site/assets/img/instagram.svg" alt="instagram">
                                Eliseev.m.a
                            </a>
                        <?php endif; ?>
                    </div>
</div>
        </div>
    </header>