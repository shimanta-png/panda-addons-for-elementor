<?php
/*
Plugin Name: Panda Addons for Elementor
Plugin URI: https://example.com
Description: Simple modular plugin
Version: 1.0
Author: Shimanta Das
*/

if (!defined('ABSPATH')) {
    exit;
}

define('PAFE_PATH', plugin_dir_path(__FILE__));
define('PAFE_URL', plugin_dir_url(__FILE__));

require_once PAFE_PATH . 'inc/hero.php';