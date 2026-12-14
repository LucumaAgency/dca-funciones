<?php
/**
 * /llms.txt de la raíz = inc/llms.txt (el de Andrés, repo github.com/depasconandres/inicio), en vez del que genera SEOPress PRO.
 * Para actualizarlo: reemplazar inc/llms.txt y actualizar el plugin desde Deployer for Git.
 * Se responde en plugins_loaded (muy temprano), antes de que SEOPress lo genere. Agregado: 13-dic-2026.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'plugins_loaded',
	function () {
		$path = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		if ( '/llms.txt' !== $path ) {
			return;
		}
		$archivo = __DIR__ . '/llms.txt';
		if ( ! is_readable( $archivo ) ) {
			return;   // sin archivo, que siga SEOPress
		}
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: public, max-age=3600' );
		readfile( $archivo );
		exit;
	},
	-9999
);
