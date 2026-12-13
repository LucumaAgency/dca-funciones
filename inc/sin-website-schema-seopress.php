<?php
/**
 * Quita el JSON-LD "WebSite" (id="website-schema") que SEOPress imprime en la portada.
 * Así queda solo el JSON-LD de Andrés (WebSite + RealEstateAgent + Person).
 * SEOPress 9.x imprime el bloque con este filtro; en 10.4+ una respuesta vacía también lo quita del @graph.
 * Agregado: 11-dic-2026.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'seopress_schemas_website_html', '__return_empty_string' );
