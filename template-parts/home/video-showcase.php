<?php
/**
 * Dr. Saffron — Cinematic autoplay video showcase.
 * Place in: template-parts/home/video-showcase.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_video_base = trailingslashit(get_template_directory_uri()) . 'assets/videos/';

$ds_video_items = [
    [
        'video'       => 'skincare-video-1.mp4',
        'title'       => 'Our Skincare Ritual',
        'description' => 'Make skincare part of your everyday routine.',
        'label'       => 'THE DAILY RITUAL',
    ],
    [
        'video'       => 'skincare-video-2.mp4',
        'title'       => 'Glow Every Day',
        'description' => 'Discover your daily skincare essentials.',
        'label'       => 'EVERYDAY RADIANCE',
    ],
    [
        'video'       => 'skincare-video-3.mp4',
        'title'       => 'A Little Self Care',
        'description' => 'Take a moment for yourself.',
        'label'       => 'A MOMENT FOR YOU',
    ],
    [
        'video'       => 'skincare-video-4.mp4',
        'title'       => 'Meet Your Essentials',
        'description' => 'Explore the Dr. Saffron collection.',
        'label'       => 'THE ESSENTIALS',
    ],
    [
        'video'       => 'skincare-video-5.mp4',
        'title'       => 'Beauty in Every Detail',
        'description' => 'A closer look at our skincare.',
        'label'       => 'BEAUTY IN DETAIL',
    ],
];

$ds_video_count = count($ds_video_items);
?>

<section class="ds-video-experience" id="ds-video-stories" aria-labelledby="ds-video-heading">
    <div class="ds-video-shell">
        <header class="ds-video-intro">
            <div class="ds-video-intro-copy">
                <span class="ds-video-kicker">
                    <span class="ds-video-kicker-dot" aria-hidden="true"></span>
                    THE DR. SAFFRON EXPERIENCE
                </span>
                <h2 id="ds-video-heading">Beauty, <em>in motion.</em></h2>
            </div>

            <div class="ds-video-intro-side">
                <p>Little moments of care. A closer look at the rituals, textures and essentials behind your everyday glow.</p>
                <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/')); ?>" class="ds-video-shop-link">
                    Explore the collection
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
        </header>

        <div class="ds-video-gallery" data-video-gallery>
            <div class="ds-video-gallery-topline">
                <span class="ds-video-gallery-caption">A VISUAL JOURNAL OF SELF-CARE</span>
                <div class="ds-video-gallery-controls">
                    <span class="ds-video-counter" aria-live="polite">
                        <strong class="ds-video-current">01</strong>
                        <span aria-hidden="true">/</span>
                        <span><?php echo esc_html(str_pad((string) $ds_video_count, 2, '0', STR_PAD_LEFT)); ?></span>
                    </span>
                    <button type="button" class="ds-video-control ds-video-prev" aria-label="Show previous video" disabled>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                    </button>
                    <button type="button" class="ds-video-control ds-video-next" aria-label="Show next video">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                    </button>
                </div>
            </div>

            <div class="ds-video-viewport" tabindex="0" role="region" aria-label="Autoplaying Dr. Saffron skincare videos. Swipe or use the navigation buttons to browse.">
                <div class="ds-video-track">
                    <?php foreach ($ds_video_items as $ds_video_index => $ds_video_item) : ?>
                        <article class="ds-video-reel" data-video-index="<?php echo esc_attr($ds_video_index); ?>">
                            <div class="ds-video-reel-media">
                                <video
                                    class="ds-video-autoplay"
                                    muted
                                    autoplay
                                    playsinline
                                    loop
                                    preload="none"
                                    disablepictureinpicture
                                    disableremoteplayback
                                    aria-label="<?php echo esc_attr($ds_video_item['title']); ?>"
                                >
                                    <source data-src="<?php echo esc_url($ds_video_base . $ds_video_item['video']); ?>" type="video/mp4">
                                </video>

                                <div class="ds-video-reel-shade" aria-hidden="true"></div>

                                <div class="ds-video-reel-top">
                                    <span class="ds-video-reel-index"><?php echo esc_html(str_pad((string) ($ds_video_index + 1), 2, '0', STR_PAD_LEFT)); ?></span>
                                    <span class="ds-video-reel-brand">DR. SAFFRON</span>
                                </div>

                                <button
                                    type="button"
                                    class="ds-video-play-toggle"
                                    aria-label="Pause <?php echo esc_attr($ds_video_item['title']); ?>"
                                    aria-pressed="true"
                                >
                                    <svg class="ds-video-icon-pause" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5v14M15 5v14" /></svg>
                                    <svg class="ds-video-icon-play" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 6 10 6-10 6z" /></svg>
                                </button>

                                <div class="ds-video-reel-copy">
                                    <span class="ds-video-reel-label"><?php echo esc_html($ds_video_item['label']); ?></span>
                                    <h3><?php echo esc_html($ds_video_item['title']); ?></h3>
                                    <p><?php echo esc_html($ds_video_item['description']); ?></p>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="ds-video-gallery-footer">
                <span class="ds-video-footer-note">SCROLL TO DISCOVER <span aria-hidden="true">→</span></span>
                <div class="ds-video-progress" aria-hidden="true"><span class="ds-video-progress-fill"></span></div>
            </div>
        </div>
    </div>
</section>

<style>
/* =========================================================
   DR. SAFFRON — CINEMATIC VIDEO EXPERIENCE
   Premium editorial layout · responsive reel gallery
========================================================= */
.ds-video-experience,
.ds-video-experience * {
    box-sizing: border-box;
}

