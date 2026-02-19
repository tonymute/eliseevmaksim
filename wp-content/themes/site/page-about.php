<?php get_template_part('head'); ?>
<?php get_header(); ?>
<div class="page-about">
<?php get_template_part('template-parts/content', 'hero'); ?>
</div>

<?php
$birthday = get_field('birthday');
$height = get_field('height');
$Chest = get_field('Chest');
$waist = get_field('waist');
$hips = get_field('hips');
$shoes = get_field('shoes');
$clothes = get_field('clothes');
?>

<main id="main">
    <div class="container">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="page-header">
                <h2><?php the_title(); ?></h2>
</div>
            
            <div class="page-content">

                    <?php the_content(); ?>

                    <h3>Мои параметры и данные:</h3>

                    <p>Дата рождения: <?php echo $birthday ?></p>

                    <p>Рост: <?php echo $height ?> см</p>

                    <p>Обхват груди: <?php echo $Chest ?> см</p>

                    <p>Обхват талии: <?php echo $waist ?> см</p>

                    <p>Обхват бёдер: <?php echo $hips ?> см</p>

                    <p>Размер обуви: <?php echo $shoes ?></p>

                    <p>Размер одежды: <?php echo $clothes ?></p>


            </div>
            
        </article>
        </div>
</main>

<?php get_footer(); ?>