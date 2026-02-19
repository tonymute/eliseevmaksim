<?php get_template_part('head'); ?>
<?php get_header(); ?>
<?php get_template_part('template-parts/content', 'hero'); ?>

<main id="main">

    <div class="container">

        <?php the_content(); ?>


        <section class="portfolio-preview">
            <h2>Последние работы</h2>
            <div class="portfolio-grid">
                <?php
                $portfolio_query = new WP_Query(array(
                    'post_type' => 'post'
                ));

                if ($portfolio_query->have_posts()):
                    while ($portfolio_query->have_posts()):
                        $portfolio_query->the_post();
                        ?>
                        <article class="portfolio-item">

                            <?php if (have_rows('post_images')): ?>
                                <div id="carousel-<?php the_ID(); ?>" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">

                                        <?php
                                        $slide_index = 0;
                                        while (have_rows('post_images')):
                                            the_row();
                                            $image = get_sub_field('post_img');
                                            if ($image):
                                                ?>
                                                <div class="carousel-item <?php echo ($slide_index === 0) ? 'active' : ''; ?>">
                                                    <a href="<?php echo $image ?>" data-fancybox="gallery-<?php the_ID(); ?>">
                                                        <img src="<?php echo $image ?>">
                                                    </a>
                                                </div>
                                                <?php
                                                $slide_index++;
                                            endif;
                                        endwhile;
                                        ?>

                                    </div>


                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carousel-<?php the_ID(); ?>" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carousel-<?php the_ID(); ?>" data-bs-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>

                                    </di v>
                                <?php endif; ?>

                                <h3>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>