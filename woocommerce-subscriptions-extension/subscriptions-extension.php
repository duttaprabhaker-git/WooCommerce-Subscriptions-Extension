<?php
/*
Plugin Name: WooCommerce Subscriptions Extension
Description: Extends WooCommerce Subscriptions with custom status handling and notifications.
Version: 1.0.0
Author: Prabhaker Dutta
*/

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'includes/class-subscriptions-extension.php';

new WC_Subscriptions_Extension();
