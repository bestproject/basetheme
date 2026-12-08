<?php

/**
 * Template: action class for a WordPress hook.
 *
 * Location: src/Basetheme/Action/<hook_name>.php. The class name must equal the hook name.
 * Register each method in functions.php:
 *
 *     use Basetheme\Action\hook_name;
 *     add_action('hook_name', [hook_name::class, 'methodName']);
 *
 * Remove this header comment after copying.
 */

namespace Basetheme\Action;

use BestProject\Helper\AssetsHelper;
use Exception;

/**
 * Methods running on the hook_name action.
 *
 * @package Basetheme\Action
 */
final class hook_name
{
    /**
     * Short description of the callback.
     *
     * @return void
     *
     * @throws Exception
     */
    public static function methodName(): void
    {
        // Example: load an entry point only where it is needed.
        if (!is_front_page()) {
            return;
        }

        AssetsHelper::addEntryPointAssets('entry-name', true);
    }
}
