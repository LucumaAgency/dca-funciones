<?php
/**
 * Redirecciones de la bio (302 al inicio con UTM) para medir en Analytics de qué red viene cada visita:
 * /ig, /tiktok, /youtube y /fb → https://depasconandres.com/?utm_source=<red>&utm_medium=bio
 * Pedido por Andrés. Agregado: 12-dic-2026.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'template_redirect',
	function () {
		$rutas = array(
			'ig'      => 'instagram',
			'tiktok'  => 'tiktok',
			'youtube' => 'youtube',
			'fb'      => 'facebook',
		);

		$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
		$path = strtolower( $path );

		if ( isset( $rutas[ $path ] ) ) {
			$destino = add_query_arg(
				array(
					'utm_source' => $rutas[ $path ],
					'utm_medium' => 'bio',
				),
				home_url( '/' )
			);
			nocache_headers();
			wp_redirect( $destino, 302, 'DCA bio' );
			exit;
		}
	},
	0
);
