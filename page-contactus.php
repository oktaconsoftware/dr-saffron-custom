<?php
/**
 * Dr. Saffron — Contact Us page template.
 * Automatically used for the WordPress page with the slug "contactus".
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$ds_contact_css_path = get_theme_file_path( '/assets/css/contactus.css' );
$ds_contact_css_uri  = get_theme_file_uri( '/assets/css/contactus.css' );
$ds_contact_css_ver  = file_exists( $ds_contact_css_path ) ? (string) filemtime( $ds_contact_css_path ) : (string) wp_get_theme()->get( 'Version' );
wp_enqueue_style( 'dr-saffron-contactus', $ds_contact_css_uri, array(), $ds_contact_css_ver );

$ds_contact_turnstile_enabled = defined( 'DS_TURNSTILE_SITE_KEY' ) && defined( 'DS_TURNSTILE_SECRET_KEY' ) && DS_TURNSTILE_SITE_KEY && DS_TURNSTILE_SECRET_KEY;
if ( $ds_contact_turnstile_enabled ) {
    wp_enqueue_script(
        'cloudflare-turnstile',
        'https://challenges.cloudflare.com/turnstile/v0/api.js',
        array(),
        null,
        true
    );
}

$ds_contact_errors = array();
$ds_contact_old    = array(
    'name'    => '',
    'phone'   => '',
    'email'   => '',
    'comment' => '',
);

// Process this page's form before rendering the theme header.
if ( 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['ds_contact_submit'] ) ) {
    $ds_contact_old['name']    = isset( $_POST['ds_contact_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ds_contact_name'] ) ) : '';
    $ds_contact_old['phone']   = isset( $_POST['ds_contact_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['ds_contact_phone'] ) ) : '';
    $ds_contact_old['email']   = isset( $_POST['ds_contact_email'] ) ? sanitize_email( wp_unslash( $_POST['ds_contact_email'] ) ) : '';
    $ds_contact_old['comment'] = isset( $_POST['ds_contact_comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ds_contact_comment'] ) ) : '';

    $ds_contact_nonce = isset( $_POST['ds_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ds_contact_nonce'] ) ) : '';

    if ( ! wp_verify_nonce( $ds_contact_nonce, 'ds_contact_form' ) ) {
        $ds_contact_errors[] = 'Your form session expired. Please refresh the page and try again.';
    }

    // Honeypot: normal visitors never see or fill this field.
    $ds_contact_honeypot = isset( $_POST['ds_contact_website'] ) ? sanitize_text_field( wp_unslash( $_POST['ds_contact_website'] ) ) : '';
    if ( '' !== $ds_contact_honeypot ) {
        $ds_contact_errors[] = 'We could not verify your submission. Please try again.';
    }

    if ( '' === $ds_contact_old['name'] || strlen( $ds_contact_old['name'] ) < 2 ) {
        $ds_contact_errors[] = 'Please enter your name.';
    }

    if ( ! preg_match( '/^[0-9+().\s-]{7,25}$/', $ds_contact_old['phone'] ) ) {
        $ds_contact_errors[] = 'Please enter a valid phone number.';
    }

    if ( ! is_email( $ds_contact_old['email'] ) ) {
        $ds_contact_errors[] = 'Please enter a valid email address.';
    }

    if ( '' === trim( $ds_contact_old['comment'] ) || strlen( $ds_contact_old['comment'] ) < 5 ) {
        $ds_contact_errors[] = 'Please tell us how we can help.';
    }

    // Cloudflare Turnstile is optional. It becomes active only after both keys are configured in wp-config.php.
    if ( $ds_contact_turnstile_enabled && empty( $ds_contact_errors ) ) {
        $ds_contact_token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
        if ( '' === $ds_contact_token ) {
            $ds_contact_errors[] = 'Please complete the security verification.';
        } else {
            $ds_contact_verify = wp_remote_post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                array(
                    'timeout' => 10,
                    'body'    => array(
                        'secret'   => DS_TURNSTILE_SECRET_KEY,
                        'response' => $ds_contact_token,
                        'remoteip' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
                    ),
                )
            );

            $ds_contact_verified = false;
            if ( ! is_wp_error( $ds_contact_verify ) ) {
                $ds_contact_verify_body = json_decode( wp_remote_retrieve_body( $ds_contact_verify ), true );
                $ds_contact_verified    = is_array( $ds_contact_verify_body ) && ! empty( $ds_contact_verify_body['success'] );
            }

            if ( ! $ds_contact_verified ) {
                $ds_contact_errors[] = 'Security verification failed. Please try again.';
            }
        }
    }

    if ( empty( $ds_contact_errors ) ) {
        $ds_contact_to      = 'info@drsaffron.in';
        $ds_contact_subject = sprintf( 'Website enquiry from %s', $ds_contact_old['name'] );
        $ds_contact_message = "New contact enquiry from the Dr. Saffron website.\n\n";
        $ds_contact_message .= 'Name: ' . $ds_contact_old['name'] . "\n";
        $ds_contact_message .= 'Phone: ' . $ds_contact_old['phone'] . "\n";
        $ds_contact_message .= 'Email: ' . $ds_contact_old['email'] . "\n\n";
        $ds_contact_message .= "Message:\n" . $ds_contact_old['comment'] . "\n";

        $ds_contact_headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $ds_contact_old['name'] . ' <' . $ds_contact_old['email'] . '>',
        );

        if ( wp_mail( $ds_contact_to, $ds_contact_subject, $ds_contact_message, $ds_contact_headers ) ) {
            $ds_contact_success_url = add_query_arg( 'contact', 'sent', get_permalink() );
            wp_safe_redirect( $ds_contact_success_url );
            exit;
        }

        $ds_contact_errors[] = 'Your message could not be sent right now. Please email info@drsaffron.in or call us directly.';
    }
}

$ds_contact_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';

get_header();
?>

<main id="ds-contact-page" class="ds-contact-page">
    <div class="ds-contact-shell">
        <nav class="ds-contact-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Contact Us</span>
        </nav>

        <header class="ds-contact-heading">
            <span class="ds-contact-eyebrow">WE'RE HERE FOR YOU</span>
            <h1>Let's talk about <em>your skincare.</em></h1>
            <p>Have a question about an order, a product or your skincare routine? Send us a message. We'd love to hear from you.</p>
        </header>

        <div class="ds-contact-layout">
            <section class="ds-contact-form-card" aria-labelledby="ds-contact-form-title">
                <div class="ds-contact-card-heading">
                    <span class="ds-contact-eyebrow">SEND US AN EMAIL</span>
                    <h2 id="ds-contact-form-title">Ask us anything.<br><em>We're here to help.</em></h2>
                    <p>Complete the form and our team will get back to you within 20–36 hours.</p>
                </div>

                <?php if ( 'sent' === $ds_contact_status ) : ?>
                    <div class="ds-contact-notice ds-contact-success" role="status">
                        <strong>Thank you for reaching out.</strong>
                        <span>Your message has been sent to our team. We'll be in touch soon.</span>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $ds_contact_errors ) ) : ?>
                    <div class="ds-contact-notice ds-contact-error" role="alert">
                        <strong>Please check your details.</strong>
                        <ul>
                            <?php foreach ( $ds_contact_errors as $ds_contact_error ) : ?>
                                <li><?php echo esc_html( $ds_contact_error ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form class="ds-contact-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
                    <?php wp_nonce_field( 'ds_contact_form', 'ds_contact_nonce' ); ?>

                    <div class="ds-contact-honeypot" aria-hidden="true">
                        <label for="ds-contact-website">Leave this field empty</label>
                        <input type="text" id="ds-contact-website" name="ds_contact_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="ds-contact-field">
                        <label for="ds-contact-name">Name <span>*</span></label>
                        <input type="text" id="ds-contact-name" name="ds_contact_name" value="<?php echo esc_attr( $ds_contact_old['name'] ); ?>" placeholder="Your full name" autocomplete="name" required>
                    </div>

                    <div class="ds-contact-form-row">
                        <div class="ds-contact-field">
                            <label for="ds-contact-phone">Phone <span>*</span></label>
                            <input type="tel" id="ds-contact-phone" name="ds_contact_phone" value="<?php echo esc_attr( $ds_contact_old['phone'] ); ?>" placeholder="+91 00000 00000" autocomplete="tel" inputmode="tel" required>
                        </div>
                        <div class="ds-contact-field">
                            <label for="ds-contact-email">Email Address <span>*</span></label>
                            <input type="email" id="ds-contact-email" name="ds_contact_email" value="<?php echo esc_attr( $ds_contact_old['email'] ); ?>" placeholder="you@example.com" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="ds-contact-field">
                        <label for="ds-contact-comment">Comment <span>*</span></label>
                        <textarea id="ds-contact-comment" name="ds_contact_comment" rows="6" placeholder="Tell us how we can help..." required><?php echo esc_textarea( $ds_contact_old['comment'] ); ?></textarea>
                    </div>

                    <?php if ( $ds_contact_turnstile_enabled ) : ?>
                        <div class="ds-contact-turnstile">
                            <div class="cf-turnstile" data-sitekey="<?php echo esc_attr( DS_TURNSTILE_SITE_KEY ); ?>" data-theme="light"></div>
                        </div>
                    <?php endif; ?>

                    <button type="submit" name="ds_contact_submit" value="1" class="ds-contact-submit">
                        Send Message <span aria-hidden="true">→</span>
                    </button>
                    <p class="ds-contact-form-note">Fields marked with * are required.</p>
                </form>
            </section>

            <aside class="ds-contact-info" aria-label="Contact information">
                <section class="ds-contact-live-card">
                    <span class="ds-contact-icon" aria-hidden="true">✦</span>
                    <span class="ds-contact-eyebrow">LIVE HELP</span>
                    <h2>Need a hand<br><em>right away?</em></h2>
                    <p>For immediate assistance, call our customer care team. If we're unavailable, leave us a message and we'll get back to you within 20–36 hours.</p>
                    <a class="ds-contact-call-button" href="tel:+919325855012">Call Customer Care <span aria-hidden="true">↗</span></a>
                </section>

                <section class="ds-contact-details-card">
                    <div class="ds-contact-detail">
                        <span class="ds-contact-detail-icon" aria-hidden="true">☎</span>
                        <div>
                            <span class="ds-contact-detail-label">TEXT / CALL</span>
                            <a href="tel:+919325855012">+91 9325855012</a>
                        </div>
                    </div>
                    <div class="ds-contact-detail">
                        <span class="ds-contact-detail-icon" aria-hidden="true">✉</span>
                        <div>
                            <span class="ds-contact-detail-label">EMAIL US</span>
                            <a href="mailto:info@drsaffron.in">info@drsaffron.in</a>
                        </div>
                    </div>
                    <div class="ds-contact-detail">
                        <span class="ds-contact-detail-icon" aria-hidden="true">⌖</span>
                        <div>
                            <span class="ds-contact-detail-label">OUR ADDRESS</span>
                            <address>RS NO 705/4,<br>PI NO 3, Samrat Colony,<br>Mangalwar Peth, Kolhapur – 416012</address>
                        </div>
                    </div>
                    <div class="ds-contact-hours">
                        <span class="ds-contact-detail-label">OPENING HOURS</span>
                        <div><span>Monday – Saturday</span><strong>9:00 AM – 10:00 PM</strong></div>
                        <div><span>Sunday</span><strong>10:00 AM – 6:00 PM</strong></div>
                    </div>
                </section>
            </aside>
        </div>

        <section class="ds-contact-bottom-note" aria-label="Customer care note">
            <span>DR. SAFFRON CUSTOMER CARE</span>
            <p>Thoughtful care doesn't end at checkout. We're here to help you feel confident at every step.</p>
        </section>
    </div>
</main>
<style>
    /* Dr. Saffron Contact Us â€” premium, responsive contact experience */
