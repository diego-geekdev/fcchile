<?php
/**
 * Portada: una sola página, en el orden en que el cliente necesita la información:
 * qué es → qué incluye → cómo funciona → precio y reserva → rentabilidad → preguntas → reservar.
 */
get_header();
?>
<main id="top">
	<?php
	foreach ( array( 'hero', 'kit', 'como-funciona', 'precio', 'rentabilidad', 'faq', 'cotizador' ) as $fc_parte ) {
		get_template_part( 'template-parts/' . $fc_parte );
	}
	?>
</main>
<?php
get_footer();
