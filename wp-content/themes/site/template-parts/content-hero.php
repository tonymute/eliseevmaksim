<section class="hero">
        <?php

        $hero_image = get_field('hero_image');
        if ($hero_image):
            ?>
            <div class="hero-image">
                <img src="<?php echo $hero_image ?>" alt="Hero image">
            </div>
        <?php endif; ?>

    </section>