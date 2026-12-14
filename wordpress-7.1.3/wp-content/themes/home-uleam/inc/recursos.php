<?php
// Carga de CSS y JS del tema. Cada componente tiene su archivo en assets/css y assets/js.

// Módulos JS en orden. El primero conserva el handle "home-uleam" porque inc/documentos.php le añade datos (ULEAM_CI).
const ULEAM_JS = array( 'menu', 'slider', 'carrusel', 'documentos-sesiones', 'documentos-anios', 'documentos', 'consejo', 'horario', 'visor', 'organigrama', 'equipo', 'biblioteca', 'busqueda', 'chatbot', 'proyectos', 'pestanas', 'sistemas' );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'montserrat', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap', array(), null );

	// CSS: todos los assets/css/NN-*.css por orden de nombre (NN fija la cascada). Un archivo nuevo se carga solo.
	$prev = 'montserrat';
	$css = glob( "$dir/assets/css/*.css" );
	if ( $hoja = uleam_hoja_colores( $css ) ) { // otra paleta: una sola hoja ya recoloreada
		wp_enqueue_style( 'uleam-colores', $hoja, array( 'montserrat' ), null );
		$prev = 'uleam-colores';
		$css  = array();
	}
	foreach ( $css as $f ) {
		$h = 'uleam-' . basename( $f, '.css' );
		wp_enqueue_style( $h, "$uri/assets/css/" . basename( $f ), array( $prev ), filemtime( $f ) );
		$prev = $h;
	}

	wp_add_inline_style( $prev, uleam_iconos_css() );

	$prev = array();
	foreach ( ULEAM_JS as $i => $n ) {
		$h = $i ? "uleam-$n" : 'home-uleam';
		wp_enqueue_script( $h, "$uri/assets/js/$n.js", $prev, filemtime( "$dir/assets/js/$n.js" ), true );
		$prev = array( $h );
	}

	// Movimiento del hero: librerías alojadas en assets/vendor (versión fija en el nombre), solo en la portada.
	if ( is_front_page() ) {
		$deps = array();
		foreach ( array( 'gsap' => 'gsap-3.15.1', 'gsap-scroll' => 'ScrollTrigger-3.15.1', 'split-type' => 'split-type-0.3.4', 'lenis' => 'lenis-1.3.30', 'animejs' => 'anime-4.5.0' ) as $h => $f ) {
			wp_enqueue_script( $h, "$uri/assets/vendor/$f.min.js", array(), null, true );
			$deps[] = $h;
		}
		wp_enqueue_script( 'uleam-movimiento', "$uri/assets/js/movimiento.js", array_merge( $deps, array( 'uleam-slider' ) ), filemtime( "$dir/assets/js/movimiento.js" ), true );
		wp_enqueue_script( 'uleam-universo', "$uri/assets/js/universo.js", array( 'uleam-movimiento' ), filemtime( "$dir/assets/js/universo.js" ), true );
	}
} );
