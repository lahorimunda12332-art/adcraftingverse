<?php get_header(); ?>
<section class="acv-section"><div class="acv-container">
 <div class="acv-section-head"><div><span class="acv-kicker">Our capabilities</span><h1>Digital marketing services built around your goals.</h1></div><p>Explore each service and start with a tailored conversation about your business needs.</p></div>
 <div class="acv-service-grid"><?php if(have_posts()): while(have_posts()): the_post(); ?>
 <a class="acv-service-link" href="<?php the_permalink(); ?>"><article class="acv-service-card"><span class="acv-service-icon">↗</span><h3><?php the_title(); ?></h3><p><?php echo esc_html(get_the_excerpt()); ?></p><span class="acv-service-more">Explore service ↗</span></article></a>
 <?php endwhile; else: ?><p>Services are being prepared.</p><?php endif; ?></div>
 <div class="acv-actions"><a class="acv-button" href="<?php echo esc_url(home_url('/#contact')); ?>">Request a quotation ↗</a></div>
</div></section>
<?php get_footer(); ?>