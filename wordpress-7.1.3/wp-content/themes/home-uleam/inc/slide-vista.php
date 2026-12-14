<?php
// Un slide del carrusel: lo usan la portada (index.php) y la vista previa del administrador (inc/vista-previa.php).
function uleam_slide_pintar( $p, $n, $extra = '' ) {
	// Variantes editables (inc/slide-admin.php): lado de la tarjeta (alterna por defecto) y tono azul del fondo.
	$frente = (int) get_post_meta( $p->ID, 'frente_id', true );
	$lado   = get_post_meta( $p->ID, 'lado', true );
	$lado   = in_array( $lado, array( 'der', 'izq' ), true ) ? $lado : 'izq';
	$tono   = slide_tono( $p->ID );
	$duo    = '1' === $tono ? uleam_duotono( get_post_thumbnail_id( $p ) ) : '';
	if ( get_post_meta( $p->ID, 'logo_centro', true ) ) : // solo la marca: foto de fondo opcional, sin tarjeta ?>
    <div class="slide azul logo-centro<?php echo esc_attr( $extra ); ?>">
      <?php echo get_the_post_thumbnail( $p, 'full', array( 'alt' => '' ) ); ?>
      <div class="wrap">
        <?php if ( $f = get_post_meta( $p->ID, 'franja', true ) ) : ?><p class="frase"><?php echo esc_html( $f ); ?></p><?php endif; ?>
        <h1><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-uleam-azul.png' ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( 'Uleam, ' . get_bloginfo( 'name' ) ) ); ?>"></h1>
      </div>
    </div>
	<?php return; endif; ?>
    <div class="slide lado-<?php echo esc_attr( $lado ); ?> tono-<?php echo esc_attr( $tono ); ?><?php echo $frente ? ' con-frente' : ''; ?><?php echo $duo ? ' duo' : ''; ?><?php echo has_post_thumbnail( $p ) ? '' : ' azul'; ?><?php echo esc_attr( $extra ); ?>">
      <?php if ( $duo ) : ?><img src="<?php echo esc_url( $duo ); ?>" alt=""><?php else : echo get_the_post_thumbnail( $p, 'full', array( 'alt' => '' ) ); endif; ?>
      <?php if ( ! has_post_thumbnail( $p ) ) : ?><div class="luces" aria-hidden="true"><i></i><i></i><i></i></div><?php endif; ?>
      <?php if ( $frente ) { echo wp_get_attachment_image( $frente, 'full', false, array( 'class' => 'frente', 'alt' => '' ) ); } ?>
      <?php if ( get_post_meta( $p->ID, 'sin_texto', true ) ) : ?>
      <h1 class="sr"><?php echo esc_html( get_the_title( $p ) ); ?></h1>
      <?php else : ?>
      <div class="wrap">
        <div class="tarjeta">
          <?php if ( $e = get_post_meta( $p->ID, 'etiqueta', true ) ) : ?><span class="etiq"><?php echo esc_html( $e ); ?></span><?php endif; ?>
          <h1><?php echo wp_kses_post( get_the_title( $p ) ); ?></h1>
          <?php if ( $f = get_post_meta( $p->ID, 'franja', true ) ) : ?><div class="franja"><?php echo esc_html( $f ); ?></div><?php endif; ?>
          <?php echo apply_filters( 'the_content', $p->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          <?php if ( ( $t = get_post_meta( $p->ID, 'boton_txt', true ) ) && ( $u = get_post_meta( $p->ID, 'boton_url', true ) ) ) : ?>
            <a class="btn" href="<?php echo esc_url( $u ); ?>"><?php echo esc_html( $t ); ?> <?php echo uleam_icon( 'arrow-right' ); ?></a>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
	<?php
}
