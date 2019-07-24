<?php
/*
Plugin Name: ForumWP
Plugin URI: https://forumwpplugin.com/
Description: A full-featured, powerful forum plugin for WordPress
Version: 1.0.2-beta1
Author: ForumWP
Author URI: https://forumwpplugin.com/
Text Domain: forumwp
Domain Path: /languages
*/

defined( 'ABSPATH' ) || exit;

require_once( ABSPATH . 'wp-admin/includes/plugin.php' );
$plugin_data = get_plugin_data( __FILE__ );

define( 'fmwp_url', plugin_dir_url( __FILE__ ) );
define( 'fmwp_path', plugin_dir_path( __FILE__ ) );
define( 'fmwp_plugin', plugin_basename( __FILE__ ) );
define( 'fmwp_author', $plugin_data['AuthorName'] );
define( 'fmwp_version', $plugin_data['Version'] );
define( 'fmwp_plugin_name', $plugin_data['Name'] );

require_once 'includes/class-functions.php';
require_once 'includes/class-init.php';

//run
FMWP();