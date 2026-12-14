<?php
/**
 * Página Alquilar (13-dic-2026, pedido de Andrés):
 * - 301 de la página vieja /quieroalquilarmidepartamento/ a /alquilar-departamento/.
 * - og:type "website" en /alquilar-departamento/ (SEOPress pone "article" a todas las páginas y no tiene opción por página).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'template_redirect',
	function () {
		$path = strtolower( trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) );
		if ( 'quieroalquilarmidepartamento' === $path ) {
			$destino = home_url( '/alquilar-departamento/' );
			$query   = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY );
			if ( '' !== $query ) {
				$destino .= '?' . $query;   // conserva UTM y otros parámetros de los links viejos
			}
			wp_redirect( $destino, 301, 'DCA alquilar' );
			exit;
		}
	},
	0
);

add_filter(
	'seopress_social_og_type',
	function ( $html ) {
		if ( is_page( 'alquilar-departamento' ) ) {
			return '<meta property="og:type" content="website">' . "\n";
		}
		return $html;
	}
);
