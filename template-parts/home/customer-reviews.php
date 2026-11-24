<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php
/* =========================================
   DR SAFFRON CUSTOMER REVIEWS
   Uses actual approved WooCommerce reviews
========================================= */

global $wpdb;

$ds_reviews = [];

$ds_review_stats = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT
            COUNT(DISTINCT c.comment_ID) AS review_count,
            AVG(CAST(cm.meta_value AS DECIMAL(3,2))) AS average_rating
        FROM {$wpdb->comments} c
        INNER JOIN {$wpdb->commentmeta} cm
            ON cm.comment_id = c.comment_ID
            AND cm.meta_key = %s
        INNER JOIN {$wpdb->posts} p
            ON p.ID = c.comment_post_ID
        WHERE
            c.comment_approved = %s
            AND c.comment_type = %s
            AND p.post_type = %s
            AND p.post_status = %s
            AND CAST(cm.meta_value AS UNSIGNED) BETWEEN 1 AND 5",
        'rating',
        '1',
        'review',
        'product',
        'publish'
    )
);

$ds_review_count = (int) ($ds_review_stats->review_count ?? 0);

$ds_average_rating = $ds_review_count > 0
    ? (float) $ds_review_stats->average_rating
    : 0;


/* =========================================
   GET LATEST APPROVED REVIEWS
========================================= */

$ds_reviews = get_comments([
    'status'    => 'approve',
    'type'      => 'review',
    'number'    => 8,
    'orderby'   => 'comment_date_gmt',
    'order'     => 'DESC',
    'post_type' => 'product',
]);

?>

<!-- =========================================
     DR SAFFRON CUSTOMER LOVE SECTION
========================================= -->

