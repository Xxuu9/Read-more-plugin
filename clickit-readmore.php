<?php

/** 
 * Plugin Name: Clickit Readmore
 * Description: A lightweight WordPress plugin that lets you easily add and fully customize “Read More” expandable content using a simple shortcode and flexible styling options.
 * Author:Xiangxu
 * Version: 1.0
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: clickit-readmore
 */

if (!defined('ABSPATH')) exit;
require plugin_dir_path(__FILE__) . 'includes/clickit-readmore-enqueue.php';
require plugin_dir_path(__FILE__) . 'includes/clickit-readmore-settings-page.php';
require plugin_dir_path(__FILE__) . 'includes/clickit-readmore-shortcode.php';
