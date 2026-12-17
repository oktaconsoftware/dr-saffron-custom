<?php
/**
 * Template Name: Dr. Saffron — Contact Us
 * Template Post Type: page
 *
 * Add this file to the active theme root and assign the
 * "Dr. Saffron — Contact Us" template to the Contact page.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$ds_contact_status = '';

/* Handle the contact form on this page. */
if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['ds_contact_form_submit'] ) ) {
    $nonce = isset( $_POST['ds_contact_nonce'] )
        ? sanitize_text_field( wp_unslash( $_POST['ds_contact_nonce'] ) )
        : '';

    if ( ! wp_verify_nonce( $nonce, 'ds_contact_form_action' ) ) {
        $ds_contact_status = 'error';
    } else {
        $honeypot = isset( $_POST['ds_contact_website'] )
            ? sanitize_text_field( wp_unslash( $_POST['ds_contact_website'] ) )
            : '';

        $name = isset( $_POST['ds_contact_name'] )
            ? sanitize_text_field( wp_unslash( $_POST['ds_contact_name'] ) )
            : '';
        $email = isset( $_POST['ds_contact_email'] )
            ? sanitize_email( wp_unslash( $_POST['ds_contact_email'] ) )
            : '';
        $phone = isset( $_POST['ds_contact_phone'] )
            ? sanitize_text_field( wp_unslash( $_POST['ds_contact_phone'] ) )
            : '';
        $subject = isset( $_POST['ds_contact_subject'] )
            ? sanitize_text_field( wp_unslash( $_POST['ds_contact_subject'] ) )
            : 'Website enquiry';
        $message = isset( $_POST['ds_contact_message'] )
            ? sanitize_textarea_field( wp_unslash( $_POST['ds_contact_message'] ) )
            : '';

        if ( '' !== $honeypot ) {
            // Silently reject automated submissions.
            $ds_contact_status = 'sent';
        } elseif ( '' === $name || ! is_email( $email ) || '' === $message ) {
            $ds_contact_status = 'invalid';
        } else {
            $to      = 'info@drsaffron.in';
            $mail_subject = '[Dr. Saffron Website] ' . ( '' !== $subject ? $subject : 'New enquiry' );
            $mail_body = "A new enquiry has been submitted through the Dr. Saffron website.\n\n";
            $mail_body .= 'Name: ' . $name . "\n";
            $mail_body .= 'Email: ' . $email . "\n";
            $mail_body .= 'Phone: ' . ( '' !== $phone ? $phone : 'Not provided' ) . "\n\n";
            $mail_body .= "Message:\n" . $message . "\n";

            $headers = array(
                'Content-Type: text/plain; charset=UTF-8',
                'Reply-To: ' . $name . ' <' . $email . '>',
            );

            $sent = wp_mail( $to, $mail_subject, $mail_body, $headers );
            $ds_contact_status = $sent ? 'sent' : 'error';
        }
    }
}

$ds_contact_phone_display = '+91 9325855012';
$ds_contact_phone_link    = '+919325855012';
$ds_contact_email         = 'info@drsaffron.in';
$ds_contact_address       = array(
    'RS NO 705/4,',
    'PI NO 3, Samrat Colony,',
    'Mangalwar Peth, Kolhapur – 416012',
);
$ds_contact_map_query = rawurlencode( 'RS NO 705/4, PI NO 3, Samrat Colony, Mangalwar Peth, Kolhapur 416012' );
$ds_contact_map_url   = 'https://www.google.com/maps/search/?api=1&query=' . $ds_contact_map_query;

get_header();
?>