.ds-video-experience {
    --ds-video-violet: #6D28D9;
    --ds-video-violet-hover: #5B21B6;
    --ds-video-plum: #2E1065;
    --ds-video-text: #342344;
    --ds-video-muted: #78658C;
    --ds-video-lavender: #E9D5FF;
    --ds-video-surface: #FAF7FF;
    position: relative;
    width: 100%;
    padding: clamp(64px, 7.5vw, 108px) 0 clamp(68px, 7vw, 96px);
    overflow: hidden;
    background: var(--ds-video-surface);
}

.ds-video-shell {
    width: min(100% - 72px, 1440px);
    margin: 0 auto;
}

/* Editorial intro */
.ds-video-intro {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(270px, .8fr);
    align-items: end;
    gap: clamp(28px, 6vw, 96px);
    margin-bottom: clamp(38px, 5vw, 64px);
}

.ds-video-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    color: var(--ds-video-violet);
    font: 700 10px/1.4 'Manrope', sans-serif;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ds-video-kicker-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
    background: var(--ds-video-violet);
    box-shadow: 0 0 0 5px rgba(109, 40, 217, .09);
}

.ds-video-intro h2 {
    max-width: 760px;
    margin: 0;
    color: var(--ds-video-plum);
    font: 400 clamp(44px, 6.2vw, 82px)/.98 'DM Serif Display', Georgia, serif;
    letter-spacing: -1.8px;
}

.ds-video-intro h2 em {
    color: var(--ds-video-violet);
    font-weight: 400;
}

.ds-video-intro-side {
    max-width: 410px;
    padding-bottom: 6px;
}

.ds-video-intro-side p {
    margin: 0 0 22px;
    color: var(--ds-video-muted);
    font: 400 14px/1.85 'Manrope', sans-serif;
}

.ds-video-shop-link {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    color: var(--ds-video-plum);
    font: 700 12px/1.5 'Manrope', sans-serif;
    text-decoration: none;
    transition: color .2s ease;
}

.ds-video-shop-link span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--ds-video-violet);
    color: #fff;
    font-size: 15px;
    transition: transform .2s ease, background .2s ease;
}

.ds-video-shop-link:hover { color: var(--ds-video-violet); }
.ds-video-shop-link:hover span { transform: translate(2px, -2px); background: var(--ds-video-violet-hover); }

/* Gallery controls and top line */
.ds-video-gallery-topline,
.ds-video-gallery-controls,
.ds-video-counter {
    display: flex;
    align-items: center;
}

.ds-video-gallery-topline {
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 18px;
}

