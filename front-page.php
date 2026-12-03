<?php get_header(); ?>
<main>
<section class="aj-hero"><div class="aj-wrap aj-hero-inner"><div class="aj-eyebrow">A SPIRITUAL TRAVEL EXPERIENCE BY ANTAR</div><h1>Your Spiritual<br>Journey Begins Here.</h1><p>Step away from everyday life and discover the spiritual soul of India. Explore sacred destinations, experience timeless traditions and create memories that stay with you.</p><div class="aj-actions"><a class="aj-button" href="#journeys">Explore Journeys</a><a class="aj-button aj-button-outline" href="#enquire">Enquire Now</a></div><div class="aj-hero-foot">SMALL GROUPS · SACRED DESTINATIONS · MEANINGFUL EXPERIENCES</div></div></section>
<section class="aj-section aj-center"><div class="aj-wrap"><div class="aj-kicker">THE ANTAR JOURNEY DIFFERENCE</div><h2>Not Just a Trip. A Journey Within.</h2><p class="aj-intro">We believe that travelling to sacred places is about more than reaching a destination. It is about experiencing traditions, discovering new perspectives, finding moments of peace and connecting with people who share your curiosity for spirituality.</p></div></section>
<section class="aj-section" id="destinations" style="padding-top:10px"><div class="aj-wrap"><div class="aj-center"><div class="aj-kicker">THE ANTAR CHAPTERS</div><h2>Five Destinations. Five Inner Journeys.</h2><p class="aj-intro">Each chapter is an invitation to experience a different expression of India's spiritual heritage. Choose the journey that speaks to you.</p></div><div class="aj-chapters">
<article class="aj-chapter"><img src="<?php echo esc_url(get_theme_mod('aj_chapter_calling_image', get_theme_file_uri('/image/Riverside Temple in a Misty Mountain Valley.png'))); ?>" alt="Kainchi Dham in the Kumaon hills"><div class="aj-chapter-copy"><span>01 · THE CALLING</span><h3>Kainchi Dham</h3><p>Begin with devotion in the quiet Kumaon hills. Visit the ashram associated with Neem Karoli Baba and make space for faith, reflection and a fresh beginning.</p></div></article>
<article class="aj-chapter"><img src="<?php echo esc_url(get_theme_mod('aj_chapter_awakening_image', get_theme_file_uri('/image/Golden Hour at Varanasi Ghats.png'))); ?>" alt="Varanasi ghats on the Ganges"><div class="aj-chapter-copy"><span>02 · THE AWAKENING</span><h3>Varanasi</h3><p>Witness the timeless rhythm of the Ganga, ancient lanes, temple traditions and the evening aarti. A journey into life, impermanence and the wisdom of Kashi.</p></div></article>
<article class="aj-chapter"><img src="<?php echo esc_url(get_theme_mod('aj_chapter_recharge_image', get_theme_file_uri('/image/Vibrant Temple by the Mountain River (1).png'))); ?>" alt="Himalayan river and mountains near Rishikesh"><div class="aj-chapter-copy"><span>03 · RECHARGE</span><h3>Rishikesh</h3><p>Pause the noise and restore your inner energy beside the Ganga. Explore yoga, meditation, mindful rituals and the calming presence of the Himalayan foothills.</p></div></article>
<article class="aj-chapter"><img src="<?php echo esc_url(get_theme_mod('aj_chapter_heart_image', get_theme_file_uri('/image/Golden-Hour Monastery Beneath Snowy Peaks.png'))); ?>" alt="Snow-covered Himalayan mountains in Ladakh"><div class="aj-chapter-copy"><span>04 · THE HEART</span><h3>Ladakh · A Journey with Monks</h3><p>Step into the stillness of Himalayan monasteries. Discover Buddhist philosophy, prayer traditions and monastic life; share respectful conversations with monks where available, and find inspiration in simplicity, compassion and silence.</p></div></article>
<article class="aj-chapter"><img src="<?php echo esc_url(get_theme_mod('aj_chapter_beyond_image', get_theme_file_uri('/image/Kamakhya Temple at Golden Hour.png'))); ?>" alt="Temple architecture in India"><div class="aj-chapter-copy"><span>05 · THE BEYOND</span><h3>Kamakhya · The Power of Shakti</h3><p>Explore the sacred traditions of Maa Kamakhya on Nilachal Hill. Reflect on Shakti, creation and transformation through the temple's living heritage, rituals and the spiritual landscape of Guwahati.</p></div></article>
</div></div></section>
<section class="aj-section aj-dark"><div class="aj-wrap aj-center"><div class="aj-kicker">WHY TRAVEL WITH ANTAR</div><h2>Thoughtfully Curated. Meaningfully Experienced.</h2><p class="aj-intro">A more personal way to explore India's spiritual heritage, with the details thoughtfully planned.</p><div class="aj-pillars"><div class="aj-pillar"><b>01</b><h3>Small Groups</h3><p>Up to 20 travellers, creating a more personal group experience.</p></div><div class="aj-pillar"><b>02</b><h3>Curated Journeys</h3><p>Destinations selected for their spiritual and cultural significance.</p></div><div class="aj-pillar"><b>03</b><h3>Planned with Care</h3><p>Clear itineraries and travel coordination from start to finish.</p></div><div class="aj-pillar"><b>04</b><h3>Shared Experiences</h3><p>Meet like-minded travellers and create memories together.</p></div></div></div></section>
<section class="aj-section aj-trips" id="journeys"><div class="aj-wrap"><div class="aj-center"><div class="aj-kicker">FIND YOUR NEXT EXPERIENCE</div><h2>Upcoming Spiritual Journeys</h2><p class="aj-intro">Explore upcoming group batches. Enquire with our team for confirmed details.</p></div><div class="aj-trip-grid">
<?php
$journeys = new WP_Query(array(
    'post_type'      => 'aj_journey',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'meta_key'       => 'aj_batch_dates',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
));

