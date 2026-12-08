<?php

/**
 * Template: generic theme class.
 *
 * Location: src/BaseTheme/<Area>/<ClassName>.php
 * Replace: <Area>, <ClassName>, the method names and the docblocks.
 * Remove this header comment after copying.
 */

namespace BaseTheme\Area;

/**
 * Short description of the class responsibility.
 *
 * @package BaseTheme\Area
 */
final class ClassName
{
    /**
     * Short description of what the method returns.
     *
     * @param   int  $post_id  Post ID.
     *
     * @return array<string, mixed>
     */
    public static function getData(int $post_id): array
    {
        if ($post_id <= 0) {
            return [];
        }

        // Use WordPress APIs. No raw SQL.
        $post = get_post($post_id);

        if (!$post instanceof \WP_Post) {
            return [];
        }

        return [
            'title' => get_the_title($post),
            'url'   => get_permalink($post),
        ];
    }
}
