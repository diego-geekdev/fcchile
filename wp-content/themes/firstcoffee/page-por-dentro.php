<?php
/**
 * Página «Por dentro» (slug por-dentro): el equipo pieza por pieza con fotos reales.
 * Cuelga de la sección «El equipo» del inicio (no va en el menú): se entra desde el botón de esa sección.
 * WordPress usa esta plantilla sola para la página con slug «por-dentro».
 * Fotos en assets/img/equipo/. Textos de las piezas: en $fc_piezas, más abajo.
 * Galería ampliable y movimiento: assets/js/pagina.js.
 */
get_header();

$fc_piezas = array(
	array(
		'id'    => 'mochila',
		't'     => 'La mochila ergonómica',
		'd'     => 'Es la casa del estanque. Va acolchada por dentro, tiene una ventana transparente al frente y se abre por el costado con cierre, así que metes o sacas el estanque sin desarmar nada. Atrás tiene espaldar con malla, correas regulables y cinturón a la cadera para repartir el peso.',
		's'     => array( 'Apertura lateral con cierre', 'Espaldar acolchado con malla', 'Correas y cinturón regulables', 'Tiras de velcro a los costados para el dispensador' ),
		'img'   => array( 'mochila', 1200, 1500, 'Mochila First Coffee vista de lado, con su ventana transparente y las tiras de velcro' ),
		'mini'  => array(
			array( 'mochila-espalda', 'Espalda de la mochila: espaldar con malla, correas y cinturón' ),
			array( 'mochila-abierta', 'Mochila abierta por el costado con el cierre' ),
		),
	),
	array(
		'id'    => 'barril',
		't'     => 'El estanque',
		'd'     => 'Aquí va el café. Es un estanque de acero inoxidable de 10 litros: tapa con cierre de palanca y válvula para liberar la presión, asas de goma arriba y base protectora abajo. La salida va soldada en la parte baja y ahí se enrosca la manguera.',
		's'     => array( 'Acero inoxidable', '10 litros', 'Tapa con cierre de palanca y válvula', 'Salida soldada con rosca' ),
		'img'   => array( 'barril', 1200, 1500, 'Estanque de acero inoxidable de 10 litros con la manguera conectada abajo' ),
		'mini'  => array(
			array( 'barril-tapa', 'Tapa del estanque vista desde arriba, con su cierre de palanca' ),
			array( 'barril-conexion', 'Unión soldada entre el estanque y la manguera' ),
		),
	),
	array(
		'id'    => 'grifo',
		't'     => 'Sistema de dispensación',
		'd'     => 'Del estanque sale una manguera forrada con aislante que llega hasta tu mano. En la punta tiene un grifo de palanca con pico de acero: aprietas, sirves y sueltas. Así atiendes con una mano y con la otra pasas el vaso.',
		's'     => array( 'Manguera forrada con aislante y funda', 'Abrazadera metálica en la unión', 'Grifo de palanca', 'Pico de acero inoxidable' ),
		'img'   => array( 'grifo', 1200, 900, 'Manguera forrada que va del estanque al grifo, sostenida en la mano' ),
		'mini'  => array(
			array( 'grifo-mano', 'Grifo de palanca con pico de acero' ),
			array( 'grifo-detalle', 'Detalle de la abrazadera y el forro de la manguera' ),
		),
	),
	array(
		'id'    => 'dispensador',
		't'     => 'Dispensador de vasos',
		'd'     => 'Un tubo transparente que se pega al costado de la mochila con velcro. Los vasos van apilados adentro y unas lengüetas metálicas los sujetan abajo: tiras uno y sale uno, sin tocar el resto. Y como es transparente, siempre ves cuántos te quedan.',
		's'     => array( 'Tubo transparente con tapa', 'Se fija con dos tiras de velcro', 'Lengüetas que sueltan de a un vaso', 'Va al costado, a la altura de la mano' ),
		'img'   => array( 'dispensador', 1200, 1500, 'Dispensador transparente lleno de vasos, junto a la mochila' ),
		'mini'  => array(
			array( 'dispensador-salida', 'Salida del dispensador con las lengüetas y un vaso listo' ),
		),
	),
	array(
		'id'    => 'delantal',
		't'     => 'El delantal',
		'd'     => 'Tres bolsillos al frente para tener a mano lo de cada venta: azúcar, revolvedores, servilletas o el vuelto. Es del mismo material de la mochila y se ajusta con hebilla.',
		's'     => array( 'Tres bolsillos', 'Mismo material de la mochila', 'Cinturón con hebilla' ),
		'img'   => array( 'delantal', 1200, 900, 'Delantal gris con tres bolsillos y cinturón con hebilla' ),
		'mini'  => array(),
	),
	array(
		'id'    => 'pos',
		't'     => 'Funda para el POS',
		'd'     => 'Para cobrar con tarjeta en plena calle. La máquina de pago va en el bolsillo y la funda se sujeta con correa y cinturón, así la tienes siempre a mano y no la dejas en ninguna parte.',
		's'     => array( 'Bolsillo a la medida de un POS', 'Correa superior', 'Cinturón con hebilla' ),
		'img'   => array( 'pos', 1200, 1500, 'Funda negra con una máquina de pago en el bolsillo' ),
		'mini'  => array(
			array( 'pos-funda', 'Funda para el POS, vacía' ),
		),
	),
	array(
		'id'    => 'vaso',
		't'     => 'El vaso',
		'd'     => 'Lo que se lleva tu cliente: un vaso de papel con el sticker de la marca. Cada café que vendes también es publicidad.',
		's'     => array( 'Vaso de papel', 'Sticker con la marca y el Instagram' ),
		'img'   => array( 'vaso', 1200, 1500, 'Vaso de papel con el sticker de First Coffee' ),
		'mini'  => array(),
	),
);

