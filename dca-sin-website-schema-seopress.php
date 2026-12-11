<?php
/**
 * Plugin Name: DCA · Quitar WebSite schema de SEOPress
 * Description: Apaga el JSON-LD "WebSite" (id="website-schema") que SEOPress imprime en la portada. Así queda solo el JSON-LD de Andrés (WebSite + RealEstateAgent + Person). Desactivar este plugin lo devuelve.
 * Version: 1.0.0
 * Author: Lucuma Agency
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// SEOPress 9.x imprime el bloque con este filtro; en 10.4+ una respuesta vacía también lo quita del @graph.
add_filter( 'seopress_schemas_website_html', '__return_empty_string' );
