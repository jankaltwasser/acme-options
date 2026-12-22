<?php
/**
 * Plugin Name: ACME Options (Beispiel)
 * Description: Beispiel für Theme-Optionen mit ACF PRO: Seiten, Felder, Validierung, eigenes Styling.
 * Version:     1.0.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * License:     GPL-2.0-or-later
 *
 * Im Theme: Ordner nach inc/options/ kopieren, diese Datei aus der functions.php laden und
 * ACME_OPTIONS_URL auf get_theme_file_uri( 'inc/options' ) setzen.
 *
 * @package Acme\Options
 */

defined( 'ABSPATH' ) || exit;

define( 'ACME_OPTIONS_DIR', __DIR__ );
define( 'ACME_OPTIONS_URL', plugins_url( '', __FILE__ ) );

require_once __DIR__ . '/inc/Schema.php';
require_once __DIR__ . '/inc/Options.php';
require_once __DIR__ . '/inc/Fields.php';
require_once __DIR__ . '/inc/Pages.php';
require_once __DIR__ . '/inc/AdminUi.php';
require_once __DIR__ . '/inc/Reset.php';
require_once __DIR__ . '/inc/Frontend.php';

Acme\Options\Fields::register();
Acme\Options\Pages::register();
Acme\Options\AdminUi::register();
Acme\Options\Reset::register();
Acme\Options\Frontend::register();