if ($journeys->have_posts()) :
    while ($journeys->have_posts()) :
        $journeys->the_post();
?>
<article class="aj-trip">
    <?php
    if (has_post_thumbnail()) {
        the_post_thumbnail('large');
    } else {
        echo '<img src="' . esc_url(get_theme_file_uri('/image/Golden Sunrise Over Varanasi Ghats.png')) . '" alt="">';
    }
    ?>
    <div class="aj-trip-body">
        <span class="aj-status"><?php echo esc_html(get_post_meta(get_the_ID(), 'aj_status', true) ?: 'Enquire for details'); ?></span>
        <h3><?php the_title(); ?></h3>
        <div class="aj-meta">◷ <?php echo esc_html(get_post_meta(get_the_ID(), 'aj_duration', true)); ?><br>⌖ Departure: <?php echo esc_html(get_post_meta(get_the_ID(), 'aj_departure', true) ?: 'To be confirmed'); ?><br>▦ Dates: <?php echo esc_html(get_post_meta(get_the_ID(), 'aj_batch_dates', true) ?: 'To be announced'); ?></div>
        <div class="aj-price"><?php echo esc_html(get_post_meta(get_the_ID(), 'aj_price', true) ?: 'Price on enquiry'); ?></div>
        <a class="aj-button" href="<?php the_permalink(); ?>">View Journey &amp; Enquire</a>
    </div>
</article>
<?php
    endwhile;
    wp_reset_postdata();
else :
?>
<p class="aj-intro">Upcoming batches will appear here once added by your team in the WordPress dashboard.</p>
<?php endif; ?>
</div><div class="aj-center" style="margin-top:25px"><a class="aj-button" href="<?php echo esc_url(get_post_type_archive_link('aj_journey')); ?>">View All Journeys</a></div></div></section>
<section class="aj-section"><div class="aj-wrap aj-center"><div class="aj-kicker">SIMPLE & PERSONAL</div><h2>Your Journey in Four Steps</h2><p class="aj-intro">From the first enquiry to the day you travel, our team will help you understand the journey and prepare for the experience.</p><div class="aj-steps"><div class="aj-step"><div class="aj-step-num">1</div><h3>Explore</h3><p>Discover a destination and find a journey that interests you.</p></div><div class="aj-step"><div class="aj-step-num">2</div><h3>Enquire</h3><p>Share your details and preferred travel plans with us.</p></div><div class="aj-step"><div class="aj-step-num">3</div><h3>Connect</h3><p>Our team contacts you with the itinerary, price and availability.</p></div><div class="aj-step"><div class="aj-step-num">4</div><h3>Experience</h3><p>Confirm your place and get ready to travel together.</p></div></div></div></section>
<section class="aj-section" id="about" style="background:#f0ece3"><div class="aj-wrap aj-story"><img src="<?php echo esc_url(get_theme_file_uri('/image/Sunset Over an Ancient Stone Temple.png')); ?>" alt="Indian architecture"><div><div class="aj-kicker">OUR STORY</div><h2>A Different Way to Experience Spiritual India.</h2><p>ANTAR Journey was created with a simple thought: to make meaningful spiritual travel more accessible through thoughtfully organised group experiences.</p><p>We bring people together to explore sacred destinations, understand traditions, experience local culture and take time for themselves.</p><p><strong>ANTAR JOURNEY · A SUB-BRAND OF ANTAR</strong></p></div></div></section>
<section class="aj-section aj-center" id="experiences"><div class="aj-wrap"><div class="aj-kicker">MOMENTS THAT MATTER</div><h2>Every Journey Has a Story.</h2><p class="aj-intro">A glimpse of the sacred places, shared moments and experiences that make each journey memorable.</p><div class="aj-gallery"><img src="<?php echo esc_url(get_theme_file_uri('/image/Golden Sunrise Along Varanasi Ghats.png')); ?>" alt=""><img src="<?php echo esc_url(get_theme_file_uri('/image/Ornate Ladakh Monastery Courtyard.png')); ?>" alt=""><img src="<?php echo esc_url(get_theme_file_uri('/image/Kamakhya Temple at Golden Sunset.png')); ?>" alt=""></div></div></section>
<section class="aj-section aj-cta" id="enquire"><div class="aj-wrap"><div class="aj-kicker">TAKE THE FIRST STEP</div><h2>Your Journey Is Waiting.</h2><p class="aj-intro">Find a destination that speaks to you. Tell us what you are looking for, and our team will help you explore the possibilities.</p><?php echo antar_journey_form(); ?></div></section>
</main>
<?php get_footer(); ?>
