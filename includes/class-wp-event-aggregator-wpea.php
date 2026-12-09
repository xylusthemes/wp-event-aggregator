<?php
/**
 * Class for Import Events into Builtin Events.
 *
 * @link       http://xylusthemes.com/
 * @since      1.0.0
 *
 * @package    WP_Event_Aggregator
 * @subpackage WP_Event_Aggregator/includes
 */
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

class WP_Event_Aggregator_WPEA {

	// Event Taxonomy
	protected $taxonomy;

	// Event Taxonomy
	protected $tags;

	// Event Posttype
	protected $event_posttype;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		
		$this->event_posttype = 'wp_events';
		$this->taxonomy = 'event_category';
		$this->tags = 'event_tag';

	}


	/**
	 * Get Posttype and Taxonomy Functions
	 *
	 * @return string
	 */
	public function get_event_posttype(){
		return $this->event_posttype;
	}	
	public function get_taxonomy(){
		return $this->taxonomy;
	}
	public function get_tags(){
		return $this->tags;
	}

	/**
	 * import event into TEC
	 *
	 * @since    1.0.0
	 * @param  array $centralize event array.
	 * @return array
	 */
	public function import_event( $centralize_array, $event_args ){
		global $wpdb, $importevents;

		if( empty( $centralize_array ) || !isset( $centralize_array['ID'] ) ){
			return false;
		}

		$is_exitsing_event = $importevents->common->get_event_by_event_id( $this->event_posttype, $centralize_array );
		
		if ( $is_exitsing_event ) {
			// Update event or not?
			$options = wpea_get_import_options( $centralize_array['origin'] );
			$update_events = isset( $options['update_events'] ) ? $options['update_events'] : 'no';
			$wpea_options = get_option( WPEA_OPTIONS );
			$skip_trash = isset( $wpea_options['wpea']['skip_trash'] ) ? $wpea_options['wpea']['skip_trash'] : 'no';
			$post_status   = get_post_status( $is_exitsing_event );
			if ( 'trash' == $post_status && $skip_trash == 'yes' ) {
				return array(
					'status' => 'skip_trash',
					'id'     => $is_exitsing_event,
				);
			}
			if ( 'yes' != $update_events ) {
				return array(
					'status'=> 'skipped',
					'id' 	=> $is_exitsing_event
				);
			}
		}

		$origin_event_id = $centralize_array['ID'];
		$post_title = isset( $centralize_array['name'] ) ? sanitize_text_field( $centralize_array['name'] ) : '';
		$post_description = isset( $centralize_array['description'] ) ? wp_kses_post( $centralize_array['description'] ) : '';
		$start_time = $centralize_array['starttime_local'];
		$end_time = $centralize_array['endtime_local'];
		$ticket_uri = $centralize_array['url'];
		$online_event = !empty( $centralize_array['online_event'] ) ? $centralize_array['online_event'] : false ;
		$timezone     = isset( $centralize_array['timezone'] ) ? sanitize_text_field(  $centralize_array['timezone'] ) : '';
		$timezone_name = isset( $centralize_array['timezone_name'] ) ? sanitize_text_field(  $centralize_array['timezone_name'] ) : '';
		$post_description = $importevents->common->convert_description( $post_description );
		if ( isset( $importevents->htmltoblock ) && false === strpos( $post_description, '<!-- wp:' ) ) {
			$post_description = $importevents->htmltoblock->convert( $post_description );
		}
		$post_description = wp_kses_post( $post_description );

		$emeventdata = array(
			'post_title'  => $post_title,
			'post_content' => $post_description,
			'post_type'   => $this->event_posttype,
			'post_status' => 'pending',
			'post_author'  => isset( $event_args['event_author'] ) ? $event_args['event_author'] : get_current_user_id()
		);
		if ( $is_exitsing_event ) {
			$emeventdata['ID'] = $is_exitsing_event;
		}
		if( isset( $event_args['event_status'] ) && $event_args['event_status'] != '' ){
			$emeventdata['post_status'] = $event_args['event_status'];
		}

		if ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable('status') ) {
			$emeventdata['post_status'] = get_post_status( $is_exitsing_event );
			$event_args['event_status'] = get_post_status( $is_exitsing_event );
		}

		if ( $is_exitsing_event ) {
			$emeventdata = $importevents->common->wpea_preserve_existing_event_data( $emeventdata, $is_exitsing_event );
		}

		$inserted_event_id = wp_insert_post( $emeventdata, true );

		if ( ! is_wp_error( $inserted_event_id ) ) {
			$inserted_event = get_post( $inserted_event_id );
			if ( empty( $inserted_event ) ) { return false;}

			//Event ID
			update_post_meta( $inserted_event_id, 'wpea_event_id', $centralize_array['ID'] );

			$wpea_options       = get_option( WPEA_OPTIONS );
			$is_import_ical_cat = isset( $wpea_options['ical']['ical_cat_import'] ) ? $wpea_options['ical']['ical_cat_import'] : 'no';
			$ical_categories    = isset( $centralize_array['ical_categories'] ) ? $centralize_array['ical_categories'] : '';
			if( !empty( $ical_categories ) && $is_import_ical_cat == 'yes' ){
				$ical_cats      = explode( ',', $ical_categories );
				$event_cat_ids  = $importevents->common->wepa_create_update_ical_categories( $this->taxonomy, $ical_cats );
				$event_args['event_cats']  = array_merge( $event_args['event_cats'], $event_cat_ids );
			}

			// Asign event category.
			$is_insert_ecat = isset( $wpea_options['eventbrite']['eventbritre_category'] ) ? $wpea_options['eventbrite']['eventbritre_category'] : 'no';
			$ewpea_cats     = isset( $event_args['event_cats'] ) && is_array( $event_args['event_cats'] ) ? $event_args['event_cats'] : array();
			$e_cats         = isset( $centralize_array['e_category'] ) ? $centralize_array['e_category'] : '';

			if ( $is_insert_ecat === 'yes' ) {
				$get_ecat_id = $importevents->common->wpea_insert_eventbrite_category_and_assing_into_event( $e_cats );
				if ( ! empty( $get_ecat_id ) ) {
					$ewpea_cats[] = (int) $get_ecat_id;
					$ewpea_cats   = array_unique( $ewpea_cats );
				}
			}

			$event_args['event_cats'] = $ewpea_cats;

			// Assign Meetup category if enabled.
			$is_insert_mcat = isset( $wpea_options['meetup']['import_category'] ) ? $wpea_options['meetup']['import_category'] : 'no';
			if ( 'yes' === $is_insert_mcat && ! empty( $centralize_array['category'] ) && ( ! $is_exitsing_event || $importevents->common->wpea_is_updatable( 'category' ) ) ) {
				$mcat_id = $importevents->common->wpea_check_category_exists( $centralize_array['category'], $this->taxonomy );
				if ( ! empty( $mcat_id ) ) {
					$event_args['event_cats'][] = (int) $mcat_id;
					$event_args['event_cats']   = array_unique( $event_args['event_cats'] );
				}
			}

			$wpea_cats = isset( $event_args['event_cats'] ) ? $event_args['event_cats'] : array();
			$category  = isset( $centralize_array['category'] ) ? $centralize_array['category'] : '';
			if ( ! empty( $category ) ) {
				$cat_id = $importevents->common->wpea_check_category_exists( $category, $this->taxonomy );

				if ( $cat_id ) {
					$wpea_cats[] = (int) $cat_id;
				}
			}
			if ( ! empty( $wpea_cats ) ) {
				foreach ( $wpea_cats as $wpea_catk => $wpea_catv ) {
					$wpea_cats[ $wpea_catk ] = (int) $wpea_catv;
				}
			}
			if ( ! empty( $wpea_cats ) ) {
				if (!($is_exitsing_event && ! $importevents->common->wpea_is_updatable('category') )) {
					$append = apply_filters('wpea_taxonomy_terms_append', false, $wpea_cats, $this->taxonomy, $centralize_array['origin'] );
					wp_set_object_terms( $inserted_event_id, $wpea_cats, $this->taxonomy, $append );
				}
			}

			// Assign Eventbrite tags.
			$is_insert_etags = isset( $wpea_options['eventbrite']['eventbritre_tags'] ) ? $wpea_options['eventbrite']['eventbritre_tags'] : 'no';
			$wpea_tags       = isset( $event_args['event_tag'] ) && is_array( $event_args['event_tag'] ) ? $event_args['event_tag'] : array();
			$e_tags          = isset( $centralize_array['e_tags'] ) && is_array( $centralize_array['e_tags'] ) ? $centralize_array['e_tags'] : array();

			if ( 'yes' === $is_insert_etags && ! ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable( 'tags' ) ) ) {
				$eventbrite_tag_ids = $importevents->common->insert_eventbrite_tags_and_assing_into_event( $e_tags, $this->tags );

				if ( ! empty( $eventbrite_tag_ids ) ) {
					$wpea_tags = array_merge( $wpea_tags, $eventbrite_tag_ids );
				}
			}

			// Assign Meetup event topics as tags.
			$is_insert_mtags = isset( $wpea_options['meetup']['import_tags'] ) ? $wpea_options['meetup']['import_tags'] : 'no';
			if ( 'yes' === $is_insert_mtags && ! empty( $centralize_array['topics'] ) && ! ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable( 'tags' ) ) ) {
				$meetup_tag_ids = $importevents->common->wpea_assign_topics_as_tags( $inserted_event_id, $centralize_array['topics'], $this->tags, true );
				if ( ! empty( $meetup_tag_ids ) ) {
					$wpea_tags = array_merge( $wpea_tags, $meetup_tag_ids );
				}
			}

			if ( ! empty( $wpea_tags ) ) {
				foreach ( $wpea_tags as $wpea_tagk => $wpea_tagv ) {
					$wpea_tags[ $wpea_tagk ] = (int) $wpea_tagv;
				}

				$wpea_tags = array_unique( $wpea_tags );
			}

			if ( ! empty( $wpea_tags ) ) {
				if (!($is_exitsing_event && ! $importevents->common->wpea_is_updatable('tags') )) {
					wp_set_object_terms( $inserted_event_id, $wpea_tags, $this->tags );
				}
			}

			// Assign Featured images
			$event_image = $centralize_array['image_url'] ?? '';
			$url         = $centralize_array['url'] ?? '';
			$match       = 'https://www.facebook.com/events/';

			if (
				empty($event_image) &&
				strpos($url, $match) !== false &&
				( $event_args['import_origin'] ?? '' ) === 'ical' &&
				isset($importevents->common_pro) &&
				is_object($importevents->common_pro) &&
				method_exists($importevents->common_pro, 'wpea_get_facebook_event_url')
			) {
				$event_image = $importevents->common_pro->wpea_get_facebook_event_url($origin_event_id);
			}

			if ( $importevents->common->wpea_is_event_image_updatable( $is_exitsing_event ) && ! empty( $event_image ) ) {
				$importevents->common->wpea_set_feature_image_logic( $inserted_event_id, $event_image, $event_args );
			} elseif ( $importevents->common->wpea_is_event_image_updatable( $is_exitsing_event ) ) {
				$default_thumb  = isset( $wpea_options['wpea']['wpea_event_default_thumbnail'] ) ? $wpea_options['wpea']['wpea_event_default_thumbnail'] : '';
				if( !empty( $default_thumb ) ){
					set_post_thumbnail( $inserted_event_id, $default_thumb );
				}else{
					if ( $is_exitsing_event ) {
						delete_post_thumbnail( $inserted_event_id );
					}
				}
			}
				

			//////////////////////////////////////////////
			// Event Date & time Details
			$event_start_date     = gmdate( 'Y-m-d', $start_time );
			$event_end_date       = gmdate( 'Y-m-d', $end_time );
			$event_start_hour     = gmdate( 'h', $start_time );
			$event_start_minute   = gmdate( 'i', $start_time );
			$event_start_meridian = gmdate( 'a', $start_time );
			$event_end_hour       = gmdate( 'h', $end_time );
			$event_end_minute     = gmdate( 'i', $end_time );
			$event_end_meridian   = gmdate( 'a', $end_time );

			if( 'yes' === $online_event || true === $online_event ){
				if ( empty( $centralize_array['location']['name'] ) ) {
					$centralize_array['location']['name'] = 'Online Event';
				}
			}

			// Venue Deatails
			$venue_array   = isset( $centralize_array['location'] ) ? $centralize_array['location'] : array();
			$address_1     = isset( $venue_array['address_1'] ) ? $venue_array['address_1'] : '';
			$venue_name    = isset( $venue_array['name'] ) ? sanitize_text_field( $venue_array['name'] ) : '';
			$venue_address = isset( $venue_array['full_address'] ) ? sanitize_text_field( $venue_array['full_address'] ) : sanitize_text_field( $address_1 );
			$venue_city    = isset( $venue_array['city'] ) ? sanitize_text_field( $venue_array['city'] ) : '';
			$venue_state   = isset( $venue_array['state'] ) ? sanitize_text_field( $venue_array['state'] ) : '';
			$venue_country = isset( $venue_array['country'] ) ? sanitize_text_field( $venue_array['country'] ) : '';
			$venue_zipcode = isset( $venue_array['zip'] ) ? sanitize_text_field( $venue_array['zip'] ) : '';

			$venue_lat     = isset( $venue_array['lat'] ) ? sanitize_text_field( $venue_array['lat'] ) : '';
			$venue_lon     = isset( $venue_array['long'] ) ? sanitize_text_field( $venue_array['long'] ) : '';
			$venue_url     = isset( $venue_array['url'] ) ? esc_url( $venue_array['url'] ) : '';

			// Oraganizer Deatails
			$organizer_array = isset( $centralize_array['organizer'] ) ? $centralize_array['organizer'] : array();
			$organizer_name  = isset( $organizer_array['name'] ) ? sanitize_text_field( $organizer_array['name'] ) : '';
			$organizer_email = isset( $organizer_array['email'] ) ? sanitize_text_field( $organizer_array['email'] ) : '';
			$organizer_phone = isset( $organizer_array['phone'] ) ? sanitize_text_field( $organizer_array['phone'] ) : '';
			$organizer_url   = isset( $organizer_array['url'] ) ? sanitize_text_field( $organizer_array['url'] ) : '';

			// Ticket Price
			$wpea_ticket_price    = isset( $centralize_array['ticket_price'] ) ? sanitize_text_field( $centralize_array['ticket_price'] ) : '0';
			$wpea_ticket_currency = isset( $centralize_array['ticket_currency'] ) ? sanitize_text_field( $centralize_array['ticket_currency'] ) : '';
			
			// Update Ticket Price
			update_post_meta( $inserted_event_id, 'wpea_ticket_price', $wpea_ticket_price );
			update_post_meta( $inserted_event_id, 'wpea_ticket_currency', $wpea_ticket_currency );

			// Save Event Data
			// Date & Time
			update_post_meta( $inserted_event_id, 'event_start_date', $event_start_date );
			update_post_meta( $inserted_event_id, 'event_start_hour', $event_start_hour );
			update_post_meta( $inserted_event_id, 'event_start_minute', $event_start_minute );
			update_post_meta( $inserted_event_id, 'event_start_meridian', $event_start_meridian );
			update_post_meta( $inserted_event_id, 'event_end_date', $event_end_date );
			update_post_meta( $inserted_event_id, 'event_end_hour', $event_end_hour );
			update_post_meta( $inserted_event_id, 'event_end_minute', $event_end_minute );
			update_post_meta( $inserted_event_id, 'event_end_meridian', $event_end_meridian );
			update_post_meta( $inserted_event_id, 'start_ts', $start_time );
			update_post_meta( $inserted_event_id, 'end_ts', $end_time );
			update_post_meta( $inserted_event_id, 'online_event', $online_event );
			update_post_meta( $inserted_event_id, 'timezone', $timezone );
			update_post_meta( $inserted_event_id, 'timezone_name', $timezone_name );

			// Venue
			update_post_meta( $inserted_event_id, 'venue_name', $venue_name );
			update_post_meta( $inserted_event_id, 'venue_address', $venue_address );
			update_post_meta( $inserted_event_id, 'venue_city', $venue_city );
			update_post_meta( $inserted_event_id, 'venue_state', $venue_state );
			update_post_meta( $inserted_event_id, 'venue_country', $venue_country );
			update_post_meta( $inserted_event_id, 'venue_zipcode', $venue_zipcode );
			update_post_meta( $inserted_event_id, 'venue_lat', $venue_lat );
			update_post_meta( $inserted_event_id, 'venue_lon', $venue_lon );
			update_post_meta( $inserted_event_id, 'venue_url', $venue_url );

			// Organizer
			update_post_meta( $inserted_event_id, 'organizer_name', $organizer_name );
			update_post_meta( $inserted_event_id, 'organizer_email', $organizer_email );
			update_post_meta( $inserted_event_id, 'organizer_phone', $organizer_phone );
			update_post_meta( $inserted_event_id, 'organizer_url', $organizer_url );

			update_post_meta( $inserted_event_id, 'wpea_event_link', esc_url( $ticket_uri ) );
			update_post_meta( $inserted_event_id, 'wpea_event_origin', $event_args['import_origin'] );
			update_post_meta( $inserted_event_id, '_wpea_starttime_str', $start_time );
			update_post_meta( $inserted_event_id, '_wpea_endtime_str', $end_time );

			// Series id
			$series_id   = isset( $centralize_array['series_id'] ) ? $centralize_array['series_id'] : '';			
			if( !empty( $series_id ) ){
				update_post_meta( $inserted_event_id, 'series_id', $series_id );
			}

			// Discount code
			$discount_code   = isset( $centralize_array['discount_code'] ) ? $centralize_array['discount_code'] : '';
			if( !empty( $discount_code ) ){
				update_post_meta( $inserted_event_id, 'discount_code', $discount_code );
			}

			// Sold Out & Tickets Status
			$is_sold_out = isset( $centralize_array['is_sold_out'] ) ? $centralize_array['is_sold_out'] : 'no';
			update_post_meta( $inserted_event_id, 'wpea_is_sold_out', $is_sold_out );

			$has_tickets = isset( $centralize_array['has_tickets'] ) ? $centralize_array['has_tickets'] : 'no';
			update_post_meta( $inserted_event_id, 'wpea_has_tickets', $has_tickets );

			// Live Sold Out Check Transient Setup
			$eb_options = wpea_get_import_options( 'eventbrite' );
			$live_check = isset( $eb_options['live_sold_out_check'] ) ? $eb_options['live_sold_out_check'] : 'no';
			if ( 'yes' === $live_check ) {
				$duration = isset( $eb_options['live_sold_out_duration'] ) ? absint( $eb_options['live_sold_out_duration'] ) : 30;
				if ( $duration < 1 ) {
					$duration = 30;
				}
				$transient_key = 'wpea_sold_out_check_' . $inserted_event_id;
				set_transient( $transient_key, 'checked', $duration * MINUTE_IN_SECONDS );
			}

			// Structured Content
			$structured = isset( $centralize_array['structured_content'] ) ? $centralize_array['structured_content'] : array();

			if ( ! empty( $structured ) ) {
				// Featured Video
				if ( ! ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable( 'video' ) ) ) {
					if ( ! empty( $structured['featured_video'] ) ) {
						update_post_meta( $inserted_event_id, 'wpea_featured_video', $structured['featured_video'] );
					} else {
						delete_post_meta( $inserted_event_id, 'wpea_featured_video' );
					}
				}

				// FAQs
				if ( ! ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable( 'faqs' ) ) ) {
					if ( ! empty( $structured['faqs'] ) ) {
						update_post_meta( $inserted_event_id, 'wpea_event_faqs', $structured['faqs'] );
					} else {
						delete_post_meta( $inserted_event_id, 'wpea_event_faqs' );
					}
				}

				// Slider/Carousel Images
				if ( ! ( $is_exitsing_event && ! $importevents->common->wpea_is_updatable( 'gallery' ) ) ) {
					if ( ! empty( $structured['slider_images'] ) ) {
						update_post_meta( $inserted_event_id, 'wpea_slider_images', $structured['slider_images'] );
					} else {
						delete_post_meta( $inserted_event_id, 'wpea_slider_images' );
					}
				}

				// Inline Content Images
				if ( ! empty( $structured['images'] ) ) {
					update_post_meta( $inserted_event_id, 'wpea_event_images', $structured['images'] );
				} else {
					delete_post_meta( $inserted_event_id, 'wpea_event_images' );
				}

				// Description Inline Videos
				if ( ! empty( $structured['videos'] ) ) {
					update_post_meta( $inserted_event_id, 'wpea_event_videos', $structured['videos'] );
				} else {
					delete_post_meta( $inserted_event_id, 'wpea_event_videos' );
				}

				// Lineup/Artists / Speakers
				if ( ! empty( $structured['lineup'] ) ) {
					update_post_meta( $inserted_event_id, 'wpea_event_lineup', $structured['lineup'] );
				} else {
					delete_post_meta( $inserted_event_id, 'wpea_event_lineup' );
				}

				if ( ! empty( $structured['speakers'] ) ) {
					update_post_meta( $inserted_event_id, 'wpea_event_speakers', $structured['speakers'] );
				}

				// Parking Info
				if ( ! empty( $structured['parking'] ) ) {
					update_post_meta( $inserted_event_id, 'wpea_parking_info', $structured['parking'] );
				} else {
					delete_post_meta( $inserted_event_id, 'wpea_parking_info' );
				}

				update_post_meta( $inserted_event_id, 'wpea_structured_content', $structured );
			}


			if ( $is_exitsing_event ) {
				do_action( 'wpea_after_update_wpea_'.$centralize_array["origin"].'_event', $inserted_event_id, $centralize_array );
				return array(
					'status' => 'updated',
					'id' 	 => $inserted_event_id
				);
			}else{
				do_action( 'wpea_after_create_wpea_'.$centralize_array["origin"].'_event', $inserted_event_id, $centralize_array );
				return array(
					'status' => 'created',
					'id' 	 => $inserted_event_id
				);
			}

		}else{
			return array( 'status'=> 0, 'message'=> 'Something went wrong, please try again.' );
		}
	}

}
