<?php
// Los scripts del tema leen atributos data-* (horario, chat, documentos, visor). KSES los deja pasar, así que quien no puede
// escribir HTML libre podría usarlos para inyectar código: se quitan al guardar. Se conservan los que usan los bloques de WordPress.

const ULEAM_DATA_PERMITIDOS = array( 'data-fn', 'data-id', 'data-type', 'data-align' );

function uleam_sin_data( $html ) {
	if ( false === stripos( $html, 'data-' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $html;
	}
	$p = new WP_HTML_Tag_Processor( $html );
	while ( $p->next_tag() ) {
		foreach ( (array) $p->get_attribute_names_with_prefix( 'data-' ) as $a ) {
			if ( ! in_array( $a, ULEAM_DATA_PERMITIDOS, true ) && 0 !== strpos( $a, 'data-wp-' ) ) {
				$p->remove_attribute( $a );
			}
		}
	}
	return $p->get_updated_html();
}

add_filter( 'wp_insert_post_data', function ( $datos ) {
	if ( 'customize_changeset' !== $datos['post_type'] && ! current_user_can( 'unfiltered_html' ) ) {
		foreach ( array( 'post_content', 'post_excerpt' ) as $k ) {
			$datos[ $k ] = wp_slash( uleam_sin_data( wp_unslash( $datos[ $k ] ) ) );
		}
	}
	return $datos;
}, 99 );

// Al pintar: los atributos de los bloques y las notas al pie no pasan por el filtro de guardado.
// Se conservan los data-wp-* de WordPress; el bloque HTML ya se limpia al guardar.
add_filter( 'render_block', function ( $html, $bloque ) {
	$n = (string) ( $bloque['blockName'] ?? '' );
	return 0 === strpos( $n, 'core/' ) && 'core/html' !== $n ? uleam_sin_data( $html ) : $html;
}, 99, 2 );

// XML-RPC no se usa y permitiría escribir tipos de diseño saltándose los límites del rol.
add_filter( 'xmlrpc_enabled', '__return_false' );
