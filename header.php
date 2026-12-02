<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="aj-header"><div class="aj-wrap aj-nav">
<a href="<?php echo esc_url(home_url('/')); ?>"><div class="aj-logo">ANTAR<small>J O U R N E Y</small></div></a>
<nav class="aj-menu" aria-label="Primary navigation">
<a href="<?php echo esc_url(home_url('/#destinations')); ?>">DESTINATIONS</a>
<a href="<?php echo esc_url(get_post_type_archive_link('aj_journey')); ?>">UPCOMING JOURNEYS</a>
<a href="<?php echo esc_url(home_url('/#about')); ?>">OUR STORY</a>
<a href="<?php echo esc_url(home_url('/#experiences')); ?>">EXPERIENCES</a>
<a class="aj-button" href="<?php echo esc_url(home_url('/#enquire')); ?>">ENQUIRE NOW</a>
</nav>
<button class="aj-mobile-toggle" type="button" aria-label="Open menu" onclick="var m=document.getElementById('aj-mobile-menu');m.style.display=m.style.display==='block'?'none':'block'">☰</button>
</div><nav id="aj-mobile-menu" class="aj-mobile-menu"><a href="<?php echo esc_url(home_url('/#destinations')); ?>">Destinations</a><a href="<?php echo esc_url(get_post_type_archive_link('aj_journey')); ?>">Upcoming Journeys</a><a href="<?php echo esc_url(home_url('/#about')); ?>">Our Story</a><a href="<?php echo esc_url(home_url('/#experiences')); ?>">Experiences</a><a href="<?php echo esc_url(home_url('/#enquire')); ?>">Enquire Now</a></nav></header>