.ds-video-gallery-caption,
.ds-video-footer-note {
    color: #927FA5;
    font: 700 9px/1.4 'Manrope', sans-serif;
    letter-spacing: 1.65px;
}

.ds-video-gallery-controls { gap: 9px; }

.ds-video-counter {
    gap: 7px;
    margin-right: 9px;
    color: #A18FB2;
    font: 600 11px/1 'Manrope', sans-serif;
    font-variant-numeric: tabular-nums;
}

.ds-video-counter strong {
    color: var(--ds-video-plum);
    font-size: 13px;
}

.ds-video-control {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #fff;
    color: var(--ds-video-plum);
    cursor: pointer;
    transition: background .2s ease, color .2s ease, transform .2s ease, opacity .2s ease;
}

.ds-video-control svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ds-video-control:hover:not(:disabled) {
    transform: translateY(-2px);
    background: var(--ds-video-violet);
    color: #fff;
}

.ds-video-control:disabled { opacity: .32; cursor: default; }

/* Reel rail */
.ds-video-viewport {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    -ms-overflow-style: none;
    overscroll-behavior-x: contain;
    -webkit-overflow-scrolling: touch;
}

.ds-video-viewport::-webkit-scrollbar { display: none; }
.ds-video-viewport:focus-visible { outline: 2px solid var(--ds-video-violet); outline-offset: 5px; }

.ds-video-track {
    display: flex;
    align-items: flex-start;
    gap: clamp(14px, 1.55vw, 23px);
    width: max-content;
    min-width: 100%;
    padding: 2px 1px 8px;
}

.ds-video-reel {
    flex: 0 0 clamp(226px, 20vw, 276px);
    width: clamp(226px, 20vw, 276px);
    min-width: 0;
    scroll-snap-align: start;
}

.ds-video-reel-media {
    position: relative;
    isolation: isolate;
    width: 100%;
    aspect-ratio: 9 / 16;
    overflow: hidden;
    border-radius: 20px;
    background: #EAE2F1;
    transform: translateZ(0);
}

.ds-video-autoplay {
    display: block;
    width: 100%;
    height: 100%;
    margin: 0;
    border: 0;
    border-radius: inherit;
    background: #EAE2F1;
    object-fit: cover;
    object-position: center;
}

.ds-video-reel-shade {
    position: absolute;
    inset: 0;
    z-index: 1;
    background: linear-gradient(180deg, rgba(24, 8, 42, .20) 0%, transparent 26%, transparent 47%, rgba(24, 8, 42, .16) 64%, rgba(24, 8, 42, .84) 100%);
    pointer-events: none;
}

.ds-video-reel-top {
    position: absolute;
    top: 15px;
    right: 15px;
    left: 15px;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    pointer-events: none;
}

.ds-video-reel-index,
.ds-video-reel-brand {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 29px;
    padding: 0 11px;
    border-radius: 30px;
    background: rgba(255, 255, 255, .88);
    color: var(--ds-video-plum);
    font: 700 9px/1 'Manrope', sans-serif;
    letter-spacing: .7px;
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
}

.ds-video-reel-brand {
    background: rgba(46, 16, 101, .36);
    color: #fff;
    letter-spacing: 1.1px;
}

.ds-video-play-toggle {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, .86);
    color: var(--ds-video-plum);
    opacity: .0;
    transform: translate(-50%, -50%) scale(.92);
    cursor: pointer;
    -webkit-backdrop-filter: blur(10px);
    backdrop-filter: blur(10px);
    transition: opacity .2s ease, transform .2s ease, background .2s ease;
}

.ds-video-reel:hover .ds-video-play-toggle,
.ds-video-reel:focus-within .ds-video-play-toggle,
.ds-video-reel.is-paused .ds-video-play-toggle { opacity: 1; transform: translate(-50%, -50%) scale(1); }

