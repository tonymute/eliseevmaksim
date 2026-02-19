<?php get_template_part('head'); ?>
<?php get_header(); ?>
<div class="page-contacts">
<?php get_template_part('template-parts/content', 'hero'); ?>
</div>

<main id="main">
    <div class="container">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="page-header">
                <h2><?php the_title(); ?></h2>
</div>
            
            <div class="page-content">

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

                    <?php the_content(); ?>

            </div>
            
        </article>
        </div>
</main>

<?php get_footer(); ?>