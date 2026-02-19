<?php get_template_part('head'); ?>
<?php get_header(); ?>
<div class="page-about">
<?php get_template_part('template-parts/content', 'hero'); ?>
</div>

<main id="main">
    <div class="container">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="page-header">
                <h2><?php the_title(); ?></h2>
            </div>
            
            <div class="page-content">

                <?php the_content(); ?>

                <section class="all-portfolio-photos">

        <?php
        $all_posts = new WP_Query(array(
            'post_type'      => 'post',
            'posts_per_page' => -1
        ));

        if ($all_posts->have_posts()):
            while ($all_posts->have_posts()): $all_posts->the_post();

                if (have_rows('post_images')):
                    while (have_rows('post_images')): the_row();

                        $image = get_sub_field('post_img');
                        if ($image):
        ?>
        <a href="<?php echo $image?>" data-fancybox="gallery">
                                    <img src="<?php echo $image; ?>">
                                    </a>
        <?php
                        endif;

                    endwhile;
                endif;

            endwhile;
            wp_reset_postdata();
        endif;
        ?>
</section>

            </div>
            
        </article>
        </div>
</main>

<?php get_footer(); ?>