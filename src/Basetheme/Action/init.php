<?php

namespace Basetheme\Action;

/**
 * Init action.
 */
class init
{

    /**
     * Change post support options.
     */
    public static function registerPostSupport(): void
    {
        add_theme_support('post-thumbnails', ['post', 'page']);
        add_post_type_support('page', 'excerpt');
    }

    public static function registerThemePatternsCategory(): void
    {
        // Register pattern category
        register_block_pattern_category(
            get_template_directory(),
            ['label' => ucfirst(wp_get_theme()->get('Name'))]
        );
    }
}