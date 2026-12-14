<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header>
  <div class="topbar">
    <div class="wrap">
      <?php if ( has_nav_menu( 'sedes' ) ) : ?>
      <nav class="sedes" aria-label="Sedes"><?php wp_nav_menu( array( 'theme_location' => 'sedes', 'container' => false, 'menu_class' => 'sedes-lista', 'depth' => 1 ) ); ?></nav>
      <?php else : ?><span></span><?php endif; ?>
      <div class="topbar-der">
        <?php if ( has_nav_menu( 'superior' ) ) : ?>
        <nav aria-label="Accesos"><?php wp_nav_menu( array( 'theme_location' => 'superior', 'container' => false, 'depth' => 2, 'menu_class' => 'superior' ) ); ?></nav>
        <?php endif; ?>
        <div class="sociales">
          <?php foreach ( uleam_redes( true ) as $k => $r ) : ?>
            <a href="<?php echo esc_url( $r[0] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $r[1] . ' (se abre en otra pestaña)' ); ?>"><?php echo uleam_icon( $k ); ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="navbar-wrap">
    <div class="wrap navbar">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ', inicio' ); ?>"><?php echo uleam_logo_claro(); ?></a>
      <nav class="principal" aria-label="Principal">
        <?php wp_nav_menu( array( 'theme_location' => 'principal', 'container' => false, 'menu_class' => 'menu', 'menu_id' => 'menu', 'depth' => 2, 'fallback_cb' => false ) ); ?>
      </nav>
      <details class="buscar-caja">
        <summary aria-label="Buscar"><?php echo uleam_icon( 'search' ); ?></summary>
        <?php uleam_buscador( 'buscar-panel' ); ?>
      </details>
      <?php if ( $t = get_theme_mod( 'uleam_admision_txt', ULEAM_ADMISION[0] ) ) : ?>
        <a class="btn-admision" href="<?php echo esc_url( get_theme_mod( 'uleam_admision_url', ULEAM_ADMISION[1] ) ); ?>"><?php echo esc_html( $t ); ?></a>
      <?php endif; ?>
      <button class="iconbtn menu-btn" id="toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu"><?php echo uleam_icon( 'menu' ); ?><span>Menú</span></button>
    </div>
  </div>
</header>
<span id="contenido" tabindex="-1"></span>