<section class="ds-review-section" id="ds-customer-reviews">

    <div class="ds-review-container">

        <!-- =================================
             SECTION HEADER
        ================================== -->

        <div class="ds-review-header">

            <div class="ds-review-heading">

                <span class="ds-review-eyebrow">
                    REAL EXPERIENCES, REAL LOVE
                </span>

                <h2>
                    Loved by You. <span>Trusted by Many.</span>
                </h2>

                <p>
                    Every skincare journey is personal.
                    Here's what our customers have to say about theirs.
                </p>

            </div>


            <!-- OVERALL RATING -->
            <div class="ds-review-summary">

                <?php if ($ds_review_count > 0) : ?>

                    <div class="ds-review-summary-score">
                        <?php echo esc_html(number_format($ds_average_rating, 1)); ?>
                        <span>/ 5</span>
                    </div>

                    <div class="ds-review-summary-stars">

                        <?php
                        echo wp_kses_post(
                            wc_get_rating_html(
                                $ds_average_rating,
                                $ds_review_count
                            )
                        );
                        ?>

                    </div>

                    <p>
                        Based on
                        <strong>
                            <?php echo esc_html(number_format_i18n($ds_review_count)); ?>
                        </strong>
                        customer reviews
                    </p>

                <?php else : ?>

                    <div class="ds-review-summary-empty">
                        Be the first to review
                    </div>

                    <p>
                        Your feedback helps others discover their skincare favourites.
                    </p>

                <?php endif; ?>

            </div>

        </div>


        <!-- =================================
             CUSTOMER REVIEWS CAROUSEL
        ================================== -->

        <?php if (!empty($ds_reviews)) : ?>

            <div class="ds-review-carousel">

                <!-- PREVIOUS -->
                <button
                    type="button"
                    class="ds-review-arrow ds-review-prev"
                    aria-label="Previous reviews"
                    disabled
                >
                    &#8592;
                </button>


                <!-- REVIEW VIEWPORT -->
                <div class="ds-review-viewport">

                    <div class="ds-review-track">

                        <?php foreach ($ds_reviews as $ds_review) : ?>

                            <?php

                            $ds_review_product = wc_get_product(
                                $ds_review->comment_post_ID
                            );

                            if (!$ds_review_product) {
                                continue;
                            }


                            // Customer information
                            $ds_review_author = get_comment_author($ds_review);

                            $ds_review_author = $ds_review_author
                                ? $ds_review_author
                                : 'Customer';

                            $ds_review_initial = function_exists('mb_substr')
                                ? mb_substr($ds_review_author, 0, 1)
                                : substr($ds_review_author, 0, 1);

                            // Review information
                            $ds_review_rating = (int) get_comment_meta(
                                $ds_review->comment_ID,
                                'rating',
                                true
                            );

                            if ($ds_review_rating < 1 || $ds_review_rating > 5) {
                                continue;
                            }

                            $ds_review_content = wp_trim_words(
                                wp_strip_all_tags($ds_review->comment_content),
                                35,
                                '...'
                            );

                            if (empty($ds_review_content)) {
                                continue;
                            }

                            $ds_review_date = get_comment_date(
                                'M j, Y',
                                $ds_review
                            );

                            $ds_review_product_name = $ds_review_product->get_name();

                            $ds_review_product_url = get_permalink(
                                $ds_review_product->get_id()
                            );

                            $ds_review_verified =
                                function_exists('wc_review_is_from_verified_owner')
                                && wc_review_is_from_verified_owner(
                                    $ds_review->comment_ID
                                );

                            ?>

                            <!-- REVIEW CARD -->
                            <article class="ds-review-card">

                                <!-- CARD TOP -->
                                <div class="ds-review-card-top">

                                    <div class="ds-review-quote-icon" aria-hidden="true">
                                        “
                                    </div>

                                    <span class="ds-review-date">
                                        <?php echo esc_html($ds_review_date); ?>
                                    </span>

                                </div>


                                <!-- CUSTOMER RATING -->
                                <div class="ds-review-card-rating">

                                    <?php
                                    echo wp_kses_post(
                                        wc_get_rating_html($ds_review_rating, 1)
                                    );
                                    ?>

                                </div>


                                <!-- REVIEW TEXT -->
                                <p class="ds-review-text">
                                    <?php echo esc_html($ds_review_content); ?>
                                </p>


                                <!-- PRODUCT REFERENCE -->
                                <div class="ds-review-product">

                                    <span class="ds-review-product-label">
                                        REVIEWED PRODUCT
                                    </span>

                                    <a href="<?php echo esc_url($ds_review_product_url); ?>">
                                        <?php echo esc_html($ds_review_product_name); ?>
                                    </a>

                                </div>


                                <!-- CUSTOMER DETAILS -->
                                <div class="ds-review-customer">

                                    <div class="ds-review-avatar">
                                        <?php echo esc_html(strtoupper($ds_review_initial)); ?>
                                    </div>

                                    <div class="ds-review-customer-info">

                                        <strong>
                                            <?php echo esc_html($ds_review_author); ?>
                                        </strong>

                                        <?php if ($ds_review_verified) : ?>

                                            <span class="ds-review-verified">
                                                <span aria-hidden="true">✓</span>
                                                Verified purchase
                                            </span>

                                        <?php else : ?>

                                            <span class="ds-review-customer-label">
                                                Dr. Saffron customer
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>


                <!-- NEXT -->
                <button
                    type="button"
                    class="ds-review-arrow ds-review-next"
                    aria-label="Next reviews"
                >
                    &#8594;
                </button>

            </div>


            <!-- CAROUSEL INDICATORS -->
            <div class="ds-review-dots" aria-label="Review navigation"></div>


        <?php else : ?>

            <!-- EMPTY REVIEW STATE -->
            <div class="ds-review-empty">

                <div class="ds-review-empty-icon">
                    ♡
                </div>

                <h3>Your experience could be featured here.</h3>

                <p>
                    Explore our skincare collection and share your experience
                    after trying your favourite product.
                </p>

                <a href="<?php echo esc_url(wc_get_page_permalink('shop') ?: home_url('/shop/')); ?>">
                    Explore Our Collection
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        <?php endif; ?>


    </div>

</section>


<style>

/* =========================================
   REVIEW SECTION BASE
========================================= */

.ds-review-section,
.ds-review-section * {
    box-sizing: border-box;
}

.ds-review-section {
    width: 100%;
    padding: 80px 0;
    margin: 0;
    overflow: hidden;
    background: #fbf5ff;
}

.ds-review-container {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   SECTION HEADER
========================================= */

.ds-review-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
    margin-bottom: 42px;
}

.ds-review-heading {
    max-width: 690px;
}

