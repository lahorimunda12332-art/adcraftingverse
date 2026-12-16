<?php
/**
 * Plugin Name: AdCraftingVerse Core
 * Description: Secure inquiries and client portal records for AdCraftingVerse.
 * Version: 1.0.0
 * Author: AdCraftingVerse
 * Text Domain: adcraftingverse
 */
if (!defined('ABSPATH')) { exit; }

define('ACV_CORE_VERSION', '1.0.0');

function acv_register_role() {
    add_role('acv_client', 'AdCraftingVerse Client', array('read' => true));
}
register_activation_hook(__FILE__, 'acv_register_role');

function acv_register_content_types() {
    $types = array(
        'acv_inquiry' => array('Inquiries', 'Inquiry', false, array('title','editor')),
        'acv_project' => array('Client Projects', 'Project', false, array('title','editor','author')),
        'acv_quote' => array('Quotations', 'Quotation', false, array('title','editor','author')),
        'acv_payment' => array('Payment Records', 'Payment Record', false, array('title','editor','author')),\n        'acv_service' => array('Services', 'Service', true, array('title','editor','excerpt','thumbnail')),
    );
    foreach ($types as $slug => $data) {
        register_post_type($slug, array(
            'labels' => array('name' => $data[0], 'singular_name' => $data[1], 'add_new_item' => 'Add '.$data[1], 'edit_item' => 'Edit '.$data[1]),
            'public' => false, 'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false,
            'exclude_from_search' => true, 'publicly_queryable' => false,
            'supports' => $data[3], 'capability_type' => 'post', 'map_meta_cap' => true,
            'menu_icon' => 'dashicons-portfolio',
        ));
    }
}
add_action('init', 'acv_register_content_types');\n
function acv_seed_services() {
    $services = array(
        array('meta-ads','Meta Ads','Campaign strategy, audience testing and optimization across Facebook and Instagram.','Plan and manage Meta advertising around a clear business objective. Work can include account review, audience planning, creative testing, campaign optimization and performance reporting.'),
        array('google-ads','Google Ads','Search, display and video campaigns built around relevant intent.','Build a Google Ads approach around customer intent, relevant keywords, conversion measurement and ongoing campaign review.'),
        array('tiktok-ads','TikTok Ads','Creative-led campaigns that connect brands with engaged audiences.','Plan TikTok advertising with a focus on audience fit, creative concepts, testing and measurable campaign learning.'),
        array('linkedin-ads','LinkedIn Ads','B2B targeting and campaign management for professional audiences.','Reach relevant professional audiences with campaign planning, audience segmentation and lead-focused measurement.'),
        array('youtube-ads','YouTube Ads','Video advertising strategy, audience reach and campaign measurement.','Develop video campaign plans with audience targeting, creative direction and performance measurement.'),
        array('social-media-management','Social Media Management','Consistent publishing, community planning and platform management.','Create a practical content calendar, publishing workflow and community management approach for selected social platforms.'),
        array('seo','SEO','Technical foundations, on-page improvements and search visibility.','Improve discoverability through technical checks, on-page structure, content recommendations and transparent progress reviews.'),
        array('content-marketing','Content Marketing','Useful content that communicates expertise and supports discovery.','Plan useful, audience-focused content that supports brand communication, education and organic discovery.'),
        array('ad-creatives','Ad Creatives','Campaign visuals and messaging concepts designed for testing.','Develop ad creative concepts and messaging variations suitable for structured campaign testing.'),
        array('email-marketing','Email Marketing','Lifecycle campaigns, newsletters and customer communication.','Plan email campaigns and customer communication flows with clear segmentation and useful reporting.'),
        array('ecommerce-marketing','E-commerce Marketing','Acquisition and retention strategy for online stores.','Build a joined-up acquisition and retention plan for e-commerce businesses, including campaign and measurement priorities.'),
        array('analytics-tracking','Analytics & Tracking','Measurement plans, conversion tracking and reporting foundations.','Define meaningful metrics, review tracking setup and create reporting foundations that support better decisions.'),
        array('lead-generation','Lead Generation','Campaigns and funnels designed to attract qualified inquiries.','Plan lead-generation campaigns and conversion journeys around the needs of the target customer and sales process.'),
        array('marketing-automation','Marketing Automation','Practical workflows that reduce repetitive marketing tasks.','Identify repetitive marketing tasks and design practical automation workflows with clear ownership and safeguards.'),
        array('digital-strategy','Digital Strategy','Research, channel planning and a focused roadmap for growth.','Review business goals, audiences and current channels to create a prioritized digital marketing roadmap.')
    );
    foreach ($services as $service) {
        if (get_page_by_path($service[0], OBJECT, 'acv_service')) continue;
        wp_insert_post(array(
            'post_type'=>'acv_service','post_status'=>'publish','post_name'=>$service[0],
            'post_title'=>$service[1],'post_excerpt'=>$service[2],'post_content'=>'<p>'.esc_html($service[3]).'</p><h2>How we approach this service</h2><p>We begin with discovery, agree on scope and deliverables, and share a tailored quotation before work starts. The exact plan depends on your business, audience and available data.</p><p>We do not guarantee specific sales, leads, rankings or advertising results. Recommendations and reporting are based on the agreed scope and available evidence.</p>'
        ));
    }
}


