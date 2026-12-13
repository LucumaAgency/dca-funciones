<?php
/**
 * Plugin Name: DCA · Funciones de la web
 * Description: Funciones propias de depasconandres.com. Cada función vive en su archivo dentro de /inc.
 * Version: 1.1.0
 * Author: Lucuma Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach ( glob( __DIR__ . '/inc/*.php' ) as $dca_archivo ) {
	require_once $dca_archivo;
}
