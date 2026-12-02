<?php get_header(); if(have_posts()):while(have_posts()):the_post(); $destination=get_post_meta(get_the_ID(),'aj_destination',true); ?>
<main class="aj-page"><div class="aj-wrap">
<div class="aj-content"><div class="aj-kicker">ANTAR JOURNEY</div><h1><?php the_title(); ?></h1><?php if(has_post_thumbnail())the_post_thumbnail('large'); ?><p class="aj-intro" style="margin:15px 0;text-align:left"><?php echo esc_html(get_the_excerpt()); ?></p>
<div class="aj-admin-note"><strong>Journey overview</strong><br>Destination: <?php echo esc_html($destination); ?> · Duration: <?php echo esc_html(get_post_meta(get_the_ID(),'aj_duration',true)); ?> · Departure: <?php echo esc_html(get_post_meta(get_the_ID(),'aj_departure',true)); ?><br>Dates: <?php echo esc_html(get_post_meta(get_the_ID(),'aj_batch_dates',true)); ?> · Group size: <?php echo esc_html(get_post_meta(get_the_ID(),'aj_group_size',true) ?: 'Up to 20 travellers'); ?><br>Price: <?php echo esc_html(get_post_meta(get_the_ID(),'aj_price',true) ?: 'Please enquire'); ?></div>
<div class="aj-content"><?php the_content(); ?></div>
<?php foreach(array('aj_highlights'=>'Journey Highlights','aj_itinerary'=>'Day-wise Itinerary','aj_inclusions'=>'Inclusions','aj_exclusions'=>'Exclusions') as $key=>$label):$val=get_post_meta(get_the_ID(),$key,true);if($val):?><h2><?php echo esc_html($label); ?></h2><div><?php echo nl2br(esc_html($val)); ?></div><?php endif;endforeach;?>
</div><div id="enquire"><h2>Enquire About This Journey</h2><?php echo antar_journey_form($destination); ?></div>
</div></main><?php endwhile;endif; get_footer(); ?>