function acv_create_portal_page() {
    $page = get_page_by_path('client-portal');
    if (!$page) {
        wp_insert_post(array(
            'post_title' => 'Client Portal', 'post_name' => 'client-portal',
            'post_status' => 'publish', 'post_type' => 'page',
            'post_content' => '[acv_client_portal]',
        ));
    }
}
register_activation_hook(__FILE__, 'acv_create_portal_page');

function acv_limit_request($key, $limit = 5, $window = HOUR_IN_SECONDS) {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
    $hash = hash('sha256', $ip . wp_salt('auth'));
    $transient = 'acv_rl_' . md5($key . $hash);
    $count = (int) get_transient($transient);
    if ($count >= $limit) return false;
    set_transient($transient, $count + 1, $window);
    return true;
}

function acv_redirect_with_notice($notice) {
    $url = wp_get_referer();
    if (!$url) $url = home_url('/');
    wp_safe_redirect(add_query_arg('acv_notice', rawurlencode($notice), $url));
    exit;
}

function acv_handle_inquiry() {
    if (!isset($_POST['acv_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acv_nonce'])), 'acv_submit_inquiry')) {
        acv_redirect_with_notice('security');
    }
    if (!empty($_POST['website_confirm'])) acv_redirect_with_notice('invalid');
    if (!acv_limit_request('inquiry', 4)) acv_redirect_with_notice('rate');
    $name = sanitize_text_field(wp_unslash($_POST['full_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $country = sanitize_text_field(wp_unslash($_POST['country'] ?? ''));
    $company = sanitize_text_field(wp_unslash($_POST['company_name'] ?? ''));
    $website = esc_url_raw(wp_unslash($_POST['website'] ?? ''));
    $service = sanitize_key(wp_unslash($_POST['service'] ?? ''));
    $platforms = isset($_POST['platforms']) ? array_map('sanitize_text_field', (array) wp_unslash($_POST['platforms'])) : array();
    $brief = sanitize_textarea_field(wp_unslash($_POST['project_brief'] ?? ''));
    $target = sanitize_text_field(wp_unslash($_POST['target_country'] ?? ''));
    $contact = sanitize_text_field(wp_unslash($_POST['contact_preference'] ?? 'Email'));
    if (!$name || !is_email($email) || !$country || !$service || !$brief) acv_redirect_with_notice('missing');
    $title = sprintf('Inquiry — %s — %s', $name, $service);
    $post_id = wp_insert_post(array(
        'post_type' => 'acv_inquiry', 'post_status' => 'private',
        'post_title' => $title, 'post_content' => $brief,
    ), true);
    if (is_wp_error($post_id)) acv_redirect_with_notice('error');
    $meta = array('email'=>$email,'phone'=>$phone,'country'=>$country,'company_name'=>$company,'website'=>$website,'service'=>$service,'platforms'=>implode(', ', $platforms),'target_country'=>$target,'contact_preference'=>$contact,'creative_required'=>sanitize_text_field(wp_unslash($_POST['creative_required'] ?? 'no')),'creative_brief'=>sanitize_textarea_field(wp_unslash($_POST['creative_brief'] ?? '')));
    foreach ($meta as $key => $value) update_post_meta($post_id, '_acv_'.$key, $value);
    $admin_email = get_option('admin_email');
    wp_mail($admin_email, 'New AdCraftingVerse inquiry', "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nService: {$service}\nCountry: {$country}\n\n{$brief}");
    acv_redirect_with_notice('sent');
}
add_action('admin_post_nopriv_acv_submit_inquiry', 'acv_handle_inquiry');
add_action('admin_post_acv_submit_inquiry', 'acv_handle_inquiry');

function acv_handle_register() {
    if (!isset($_POST['acv_register_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acv_register_nonce'])), 'acv_register')) acv_redirect_with_notice('security');
    if (!empty($_POST['company_website'])) acv_redirect_with_notice('invalid');
    if (!acv_limit_request('register', 3)) acv_redirect_with_notice('rate');
    $name = sanitize_text_field(wp_unslash($_POST['full_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $password = (string) wp_unslash($_POST['password'] ?? '');
    if (!$name || !is_email($email) || email_exists($email) || strlen($password) < 12) acv_redirect_with_notice('register_error');
    $username = sanitize_user(current(explode('@', $email)), true);
    if (!$username || username_exists($username)) $username = 'client_' . wp_generate_password(8, false, false);
    $user_id = wp_insert_user(array('user_login'=>$username,'user_email'=>$email,'user_pass'=>$password,'display_name'=>$name,'first_name'=>$name,'role'=>'acv_client'));
    if (is_wp_error($user_id)) acv_redirect_with_notice('register_error');
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true, is_ssl());
    acv_redirect_with_notice('registered');
}
add_action('admin_post_nopriv_acv_register', 'acv_handle_register');

function acv_handle_login() {
    if (!isset($_POST['acv_login_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acv_login_nonce'])), 'acv_login')) acv_redirect_with_notice('security');
    if (!acv_limit_request('login', 8)) acv_redirect_with_notice('rate');
    $creds = array(
        'user_login' => sanitize_text_field(wp_unslash($_POST['log'] ?? '')),
        'user_password' => (string) wp_unslash($_POST['pwd'] ?? ''),
        'remember' => true,
    );
    $user = wp_signon($creds, is_ssl());
    if (is_wp_error($user)) acv_redirect_with_notice('login_error');
    wp_safe_redirect(home_url('/client-portal/'));
    exit;
}
add_action('admin_post_nopriv_acv_login', 'acv_handle_login');