.ds-review-eyebrow {
    display: block;
    margin-bottom: 13px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.ds-review-heading h2 {
    margin: 0;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: clamp(34px, 4vw, 49px);
    font-weight: 400;
    line-height: 1.2;
}

.ds-review-heading h2 span {
    color: #9740db;
}

.ds-review-heading p {
    max-width: 490px;
    margin: 13px 0 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    line-height: 1.8;
}


/* =========================================
   OVERALL RATING SUMMARY
========================================= */

.ds-review-summary {
    flex-shrink: 0;
    min-width: 220px;
    padding: 19px 23px;

    border: 1px solid #ead8f7;
    border-radius: 13px;

    background: #ffffff;
    text-align: center;
}

.ds-review-summary-score {
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 43px;
    line-height: 1.1;
}

.ds-review-summary-score span {
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 14px;
}

.ds-review-summary-stars {
    display: flex;
    justify-content: center;
    margin: 9px 0;
}

.ds-review-summary-stars .star-rating {
    float: none;
    margin: 0;
    color: #e6a34b;
    font-size: 15px;
}

.ds-review-summary-stars .star-rating::before {
    color: #eadfce;
}

.ds-review-summary-stars .star-rating span::before {
    color: #e6a34b;
}

.ds-review-summary p {
    margin: 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    line-height: 1.6;
}

.ds-review-summary p strong {
    color: #35005e;
    font-weight: 700;
}

.ds-review-summary-empty {
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 23px;
}


/* =========================================
   REVIEW CAROUSEL
========================================= */

.ds-review-carousel {
    position: relative;
    width: 100%;
}

.ds-review-viewport {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;

    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;

    scrollbar-width: none;
    -ms-overflow-style: none;
    overscroll-behavior-x: contain;
}

.ds-review-viewport::-webkit-scrollbar {
    display: none;
}


/* =========================================
   REVIEW TRACK
========================================= */

.ds-review-track {
    display: flex;
    align-items: stretch;
    gap: 20px;
    width: 100%;
}


/* =========================================
   REVIEW CARD
========================================= */

.ds-review-card {
    display: flex;
    flex-direction: column;

    flex: 0 0 calc((100% - 40px) / 3);
    min-width: 0;

    min-height: 295px;
    padding: 22px;

    border: 1px solid #eee3f5;
    border-radius: 15px;

    background: #ffffff;

    scroll-snap-align: start;

    transition:
        transform 0.3s ease,
        border-color 0.3s ease,
        box-shadow 0.3s ease;
}

.ds-review-card:hover {
    transform: translateY(-4px);
    border-color: #ddc3ef;
    box-shadow: 0 12px 30px rgba(53, 0, 94, 0.06);
}


/* =========================================
   CARD TOP
========================================= */

.ds-review-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 13px;
}

.ds-review-quote-icon {
    height: 40px;
    color: #cba5f0;
    font-family: 'DM Serif Display', serif;
    font-size: 56px;
    line-height: 1;
}

.ds-review-date {
    color: #a093a8;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    white-space: nowrap;
}


/* =========================================
   STARS
========================================= */

.ds-review-card-rating {
    display: flex;
    align-items: center;
    margin-bottom: 14px;
}

.ds-review-card-rating .star-rating {
    float: none;
    margin: 0;
    color: #e6a34b;
    font-size: 14px;
}

.ds-review-card-rating .star-rating::before {
    color: #eadfce;
}

.ds-review-card-rating .star-rating span::before {
    color: #e6a34b;
}


/* =========================================
   REVIEW TEXT
========================================= */

.ds-review-text {
    flex: 1;

    margin: 0 0 20px;
    padding: 0;

    color: #55495b;

    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 400;

    line-height: 1.85;
}


/* =========================================
   REVIEWED PRODUCT
========================================= */

.ds-review-product {
    padding: 13px 0;
    border-top: 1px solid #f0e8f5;
    border-bottom: 1px solid #f0e8f5;
}

