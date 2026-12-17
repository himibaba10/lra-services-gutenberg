<?php
/**
 * Theme bootstrap. Each concern has its own file in inc/.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/styles.php';
require_once __DIR__ . '/inc/performance.php';
require_once __DIR__ . '/inc/navigation.php';
require_once __DIR__ . '/inc/images.php';
require_once __DIR__ . '/inc/logos.php';