.ds-video-play-toggle:hover { background: #fff; }
.ds-video-play-toggle svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
.ds-video-icon-play { display: none; }
.ds-video-reel.is-paused .ds-video-icon-pause { display: none; }
.ds-video-reel.is-paused .ds-video-icon-play { display: block; fill: currentColor; stroke: none; }

.ds-video-reel-copy {
    position: absolute;
    right: 19px;
    bottom: 20px;
    left: 19px;
    z-index: 2;
    color: #fff;
    pointer-events: none;
}

.ds-video-reel-label {
    display: block;
    margin-bottom: 9px;
    color: rgba(255, 255, 255, .82);
    font: 700 8px/1.4 'Manrope', sans-serif;
    letter-spacing: 1.8px;
}

.ds-video-reel-copy h3 {
    margin: 0 0 6px;
    color: #fff;
    font: 400 clamp(19px, 1.6vw, 23px)/1.18 'DM Serif Display', Georgia, serif;
    letter-spacing: .1px;
}

.ds-video-reel-copy p {
    max-width: 30ch;
    margin: 0;
    color: rgba(255, 255, 255, .83);
    font: 400 10px/1.55 'Manrope', sans-serif;
}

/* Progress/footer */
.ds-video-gallery-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 19px;
}

.ds-video-footer-note { display: inline-flex; align-items: center; gap: 9px; }
.ds-video-footer-note span { color: var(--ds-video-violet); font-size: 15px; }

.ds-video-progress {
    position: relative;
    width: min(230px, 30%);
    height: 2px;
    overflow: hidden;
    border-radius: 5px;
    background: #E5D9F0;
}

.ds-video-progress-fill {
    display: block;
    width: 0;
    height: 100%;
    border-radius: inherit;
    background: var(--ds-video-violet);
    transition: width .18s ease;
}

.ds-video-control:focus-visible,
.ds-video-play-toggle:focus-visible,
.ds-video-shop-link:focus-visible {
    outline: 2px solid var(--ds-video-violet);
    outline-offset: 4px;
}

@media (max-width: 1024px) {
    .ds-video-shell { width: calc(100% - 52px); }
    .ds-video-intro { grid-template-columns: minmax(0, 1fr) minmax(240px, .75fr); }
    .ds-video-reel { flex-basis: 238px; width: 238px; }
}

@media (max-width: 767px) {
    .ds-video-experience { padding: 24px 0 26px; }
    .ds-video-shell { width: 100%; }

    .ds-video-intro {
        display: block;
        margin-bottom: 35px;
        padding: 0 20px;
    }

    .ds-video-kicker { margin-bottom: 13px; font-size: 9px; letter-spacing: 1.6px; }
    .ds-video-intro h2 { max-width: 420px; font-size: clamp(42px, 11vw, 56px); letter-spacing: -1px; }
    .ds-video-intro-side { max-width: 390px; margin-top: 17px; }
    .ds-video-intro-side p { margin-bottom: 13px; font-size: 12px; line-height: 1.75; }
    .ds-video-shop-link { font-size: 11px; }
    .ds-video-shop-link span { width: 25px; height: 25px; }

    .ds-video-gallery-topline { margin-bottom: 14px; padding: 0 20px; }
    .ds-video-gallery-caption { font-size: 8px; letter-spacing: 1.25px; }
    .ds-video-gallery-controls { gap: 6px; }
    .ds-video-counter { gap: 5px; margin-right: 4px; font-size: 10px; }
    .ds-video-counter strong { font-size: 12px; }
    .ds-video-control { width: 35px; height: 35px; }
    .ds-video-control svg { width: 15px; height: 15px; }

    .ds-video-viewport { padding-left: 20px; }
    .ds-video-track { gap: 14px; padding: 0 20px 5px 0; }
    .ds-video-reel { flex: 0 0 min(76vw, 310px); width: min(76vw, 310px); scroll-snap-align: center; }
    .ds-video-reel-media { border-radius: 18px; }
    .ds-video-reel-top { top: 12px; right: 12px; left: 12px; }
    .ds-video-reel-index, .ds-video-reel-brand { min-height: 26px; padding: 0 9px; font-size: 8px; }
    .ds-video-reel-copy { right: 16px; bottom: 17px; left: 16px; }
    .ds-video-reel-label { margin-bottom: 7px; font-size: 7px; letter-spacing: 1.45px; }
    .ds-video-reel-copy h3 { font-size: 22px; }
    .ds-video-reel-copy p { font-size: 10px; }
    .ds-video-play-toggle { width: 42px; height: 42px; opacity: .95; pointer-events: auto; }

    .ds-video-gallery-footer { margin: 17px 20px 0; }
    .ds-video-footer-note { font-size: 8px; letter-spacing: 1.2px; }
    .ds-video-progress { width: 34%; }
}