.ds-contact-page {
    --dsc-violet: #6D28D9;
    --dsc-violet-hover: #5B21B6;
    --dsc-plum: #2E1065;
    --dsc-orchid: #E9D5FF;
    --dsc-lavender: #C084FC;
    --dsc-bg: #FAF7FF;
    --dsc-text: #342344;
    --dsc-muted: #78658C;
    --dsc-border: #E9DDF5;
    background: #fff;
    color: var(--dsc-text);
    font-family: Manrope, Arial, sans-serif;
    padding: 0 24px 80px;
}
.ds-contact-page *, .ds-contact-page *::before, .ds-contact-page *::after { box-sizing: border-box; }
.ds-contact-page a { text-decoration: none; }
.ds-contact-shell { width: min(1240px, 100%); margin: 0 auto; }
.ds-contact-breadcrumb { display:flex; gap:10px; align-items:center; padding:22px 0 0; color:var(--dsc-muted); font-size:12px; }
.ds-contact-breadcrumb a { color:var(--dsc-muted); }
.ds-contact-breadcrumb a:hover { color:var(--dsc-violet); }
.ds-contact-heading { max-width:760px; margin:0 auto; padding:64px 0 54px; text-align:center; }
.ds-contact-eyebrow { display:block; margin:0 0 14px; color:var(--dsc-violet); font-size:10px; font-weight:800; letter-spacing:2px; line-height:1.5; text-transform:uppercase; }
.ds-contact-heading h1, .ds-contact-card-heading h2, .ds-contact-live-card h2 { margin:0; color:var(--dsc-plum); font-family:"DM Serif Display", Georgia, serif; font-size:clamp(38px, 5vw, 58px); font-weight:400; line-height:1.08; letter-spacing:-.7px; }
.ds-contact-heading h1 em, .ds-contact-card-heading h2 em, .ds-contact-live-card h2 em { color:var(--dsc-violet); font-weight:400; }
.ds-contact-heading > p { max-width:620px; margin:18px auto 0; color:var(--dsc-muted); font-size:15px; line-height:1.85; }
.ds-contact-layout { display:grid; grid-template-columns:minmax(0, 1.25fr) minmax(330px, .75fr); align-items:start; gap:28px; }
.ds-contact-form-card, .ds-contact-details-card { border:1px solid var(--dsc-border); border-radius:18px; background:#fff; box-shadow:0 14px 45px rgba(46,16,101,.045); }
.ds-contact-form-card { padding:clamp(26px, 4vw, 48px); }
.ds-contact-card-heading { margin-bottom:30px; }
.ds-contact-card-heading .ds-contact-eyebrow { margin-bottom:13px; }
.ds-contact-card-heading h2 { font-size:clamp(32px, 3.6vw, 43px); }
.ds-contact-card-heading > p { margin:13px 0 0; color:var(--dsc-muted); font-size:13px; line-height:1.8; }
.ds-contact-form { display:flex; flex-direction:column; gap:20px; }
.ds-contact-form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.ds-contact-field { display:flex; flex-direction:column; gap:9px; min-width:0; }
.ds-contact-field label { color:var(--dsc-text); font-size:12px; font-weight:800; }
.ds-contact-field label span { color:#B42318; }
.ds-contact-field input, .ds-contact-field textarea { display:block; width:100%; min-width:0; border:1px solid #E5D9F0; border-radius:8px; background:#fff; color:var(--dsc-text); padding:14px 15px; font:400 13px/1.5 Manrope, Arial, sans-serif; outline:none; box-shadow:none; transition:border-color .2s ease, box-shadow .2s ease; }
.ds-contact-field input { min-height:49px; }
.ds-contact-field textarea { min-height:150px; resize:vertical; }
.ds-contact-field input::placeholder, .ds-contact-field textarea::placeholder { color:#A99CB5; }
.ds-contact-field input:focus, .ds-contact-field textarea:focus { border-color:var(--dsc-violet); box-shadow:0 0 0 3px rgba(109,40,217,.09); }
.ds-contact-submit { display:inline-flex; width:max-content; min-width:175px; align-items:center; justify-content:center; gap:24px; border:1px solid var(--dsc-violet); border-radius:8px; background:var(--dsc-violet); color:#fff; padding:14px 20px; font:800 13px Manrope, Arial, sans-serif; cursor:pointer; transition:background .2s ease, transform .2s ease; }
.ds-contact-submit:hover { border-color:var(--dsc-violet-hover); background:var(--dsc-violet-hover); color:#fff; transform:translateY(-1px); }
.ds-contact-submit span { font-size:18px; }
.ds-contact-form-note { margin:-10px 0 0; color:var(--dsc-muted); font-size:11px; }
.ds-contact-honeypot { position:absolute !important; left:-10000px !important; width:1px !important; height:1px !important; overflow:hidden !important; }
.ds-contact-turnstile { min-height:65px; }
.ds-contact-notice { margin:0 0 22px; padding:15px 17px; border-radius:9px; font-size:13px; line-height:1.6; }
.ds-contact-notice strong, .ds-contact-notice span { display:block; }
.ds-contact-success { border:1px solid #B7E4C7; background:#F0FFF4; color:#176B3A; }
.ds-contact-error { border:1px solid #F3C1C1; background:#FFF5F5; color:#9B2525; }
.ds-contact-error ul { margin:8px 0 0 18px; padding:0; }
.ds-contact-info { display:flex; flex-direction:column; gap:18px; }
.ds-contact-live-card { position:relative; overflow:hidden; border-radius:18px; background:var(--dsc-plum); color:#fff; padding:32px; }
.ds-contact-live-card::after { content:"S"; position:absolute; right:12px; top:0; color:rgba(255,255,255,.055); font:180px/1 "DM Serif Display", Georgia, serif; pointer-events:none; }
.ds-contact-live-card > * { position:relative; z-index:1; }
.ds-contact-icon { display:flex; width:38px; height:38px; align-items:center; justify-content:center; margin-bottom:22px; border:1px solid rgba(255,255,255,.25); border-radius:50%; color:#E9D5FF; font-size:18px; }
.ds-contact-live-card .ds-contact-eyebrow { color:#D8B7FF; }
.ds-contact-live-card h2 { color:#fff; font-size:36px; }
.ds-contact-live-card h2 em { color:#D8B7FF; }
.ds-contact-live-card > p { margin:15px 0 22px; color:rgba(255,255,255,.76); font-size:12px; line-height:1.9; }
.ds-contact-call-button { display:inline-flex; align-items:center; justify-content:center; gap:22px; min-height:44px; padding:0 17px; border:1px solid #fff; border-radius:7px; background:#fff; color:var(--dsc-plum) !important; font-size:12px; font-weight:800; }
.ds-contact-call-button:hover { background:var(--dsc-orchid); border-color:var(--dsc-orchid); }
.ds-contact-details-card { padding:10px 25px; }
.ds-contact-detail { display:flex; align-items:flex-start; gap:15px; padding:19px 0; border-bottom:1px solid var(--dsc-border); }
.ds-contact-detail-icon { display:flex; flex:0 0 38px; width:38px; height:38px; align-items:center; justify-content:center; border-radius:10px; background:var(--dsc-bg); color:var(--dsc-violet); font-size:17px; }
.ds-contact-detail-label { display:block; margin:0 0 6px; color:var(--dsc-muted); font-size:9px; font-weight:800; letter-spacing:1.5px; }
.ds-contact-detail a { color:var(--dsc-plum); font-size:13px; font-weight:800; overflow-wrap:anywhere; }
.ds-contact-detail a:hover { color:var(--dsc-violet); }
.ds-contact-detail address { color:var(--dsc-text); font-size:12px; font-style:normal; line-height:1.8; }
.ds-contact-hours { padding:20px 0 16px; }
.ds-contact-hours > .ds-contact-detail-label { margin-bottom:12px; }
.ds-contact-hours > div { display:flex; justify-content:space-between; gap:12px; padding:7px 0; color:var(--dsc-muted); font-size:11px; }
.ds-contact-hours strong { color:var(--dsc-text); font-size:11px; font-weight:800; text-align:right; }
.ds-contact-bottom-note { margin-top:42px; padding:23px 28px; border-top:1px solid var(--dsc-border); border-bottom:1px solid var(--dsc-border); text-align:center; }
.ds-contact-bottom-note span { color:var(--dsc-violet); font-size:9px; font-weight:800; letter-spacing:1.8px; }
.ds-contact-bottom-note p { margin:8px 0 0; color:var(--dsc-muted); font:20px/1.4 "DM Serif Display", Georgia, serif; }
@media (max-width: 900px) { .ds-contact-layout { grid-template-columns:minmax(0,1fr) minmax(280px,.8fr); gap:18px; } .ds-contact-form-card { padding:27px; } .ds-contact-live-card { padding:26px; } .ds-contact-details-card { padding:8px 20px; } }
@media (max-width: 700px) { .ds-contact-page { padding:0 16px 55px; } .ds-contact-heading { padding:45px 0 34px; } .ds-contact-heading h1 { font-size:42px; } .ds-contact-heading > p { font-size:13px; } .ds-contact-layout { grid-template-columns:1fr; gap:18px; } .ds-contact-form-card { padding:23px 19px; border-radius:14px; } .ds-contact-form-row { grid-template-columns:1fr; gap:18px; } .ds-contact-live-card { padding:27px 23px; } .ds-contact-details-card { padding:8px 19px; } .ds-contact-bottom-note { margin-top:30px; padding:20px 10px; } .ds-contact-bottom-note p { font-size:18px; } }
@media (prefers-reduced-motion: reduce) { .ds-contact-page *, .ds-contact-page *::before, .ds-contact-page *::after { animation-duration:.01ms !important; transition-duration:.01ms !important; scroll-behavior:auto !important; } }
</style>

<?php get_footer(); ?>
