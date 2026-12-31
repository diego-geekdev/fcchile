<?php
/**
 * «Qué incluye el kit»: las piezas del kit completo, una por tarjeta, y los accesorios aparte.
 * Fotos en assets/img/equipo/. Las piezas sin foto usan un dibujo de línea.
 * Para cambiar una foto, reemplaza el archivo con el mismo nombre.
 */
$fc_incluye = array(
	array( 'Estanque de acero inoxidable', 'Capacidad de 10 litros.', 'barril', '' ),
	array( 'Sistema de dispensación', 'Válvulas, conexiones y mangueras de tipo hidráulico.', 'grifo-mano', '' ),
	array( 'Mochila ergonómica', 'Para facilitar el transporte y la operación.', 'mochila', '' ),
	array( 'Percoladora', 'Para la preparación del café.', '', 'percoladora' ),
	array( 'Moledor de café', '', '', 'moledor' ),
);
$fc_accesorios = array(
	array( 'Dispensador de vasos', 'Va al costado de la mochila y suelta un vaso a la vez.', 'dispensador' ),
	array( 'Delantal', 'Tres bolsillos para tener a mano lo de cada venta.', 'delantal' ),
	array( 'Funda para POS', 'Para cobrar con tarjeta en la calle.', 'pos' ),
);
$fc_iconos = array(
	'percoladora' => '<svg viewBox="0 0 120 120" aria-hidden="true"><path d="M38 30h44l-4 14H42z"/><path d="M42 44h36v46a8 8 0 0 1-8 8H50a8 8 0 0 1-8-8z"/><path d="M78 56h8a8 8 0 0 1 8 8v8a8 8 0 0 1-8 8h-8"/><path d="M52 22c0-6 6-6 6-12M64 22c0-6 6-6 6-12"/><path d="M34 104h52"/></svg>',
	'moledor'     => '<svg viewBox="0 0 120 120" aria-hidden="true"><path d="M40 52h40v44a6 6 0 0 1-6 6H46a6 6 0 0 1-6-6z"/><path d="M44 52l6-18h20l6 18"/><path d="M60 34V22"/><path d="M60 22h22"/><circle cx="86" cy="22" r="5"/><path d="M50 72h20M50 84h20"/></svg>',
);
$fc_img_equipo = function ( $nombre ) {
	return fct_img( 'equipo/' . $nombre . '.jpg' );
};
$fc_dentro = get_page_by_path( 'por-dentro' );
?>
<section class="sec wrap kit2" id="kit">
	<div class="sec-head rv">
		<span class="eyebrow">Qué incluye</span>
		<h2>El kit completo.</h2>
		<p class="lead"><?php echo esc_html( fct_opt( 'kit_bajada', 'Cada equipo es ensamblado por nosotros, buscando entregar una solución robusta, funcional y práctica para el trabajo diario.' ) ); ?></p>
	</div>

	<ol class="kit2-grid" aria-label="Piezas del kit completo">
		<?php foreach ( $fc_incluye as $fc_n => $fc_p ) : ?>
			<li class="kit2-it rv" style="--d:<?php echo (int) $fc_n; ?>">
				<div class="kit2-foto<?php echo $fc_p[2] ? '' : ' icono'; ?>">
					<?php if ( $fc_p[2] ) : ?>
						<img src="<?php echo esc_url( $fc_img_equipo( $fc_p[2] ) ); ?>" alt="<?php echo esc_attr( $fc_p[0] ); ?>" width="1200" height="1500" loading="lazy" decoding="async">
					<?php else : ?>
						<?php echo $fc_iconos[ $fc_p[3] ]; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG fijo del tema. ?>
					<?php endif; ?>
					<span class="kit2-n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $fc_n + 1 ) ); ?></span>
				</div>
				<h3><?php echo esc_html( $fc_p[0] ); ?></h3>
				<?php if ( $fc_p[1] ) : ?><p><?php echo esc_html( $fc_p[1] ); ?></p><?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>

	<div class="kit2-acc rv">
		<div class="kit2-acc-head">
			<h3>Accesorios</h3>
			<p>No vienen en el kit completo. Pregúntanos por ellos al reservar.</p>
		</div>
		<ul class="kit2-acc-lista">
			<?php foreach ( $fc_accesorios as $fc_a ) : ?>
				<li>
					<img src="<?php echo esc_url( $fc_img_equipo( $fc_a[2] ) ); ?>" alt="" width="1200" height="1500" loading="lazy" decoding="async">
					<div><b><?php echo esc_html( $fc_a[0] ); ?></b><span><?php echo esc_html( $fc_a[1] ); ?></span></div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<div class="kit2-ctas rv">
		<?php if ( $fc_dentro && 'publish' === $fc_dentro->post_status ) : ?>
			<a class="btn ghost" href="<?php echo esc_url( get_permalink( $fc_dentro ) ); ?>">Ver el equipo en fotos</a>
		<?php endif; ?>
		<a class="btn ghost" href="<?php echo esc_url( fct_pagina_url( 'ficha' ) ); ?>">Ficha técnica</a>
		<a class="btn" href="#precio">Ver precio</a>
	</div>
</section>