$fc_img = function ( $nombre ) {
	return fct_img( 'equipo/' . $nombre . '.jpg' );
};
?>
<main id="top" class="pagina por-dentro">
	<?php
	while ( have_posts() ) :
		the_post();
		$fc_equipo  = home_url( '/#kit' );
		$fc_ficha   = get_page_by_path( 'ficha' );
		$fc_wa      = fct_whatsapp( 'Hola, quiero ver el equipo First Coffee' );
		$fc_bajada  = has_excerpt() ? get_the_excerpt() : 'Todo lo que llevas a la espalda, pieza por pieza. Son fotos reales del equipo, para que sepas exactamente qué recibes.';
		?>
		<article <?php post_class( 'pagina-art' ); ?>>
			<header class="pagina-head">
				<div class="pagina-deco" aria-hidden="true"><span class="lanes l1"></span><span class="lanes l2"></span></div>
				<div class="wrap pagina-head-in">
					<span class="eyebrow pd-ruta"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> <i aria-hidden="true">/</i> <a href="<?php echo esc_url( $fc_equipo ); ?>">El equipo</a></span>
					<h1 aria-label="<?php echo esc_attr( get_the_title() ); ?>">
						<?php
						foreach ( preg_split( '/\s+/u', trim( get_the_title() ) ) as $fc_i => $fc_p ) {
							printf( '<span class="w" style="--i:%d" aria-hidden="true">%s</span> ', (int) $fc_i, esc_html( $fc_p ) );
						}
						?>
					</h1>
					<p class="lead pagina-bajada"><?php echo esc_html( $fc_bajada ); ?></p>
				</div>
			</header>

			<nav class="wrap pd-mapa" aria-label="Piezas del equipo">
				<?php foreach ( $fc_piezas as $fc_n => $fc_p ) : ?>
					<a class="pd-mapa-it" href="#<?php echo esc_attr( $fc_p['id'] ); ?>" style="--d:<?php echo (int) $fc_n; ?>">
						<img src="<?php echo esc_url( $fc_img( $fc_p['img'][0] ) ); ?>" alt="" width="<?php echo (int) $fc_p['img'][1]; ?>" height="<?php echo (int) $fc_p['img'][2]; ?>" loading="lazy" decoding="async">
						<span class="pd-n"><?php echo esc_html( sprintf( '%02d', $fc_n + 1 ) ); ?></span>
						<b><?php echo esc_html( $fc_p['t'] ); ?></b>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="pagina-layout wrap">
				<aside class="pagina-toc" id="paginaToc" hidden aria-label="En esta página">
					<div class="toc-in"><span class="toc-tit">Piezas</span><div class="toc-lista"></div></div>
				</aside>
				<div class="pagina-cuerpo pd-cuerpo">
					<?php
					$fc_intro = trim( get_the_content() );
					if ( $fc_intro ) {
						echo '<div class="pd-intro">';
						the_content();
						echo '</div>';
					}
					?>
					<?php foreach ( $fc_piezas as $fc_n => $fc_p ) : ?>
						<section class="pd-pieza<?php echo $fc_p['img'][1] > $fc_p['img'][2] ? ' ancha' : ''; ?>" aria-labelledby="<?php echo esc_attr( $fc_p['id'] ); ?>">
							<figure class="pd-foto">
								<a class="pd-zoom" href="<?php echo esc_url( $fc_img( $fc_p['img'][0] ) ); ?>" data-galeria="<?php echo esc_attr( $fc_p['id'] ); ?>" data-alt="<?php echo esc_attr( $fc_p['img'][3] ); ?>">
									<img src="<?php echo esc_url( $fc_img( $fc_p['img'][0] ) ); ?>" alt="<?php echo esc_attr( $fc_p['img'][3] ); ?>" width="<?php echo (int) $fc_p['img'][1]; ?>" height="<?php echo (int) $fc_p['img'][2]; ?>" loading="<?php echo 0 === $fc_n ? 'eager' : 'lazy'; ?>" decoding="async">
									<span class="pd-lupa" aria-hidden="true">Ampliar</span>
								</a>
								<span class="pd-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $fc_n + 1 ) ); ?></span>
							</figure>
							<div class="pd-txt">
								<h2 id="<?php echo esc_attr( $fc_p['id'] ); ?>"><?php echo esc_html( $fc_p['t'] ); ?></h2>
								<p><?php echo esc_html( $fc_p['d'] ); ?></p>
								<ul class="pd-specs">
									<?php foreach ( $fc_p['s'] as $fc_s ) : ?>
										<li><?php echo esc_html( $fc_s ); ?></li>
									<?php endforeach; ?>
								</ul>
								<?php if ( $fc_p['mini'] ) : ?>
									<div class="pd-minis">
										<?php foreach ( $fc_p['mini'] as $fc_m ) : ?>
											<a class="pd-zoom" href="<?php echo esc_url( $fc_img( $fc_m[0] ) ); ?>" data-galeria="<?php echo esc_attr( $fc_p['id'] ); ?>" data-alt="<?php echo esc_attr( $fc_m[1] ); ?>">
												<img src="<?php echo esc_url( $fc_img( $fc_m[0] ) ); ?>" alt="<?php echo esc_attr( $fc_m[1] ); ?>" width="800" height="800" loading="lazy" decoding="async">
											</a>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						</section>
					<?php endforeach; ?>
				</div>
			</div>

			<nav class="pagina-sig wrap" aria-label="Seguir">
				<a class="sig-prev" href="<?php echo esc_url( $fc_equipo ); ?>"><span>← Volver</span><b>El equipo</b></a>
				<?php if ( $fc_ficha && 'publish' === $fc_ficha->post_status ) : ?>
					<a class="sig-next" href="<?php echo esc_url( get_permalink( $fc_ficha ) ); ?>"><span>Siguiente →</span><b><?php echo esc_html( get_the_title( $fc_ficha ) ); ?></b></a>
				<?php endif; ?>
			</nav>

			<section class="pagina-cta wrap" aria-label="Cotizar">
				<div class="cta-in">
					<div class="cta-deco" aria-hidden="true"><span class="lanes l1"></span></div>
					<span class="eyebrow">¿Te quedó alguna duda?</span>
					<h2>Pregúntanos lo que quieras del equipo</h2>
					<p class="lead">Te contamos cómo se carga, cómo se usa en la calle y cómo se limpia. Escríbenos y te respondemos.</p>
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
</main>

<dialog class="pd-lb" id="pdLb" aria-label="Foto ampliada">
	<figure><img src="" alt=""><figcaption></figcaption></figure>
	<button type="button" class="pd-lb-x" aria-label="Cerrar">×</button>
	<button type="button" class="pd-lb-prev" aria-label="Foto anterior">‹</button>
	<button type="button" class="pd-lb-next" aria-label="Foto siguiente">›</button>
	<span class="pd-lb-cont" aria-live="polite"></span>
</dialog>
<?php
get_footer();
