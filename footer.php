</main>

<footer class="site-footer">

    <div class="footer-inner">

        <h3>Dr. Saffron</h3>

        <p>The Golden Touch of Saffron.</p>

        <div class="footer-links">

            <a href="<?php echo esc_url(home_url('/')); ?>">
                Home
            </a>

            <?php if (class_exists('WooCommerce')) : ?>

                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
                    Shop
                </a>

            <?php endif; ?>

            <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                Contact
            </a>

        </div>

        <p>
            &copy; <?php echo esc_html(date('Y')); ?>
            Dr. Saffron. All rights reserved.
        </p>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>