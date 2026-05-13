<?php
/**
 * Plugin Name: ExzentSEO
 * Plugin URI:  https://exzent.de
 * Description: SEO Suite für EXZENT – Redirects, Meta Tags, Title Tags, JSON-LD Schema, Open Graph und mehr.
 * Version:     1.0.0
 * Author:      EXZENT
 * Author URI:  https://exzent.de
 * License:     GPL-2.0+
 * Text Domain: exzent-seo
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'EXZENT_SEO_VERSION', '1.0.0' );
define( 'EXZENT_SEO_PATH', plugin_dir_path( __FILE__ ) );
define( 'EXZENT_SEO_URL', plugin_dir_url( __FILE__ ) );

require_once EXZENT_SEO_PATH . 'includes/admin-settings.php';
require_once EXZENT_SEO_PATH . 'includes/redirects.php';
require_once EXZENT_SEO_PATH . 'includes/json-ld-meta-box.php';
require_once EXZENT_SEO_PATH . 'includes/seo-meta-boxes.php';
require_once EXZENT_SEO_PATH . 'includes/seo-output.php';
require_once EXZENT_SEO_PATH . 'includes/schema-org.php';
require_once EXZENT_SEO_PATH . 'includes/rest-api.php';
