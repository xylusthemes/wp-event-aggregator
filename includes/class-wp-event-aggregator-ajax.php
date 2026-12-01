<?php
/**
 * Ajax functions class for WP Event aggregator.
 *
 * @link       http://xylusthemes.com/
 * @since      1.0.0
 *
 * @package    WP_Event_Aggregator
 * @subpackage WP_Event_Aggregator/includes
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Event_Aggregator_Ajax {

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		add_action( 'wp_ajax_wpea_load_paged_events',  array( $this, 'wpea_load_paged_events_callback' ) );
        add_action( 'wp_ajax_nopriv_wpea_load_paged_events',  array( $this, 'wpea_load_paged_events_callback' ) );
		add_action( 'wp_ajax_wpea_check_live_sold_out',  array( $this, 'wpea_check_live_sold_out_callback' ) );
        add_action( 'wp_ajax_nopriv_wpea_check_live_sold_out',  array( $this, 'wpea_check_live_sold_out_callback' ) );
	}

	public function wpea_check_live_sold_out_callback() {
		check_ajax_referer( 'wpea_ajax_nonce', 'nonce' );

		if ( empty( $_POST['event_ids'] ) || ! is_array( $_POST['event_ids'] ) ) {
			wp_send_json_error( 'No event IDs provided' );
		}

		$event_ids    = array_slice( array_map( 'absint', wp_unslash( $_POST['event_ids'] ) ), 0, 50 );
		$sold_out_ids = array();

		if ( function_exists( 'wpea_live_check_sold_out_status' ) ) {
			foreach ( $event_ids as $post_id ) {
				if ( $post_id <= 0 || 'wp_events' !== get_post_type( $post_id ) ) {
					continue;
				}
				wpea_live_check_sold_out_status( $post_id );
				$is_sold_out = get_post_meta( $post_id, 'wpea_is_sold_out', true );
				if ( 'yes' === $is_sold_out ) {
					$sold_out_ids[] = $post_id;
				}
			}
		}

		wp_send_json_success( array( 'sold_out_ids' => $sold_out_ids ) );
	}

	public function wpea_load_paged_events_callback() {
		check_ajax_referer( 'wpea_ajax_nonce', 'nonce' );

		if ( empty( $_POST['atts'] ) || empty( $_POST['page'] ) ) {
			wp_send_json_error( 'Missing params' );
		}

		$raw_atts = json_decode( sanitize_text_field( wp_unslash( $_POST['atts'] ) ), true );
		if ( ! is_array( $raw_atts ) ) {
			wp_send_json_error( 'Invalid params' );
		}

		$atts = array();
		foreach ( $raw_atts as $key => $val ) {
			$clean_key = sanitize_key( $key );
			if ( '' !== $clean_key && is_scalar( $val ) ) {
				$atts[ $clean_key ] = sanitize_text_field( (string) $val );
			}
		}
		$atts['paged'] = max( 1, absint( $_POST['page'] ) );

		$attr_str = '';
		foreach ( $atts as $key => $val ) {
			$attr_str .= ' ' . $key . '="' . esc_attr( $val ) . '"';
		}
		$html = do_shortcode( '[wp_events' . $attr_str . ']' );

		wp_send_json_success( $html );
	}
}
