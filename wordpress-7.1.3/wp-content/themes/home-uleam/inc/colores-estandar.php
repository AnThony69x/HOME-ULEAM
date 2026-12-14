<?php
// Estándar Uleam: colores institucionales obligatorios (ver ../.claude/rules/estandar-colores.md de la carpeta Uleam).
// Personal y organigrama en azul; el director en rojo (10-organigrama.css). No borra lo guardado: solo lo ignora.

// Color por área del organigrama: siempre vacío, para que se use el azul por defecto.
add_filter( 'get_term_metadata', function ( $valor, $id, $clave ) {
	if ( 'color' !== $clave ) {
		return $valor;
	}
	$termino = get_term( $id );
	return $termino && ! is_wp_error( $termino ) && 'area' === $termino->taxonomy ? array( '' ) : $valor;
}, 10, 3 );

// Paleta del sitio: siempre la institucional.
foreach ( array( 'uleam_paleta' => 'institucional', 'uleam_color_principal' => '', 'uleam_color_acento' => '' ) as $ajuste => $fijo ) {
	add_filter( "theme_mod_$ajuste", function () use ( $fijo ) {
		return $fijo;
	} );
}
add_action( 'customize_register', function ( $c ) {
	foreach ( array( 'uleam_paleta', 'uleam_color_principal', 'uleam_color_acento' ) as $ajuste ) {
		$c->remove_control( $ajuste );
	}
	$c->remove_section( 'uleam_colores' );
}, 100 );