.ds-review-product-label {
    display: block;
    margin-bottom: 5px;

    color: #a18eaa;

    font-family: 'Manrope', sans-serif;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.ds-review-product a {
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
    text-decoration: none;
}

.ds-review-product a:hover {
    color: #35005e;
}


/* =========================================
   CUSTOMER INFORMATION
========================================= */

.ds-review-customer {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-top: 15px;
}

.ds-review-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 39px;
    height: 39px;

    border-radius: 50%;

    background: #f1e3fb;
    color: #8230c3;

    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 800;
}

.ds-review-customer-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.ds-review-customer-info strong {
    overflow: hidden;

    color: #35005e;

    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 700;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.ds-review-verified,
.ds-review-customer-label {
    color: #8b7b91;
    font-family: 'Manrope', sans-serif;
    font-size: 9px;
    line-height: 1.4;
}

.ds-review-verified span {
    color: #39976a;
    font-weight: 800;
}


/* =========================================
   CAROUSEL ARROWS
========================================= */

.ds-review-arrow {
    position: absolute;
    top: 50%;
    z-index: 5;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 42px;

    margin: 0;
    padding: 0;

    border: 1px solid #ead8f7;
    border-radius: 50%;

    background: #ffffff;
    color: #9740db;

    font-size: 21px;
    cursor: pointer;

    transform: translateY(-50%);

    transition: all 0.25s ease;
}

.ds-review-prev {
    left: -17px;
}

.ds-review-next {
    right: -17px;
}

.ds-review-arrow:hover:not(:disabled) {
    background: #9740db;
    border-color: #9740db;
    color: #ffffff;
}

.ds-review-arrow:disabled {
    opacity: 0.3;
    cursor: default;
}


/* =========================================
   DOTS
========================================= */

.ds-review-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 23px;
}

.ds-review-dot {
    width: 7px;
    height: 7px;
    padding: 0;
    border: none;
    border-radius: 20px;
    background: #d9c4e9;
    cursor: pointer;
    transition: all 0.25s ease;
}

.ds-review-dot.is-active {
    width: 22px;
    background: #9740db;
}


/* =========================================
   EMPTY REVIEW STATE
========================================= */

.ds-review-empty {
    padding: 48px 25px;
    border: 1px solid #ead8f7;
    border-radius: 15px;
    background: #ffffff;
    text-align: center;
}

.ds-review-empty-icon {
    margin-bottom: 12px;
    color: #9740db;
    font-size: 42px;
}

.ds-review-empty h3 {
    margin: 0 0 9px;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 26px;
    font-weight: 400;
}

.ds-review-empty p {
    max-width: 470px;
    margin: 0 auto 18px;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    line-height: 1.8;
}

.ds-review-empty a {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}


/* =========================================
   TABLET
========================================= */