@media (max-width: 380px) {
    .ds-video-intro { padding-right: 16px; padding-left: 16px; }
    .ds-video-gallery-topline { padding-right: 16px; padding-left: 16px; }
    .ds-video-viewport { padding-left: 16px; }
    .ds-video-reel { flex-basis: 79vw; width: 79vw; }
    .ds-video-gallery-footer { margin-right: 16px; margin-left: 16px; }
}

@media (prefers-reduced-motion: reduce) {
    .ds-video-viewport { scroll-behavior: auto; }
    .ds-video-control,
    .ds-video-shop-link span,
    .ds-video-play-toggle,
    .ds-video-progress-fill { transition: none !important; }
}
</style>

<script>
(function () {
    'use strict';

    function initDsVideoExperience() {
        document.querySelectorAll('[data-video-gallery]').forEach(function (gallery) {
            if (gallery.dataset.initialized === 'true') return;

            var section = gallery.closest('.ds-video-experience');
            var viewport = gallery.querySelector('.ds-video-viewport');
            var track = gallery.querySelector('.ds-video-track');
            var reels = Array.prototype.slice.call(gallery.querySelectorAll('.ds-video-reel'));
            var previous = gallery.querySelector('.ds-video-prev');
            var next = gallery.querySelector('.ds-video-next');
            var currentCount = gallery.querySelector('.ds-video-current');
            var progress = gallery.querySelector('.ds-video-progress-fill');
            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var activeIndex = 0;
            var scrollFrame = null;
            var observer = null;

            if (!section || !viewport || !track || !reels.length) return;
            gallery.dataset.initialized = 'true';

            var videos = reels.map(function (reel) { return reel.querySelector('video'); });

            function loadVideo(video) {
                if (!video || video.dataset.loaded === 'true') return;
                var source = video.querySelector('source[data-src]');
                if (!source) return;
                source.src = source.dataset.src;
                video.dataset.loaded = 'true';
                video.load();
            }

            function updatePlayButton(reel, isPlaying) {
                var button = reel.querySelector('.ds-video-play-toggle');
                if (!button) return;
                reel.classList.toggle('is-paused', !isPlaying);
                button.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
                button.setAttribute('aria-label', (isPlaying ? 'Pause ' : 'Play ') + (reel.querySelector('video').getAttribute('aria-label') || 'video'));
            }

            function playVideo(index) {
                var video = videos[index];
                var reel = reels[index];
                if (!video || !reel || reducedMotion || document.hidden) return;

                loadVideo(video);
                video.muted = true;
                video.defaultMuted = true;
                video.playsInline = true;

                var playPromise = video.play();
                if (playPromise && typeof playPromise.then === 'function') {
                    playPromise.then(function () {
                        updatePlayButton(reel, true);
                    }).catch(function () {
                        updatePlayButton(reel, false);
                    });
                } else {
                    updatePlayButton(reel, !video.paused);
                }
            }

            function pauseVideo(index) {
                var video = videos[index];
                if (!video) return;
                if (!video.paused) video.pause();
                updatePlayButton(reels[index], false);
            }

            function visibleRatio(reel) {
                var rect = reel.getBoundingClientRect();
                var viewportRect = viewport.getBoundingClientRect();
                var visibleLeft = Math.max(rect.left, viewportRect.left, 0);
                var visibleRight = Math.min(rect.right, viewportRect.right, window.innerWidth);
                var visibleTop = Math.max(rect.top, 0);
                var visibleBottom = Math.min(rect.bottom, window.innerHeight);
                var visibleWidth = Math.max(0, visibleRight - visibleLeft);
                var visibleHeight = Math.max(0, visibleBottom - visibleTop);
                var totalArea = Math.max(1, rect.width * rect.height);
                return (visibleWidth * visibleHeight) / totalArea;
            }

            function refreshPlayback() {
                if (document.hidden || reducedMotion) {
                    videos.forEach(function (video, index) { pauseVideo(index); });
                    return;
                }

                reels.forEach(function (reel, index) {
                    if (visibleRatio(reel) >= 0.48) {
                        playVideo(index);
                    } else {
                        pauseVideo(index);
                    }
                });
            }

            function nearestReelIndex() {
                var viewportRect = viewport.getBoundingClientRect();
                var center = viewportRect.left + viewportRect.width / 2;
                var nearest = 0;
                var nearestDistance = Infinity;

                reels.forEach(function (reel, index) {
                    var rect = reel.getBoundingClientRect();
                    var distance = Math.abs((rect.left + rect.width / 2) - center);
                    if (distance < nearestDistance) {
                        nearestDistance = distance;
                        nearest = index;
                    }
                });
                return nearest;
            }

            function updateControls() {
                var maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
                var currentScroll = Math.max(0, Math.min(viewport.scrollLeft, maxScroll));
                var ratio = maxScroll > 2 ? currentScroll / maxScroll : 0;
                var index = nearestReelIndex();

                activeIndex = index;
                if (currentCount) currentCount.textContent = String(index + 1).padStart(2, '0');
                if (progress) progress.style.width = maxScroll > 2 ? Math.max(8, ratio * 100) + '%' : '100%';

                if (previous) previous.disabled = currentScroll <= 2;
                if (next) next.disabled = maxScroll <= 2 || currentScroll >= maxScroll - 2;
            }

            function moveTo(index) {
                index = Math.max(0, Math.min(index, reels.length - 1));
                var reel = reels[index];
                var reelRect = reel.getBoundingClientRect();
                var viewportRect = viewport.getBoundingClientRect();
                var target = viewport.scrollLeft + (reelRect.left - viewportRect.left) - (viewport.clientWidth - reelRect.width) / 2;
                viewport.scrollTo({
                    left: Math.max(0, target),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });
            }

            if (previous) {
                previous.addEventListener('click', function () { moveTo(activeIndex - 1); });
            }
            if (next) {
                next.addEventListener('click', function () { moveTo(activeIndex + 1); });
            }

            reels.forEach(function (reel, index) {
                var toggle = reel.querySelector('.ds-video-play-toggle');
                var video = videos[index];

                if (toggle && video) {
                    toggle.addEventListener('click', function () {
                        if (video.paused) {
                            loadVideo(video);
                            video.muted = true;
                            video.play().then(function () {
                                updatePlayButton(reel, true);
                            }).catch(function () {
                                updatePlayButton(reel, false);
                            });
                        } else {
                            pauseVideo(index);
                        }
                    });
                }

                if (video) {
                    video.addEventListener('play', function () { updatePlayButton(reel, true); });
                    video.addEventListener('pause', function () { updatePlayButton(reel, false); });
                }
            });

            viewport.addEventListener('scroll', function () {
                if (scrollFrame) return;
                scrollFrame = window.requestAnimationFrame(function () {
                    scrollFrame = null;
                    updateControls();
                    refreshPlayback();
                });
            }, { passive: true });

            window.addEventListener('scroll', refreshPlayback, { passive: true });
            window.addEventListener('resize', function () {
                updateControls();
                refreshPlayback();
            }, { passive: true });

            if ('IntersectionObserver' in window) {
                observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        var index = reels.indexOf(entry.target);
                        if (index < 0) return;
                        if (entry.isIntersecting && entry.intersectionRatio >= 0.48) {
                            playVideo(index);
                        } else {
                            pauseVideo(index);
                        }
                    });
                }, { threshold: [0, 0.2, 0.48, 0.7], rootMargin: '80px 0px' });

                reels.forEach(function (reel) { observer.observe(reel); });
            } else {
                refreshPlayback();
            }

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    videos.forEach(function (video, index) { pauseVideo(index); });
                } else {
                    refreshPlayback();
                }
            });

            updateControls();
            refreshPlayback();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDsVideoExperience, { once: true });
    } else {
        initDsVideoExperience();
    }
})();
</script>
