<?php

namespace BestProject\PostType;

class Page
{

    public const string POST_TYPE = 'page';

    public static function getHierarchicalList(array $args = []): array
    {
        $args = wp_parse_args([
            'post_status' => 'publish',
            'post_type'   => self::POST_TYPE,
            'sort_column' => 'menu_order,post_title',
            'sort_order'  => 'ASC',
        ], $args);

	    $result = [];
        self::getChildren(0, 0, $result, $args);

        return $result;
    }

    private static function getChildren(int $parent = 0, int $level = 0, array &$result = [], array $args = []): void
    {
        $pages = get_pages(wp_parse_args($args, [
            'parent'      => $parent,
        ]));

        foreach ($pages as $page) {
            $result[] = [
                'ID'    => $page->ID,
                'title' => str_repeat('--', $level) . ' ' . $page->post_title,
            ];

            self::getChildren($page->ID, $level + 1, $result);
        }
    }
}