function acv_handle_logout() {
    if (!isset($_POST['acv_logout_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acv_logout_nonce'])), 'acv_logout')) acv_redirect_with_notice('security');
    wp_logout();
    wp_safe_redirect(home_url('/client-portal/'));
    exit;
}
add_action('admin_post_acv_logout', 'acv_handle_logout');

function acv_client_portal_shortcode() {
    ob_start();
    echo '<section class="acv-portal-wrap">';
    if (!empty($_GET['acv_notice'])) {
        $notice = sanitize_key(wp_unslash($_GET['acv_notice']));
        $messages = array('sent'=>'Your inquiry was received. We will review it and contact you.','security'=>'Please refresh the page and try again.','rate'=>'Too many attempts. Please wait before trying again.','missing'=>'Please complete all required fields with a valid email.','login_error'=>'Email or password was not recognised.','registered'=>'Your account is ready.','register_error'=>'Registration could not be completed. Use a new email and a password of at least 12 characters.','invalid'=>'The request could not be accepted.','error'=>'Something went wrong. Please try again.');
        if (isset($messages[$notice])) echo '<div class="acv-notice">'.esc_html($messages[$notice]).'</div>';
    }
    if (!is_user_logged_in()) {
        echo '<div class="acv-auth-grid"><div class="acv-auth-card"><span class="acv-kicker">CLIENT ACCESS</span><h2>Welcome back.</h2><p>Sign in to view your projects, quotations and payment records.</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="acv_login">';
        wp_nonce_field('acv_login','acv_login_nonce');
        echo '<label>Email or username<input name="log" required autocomplete="username"></label><label>Password<input type="password" name="pwd" required autocomplete="current-password"></label><button class="acv-button" type="submit">Sign in <span>↗</span></button></form></div>';
        echo '<div class="acv-auth-card acv-auth-secondary"><span class="acv-kicker">NEW CLIENT</span><h2>Create an account.</h2><p>Register to access your private client workspace. Use a strong password of at least 12 characters.</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="acv_register">';
        wp_nonce_field('acv_register','acv_register_nonce');
        echo '<label>Full name<input name="full_name" required autocomplete="name"></label><label>Email<input type="email" name="email" required autocomplete="email"></label><label>Password<input type="password" name="password" minlength="12" required autocomplete="new-password"></label><div class="acv-hp"><label>Company website<input name="company_website" tabindex="-1" autocomplete="off"></label></div><button class="acv-button acv-button-ghost" type="submit">Create account <span>↗</span></button></form></div></div>';
    } else {
        $user = wp_get_current_user();
        echo '<div class="acv-portal-head"><div><span class="acv-kicker">PRIVATE WORKSPACE</span><h2>Welcome, '.esc_html($user->display_name).'.</h2><p>Your project information is visible only to your account.</p></div><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="acv_logout">';
        wp_nonce_field('acv_logout','acv_logout_nonce');
        echo '<button class="acv-button acv-button-ghost" type="submit">Log out</button></form></div>';
        $sections = array('acv_project'=>'Projects','acv_quote'=>'Quotations','acv_payment'=>'Payments');
        foreach ($sections as $type=>$label) {
            $items = get_posts(array('post_type'=>$type,'post_status'=>array('publish','private'),'author'=>$user->ID,'numberposts'=>50,'orderby'=>'date','order'=>'DESC'));
            echo '<div class="acv-portal-section"><div class="acv-section-title"><h3>'.esc_html($label).'</h3><span>'.count($items).' records</span></div>';
            if (!$items) echo '<p class="acv-empty">No '.esc_html(strtolower($label)).' have been added yet. Your agency contact will update this space when there is news.</p>';
            foreach ($items as $item) {
                echo '<article class="acv-record"><div><h4>'.esc_html($item->post_title).'</h4><p>'.esc_html(wp_trim_words(wp_strip_all_tags($item->post_content),24)).'</p></div><div class="acv-record-meta">';
                if ($type==='acv_project') echo '<span>'.esc_html(get_post_meta($item->ID,'_acv_status',true) ?: 'In progress').'</span>';
                if ($type==='acv_quote') echo '<strong>'.esc_html(get_post_meta($item->ID,'_acv_currency',true) ?: 'USD').' '.esc_html(get_post_meta($item->ID,'_acv_amount',true) ?: 'Pending').'</strong><span>'.esc_html(get_post_meta($item->ID,'_acv_status',true) ?: 'Under review').'</span>';
                if ($type==='acv_payment') { echo '<strong>'.esc_html(get_post_meta($item->ID,'_acv_currency',true) ?: 'USD').' '.esc_html(get_post_meta($item->ID,'_acv_amount',true) ?: '—').'</strong><span>'.esc_html(get_post_meta($item->ID,'_acv_status',true) ?: 'Pending').'</span>'; $link=get_post_meta($item->ID,'_acv_payment_link',true); if ($link) echo '<a href="'.esc_url($link).'" target="_blank" rel="noopener">Payment details ↗</a>'; }
                echo '</div></article>';
            }
            echo '</div>';
        }
    }
    echo '</section>';
    return ob_get_clean();
}
add_shortcode('acv_client_portal', 'acv_client_portal_shortcode');

