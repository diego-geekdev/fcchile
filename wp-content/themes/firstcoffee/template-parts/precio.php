<?php
/**
 * «Precio y reserva»: valor del kit, abono para reservar y próxima entrega (First Coffee → Ajustes).
 */
if ( ! function_exists( 'fc_opt_num' ) ) {
	return;
}
$fc_precio  = fc_opt_num( 'precio_equipo' );
$fc_pct     = fc_opt_num( 'abono_pct' );
$fc_abono   = $fc_pct > 0 ? round( $fc_precio * $fc_pct / 100 ) : 0;
$fc_entrega = fct_opt( 'entrega_texto' );
$fc_wa      = fct_whatsapp( 'Hola, quiero reservar un Kit Profesional First Coffee' );
if ( ! $fc_precio ) {
	return;
}
?>
<section class="sec wrap" id="precio">
	<div class="precio rv">
		<div class="precio-valor">
			<span class="eyebrow">Precio y reserva</span>
			<p class="precio-cifra"><span>$</span><?php echo esc_html( fc_num( $fc_precio ) ); ?></p>
			<p class="precio-sub">Valor del kit completo</p>
		</div>
		<ul class="precio-datos">
			<?php if ( $fc_abono ) : ?>
				<li><b>Reserva con el <?php echo esc_html( fc_num( $fc_pct ) ); ?>%</b><span>Abono de $<?php echo esc_html( fc_num( $fc_abono ) ); ?> para reservar tu equipo.</span></li>
			<?php endif; ?>
			<?php if ( $fc_entrega ) : ?>
				<li><b>Próxima entrega</b><span><?php echo esc_html( ucfirst( $fc_entrega ) ); ?>.</span></li>
			<?php endif; ?>
			<li><b>Ensamblado por nosotros</b><span>Una solución robusta, funcional y práctica para el trabajo diario.</span></li>
		</ul>
		<div class="precio-ctas">
			<a class="btn magnet" href="#cotizar" data-cursor="Reservar">Reservar mi kit</a>
			<?php if ( '#cotizar' !== $fc_wa ) : ?>
				<a class="btn ghost" href="<?php echo esc_url( $fc_wa ); ?>" target="_blank" rel="noopener">Consultar por WhatsApp</a>
			<?php endif; ?>
		</div>
	</div>
</section>
