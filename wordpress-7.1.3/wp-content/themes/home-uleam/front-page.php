<?php
// Portada del Home: hero (slides), y la página "Contenido de la portada" (ahí está la galería "Destacados").
get_header();

$slides = new WP_Query( array( 'post_type' => 'slide', 'orderby' => 'menu_order', 'order' => 'ASC', 'posts_per_page' => 10 ) );
?>
<main>
<?php if ( $slides->have_posts() && get_post_meta( $slides->posts[0]->ID, 'logo_centro', true ) ) : // portada de marca: sin carrusel ?>
<section class="hero solo" id="inicio" aria-label="Universidad">
  <div class="slider"><?php uleam_slide_pintar( $slides->posts[0], 0, ' on' ); ?></div>
  <a class="bajar" href="#contenido" aria-label="Bajar al contenido"><i aria-hidden="true"></i></a>
</section>
<?php elseif ( $slides->have_posts() ) : ?>
<?php $seg = min( 30, max( 3, (int) get_theme_mod( 'uleam_slide_seg', 6 ) ) ); ?>
<section class="hero" id="inicio" aria-roledescription="carrusel" aria-label="Destacados principales" data-seg="<?php echo (int) $seg; ?>" data-auto="<?php echo get_theme_mod( 'uleam_slide_auto', true ) ? 1 : 0; ?>" style="--seg:<?php echo (int) $seg; ?>s">
  <div class="slider" id="slider">
  <?php $n = 0; while ( $slides->have_posts() ) : $slides->the_post(); ?>
    <?php uleam_slide_pintar( get_post(), $n++ ); ?>
  <?php endwhile; wp_reset_postdata(); ?>
  </div>
  <div class="ctrl">
    <button id="pausa" aria-label="Pausar carrusel"><?php echo uleam_icon( 'pause' ); ?></button>
    <div class="puntos" id="puntos"></div>
    <button id="prev" aria-label="Banner anterior"><?php echo uleam_icon( 'chevron-left' ); ?></button>
    <button id="next" aria-label="Banner siguiente"><?php echo uleam_icon( 'chevron-right' ); ?></button>
  </div>
</section>
<?php endif; ?>

<?php if ( $ini = get_page_by_path( 'inicio-contenido' ) ) : ?>
<div class="pagina-cont inicio-cont" id="contenido"><?php echo apply_filters( 'the_content', $ini->post_content ); ?></div>
<?php endif; ?>
</main>
<?php get_footer();
