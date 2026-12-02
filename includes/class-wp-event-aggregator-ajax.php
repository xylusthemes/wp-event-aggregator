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

		$allowed_atts = array(
			'paged',
			'posts_per_page',
			'col',
			'ajaxpagi',
			'past_events',
			'layout',
			'order',
			'orderby',
			'category',
			'start_date',
			'end_date',
			'group_id',
			'next_event_text',
			'previous_event_text',
			'display_sold_out',
			'display_online',
		);

		$atts = array();
		foreach ( $raw_atts as $key => $val ) {
			$clean_key = sanitize_key( $key );
			if ( '' !== $clean_key && in_array( $clean_key, $allowed_atts, true ) && is_scalar( $val ) ) {
				$atts[ $clean_key ] = sanitize_text_field( (string) $val );
			}
		}
		$atts['paged'] = max( 1, absint( $_POST['page'] ) );

		if ( ! shortcode_exists( 'wp_events' ) ) {
			wp_send_json_error( 'Events listing unavailable' );
		}

		$wpea_instance = function_exists( 'wpea_run_wp_event_aggregator' ) ? wpea_run_wp_event_aggregator() : null;
		if ( empty( $wpea_instance ) || empty( $wpea_instance->cpt ) || ! method_exists( $wpea_instance->cpt, 'wp_events_archive' ) ) {
			wp_send_json_error( 'Events handler unavailable' );
		}

		$html = $wpea_instance->cpt->wp_events_archive( $atts );

		wp_send_json_success( $html );
	}
}
