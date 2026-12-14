<?php
// Cabecera del Home: menús de la barra superior, mega-menú (icono y descripción), logo claro y botón de admisión.

const ULEAM_ADMISION = array( 'Admisión', 'https://admision.uleam.edu.ec/' );

add_action( 'after_setup_theme', function () {
	register_nav_menus( array(
		'sedes'    => 'Barra superior: sedes (izquierda)',
		'superior' => 'Barra superior: accesos (derecha)',
	) );
} );

// Opciones del mega-menú: icono elegido en Apariencia → Menús y la Descripción del elemento como segunda línea.
add_filter( 'walker_nav_menu_start_el', function ( $html, $item, $depth, $args ) {
	if ( ! $depth || ( $args->theme_location ?? '' ) !== 'principal' ) {
		return $html;
	}
	$icono = get_post_meta( $item->ID, '_uleam_icono', true );
	$texto = '<span class="mm-txt"><b>' . esc_html( $item->title ) . '</b>' . ( $item->description ? '<small>' . esc_html( $item->description ) . '</small>' : '' ) . '</span>';
	return preg_replace_callback( '/(<a\b[^>]*>).*(<\/a>)/s', fn( $m ) => $m[1] . uleam_icon( $icono ?: 'arrow-right' ) . $texto . $m[2], $html );
}, 10, 4 );

add_action( 'customize_register', function ( $c ) {
	$c->add_setting( 'uleam_admision_txt', array( 'default' => ULEAM_ADMISION[0], 'sanitize_callback' => 'sanitize_text_field' ) );
	$c->add_control( 'uleam_admision_txt', array( 'section' => 'uleam', 'label' => 'Botón de la cabecera: texto (vacío lo oculta)' ) );
	$c->add_setting( 'uleam_admision_url', array( 'default' => ULEAM_ADMISION[1], 'sanitize_callback' => 'esc_url_raw' ) );
	$c->add_control( 'uleam_admision_url', array( 'section' => 'uleam', 'label' => 'Botón de la cabecera: enlace', 'type' => 'url' ) );
	$c->add_setting( 'uleam_logo_claro', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$c->add_control( new WP_Customize_Image_Control( $c, 'uleam_logo_claro', array( 'section' => 'uleam', 'label' => 'Logo blanco para la cabecera azul (si está vacío: emblema y nombre)' ) ) );
}, 20 );

function uleam_logo_claro() {
	if ( $u = get_theme_mod( 'uleam_logo_claro' ) ) {
		return '<img src="' . esc_url( $u ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	}
	return '<img class="emblema" src="' . esc_url( get_template_directory_uri() . '/assets/emblema-blanco.png' ) . '" width="96" height="112" alt="">'
		. '<span class="marca-txt"><b>Uleam</b><small>Universidad Laica Eloy Alfaro de Manabí</small></span>';
}
