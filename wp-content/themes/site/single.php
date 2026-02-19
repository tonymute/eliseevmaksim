<?php get_template_part('head'); ?>
<?php get_header(); ?>
<?php get_template_part('template-parts/content', 'hero'); ?>

<main id="main">
    
    <div class="container">

    <div class="post_page">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <h1><?php the_title(); ?></h1>

        <div class="post-meta">
            <?php the_date(); ?>
        </div>

        <div class="post-content">
            <?php the_content(); ?>
        </div>
        
<div class="post_gallery">
        <?php if (have_rows('post_images')): ?>

                <?php 
                $slide_index = 0;
                while (have_rows('post_images')): the_row();
                    $image = get_sub_field('post_img');
                    if ($image):
                ?>
                        <a href="<?php echo $image?>" data-fancybox="gallery-<?php the_ID(); ?>">
                        <img src="<?php echo $image?>">
                             </a>
                <?php 
                        $slide_index++;
                    endif;
                endwhile; 
                ?>
    <?php endif; ?>
    </div>

    <?php endwhile; endif; ?>
    </div>
    </div>
</main>

<?php get_footer(); ?>