<main id="ds-contact-page">
    <style id="ds-contact-page-css">
        #ds-contact-page {
            --ds-contact-purple: #5B40A1;
            --ds-contact-purple-dark: #49327F;
            --ds-contact-lavender: #EDECFA;
            --ds-contact-lavender-soft: #F7F5FC;
            --ds-contact-ink: #342344;
            --ds-contact-muted: #78658C;
            --ds-contact-gold: #D4A43A;
            --ds-contact-line: #DCD5EC;
            width: 100%;
            overflow: hidden;
            background: #fff;
            color: var(--ds-contact-ink);
            font-family: "Avenir Next", Avenir, sans-serif;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        #ds-contact-page *,
        #ds-contact-page *::before,
        #ds-contact-page *::after { box-sizing: border-box; }
        #ds-contact-page a { color: inherit; }
        #ds-contact-page .ds-contact-shell {
            width: min(1180px, calc(100% - 64px));
            margin-inline: auto;
        }
        #ds-contact-page .ds-contact-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ds-contact-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .2em;
            line-height: 1.5;
            text-transform: uppercase;
        }
        #ds-contact-page .ds-contact-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ds-contact-gold);
            content: "";
        }
        #ds-contact-page .ds-contact-display {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(43px, 6vw, 76px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.02;
        }
        #ds-contact-page .ds-contact-display em {
            color: var(--ds-contact-purple);
            font-weight: 400;
        }
        #ds-contact-page .ds-contact-lead {
            max-width: 570px;
            margin: 19px 0 0;
            color: var(--ds-contact-muted);
            font-size: 13px;
            line-height: 1.95;
        }
        #ds-contact-page .ds-contact-hero {
            position: relative;
            padding: clamp(58px, 8vw, 100px) 0 clamp(60px, 7vw, 86px);
            background: var(--ds-contact-lavender);
        }
        #ds-contact-page .ds-contact-hero::after {
            position: absolute;
            right: -150px;
            bottom: -220px;
            width: 470px;
            height: 470px;
            border: 1px solid rgba(91,64,161,.14);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-contact-page .ds-contact-hero-inner {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 35px;
        }
        #ds-contact-page .ds-contact-hero-copy { max-width: 720px; }
        #ds-contact-page .ds-contact-hero-note {
            max-width: 205px;
            padding-bottom: 5px;
            color: var(--ds-contact-muted);
            font-size: 10px;
            line-height: 1.8;
        }
        #ds-contact-page .ds-contact-hero-note span {
            display: block;
            margin-bottom: 8px;
            color: var(--ds-contact-purple);
            font-size: 9px;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        /* Main contact area */
        #ds-contact-page .ds-contact-main {
            position: relative;
            padding: clamp(54px, 7vw, 88px) 0 clamp(64px, 8vw, 100px);
            background: #fff;
        }
        #ds-contact-page .ds-contact-grid {
            display: grid;
            grid-template-columns: minmax(260px, .78fr) minmax(0, 1.22fr);
            align-items: start;
            gap: clamp(34px, 6vw, 82px);
        }
        #ds-contact-page .ds-contact-info-title {
            margin: 17px 0 12px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(29px, 3vw, 39px);
            font-weight: 400;
            letter-spacing: -.035em;
            line-height: 1.12;
        }
        #ds-contact-page .ds-contact-info-copy {
            max-width: 370px;
            margin: 0 0 29px;
            color: var(--ds-contact-muted);
            font-size: 12px;
            line-height: 1.9;
        }
        #ds-contact-page .ds-contact-detail {
            display: grid;
            grid-template-columns: 43px minmax(0, 1fr);
            align-items: start;
            gap: 14px;
            padding: 18px 0;
            border-top: 1px solid var(--ds-contact-line);
        }
        #ds-contact-page .ds-contact-detail:last-of-type {
            border-bottom: 1px solid var(--ds-contact-line);
        }
        #ds-contact-page .ds-contact-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 50%;
            background: var(--ds-contact-lavender);
            color: var(--ds-contact-purple);
        }
        #ds-contact-page .ds-contact-icon svg {
            width: 18px;
            height: 18px;
        }
        #ds-contact-page .ds-contact-detail-label {
            display: block;
            margin: 1px 0 6px;
            color: var(--ds-contact-muted);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .15em;
            text-transform: uppercase;
        }
        #ds-contact-page .ds-contact-detail-value {
            display: inline-block;
            color: var(--ds-contact-ink);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.8;
            text-decoration: none;
            overflow-wrap: anywhere;
            transition: color .2s ease;
        }
        #ds-contact-page .ds-contact-detail-value:hover { color: var(--ds-contact-purple); }
        #ds-contact-page .ds-contact-address {
            display: block;
            color: var(--ds-contact-ink);
            font-size: 12px;
            line-height: 1.85;
        }
        #ds-contact-page .ds-contact-map-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 8px;
            color: var(--ds-contact-purple);
            font-size: 10px;
            font-weight: 500;
            text-decoration: none;
        }
        #ds-contact-page .ds-contact-map-link:hover { color: var(--ds-contact-purple-dark); }

        /* Contact form */
        #ds-contact-page .ds-contact-form-wrap {
            padding: clamp(22px, 4vw, 42px);
            background: var(--ds-contact-lavender-soft);
        }
        #ds-contact-page .ds-contact-form-heading {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 3vw, 37px);
            font-weight: 400;
            letter-spacing: -.035em;
            line-height: 1.15;
        }
        #ds-contact-page .ds-contact-form-intro {
            margin: 10px 0 25px;
            color: var(--ds-contact-muted);
            font-size: 11px;
            line-height: 1.8;
        }
        #ds-contact-page .ds-contact-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px 15px;
        }
        #ds-contact-page .ds-contact-field { min-width: 0; }
        #ds-contact-page .ds-contact-field--full { grid-column: 1 / -1; }
        #ds-contact-page .ds-contact-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--ds-contact-ink);
            font-size: 10px;
            font-weight: 500;
            letter-spacing: .02em;
        }
        #ds-contact-page .ds-contact-field input,
        #ds-contact-page .ds-contact-field textarea {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 12px 14px;
            border: 1px solid #DED7EB;
            border-radius: 0;
            outline: none;
            background: #fff;
            color: var(--ds-contact-ink);
            font: 400 12px/1.5 "Avenir Next", Avenir, sans-serif;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        #ds-contact-page .ds-contact-field textarea {
            min-height: 138px;
            resize: vertical;
        }
        #ds-contact-page .ds-contact-field input::placeholder,
        #ds-contact-page .ds-contact-field textarea::placeholder { color: #A398B2; }
        #ds-contact-page .ds-contact-field input:focus,
        #ds-contact-page .ds-contact-field textarea:focus {
            border-color: var(--ds-contact-purple);
            box-shadow: 0 0 0 3px rgba(91,64,161,.09);
        }
        #ds-contact-page .ds-contact-submit {
            display: inline-flex;
            min-height: 47px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 19px;
            padding: 0 23px;
            border: 1px solid var(--ds-contact-purple);
            border-radius: 999px;
            background: var(--ds-contact-purple);
            color: #fff;
            font: 500 10px/1 "Avenir Next", Avenir, sans-serif;
            letter-spacing: .1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease, transform .2s ease;
        }
        #ds-contact-page .ds-contact-submit:hover {
            transform: translateY(-2px);
            border-color: var(--ds-contact-purple-dark);
            background: var(--ds-contact-purple-dark);
        }
        #ds-contact-page .ds-contact-submit svg { width: 15px; height: 15px; }
        #ds-contact-page .ds-contact-alert {
            margin: 0 0 20px;
            padding: 12px 14px;
            border-left: 3px solid var(--ds-contact-purple);
            background: #fff;
            color: var(--ds-contact-ink);
            font-size: 11px;
            line-height: 1.7;
        }
        #ds-contact-page .ds-contact-alert--error { border-left-color: #B94B54; }
        #ds-contact-page .ds-contact-honeypot {
            position: absolute !important;
            left: -9999px !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
        }

        /* Closing strip */
        #ds-contact-page .ds-contact-bottom {
            padding: 27px 0;
            background: var(--ds-contact-lavender);
        }
        #ds-contact-page .ds-contact-bottom-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        #ds-contact-page .ds-contact-bottom-text {
            margin: 0;
            color: var(--ds-contact-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(20px, 2.6vw, 29px);
            font-weight: 400;
            letter-spacing: -.025em;
        }
        #ds-contact-page .ds-contact-bottom-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 0 18px;
            border: 1px solid var(--ds-contact-purple);
            border-radius: 999px;
            color: var(--ds-contact-purple);
            font-size: 10px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease;
        }
        #ds-contact-page .ds-contact-bottom-link:hover {
            background: var(--ds-contact-purple);
            color: #fff;
        }
        #ds-contact-page a:focus-visible,
        #ds-contact-page button:focus-visible,
        #ds-contact-page input:focus-visible,
        #ds-contact-page textarea:focus-visible {
            outline: 3px solid rgba(91,64,161,.22);
            outline-offset: 3px;
        }

        @media (max-width: 820px) {
            #ds-contact-page .ds-contact-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 38px;
            }
            #ds-contact-page .ds-contact-info-copy { max-width: 560px; }
            #ds-contact-page .ds-contact-hero-note { max-width: 165px; }
        }
        @media (max-width: 600px) {
            #ds-contact-page .ds-contact-shell { width: calc(100% - 36px); }
            #ds-contact-page .ds-contact-hero {
                padding: 56px 0 58px;
            }
            #ds-contact-page .ds-contact-hero-inner {
                display: block;
            }
            #ds-contact-page .ds-contact-display { font-size: clamp(43px, 13vw, 61px); }
            #ds-contact-page .ds-contact-lead { margin-top: 15px; font-size: 12px; }
            #ds-contact-page .ds-contact-hero-note {
                max-width: none;
                margin-top: 22px;
                padding: 13px 0 0;
                border-top: 1px solid rgba(91,64,161,.17);
            }
            #ds-contact-page .ds-contact-main { padding: 52px 0 62px; }
            #ds-contact-page .ds-contact-form-wrap { padding: 23px 17px; }
            #ds-contact-page .ds-contact-form-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; }
            #ds-contact-page .ds-contact-field--full { grid-column: auto; }
            #ds-contact-page .ds-contact-submit { width: 100%; }
            #ds-contact-page .ds-contact-bottom-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            #ds-contact-page *,
            #ds-contact-page *::before,
            #ds-contact-page *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>

    <section class="ds-contact-hero" aria-labelledby="ds-contact-title">
        <div class="ds-contact-shell ds-contact-hero-inner">
            <div class="ds-contact-hero-copy">
                <span class="ds-contact-eyebrow">DR. SAFFRON · WE'RE HERE TO HELP</span>
                <h1 class="ds-contact-display" id="ds-contact-title">Let's talk about<br><em>your skincare.</em></h1>
                <p class="ds-contact-lead">
                    Have a question about a product, your order or choosing the right essentials?
                    Reach out to us by phone, email or the contact form. We'd be happy to hear from you.
                </p>
            </div>
            <div class="ds-contact-hero-note">
                <span>Get in touch</span>
                Your questions and feedback help us make your Dr. Saffron experience better.
            </div>
        </div>
    </section>

    <section class="ds-contact-main" aria-label="Contact Dr. Saffron">
        <div class="ds-contact-shell ds-contact-grid">
            <div class="ds-contact-information">
                <span class="ds-contact-eyebrow">CONTACT DETAILS</span>
                <h2 class="ds-contact-info-title">We'd love to<br>hear from you.</h2>
                <p class="ds-contact-info-copy">
                    Choose the way that works best for you. Call or text us, send an email,
                    or visit our address in Kolhapur.
                </p>

                <div class="ds-contact-detail">
                    <span class="ds-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 11.2 18.8a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.28 3.18 2 2 0 0 1 4.27 1h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.25 8.9a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.35 1.84.58 2.8.7A2 2 0 0 1 22 16.92Z"/></svg>
                    </span>
                    <div>
                        <span class="ds-contact-detail-label">Text / Call</span>
                        <a class="ds-contact-detail-value" href="tel:<?php echo esc_attr( $ds_contact_phone_link ); ?>"><?php echo esc_html( $ds_contact_phone_display ); ?></a>
                    </div>
                </div>

                <div class="ds-contact-detail">
                    <span class="ds-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    </span>
                    <div>
                        <span class="ds-contact-detail-label">Email us</span>
                        <a class="ds-contact-detail-value" href="mailto:<?php echo esc_attr( $ds_contact_email ); ?>"><?php echo esc_html( $ds_contact_email ); ?></a>
                    </div>
                </div>

                <div class="ds-contact-detail">
                    <span class="ds-contact-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div>
                        <span class="ds-contact-detail-label">Our address</span>
                        <address class="ds-contact-address" style="font-style:normal;">
                            <?php foreach ( $ds_contact_address as $ds_address_line ) : ?>
                                <?php echo esc_html( $ds_address_line ); ?><br>
                            <?php endforeach; ?>
                        </address>
                        <a class="ds-contact-map-link" href="<?php echo esc_url( $ds_contact_map_url ); ?>" target="_blank" rel="noopener noreferrer">
                            Get directions <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ds-contact-form-wrap" id="contact-form">
                <h2 class="ds-contact-form-heading">Send us a message</h2>
                <p class="ds-contact-form-intro">Fill in the details below and our team will receive your enquiry by email.</p>

                <?php if ( 'sent' === $ds_contact_status ) : ?>
                    <p class="ds-contact-alert" role="status">Thank you for contacting Dr. Saffron. Your message has been submitted.</p>
                <?php elseif ( 'invalid' === $ds_contact_status ) : ?>
                    <p class="ds-contact-alert ds-contact-alert--error" role="alert">Please enter your name, a valid email address and your message.</p>
                <?php elseif ( 'error' === $ds_contact_status ) : ?>
                    <p class="ds-contact-alert ds-contact-alert--error" role="alert">Your message could not be sent. Please try again or contact us directly by phone or email.</p>
                <?php endif; ?>

                <form method="post" action="<?php echo esc_url( get_permalink() ); ?>#contact-form">
                    <?php wp_nonce_field( 'ds_contact_form_action', 'ds_contact_nonce' ); ?>
                    <input type="hidden" name="ds_contact_form_submit" value="1">

                    <div class="ds-contact-honeypot" aria-hidden="true">
                        <label for="ds-contact-website">Leave this field empty</label>
                        <input type="text" id="ds-contact-website" name="ds_contact_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="ds-contact-form-grid">
                        <div class="ds-contact-field">
                            <label for="ds-contact-name">Your name *</label>
                            <input type="text" id="ds-contact-name" name="ds_contact_name" placeholder="Enter your name" autocomplete="name" required>
                        </div>
                        <div class="ds-contact-field">
                            <label for="ds-contact-email">Email address *</label>
                            <input type="email" id="ds-contact-email" name="ds_contact_email" placeholder="you@example.com" autocomplete="email" required>
                        </div>
                        <div class="ds-contact-field">
                            <label for="ds-contact-phone">Phone number</label>
                            <input type="tel" id="ds-contact-phone" name="ds_contact_phone" placeholder="Your phone number" autocomplete="tel">
                        </div>
                        <div class="ds-contact-field">
                            <label for="ds-contact-subject">Subject</label>
                            <input type="text" id="ds-contact-subject" name="ds_contact_subject" placeholder="What is this about?">
                        </div>
                        <div class="ds-contact-field ds-contact-field--full">
                            <label for="ds-contact-message">Your message *</label>
                            <textarea id="ds-contact-message" name="ds_contact_message" placeholder="Write your message here..." required></textarea>
                        </div>
                    </div>

                    <button class="ds-contact-submit" type="submit">
                        Send message
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="ds-contact-bottom" aria-label="Contact Dr. Saffron by phone">
        <div class="ds-contact-shell ds-contact-bottom-inner">
            <p class="ds-contact-bottom-text">Need help right away?</p>
            <a class="ds-contact-bottom-link" href="tel:<?php echo esc_attr( $ds_contact_phone_link ); ?>">Call / Text <?php echo esc_html( $ds_contact_phone_display ); ?></a>
        </div>
    </section>
</main>

<?php get_footer(); ?>
