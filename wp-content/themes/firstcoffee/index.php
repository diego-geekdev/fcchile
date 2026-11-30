<?php
/**
 * Plantilla general: páginas internas (La empresa, Ficha, Manual, Servicio, Brochures…) y cualquier otra.
 * El extracto de la página se muestra como bajada bajo el título.
 * El movimiento (índice, apariciones, cifras, barras) lo agrega assets/js/pagina.js.
 */
get_header();
?>
<main id="top" class="pagina">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			$fc_padre   = wp_get_post_parent_id( get_the_ID() );
			$fc_vecinas = fct_paginas_vecinas( get_the_ID() );
			$fc_wa      = fct_whatsapp( 'Hola, quiero cotizar un equipo First Coffee' );
			?>
			<article <?php post_class( 'pagina-art' ); ?>>
				<header class="pagina-head">
					<div class="pagina-deco" aria-hidden="true"><span class="lanes l1"></span><span class="lanes l2"></span></div>
					<div class="wrap pagina-head-in">
						<span class="eyebrow">
							<?php if ( $fc_padre ) : ?>
								<a href="<?php echo esc_url( get_permalink( $fc_padre ) ); ?>"><?php echo esc_html( get_the_title( $fc_padre ) ); ?></a>
							<?php else : ?>
								First Coffee
							<?php endif; ?>
						</span>
						<h1 aria-label="<?php echo esc_attr( get_the_title() ); ?>">
							<?php
							foreach ( preg_split( '/\s+/u', trim( get_the_title() ) ) as $fc_i => $fc_p ) {
								printf( '<span class="w" style="--i:%d" aria-hidden="true">%s</span> ', (int) $fc_i, esc_html( $fc_p ) );
							}
							?>
						</h1>
						<?php if ( has_excerpt() ) : ?>
							<p class="lead pagina-bajada"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
					</div>
				</header>

				<div class="pagina-layout wrap">
					<aside class="pagina-toc" id="paginaToc" hidden aria-label="En esta página">
						<div class="toc-in"><span class="toc-tit">En esta página</span><div class="toc-lista"></div></div>
					</aside>
					<div class="pagina-cuerpo"><?php the_content(); ?></div>
				</div>

				<?php if ( $fc_vecinas['prev'] || $fc_vecinas['next'] ) : ?>
					<nav class="pagina-sig wrap" aria-label="Otras páginas">
						<?php if ( $fc_vecinas['prev'] ) : ?>
							<a class="sig-prev" href="<?php echo esc_url( $fc_vecinas['prev'][0] ); ?>"><span>← Anterior</span><b><?php echo esc_html( $fc_vecinas['prev'][1] ); ?></b></a>
						<?php else : ?><span></span><?php endif; ?>
						<?php if ( $fc_vecinas['next'] ) : ?>
							<a class="sig-next" href="<?php echo esc_url( $fc_vecinas['next'][0] ); ?>"><span>Siguiente →</span><b><?php echo esc_html( $fc_vecinas['next'][1] ); ?></b></a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

				<section class="pagina-cta wrap" aria-label="Cotizar">
					<div class="cta-in">
						<div class="cta-deco" aria-hidden="true"><span class="lanes l1"></span></div>
						<span class="eyebrow">Parte con tu equipo</span>
						<h2>¿Lo quieres para tu negocio?</h2>
						<p class="lead">Cuéntanos dónde piensas vender y te enviamos precio, plazo de entrega y forma de compra.</p>
						<div class="cta-btns">
							<a class="btn" href="<?php echo esc_url( home_url( '/#cotizar' ) ); ?>">Cotizar mi equipo</a>
							<?php if ( '#cotizar' !== $fc_wa ) : ?>
								<a class="btn ghost" href="<?php echo esc_url( $fc_wa ); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
							<?php endif; ?>
						</div>
					</div>
				</section>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<header class="pagina-head">
			<div class="wrap pagina-head-in">
				<span class="eyebrow">Error 404</span>
				<h1>No encontramos esta página</h1>
				<p class="lead">Puede que el enlace esté mal escrito o que la página ya no exista.</p>
				<p style="margin-top:28px"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a></p>
			</div>
		</header>
	<?php endif; ?>
</main>
<?php
get_footer();
