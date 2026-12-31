<?php
/**
 * Plugin Name: First Coffee — Núcleo del sitio
 * Description: Contenidos del sitio (pasos, piezas del kit, videos, preguntas), ajustes generales, cotizador con panel de cotizaciones y correos de aviso. Funciona junto al tema «First Coffee», pero los datos quedan aquí aunque cambie el tema.
 * Version: 1.2.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: GeekDev — Diego Catalán
 * Author URI: https://geekdev.cl
 * Text Domain: fc-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_CORE_VERSION', '1.2.0' );
define( 'FC_CORE_FILE', __FILE__ );
define( 'FC_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'FC_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FC_CORE_DIR . 'inc/helpers.php';
require_once FC_CORE_DIR . 'inc/cpt.php';
require_once FC_CORE_DIR . 'inc/roles.php';
require_once FC_CORE_DIR . 'inc/meta.php';
require_once FC_CORE_DIR . 'inc/ajustes.php';
require_once FC_CORE_DIR . 'inc/correos.php';
require_once FC_CORE_DIR . 'inc/rest-cotizacion.php';
require_once FC_CORE_DIR . 'inc/admin-cotizaciones.php';
require_once FC_CORE_DIR . 'inc/shortcodes.php';
require_once FC_CORE_DIR . 'inc/contenido-ejemplo.php';

register_activation_hook( __FILE__, 'fc_core_activar' );
register_deactivation_hook( __FILE__, 'fc_core_desactivar' );

function fc_core_activar() {
	fc_registrar_cpts();
	fc_roles_instalar();
	fc_carpeta_privada();
	flush_rewrite_rules();
}

function fc_core_desactivar() {
	flush_rewrite_rules();
}

/**
 * Actualización 1.2.0: textos y precio nuevos del «Kit Profesional First Coffee» (pedido del cliente, dic 2026).
 * Corre una sola vez y deja el resto de los ajustes como estaban.
 */
add_action(
	'init',
	function () {
		if ( version_compare( (string) get_option( 'fc_core_version', '1.1.0' ), '1.2.0', '>=' ) ) {
			return;
		}
		$aj  = get_option( 'fc_ajustes', array() );
		$aj  = is_array( $aj ) ? $aj : array();
		$def = fc_ajustes_defecto();
		foreach ( array( 'hero_titulo', 'hero_bajada', 'kit_bajada', 'precio_equipo', 'abono_pct', 'entrega_texto' ) as $k ) {
			$aj[ $k ] = $def[ $k ];
		}
		update_option( 'fc_ajustes', $aj );

		// Pregunta «¿Qué incluye…?» con el kit nuevo.
		$faq = get_posts( array( 'post_type' => 'fc_faq', 'title' => '¿Qué incluye y cómo lo compro?', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $faq ) {
			wp_update_post( array( 'ID' => $faq[0]->ID, 'post_content' => 'El kit completo incluye estanque de acero inoxidable de 10 litros, sistema de dispensación con válvulas, conexiones y mangueras de tipo hidráulico, mochila ergonómica, percoladora y moledor de café. Para reservar tu equipo pedimos un abono del 50%: completa el formulario o escríbenos por WhatsApp.' ) );
		}
		// Brochures: cifras calculadas con el precio nuevo ($750.000).
		foreach ( array( 'brochures/eventos' => array( '<b>3,7</b><span>eventos', '<b>5</b><span>eventos' ), 'brochures/negocios' => array( '<b>18,4</b><span>días', '<b>25,1</b><span>días' ) ) as $slug => $cambio ) {
			$pg = get_page_by_path( $slug );
			if ( $pg && false !== strpos( $pg->post_content, $cambio[0] ) ) {
				wp_update_post( array( 'ID' => $pg->ID, 'post_content' => str_replace( $cambio[0], $cambio[1], $pg->post_content ) ) );
			}
		}
		update_option( 'fc_core_version', '1.2.0' );
	},
	5
);
