<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="content-container">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article <?php post_class(); ?>>

                <h1><?php the_title(); ?></h1>

                <?php the_content(); ?>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <h1>Dr. Saffron</h1>

        <p>Welcome to Dr. Saffron.</p>

    <?php endif; ?>

</div>

<?php
get_footer();
?>