@media screen and (max-width: 1024px) {

    .ds-review-container {
        padding: 0 25px;
    }

    .ds-review-card {
        flex-basis: calc((100% - 20px) / 2);
    }

    .ds-review-track {
        gap: 20px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media screen and (max-width: 767px) {

    .ds-review-section {
        padding: 52px 0 58px;
    }

    .ds-review-container {
        padding: 0 17px;
    }

    .ds-review-header {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 22px;
        margin-bottom: 28px;
    }

    .ds-review-heading {
        max-width: 100%;
    }

    .ds-review-eyebrow {
        font-size: 9px;
        letter-spacing: 1.6px;
    }

    .ds-review-heading h2 {
        font-size: 34px;
        line-height: 1.18;
    }

    .ds-review-heading p {
        margin-top: 9px;
        font-size: 11px;
    }


    /* RATING SUMMARY */

    .ds-review-summary {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 9px 14px;

        min-width: 0;
        padding: 13px 15px;

        text-align: left;
    }

    .ds-review-summary-score {
        font-size: 32px;
    }

    .ds-review-summary-stars {
        margin: 0;
    }

    .ds-review-summary p {
        flex-basis: 100%;
        font-size: 10px;
    }


    /* MOBILE CAROUSEL */

    .ds-review-viewport {
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-padding: 0;
        -webkit-overflow-scrolling: touch;
    }

    .ds-review-track {
        gap: 13px;
        width: max-content;
    }

    .ds-review-card {
        flex: 0 0 85vw;
        width: 85vw;
        max-width: 350px;

        min-height: 275px;
        padding: 19px;

        border-radius: 13px;

        scroll-snap-align: center;
    }

    .ds-review-text {
        font-size: 12px;
        line-height: 1.8;
    }

    .ds-review-arrow {
        width: 34px;
        height: 34px;
        font-size: 17px;
    }

    .ds-review-prev {
        left: -8px;
    }

    .ds-review-next {
        right: -8px;
    }

    .ds-review-empty {
        padding: 35px 18px;
    }

    .ds-review-empty h3 {
        font-size: 23px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-review-arrow:focus-visible,
.ds-review-dot:focus-visible,
.ds-review-product a:focus-visible,
.ds-review-empty a:focus-visible {
    outline: 2px solid #9740db;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-review-viewport {
        scroll-behavior: auto;
    }

    .ds-review-card,
    .ds-review-dot,
    .ds-review-arrow {
        transition: none;
    }

}

</style>


<script>
/* =========================================
   DR SAFFRON REVIEW CAROUSEL
========================================= */

(function () {

    function initDsReviews() {

        document.querySelectorAll('.ds-review-section').forEach(function (section) {

            if (section.dataset.initialized === 'true') {
                return;
            }

            section.dataset.initialized = 'true';

            const viewport = section.querySelector('.ds-review-viewport');
            const track = section.querySelector('.ds-review-track');

            const prev = section.querySelector('.ds-review-prev');
            const next = section.querySelector('.ds-review-next');

            const dotsContainer = section.querySelector('.ds-review-dots');

            if (!viewport || !track || !prev || !next) {
                return;
            }

            const cards = Array.from(
                track.querySelectorAll('.ds-review-card')
            );

            if (!cards.length) {
                return;
            }


            // Scroll distance
            function getScrollAmount() {

                const card = cards[0];

                const gap = parseFloat(
                    window.getComputedStyle(track).gap
                ) || 0;

                return card.getBoundingClientRect().width + gap;

            }


            // Navigation state
            function updateNavigation() {

                const maxScroll = Math.max(
                    0,
                    viewport.scrollWidth - viewport.clientWidth
                );

                prev.disabled = viewport.scrollLeft <= 2;

                next.disabled =
                    maxScroll <= 2 ||
                    viewport.scrollLeft >= maxScroll - 2;

            }


            // Current visible review
            function getActiveIndex() {

                const left = viewport.scrollLeft;

                const distance = getScrollAmount();

                if (distance <= 0) {
                    return 0;
                }

                return Math.max(
                    0,
                    Math.min(
                        cards.length - 1,
                        Math.round(left / distance)
                    )
                );

            }


            // Create mobile-friendly dots
            function buildDots() {

                if (!dotsContainer) {
                    return;
                }

                dotsContainer.innerHTML = '';

                const maxDots = Math.min(cards.length, 8);

                for (let i = 0; i < maxDots; i++) {

                    const dot = document.createElement('button');

                    dot.type = 'button';
                    dot.className = 'ds-review-dot';

                    dot.setAttribute(
                        'aria-label',
                        'Show review ' + (i + 1)
                    );

                    dot.addEventListener('click', function () {

                        viewport.scrollTo({
                            left: i * getScrollAmount(),
                            behavior: 'smooth'
                        });

                    });

                    dotsContainer.appendChild(dot);

                }

            }


            // Update active dot
            function updateDots() {

                if (!dotsContainer) {
                    return;
                }

                const dots = Array.from(
                    dotsContainer.querySelectorAll('.ds-review-dot')
                );

                const activeIndex = Math.min(
                    getActiveIndex(),
                    dots.length - 1
                );

                dots.forEach(function (dot, index) {

                    dot.classList.toggle(
                        'is-active',
                        index === activeIndex
                    );

                });

            }


            // Previous review
            prev.addEventListener('click', function () {

                viewport.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Next review
            next.addEventListener('click', function () {

                viewport.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Scroll events
            viewport.addEventListener('scroll', function () {

                updateNavigation();
                updateDots();

            }, {
                passive: true
            });


            // Window resize
            window.addEventListener('resize', function () {

                updateNavigation();
                updateDots();

            });


            // Initialize
            buildDots();

            requestAnimationFrame(function () {
                updateNavigation();
                updateDots();
            });

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initDsReviews);

    } else {

        initDsReviews();

    }

})();
</script>
