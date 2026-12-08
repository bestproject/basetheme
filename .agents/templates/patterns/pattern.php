<?php
/**
 * Title: Pattern Title
 * Slug: basetheme/pattern-slug
 * Categories: Basetheme
 * Description: Short English description of the pattern.
 * Keywords: keyword, another
 * Viewport Width: 1400
 *
 * Template: block pattern.
 * Location: patterns/<pattern-slug>.php
 * Spec: https://developer.wordpress.org/themes/patterns/registering-patterns/
 * Rules: use core  or theme delivered blocks, palette color slugs and font-size slugs from after_setup_theme.php, translatable strings,
 * and escaped output. Remove these template notes after copying.
 */
?>
<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container">
    <!-- wp:heading {"level":2,"fontSize":"2"} -->
    <h2 class="wp-block-heading has-2-font-size"><?php echo esc_html__('Section heading', 'basetheme'); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"fontSize":"normal"} -->
    <p class="has-normal-font-size"><?php echo esc_html__('Short introduction text.', 'basetheme'); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons -->
    <div class="wp-block-buttons">
        <!-- wp:button {"className":"is-style-fill"} -->
        <div class="wp-block-button is-style-fill">
            <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__('Read more', 'basetheme'); ?></a>
        </div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
