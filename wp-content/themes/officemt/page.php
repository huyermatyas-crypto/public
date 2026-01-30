<?php get_header(); ?>

<div class="container">
    <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
        <header class="entry-header">
            <h1 class="entry-title"><?php the_title(); ?></h1>
        </header>

        <div class="entry-content">
            <?php
            the_content();
            ?>
        </div>
    </article>
</div>

<?php get_footer(); ?>
