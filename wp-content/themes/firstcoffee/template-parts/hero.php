<?php
/**
 * Hero: título (la última palabra en dorado), bajada, botones y video o imagen principal.
 */
$fc_titulo  = fct_opt( 'hero_titulo', 'Kit Profesional First Coffee' );
$fc_precio  = function_exists( 'fc_opt_num' ) ? fc_opt_num( 'precio_equipo' ) : 0;
$fc_entrega = fct_opt( 'entrega_texto' );
$fc_palabras = preg_split( '/\s+/u', trim( $fc_titulo ) );
$fc_video   = (int) fct_opt( 'hero_video' );
$fc_poster  = (int) fct_opt( 'hero_poster' );
$fc_video_u = $fc_video ? wp_get_attachment_url( $fc_video ) : '';
$fc_poster_u = $fc_poster ? wp_get_attachment_image_url( $fc_poster, 'full' ) : '';
?>
<section class="hero wrap" id="hero">
	<div class="hero-top">
		<h1 id="claim" aria-label="<?php echo esc_attr( $fc_titulo ); ?>">
			<?php
			$fc_ult = count( $fc_palabras ) - 1;
			foreach ( $fc_palabras as $fc_i => $fc_p ) {
				printf( '<span class="w%s" style="--i:%d" aria-hidden="true">%s</span>', $fc_i === $fc_ult ? ' hl' : '', (int) $fc_i, esc_html( $fc_p ) );
			}
			?>
		</h1>
		<div class="hero-side">
			<p class="lead"><?php echo esc_html( fct_opt( 'hero_bajada' ) ); ?></p>
			<div class="hero-ctas">
				<a class="btn magnet" href="#cotizar" data-cursor="Reservar">Reservar mi kit</a>
				<a class="btn ghost" href="#kit">Ver qué incluye</a>
			</div>
			<?php if ( $fc_precio || $fc_entrega ) : ?>
				<p class="hero-datos">
					<?php if ( $fc_precio ) : ?><span><b>$<?php echo esc_html( fc_num( $fc_precio ) ); ?></b> kit completo</span><?php endif; ?>
					<?php if ( $fc_entrega ) : ?><span>Próxima entrega: <b><?php echo esc_html( $fc_entrega ); ?></b></span><?php endif; ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
	<div class="hero-media" id="heroMedia">
		<?php if ( $fc_video_u ) : ?>
			<video class="media-cover" src="<?php echo esc_url( $fc_video_u ); ?>" <?php echo $fc_poster_u ? 'poster="' . esc_url( $fc_poster_u ) . '"' : ''; ?> autoplay muted loop playsinline preload="metadata" aria-label="Equipo First Coffee en uso"></video>
		<?php elseif ( $fc_poster_u ) : ?>
			<img class="media-cover" src="<?php echo esc_url( $fc_poster_u ); ?>" alt="Equipo First Coffee en uso" fetchpriority="high">
		<?php else : ?>
			<div class="scene" aria-hidden="true"><div class="lanes l1"></div><div class="lanes l2"></div><div class="car c1"></div><div class="car c2"></div><div class="car c3"></div><div class="car c4"></div><div class="barista"></div></div>
		<?php endif; ?>
	</div>
</section>