function acv_add_meta_boxes() {
    foreach (array('acv_inquiry','acv_project','acv_quote','acv_payment') as $type) add_meta_box('acv_details','AdCraftingVerse Details','acv_render_meta_box',$type,'normal','high');
}
add_action('add_meta_boxes','acv_add_meta_boxes');

function acv_render_meta_box($post) {
    wp_nonce_field('acv_save_meta','acv_meta_nonce');
    $fields = array(
        'acv_inquiry'=>array('email'=>'Email','phone'=>'Phone','country'=>'Country','company_name'=>'Company','website'=>'Website','service'=>'Service','platforms'=>'Platforms','target_country'=>'Target country','contact_preference'=>'Contact preference','creative_required'=>'Creative assets required','creative_brief'=>'Creative brief'),
        'acv_project'=>array('status'=>'Status','start_date'=>'Start date','due_date'=>'Target completion'),
        'acv_quote'=>array('amount'=>'Amount','currency'=>'Currency','status'=>'Status','valid_until'=>'Valid until'),
        'acv_payment'=>array('amount'=>'Amount','currency'=>'Currency','status'=>'Status','payment_link'=>'Payment link','paid_at'=>'Paid date'),
    );
    foreach ($fields[$post->post_type] as $key=>$label) {
        $value = get_post_meta($post->ID,'_acv_'.$key,true);
        echo '<p><label style="display:block;font-weight:600;margin-bottom:5px" for="acv_'.$key.'">'.esc_html($label).'</label><input style="width:100%" id="acv_'.$key.'" name="acv_meta['.esc_attr($key).']" value="'.esc_attr($value).'"></p>';
    }
    if ($post->post_type==='acv_inquiry') {
        echo '<p><strong>Client email and contact details are private. Do not copy them into public posts.</strong></p>';
    } else {
        echo '<p>Assign the post Author to the relevant client account. That account will see this record in the Client Portal.</p>';
    }
}
function acv_save_meta($post_id) {
    if (!isset($_POST['acv_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['acv_meta_nonce'])),'acv_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post',$post_id)) return;
    $type=get_post_type($post_id);
    $allowed=array('acv_inquiry'=>array('email','phone','country','company_name','website','service','platforms','target_country','contact_preference'),'acv_project'=>array('status','start_date','due_date'),'acv_quote'=>array('amount','currency','status','valid_until'),'acv_payment'=>array('amount','currency','status','payment_link','paid_at'));
    if (empty($allowed[$type]) || empty($_POST['acv_meta']) || !is_array($_POST['acv_meta'])) return;
    foreach ($allowed[$type] as $key) {
        if (!isset($_POST['acv_meta'][$key])) continue;
        $value=wp_unslash($_POST['acv_meta'][$key]);
        if (in_array($key,array('website','payment_link'),true)) $value=esc_url_raw($value);
        elseif ($key==='email') $value=sanitize_email($value);
        else $value=sanitize_text_field($value);
        update_post_meta($post_id,'_acv_'.$key,$value);
    }
}
add_action('save_post','acv_save_meta');
