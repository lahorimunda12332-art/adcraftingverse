<?php get_header(); ?>
<section class="acv-hero" id="home"><div class="acv-container acv-hero-grid">
 <div class="acv-hero-content acv-reveal"><span class="acv-kicker">Independent Digital Marketing Agency</span>
  <h1>Make your brand <span class="acv-gradient-text">impossible</span> to ignore.</h1>
  <p class="acv-hero-copy">We bring strategy, creative thinking and performance marketing together to help ambitious businesses build a stronger digital presence.</p>
  <div class="acv-actions"><a class="acv-button" href="#contact">Start a project <span>↗</span></a><a class="acv-button acv-button-ghost" href="#services">Explore services <span>↓</span></a></div>
  <div class="acv-trustline"><i></i><span>Clear strategy. Thoughtful execution. Measurable learning.</span></div>
 </div>
 <div class="acv-hero-visual acv-reveal"><canvas class="acv-three-canvas" aria-label="Abstract 3D animated brand visual"></canvas><div class="acv-visual-label"><div><strong>Ideas into momentum.</strong><span>Creative meets performance.</span></div><span class="acv-visual-chip">AdCraftingVerse / 01</span></div></div>
</div></section>
<section class="acv-section acv-section-soft" id="services"><div class="acv-container">
 <div class="acv-section-head acv-reveal"><div><span class="acv-kicker">What we do</span><h2>Everything your digital growth needs, <span class="acv-gradient-text">in one place.</span></h2></div><p>From paid campaigns to organic visibility and analytics, choose the capabilities that match your next business goal.</p></div>
 <div class="acv-service-grid">
 <?php
 $services = array(
 array('01','Meta Ads','Campaign strategy, audience testing and optimization across Facebook and Instagram.','meta-ads'),
 array('02','Google Ads','Search, display and video campaigns built around relevant intent.','google-ads'),
 array('03','TikTok Ads','Creative-led campaigns that connect brands with engaged audiences.','tiktok-ads'),
 array('04','LinkedIn Ads','B2B targeting and campaign management for professional audiences.','linkedin-ads'),
 array('05','YouTube Ads','Video advertising strategy, audience reach and campaign measurement.','youtube-ads'),
 array('06','Social Media Management','Consistent publishing, community planning and platform management.','social-media-management'),
 array('07','SEO','Technical foundations, on-page improvements and search visibility.','seo'),
 array('08','Content Marketing','Useful content that communicates expertise and supports discovery.','content-marketing'),
 array('09','Ad Creatives','Campaign visuals and messaging concepts designed for testing.','ad-creatives'),
 array('10','Email Marketing','Lifecycle campaigns, newsletters and customer communication.','email-marketing'),
 array('11','E-commerce Marketing','Acquisition and retention strategy for online stores.','ecommerce-marketing'),
 array('12','Analytics & Tracking','Measurement plans, conversion tracking and reporting foundations.','analytics-tracking'),
 array('13','Lead Generation','Campaigns and funnels designed to attract qualified inquiries.','lead-generation'),
 array('14','Marketing Automation','Practical workflows that reduce repetitive marketing tasks.','marketing-automation'),
 array('15','Digital Strategy','Research, channel planning and a focused roadmap for growth.','digital-strategy')
 );
 foreach ($services as $service): ?>
 <a class="acv-service-link" href="<?php echo esc_url(home_url('/services/'.$service[3].'/')); ?>"><article class="acv-service-card acv-reveal"><span class="acv-service-icon"><?php echo esc_html($service[0]); ?></span><h3><?php echo esc_html($service[1]); ?></h3><p><?php echo esc_html($service[2]); ?></p><span class="acv-service-more">Explore service ↗</span></article></a>
 <?php endforeach; ?>
 </div>
</div></section>
<section class="acv-section" id="about"><div class="acv-container acv-about-grid">
 <div class="acv-about-visual acv-reveal"><div class="acv-about-orbit"></div></div>
 <div class="acv-about-copy acv-reveal"><span class="acv-kicker">About AdCraftingVerse</span><h2>Good marketing is not noise. It's <span class="acv-gradient-text">direction.</span></h2><p>AdCraftingVerse is a digital marketing agency focused on bringing the right strategy, channels and creative work together. We start by understanding your business, then shape a practical plan around your audience and objectives.</p><p>We value clear communication, thoughtful execution and honest reporting. No guaranteed-results claims. No one-size-fits-all packages. Just a focused approach built around your brief.</p><div class="acv-check-list"><span>Strategy before spend</span><span>Clear project communication</span><span>Custom recommendations</span><span>Transparent reporting</span></div><div class="acv-actions"><a class="acv-button acv-button-ghost" href="#contact">Talk about your goals ↗</a></div></div>
