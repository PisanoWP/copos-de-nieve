<?php
/**
 * Plugin Name: Copos de Nieve
 * Version: 1.1.0
 * Plugin URI: https://github.com/PisanoWP/copos-de-nieve
 * Description: Copos de nieve cayendo por la pantalla
 * Author: Juan Carlos Gómez-Lobo
 * Author URI: https://github.com/PisanoWP/
 * Requires at least: 4.0
 * Requires PHP: 7.0
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: copos-de-nieve
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-copos-de-nieve-settings.php';
require_once __DIR__ . '/includes/class-copos-de-nieve.php';

function copos_de_nieve() {
	return copos_de_nieve::instance( __FILE__, '1.1.0' );
}

copos_de_nieve();
