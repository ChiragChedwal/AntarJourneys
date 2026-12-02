<?php get_header(); ?>
<main class="aj-page"><div class="aj-wrap">
<?php if(have_posts()):while(have_posts()):the_post(); ?>
<article class="aj-content"><h1><?php the_title(); ?></h1><?php if(has_post_thumbnail())the_post_thumbnail('large'); ?><div><?php the_content(); ?></div></article>
<?php endwhile; the_posts_pagination(); else: ?><h1>Welcome to ANTAR Journey</h1><p>Our journeys are being prepared. Please check back soon.</p><?php endif; ?>
</div></main><?php get_footer(); ?>