</div></section>
<section class="acv-section acv-section-soft" id="process"><div class="acv-container">
 <div class="acv-section-head acv-reveal"><div><span class="acv-kicker">How we work</span><h2>A clear process from first conversation to <span class="acv-gradient-text">continuous improvement.</span></h2></div><p>Every engagement begins with understanding what you need and agreeing on a realistic scope.</p></div>
 <div class="acv-process-grid">
 <?php $steps=array(array('01','Discovery','We learn about your business, audience, goals and current marketing.'),array('02','Strategy','We identify suitable channels, priorities and ways to measure progress.'),array('03','Planning','You receive a tailored scope, deliverables and quotation for review.'),array('04','Approval','We confirm responsibilities, access requirements and project milestones.'),array('05','Execution','The agreed work is delivered with regular communication.'),array('06','Review & Improve','We review available data and recommend the next useful actions.')); foreach($steps as $step): ?>
 <article class="acv-step acv-reveal"><span class="acv-step-num"><?php echo esc_html($step[0]); ?> / STEP</span><h3><?php echo esc_html($step[1]); ?></h3><p><?php echo esc_html($step[2]); ?></p></article>
 <?php endforeach; ?>
 </div>
</div></section>
<section class="acv-section" id="contact"><div class="acv-container acv-contact">
 <div class="acv-contact-copy acv-reveal"><span class="acv-kicker">Start a conversation</span><h2>Tell us what you're <span class="acv-gradient-text">building.</span></h2><p>Share a little about your business and what you want to achieve. We'll review your inquiry and follow up using your preferred contact method.</p><div class="acv-contact-note">Custom quotations are prepared after we understand the project scope. Advertising spend is separate from agency service fees and is normally paid directly to the relevant advertising platform.</div></div>
 <div class="acv-form acv-reveal">
 <?php if (!empty($_GET['acv_notice'])): $notice=sanitize_key(wp_unslash($_GET['acv_notice'])); $messages=array('sent'=>'Thank you. Your inquiry has been received.','security'=>'Please refresh and submit the form again.','rate'=>'Too many attempts. Please try again later.','missing'=>'Please complete all required fields correctly.','error'=>'We could not save your inquiry. Please try again.','invalid'=>'The request could not be accepted.'); if(isset($messages[$notice])): ?><div class="acv-notice"><?php echo esc_html($messages[$notice]); ?></div><?php endif; endif; ?>
 <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
  <input type="hidden" name="action" value="acv_submit_inquiry"><?php wp_nonce_field('acv_submit_inquiry','acv_nonce'); ?>
  <div class="acv-hp"><label>Leave this field empty<input name="website_confirm" tabindex="-1" autocomplete="off"></label></div>
  <div class="acv-form-grid">
   <label>Full name *<input name="full_name" required autocomplete="name" placeholder="Your name"></label>
   <label>Work email *<input name="email" type="email" required autocomplete="email" placeholder="you@company.com"></label>
   <label>Phone / WhatsApp *<input name="phone" type="tel" required autocomplete="tel" placeholder="+92 ..."></label>
   <label>Country *<input name="country" required placeholder="Your country"></label>
   <label>Company name<input name="company_name" placeholder="Business name"></label>
   <label>Website<input name="website" type="url" placeholder="https://"></label>
   <label>Service required *<select name="service" required><option value="">Choose a service</option><option>Meta Ads</option><option>Google Ads</option><option>TikTok Ads</option><option>LinkedIn Ads</option><option>YouTube Ads</option><option>Social Media Management</option><option>SEO</option><option>Content Marketing</option><option>Ad Creatives</option><option>Email Marketing</option><option>E-commerce Marketing</option><option>Analytics & Tracking</option><option>Lead Generation</option><option>Marketing Automation</option><option>Digital Strategy</option></select></label>
   <label>Target country<input name="target_country" placeholder="Where do you want to reach customers?"></label>
   <label>Preferred contact method<select name="contact_preference"><option>Email</option><option>Phone</option><option>WhatsApp</option></select></label>
   <label class="acv-wide">Preferred platforms<input name="platforms[]" placeholder="Meta, Google, TikTok, LinkedIn..."></label>
   <label>Creative assets needed?<select name="creative_required"><option value="no">Not sure / No</option><option value="yes">Yes</option></select></label><label class="acv-wide">Project brief *<textarea name="project_brief" required placeholder="Tell us about your business, goals and requirements."></textarea></label><label class="acv-wide">Creative brief (optional)<textarea name="creative_brief" placeholder="Share any design, video or advertising creative requirements."></textarea></label>
   <div class="acv-wide"><button class="acv-button" type="submit">Send inquiry <span>↗</span></button><p class="acv-form-note">Your information is used to review and respond to this inquiry. Do not include passwords or sensitive payment details.</p></div>
  </div>
 </form>
 </div>
</div></section>
<?php get_footer(); ?>
