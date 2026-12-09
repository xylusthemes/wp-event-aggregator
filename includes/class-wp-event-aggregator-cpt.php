<?php
/**
 * Class for Register and manage Events.
 *
 * @link       http://xylusthemes.com/
 * @since      1.0.0
 *
 * @package    WP_Event_Aggregator
 * @subpackage WP_Event_Aggregator/includes
 */
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

class WP_Event_Aggregator_Cpt {

	// The Events Calendar Event Taxonomy
	public $event_slug;

	// Event post type.
	protected $event_posttype;
	
	// Event post type.
	protected $event_category;
	
	// Event post type.
	protected $event_tag;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		
		$this->event_slug = 'wp-event';
				
		$this->event_posttype = 'wp_events';
		$this->event_category = 'event_category';
		$this->event_tag = 'event_tag';

		$wpea_options = get_option( WPEA_OPTIONS );
		if( wpea_is_pro() ){
			$this->event_slug = isset( $wpea_options['wpea']['events_slug'] ) ? $wpea_options['wpea']['events_slug'] : 'wp-event';
		}
		$deactive_wpevents = isset( $wpea_options['wpea']['deactive_wpevents'] ) ? $wpea_options['wpea']['deactive_wpevents'] : 'no';
		if( $deactive_wpevents != 'yes' ){
			add_action( 'init', array( $this, 'register_event_post_type' ) );
			add_action( 'init', array( $this, 'register_event_taxonomy' ) );
			add_action( 'add_meta_boxes', array($this, 'add_event_meta_boxes' ) );
			add_action( 'save_post', array($this, 'save_event_meta_boxes'), 10, 2);
			
			add_filter( 'manage_wp_events_posts_columns', array( $this, 'wp_events_columns' ), 10, 1 );
			add_action( 'manage_posts_custom_column', array( $this, 'wp_events_columns_data' ), 10, 2 ); 

			add_filter( 'the_content', array( $this, 'wp_events_meta_before_content' ) ); 
			add_filter( 'single_template', array( $this, 'wp_events_single_template' ) );
			add_shortcode('wp_events', array( $this, 'wp_events_archive' ) );
		}
	}

	/**
	 * get Events Post type
	 *
	 * @since    1.0.0
	 */
	public function get_event_posttype(){
		return $this->event_posttype;
	}
	
	/**
	 * get events category taxonomy
	 *
	 * @since    1.0.0
	 */
	public function get_event_categroy_taxonomy(){
		return $this->event_category;
	}

	/**
	 * get events tag taxonomy
	 *
	 * @since    1.0.0
	 */
	public function get_event_tag_taxonomy(){
		return $this->event_tag;
	}

	/**
	 * Register Events Post type
	 *
	 * @since    1.0.0
	 */
	public function register_event_post_type(){

		/*
		 * Event labels
		 */
		$event_labels = array(
				'name'                  => _x( 'Events', 'Post Type General Name', 'wp-event-aggregator' ),
				'singular_name'         => _x( 'Event', 'Post Type Singular Name', 'wp-event-aggregator' ),
				'menu_name'             => __( 'WP Events', 'wp-event-aggregator' ),
				'name_admin_bar'        => __( 'Event', 'wp-event-aggregator' ),
				'archives'              => __( 'Event Archives', 'wp-event-aggregator' ),
				'parent_item_colon'     => __( 'Parent Event:', 'wp-event-aggregator' ),
				'all_items'             => __( 'Events', 'wp-event-aggregator' ),
				'add_new_item'          => __( 'Add New Event', 'wp-event-aggregator' ),
				'add_new'               => __( 'Add New', 'wp-event-aggregator' ),
				'new_item'              => __( 'New Event', 'wp-event-aggregator' ),
				'edit_item'             => __( 'Edit Event', 'wp-event-aggregator' ),
				'update_item'           => __( 'Update Event', 'wp-event-aggregator' ),
				'view_item'             => __( 'View Event', 'wp-event-aggregator' ),
				'search_items'          => __( 'Search Event', 'wp-event-aggregator' ),
				'not_found'             => __( 'Not found', 'wp-event-aggregator' ),
				'not_found_in_trash'    => __( 'Not found in Trash', 'wp-event-aggregator' ),
				'featured_image'        => __( 'Featured Image', 'wp-event-aggregator' ),
				'set_featured_image'    => __( 'Set featured image', 'wp-event-aggregator' ),
				'remove_featured_image' => __( 'Remove featured image', 'wp-event-aggregator' ),
				'use_featured_image'    => __( 'Use as featured image', 'wp-event-aggregator' ),
				'insert_into_item'      => __( 'Insert into Event', 'wp-event-aggregator' ),
				'uploaded_to_this_item' => __( 'Uploaded to this Event', 'wp-event-aggregator' ),
				'items_list'            => __( 'Event Items list', 'wp-event-aggregator' ),
				'items_list_navigation' => __( 'Event Items list navigation', 'wp-event-aggregator' ),
				'filter_items_list'     => __( 'Filter Event Items list', 'wp-event-aggregator' ),
		);
		$rewrite = array(
				'slug'                  => $this->event_slug,
				'with_front'            => false,
				'pages'                 => true,
				'feeds'                 => true,
				'ep_mask'               => EP_NONE
		);
		$event_cpt_args = array(
				'label'                 => __( 'Events', 'wp-event-aggregator' ),
				'description'           => __( 'Post type for Events', 'wp-event-aggregator' ),
				'labels'                => $event_labels,
				'show_in_rest'          => true,
				'supports'              => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'comments', 'revisions', 'custom-fields' ),
				'taxonomies'            => array( $this->event_category, $this->event_tag ),
				'hierarchical'          => false,
				'public'                => true,
				'show_ui'               => true,
				'show_in_menu'          => true,
				'menu_position'         => 5,
				'menu_icon'             => 'dashicons-calendar',
				'show_in_admin_bar'     => true,
				'show_in_nav_menus'     => true,
				'can_export'            => true,
				'has_archive'           => true,
				'exclude_from_search'   => false,
				'publicly_queryable'    => true,
				'rewrite'               => $rewrite,
		);
		register_post_type( $this->event_posttype, $event_cpt_args );
	}


	/**
	 * Register Event tag taxonomy
	 *
	 * @since    1.0.0
	 */
	 public function register_event_taxonomy(){

		 /* Register the Event Category taxonomy. */
		 register_taxonomy( $this->event_category, array( $this->event_posttype ), array(
				 'labels'                     => array(
					 'name'                       => __( 'Event Categories',     'wp-event-aggregator' ),
					 'singular_name'              => __( 'Event Category',       'wp-event-aggregator' ),
					 'menu_name'                  => __( 'Event Categories',     'wp-event-aggregator' ),
					 'name_admin_bar'             => __( 'Event Category',       'wp-event-aggregator' ),
					 'search_items'               => __( 'Search Categories',    'wp-event-aggregator' ),
					 'popular_items'              => __( 'Popular Categories',   'wp-event-aggregator' ),
					 'all_items'                  => __( 'All Categories',       'wp-event-aggregator' ),
					 'edit_item'                  => __( 'Edit Category',        'wp-event-aggregator' ),
					 'view_item'                  => __( 'View Category',        'wp-event-aggregator' ),
					 'update_item'                => __( 'Update Category',      'wp-event-aggregator' ),
					 'add_new_item'               => __( 'Add New Category',     'wp-event-aggregator' ),
					 'new_item_name'              => __( 'New Category Name',    'wp-event-aggregator' ),
					 ),
				 'public'                     => true,
				 'show_ui'                    => true,
				 'show_in_nav_menus'          => true,
				 'show_admin_column'   		  => true,
				 'hierarchical'               => true,
				 'query_var'    			  => true,
				 'show_in_rest'               => true,
		 ) );

		 /* Register the event Tag taxonomy. */
		 register_taxonomy(
			$this->event_tag,
			array( $this->event_posttype ),
			array(
				'public'            => true,
				'show_ui'           => true,
				'show_in_nav_menus' => true,
				'show_tagcloud'     => true,
				'show_admin_column' => true,
				'hierarchical'      => false,
				'show_in_rest'      => true,
				'query_var'         => $this->event_tag,
				/* Labels used when displaying taxonomy and terms. */
				'labels' => array(
				'name'                       => __( 'Event Tags',                    'wp-event-aggregator' ),
				'singular_name'              => __( 'Event Tag',                     'wp-event-aggregator' ),
				'menu_name'                  => __( 'Event Tags',                    'wp-event-aggregator' ),
				'name_admin_bar'             => __( 'Event Tag',                     'wp-event-aggregator' ),
				'search_items'               => __( 'Search Tags',                   'wp-event-aggregator' ),
				'popular_items'              => __( 'Popular Tags',                  'wp-event-aggregator' ),
				'all_items'                  => __( 'All Tags',                      'wp-event-aggregator' ),
				'edit_item'                  => __( 'Edit Tag',                      'wp-event-aggregator' ),
				'view_item'                  => __( 'View Tag',                      'wp-event-aggregator' ),
				'update_item'                => __( 'Update Tag',                    'wp-event-aggregator' ),
				'add_new_item'               => __( 'Add New Tag',                   'wp-event-aggregator' ),
				'new_item_name'              => __( 'New Tag Name',                  'wp-event-aggregator' ),
				'separate_items_with_commas' => __( 'Separate tags with commas',     'wp-event-aggregator' ),
				'add_or_remove_items'        => __( 'Add or Remove tags',            'wp-event-aggregator' ),
				'choose_from_most_used'      => __( 'Choose from the most used tags','wp-event-aggregator' ),
				'not_found'                  => __( 'No tags found',                 'wp-event-aggregator' ),
				'parent_item'                => null,
				'parent_item_colon'          => null,
			 )
			)
		 );

	 }


	/*
     *  Add Meta box for team link meta box.
     */
	public function add_event_meta_boxes() {
		add_meta_box(
				'wp_events_metabox',
				__( 'Events Details', 'wp-event-aggregator' ),
				array($this,'render_event_meta_boxes'),
				array( $this->event_posttype ),
				'normal',
				'high'
		);
	}

	/*
     * Event meta box render
     */
	public function render_event_meta_boxes( $post ) {

		// Use nonce for verification
		wp_nonce_field( WPEA_PLUGIN_DIR, 'wpea_event_metabox_nonce' );
		
		$start_hour     = get_post_meta( $post->ID, 'event_start_hour', true );
		$start_minute   = get_post_meta( $post->ID, 'event_start_minute', true );
		$start_meridian = get_post_meta( $post->ID, 'event_start_meridian', true );
		$end_hour       = get_post_meta( $post->ID, 'event_end_hour', true );
		$end_minute     = get_post_meta( $post->ID, 'event_end_minute', true );
		$end_meridian   = get_post_meta( $post->ID, 'event_end_meridian', true );

		$fields = [
			'venue_name'      => __( 'Venue', 'wp-event-aggregator' ),
			'venue_address'   => __( 'Address', 'wp-event-aggregator' ),
			'venue_city'      => __( 'City', 'wp-event-aggregator' ),
			'venue_state'     => __( 'State', 'wp-event-aggregator' ),
			'venue_country'   => __( 'Country', 'wp-event-aggregator' ),
			'venue_zipcode'   => __( 'Zipcode', 'wp-event-aggregator' ),
			'venue_lat'       => __( 'Latitude', 'wp-event-aggregator' ),
			'venue_lon'       => __( 'Longitude', 'wp-event-aggregator' ),
			'venue_url'       => __( 'Website', 'wp-event-aggregator' ),
			'organizer_name'  => __( 'Organizer Name', 'wp-event-aggregator' ),
			'organizer_email' => __( 'Email', 'wp-event-aggregator' ),
			'organizer_phone' => __( 'Phone', 'wp-event-aggregator' ),
			'organizer_url'   => __( 'Website', 'wp-event-aggregator' ),
			'wpea_event_link' => __( 'Source Link', 'wp-event-aggregator' ),
		];
		?>

		<div class="wpea_form_section">
			<h3><?php esc_attr_e( 'Time & Date', 'wp-event-aggregator' ); ?></h3>
			<hr>
			<div class="wpea_form_row">
				<label for="event_start_date"><?php esc_attr_e( 'Start Date & Time', 'wp-event-aggregator' ); ?>:</label>
				<div class="wpea_form_input_group">
					<input type="text" name="event_start_date" class="xt_datepicker" id="event_start_date" value="<?php echo esc_attr( get_post_meta( $post->ID, 'event_start_date', true ) ); ?>" /> @ 
					<?php
						$this->generate_dropdown( 'event_start', 'hour', $start_hour );
						$this->generate_dropdown( 'event_start', 'minute', $start_minute );
						$this->generate_dropdown( 'event_start', 'meridian', $start_meridian );
					?>
				</div>
			</div>

			<div class="wpea_form_row">
				<label for="event_end_date"><?php esc_attr_e( 'End Date & Time', 'wp-event-aggregator' ); ?>:</label>
				<div class="wpea_form_input_group">
					<input type="text" name="event_end_date" class="xt_datepicker" id="event_end_date" value="<?php echo esc_attr( get_post_meta( $post->ID, 'event_end_date', true ) ); ?>" /> @ 
					<?php
						$this->generate_dropdown( 'event_end', 'hour', $end_hour );
						$this->generate_dropdown( 'event_end', 'minute', $end_minute );
						$this->generate_dropdown( 'event_end', 'meridian', $end_meridian );
					?>
				</div>
			</div>
		</div>

		<div class="wpea_form_section">
			<h3><?php esc_attr_e( 'Location Details', 'wp-event-aggregator' ); ?></h3>
			<hr>
			<?php
			foreach ( [ 'venue_name', 'venue_address', 'venue_city', 'venue_state', 'venue_country', 'venue_zipcode', 'venue_lat', 'venue_lon', 'venue_url' ] as $field ) {
				?>
				<div class="wpea_form_row">
					<label for="<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $fields[ $field ] ); ?>:</label>
					<div class="wpea_form_input_group">
						<input type="text" name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $field ); ?>" value="<?php echo esc_attr( get_post_meta( $post->ID, $field, true ) ); ?>" />
					</div>
				</div>
				<?php
			}
			?>
		</div>

		<div class="wpea_form_section">
			<h3><?php esc_attr_e( 'Organizer Details', 'wp-event-aggregator' ); ?></h3>
			<hr>
			<?php
			foreach ( [ 'organizer_name', 'organizer_email', 'organizer_phone', 'organizer_url' ] as $field ) {
				$type = $field === 'organizer_email' ? 'email' : 'text';
				?>
				<div class="wpea_form_row">
					<label for="<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $fields[ $field ] ); ?>:</label>
					<div class="wpea_form_input_group">
						<input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $field ); ?>" value="<?php echo esc_attr( get_post_meta( $post->ID, $field, true ) ); ?>" />
					</div>
				</div>
				<?php
			}
			?>
		</div>
		
		<div class="wpea_form_section">
			<h3><?php esc_attr_e( 'Event Source Link', 'wp-event-aggregator' ); ?></h3>
			<hr>
			<div class="wpea_form_row">
				<label for="wpea_event_link"><?php echo esc_html( $fields['wpea_event_link'] ); ?>:</label>
				<div class="wpea_form_input_group">
					<input type="text" name="wpea_event_link" id="wpea_event_link" value="<?php echo esc_url( get_post_meta( $post->ID, 'wpea_event_link', true ) ); ?>" />
				</div>
			</div>
		</div>

		<?php
	}

	/**
	 * generate dropdowns for event time.
	 *
	 */
	function generate_dropdown( $start_end, $type, $selected = '' ){
		if( $start_end == '' || $type == '' ){	
			return;
		}
		$select_name = $start_end.'_'.$type;
		if( $type == 'hour'){
			?>
			<select name="<?php echo esc_attr( $select_name ); ?>">
				<option value="01" <?php selected( $selected, '01' ); ?>>01</option>
				<option value="02" <?php selected( $selected, '02' ); ?>>02</option>
				<option value="03" <?php selected( $selected, '03' ); ?>>03</option>
				<option value="04" <?php selected( $selected, '04' ); ?>>04</option>
				<option value="05" <?php selected( $selected, '05' ); ?>>05</option>
				<option value="06" <?php selected( $selected, '06' ); ?>>06</option>
				<option value="07" <?php selected( $selected, '07' ); ?>>07</option>
				<option value="08" <?php selected( $selected, '08' ); ?>>08</option>
				<option value="09" <?php selected( $selected, '09' ); ?>>09</option>
				<option value="10" <?php selected( $selected, '10' ); ?>>10</option>
				<option value="11" <?php selected( $selected, '11' ); ?>>11</option>
				<option value="12" <?php selected( $selected, '12' ); ?>>12</option>
			</select>
			<?php
		}elseif( $type == 'minute'){
			?>
			<select name="<?php echo esc_attr( $select_name ); ?>">
				<option value="00" <?php selected( $selected, '00' ); ?>>00</option>
				<option value="05" <?php selected( $selected, '05' ); ?>>05</option>
				<option value="10" <?php selected( $selected, '10' ); ?>>10</option>
				<option value="15" <?php selected( $selected, '15' ); ?>>15</option>
				<option value="20" <?php selected( $selected, '20' ); ?>>20</option>
				<option value="25" <?php selected( $selected, '25' ); ?>>25</option>
				<option value="30" <?php selected( $selected, '30' ); ?>>30</option>
				<option value="35" <?php selected( $selected, '35' ); ?>>35</option>
				<option value="40" <?php selected( $selected, '40' ); ?>>40</option>
				<option value="45" <?php selected( $selected, '45' ); ?>>45</option>
				<option value="50" <?php selected( $selected, '50' ); ?>>50</option>
				<option value="55" <?php selected( $selected, '55' ); ?>>55</option>
			</select>
			<?php
		}elseif( $type == 'meridian'){
			?>
			<select name="<?php echo esc_attr( $select_name ); ?>">
				<option value="am" <?php selected( $selected, 'am' ); ?>>am</option>
				<option value="pm" <?php selected( $selected, 'pm' ); ?>>pm</option>
			</select>
			<?php
		}
	}

	/**
	 * Save Testimonial meta box Options
     *
     */
	public function save_event_meta_boxes($post_id, $post)
	{

		// Verify the nonce before proceeding.
		if ( !isset( $_POST['wpea_event_metabox_nonce'] ) || !wp_verify_nonce( esc_attr( sanitize_text_field( wp_unslash( $_POST['wpea_event_metabox_nonce'] ) ) ) , WPEA_PLUGIN_DIR ) ){
			return $post_id;
		}

		// check user capability to edit post
		if(!current_user_can("edit_post", $post_id)){
			return $post_id;
		}

		// can't save if auto save
		if(defined("DOING_AUTOSAVE") && DOING_AUTOSAVE){
			return $post_id;
		}

		// check if team then save it.
		if($post->post_type !=  $this->event_posttype ){
			return $post_id;
		}

		
		// Event Date & time Details
		$event_start_date     = isset( $_POST['event_start_date'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_start_date'] ) ) ) : '';
		$event_end_date       = isset( $_POST['event_end_date'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_end_date'] ) ) ) : '';
		$event_start_hour     = isset( $_POST['event_start_hour'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_start_hour'] ) ) ) : '';
		$event_start_minute   = isset( $_POST['event_start_minute'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_start_minute'] ) ) ) : '';
		$event_start_meridian = isset( $_POST['event_start_meridian'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_start_meridian'] ) ) ) : '';
		$event_end_hour       = isset( $_POST['event_end_hour'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_end_hour'] ) ) ) : '';
		$event_end_minute     = isset( $_POST['event_end_minute'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_end_minute'] ) ) ) : '';
		$event_end_meridian   = isset( $_POST['event_end_meridian'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['event_end_meridian'] ) ) ) : '';

		$start_time = $event_start_date.' '.$event_start_hour.':'.$event_start_minute.' '.$event_start_meridian;
		$end_time = $event_end_date.' '.$event_end_hour.':'.$event_end_minute.' '.$event_end_meridian;
		$start_ts = strtotime( $start_time );
		$end_ts = strtotime( $end_time );

		// Venue Deatails
		$venue_name    = isset( $_POST['venue_name'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_name'] ) ) ) : '';
		$venue_address = isset( $_POST['venue_address'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_address'] ) ) ) : '';
		$venue_city    = isset( $_POST['venue_city'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_city'] ) ) ) : '';
		$venue_state   = isset( $_POST['venue_state'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_state'] ) ) ) : '';
		$venue_country = isset( $_POST['venue_country'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_country'] ) ) ) : '';
		$venue_zipcode = isset( $_POST['venue_zipcode'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_zipcode'] ) ) ) : '';
		$venue_lat     = isset( $_POST['venue_lat'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_lat'] ) ) ) : '';
		$venue_lon     = isset( $_POST['venue_lon'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['venue_lon'] ) ) ) : '';
		$venue_url     = isset( $_POST['venue_url'] ) ? esc_url( sanitize_text_field( wp_unslash( $_POST['venue_url'] ) ) ) : '';

		// Oraganizer Deatails
		$organizer_name  = isset( $_POST['organizer_name'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['organizer_name'] ) ) )  : '';
		$organizer_email = isset( $_POST['organizer_email'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['organizer_email'] ) ) ) : '';
		$organizer_phone = isset( $_POST['organizer_phone'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_POST['organizer_phone'] ) ) ) : '';
		$organizer_url   = isset( $_POST['organizer_url'] ) ? esc_url( sanitize_text_field( wp_unslash( $_POST['organizer_url'] ) ) ) : '';

		// Event Source Link
		$wpea_event_link   = isset( $_POST['wpea_event_link'] ) ? esc_url( sanitize_text_field( wp_unslash( $_POST['wpea_event_link'] ) ) ) : '';

		// Save Event Data
		// Date & Time
		update_post_meta( $post_id, 'event_start_date', $event_start_date );
		update_post_meta( $post_id, 'event_start_hour', $event_start_hour );
		update_post_meta( $post_id, 'event_start_minute', $event_start_minute );
		update_post_meta( $post_id, 'event_start_meridian', $event_start_meridian );
		update_post_meta( $post_id, 'event_end_date', $event_end_date );
		update_post_meta( $post_id, 'event_end_hour', $event_end_hour );
		update_post_meta( $post_id, 'event_end_minute', $event_end_minute );
		update_post_meta( $post_id, 'event_end_meridian', $event_end_meridian );
		update_post_meta( $post_id, 'start_ts', $start_ts );
		update_post_meta( $post_id, 'end_ts', $end_ts );

		// Venue
		update_post_meta( $post_id, 'venue_name', $venue_name );
		update_post_meta( $post_id, 'venue_address', $venue_address );
		update_post_meta( $post_id, 'venue_city', $venue_city );
		update_post_meta( $post_id, 'venue_state', $venue_state );
		update_post_meta( $post_id, 'venue_country', $venue_country );
		update_post_meta( $post_id, 'venue_zipcode', $venue_zipcode );
		update_post_meta( $post_id, 'venue_lat', $venue_lat );
		update_post_meta( $post_id, 'venue_lon', $venue_lon );
		update_post_meta( $post_id, 'venue_url', $venue_url );

		// Organizer
		update_post_meta( $post_id, 'organizer_name', $organizer_name );
		update_post_meta( $post_id, 'organizer_email', $organizer_email );
		update_post_meta( $post_id, 'organizer_phone', $organizer_phone );
		update_post_meta( $post_id, 'organizer_url', $organizer_url );

		// Event Source Link
		update_post_meta( $post_id, 'wpea_event_link', $wpea_event_link );
	}

	/**
	 * Add column to event listing in admin
	 *
	 */ 
	function wp_events_columns( $cols ) {
		$cols['event_start_date'] = __('Event Date', 'wp-event-aggregator');
		$cols['event_origin'] = __('Event Origin', 'wp-event-aggregator');
		return $cols;
	}

	/**
	 * set column data
	 *
	 */ 
	function wp_events_columns_data( $column, $post_id ) {
		switch ( $column ) {
			case "event_start_date":
				$start_date = get_post_meta( $post_id, 'event_start_date', true);
				if( $start_date != '' ){
					$start_date = strtotime( $start_date );
					echo esc_attr( date_i18n( 'F j, Y', $start_date ) );	
				}else{
					echo '-';
				}
				break;

			case "event_origin":
				$event_origin = get_post_meta( $post_id, 'wpea_event_origin', true);
				if( $event_origin != '' ){
					echo '<strong>'. esc_attr( ucfirst( $event_origin ) ).'</strong>';
				}else{
					echo '-';
				}
				break;
		}
	}

	/**
	 * Single event template routing
	 *
	 * @param string $single Template path.
	 * @return string
	 */
	public function wp_events_single_template( $single ) {
		global $post;

		if ( $post && $post->post_type === $this->event_posttype ) {
			if ( defined( 'WPEAPRO_PLUGIN_DIR' ) ) {
				$custom_template = WPEAPRO_PLUGIN_DIR . 'templates/single-wp_events.php';
				if ( file_exists( $custom_template ) ) {
					return $custom_template;
				}
			}
		}

		return $single;
	}

	/**
	 * render event information above event content
	 *
	 */
	function wp_events_meta_before_content( $content ) { 
		global $wpea_skip_meta_injection;
		if ( ! empty( $wpea_skip_meta_injection ) ) {
			return $content;
		}

		static $is_rendering = false;
		if ( $is_rendering ) {
			return $content;
		}

	    if ( is_singular( $this->event_posttype ) ) {
			$event_id = get_the_ID();
			$wpea_ap_options = get_option( defined( 'WPEA_AP_OPTIONS' ) ? WPEA_AP_OPTIONS : 'wpea_ap_options', array() );
			$details_layout = isset( $wpea_ap_options['details_layout'] ) ? $wpea_ap_options['details_layout'] : 'default';

			// Non-pro users can only use the default layout
			if ( ! wpea_is_pro() ) {
				$details_layout = 'default';
			}

			// Pass content for custom layouts
			global $wpea_event_content_for_template;
			$wpea_event_content_for_template = $content;

			$event_details = $this->wp_events_get_event_meta( $event_id, $details_layout );

			if ( in_array( $details_layout, array( 'template2', 'template3', 'template4', 'template5', 'template6' ), true ) ) {
				$content = $event_details;
			} else {
				// Inject external image if no actual featured image attachment is set and external URL exists.
				$external_image_html = '';
				$actual_thumbnail_id = get_post_meta( $event_id, '_thumbnail_id', true );
				if ( empty( $actual_thumbnail_id ) ) {
					$external_image_url = get_post_meta( $event_id, '_wpea_external_image_url', true );
					if ( ! empty( $external_image_url ) ) {
						$alt = esc_attr( get_the_title( $event_id ) );
						$external_image_html = '<div class="wpea-external-event-image"><img src="' . esc_url( $external_image_url ) . '" alt="' . $alt . '" style="max-width:100%; height:auto; margin-bottom:20px;" /></div>';
					}
				}

				$content = $external_image_html . $event_details . $content;
			}
		}
	    return $content;
	}

	/**
	 * get meta information for event.
	 *
	 */
	function wp_events_get_event_meta( $event_id = '', $layout = 'default' ){	

		ob_start();
			
		$pro_template_path = defined( 'WPEAPRO_PLUGIN_DIR' ) ? WPEAPRO_PLUGIN_DIR . 'templates/' : '';

		if ( wpea_is_pro() && $layout === 'template2' ) {
			get_wpea_template( 'wpea-event-meta-2.php', array(), 'wp-event-aggregator', $pro_template_path );
		} elseif ( wpea_is_pro() && $layout === 'template3' ) {
			get_wpea_template( 'wpea-event-meta-3.php', array(), 'wp-event-aggregator', $pro_template_path );
		} elseif ( wpea_is_pro() && $layout === 'template4' ) {
			get_wpea_template( 'wpea-event-meta-4.php', array(), 'wp-event-aggregator', $pro_template_path );
		} elseif ( wpea_is_pro() && $layout === 'template5' ) {
			get_wpea_template( 'wpea-event-meta-5.php', array(), 'wp-event-aggregator', $pro_template_path );
		} elseif ( wpea_is_pro() && $layout === 'template6' ) {
			get_wpea_template( 'wpea-event-meta-6.php', array(), 'wp-event-aggregator', $pro_template_path );
		} else {
			get_wpea_template( 'wpea-event-meta.php' );
		}			

		$event_meta_details = ob_get_contents();
		ob_end_clean();
		return $event_meta_details;		
	}

	/**
	 * render events lisiting.
	 *
	 */
	public function wp_events_archive( $atts = array() ){
		//[wp_events col='2' layout="style2" posts_per_page='12' category="cat1,cat2" past_events="yes" order="desc" orderby="" start_date="" end_date="" ]
		$atts = (array) $atts;
		/* integers */
		$atts['paged']          = isset($atts['paged']) ? absint($atts['paged']) : 1;
		$atts['posts_per_page'] = isset($atts['posts_per_page']) ? absint($atts['posts_per_page']) : '';
		$atts['col']            = isset($atts['col']) ? absint($atts['col']) : '2';

		/* yes/no flags */
		$atts['ajaxpagi']    = (isset($atts['ajaxpagi']) && $atts['ajaxpagi'] === 'yes') ? 'yes' : 'no';
		$atts['past_events'] = (isset($atts['past_events']) && ($atts['past_events'] === 'yes' || $atts['past_events'] === true)) ? 'yes' : '';
		if ( isset( $atts['display_sold_out'] ) ) {
			$atts['display_sold_out'] = ( 'no' === $atts['display_sold_out'] ) ? 'no' : 'yes';
		}
		if ( isset( $atts['display_online'] ) ) {
			$atts['display_online'] = in_array( $atts['display_online'], array( 'yes', 'no' ), true ) ? $atts['display_online'] : '';
		}

		/* layout whitelist */
		$allowed_layouts = array( 'style1', 'style2', 'style3', 'style4', 'style5', 'style6' );
		$atts['layout'] = (isset($atts['layout']) && in_array($atts['layout'], $allowed_layouts, true)) ? $atts['layout'] : 'style1';

		/* order */
		$atts['order'] = (isset($atts['order']) && strtoupper($atts['order']) === 'DESC') ? 'DESC' : 'ASC';

		/* orderby whitelist */
		$allowed_orderby = array( 'post_title', 'meta_value', 'event_start_date' );
		$atts['orderby'] = (isset($atts['orderby']) && in_array($atts['orderby'], $allowed_orderby, true)) ? $atts['orderby'] : '';

		/* category */
		$category_str = isset( $atts['category'] ) ? urldecode( $atts['category'] ) : '';
		if (!empty($category_str)) {
			$cats = array_map( 'trim', explode( ',', $category_str ) );
			$clean = array();
			foreach ($cats as $c) {
				$clean[] = is_numeric($c) ? absint($c) : sanitize_title($c);
			}
			$atts['category'] = implode(',', $clean);
		}

		/* dates */
		$atts['start_date'] = isset( $atts['start_date'] ) ? sanitize_text_field( $atts['start_date'] ) : '';
		$atts['end_date']   = isset( $atts['end_date'] ) ? sanitize_text_field( $atts['end_date'] ) : '';

		/* group / organizer filter */
		$atts['group_id']   = isset( $atts['group_id'] ) ? sanitize_text_field( $atts['group_id'] ) : '';

		/* custom pagination labels */
		$atts['next_event_text']     = isset( $atts['next_event_text'] ) ? sanitize_text_field( $atts['next_event_text'] ) : '';
		$atts['previous_event_text'] = isset( $atts['previous_event_text'] ) ? sanitize_text_field( $atts['previous_event_text'] ) : '';

		$current_date = current_time('timestamp');
		$ajaxpagi     = isset( $atts['ajaxpagi'] ) ? $atts['ajaxpagi'] : '';
		if ( $ajaxpagi != 'yes' ) {
			$paged        = ( get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1 );
			if ( is_front_page() ) {
				$paged = ( get_query_var( 'page' ) ? get_query_var( 'page' ) : 1 );
			}
		}else{
			$paged  = isset( $atts['paged'] ) ? $atts['paged'] : 1;
		}
		$eve_args = array(
		    'post_type' => 'wp_events',
		    'post_status' => 'publish',
		    'meta_key' => 'start_ts', //phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key 
		    'paged' => $paged,
		);

		// post per page.
		if( isset( $atts['posts_per_page'] ) && $atts['posts_per_page'] != '' && is_numeric( $atts['posts_per_page'] ) ){
			$eve_args['posts_per_page'] = $atts['posts_per_page'];
		}

		// Past Events
		if( ( isset( $atts['start_date'] ) && $atts['start_date'] != '' ) || ( isset( $atts['end_date'] ) && $atts['end_date'] != '') ){
			$start_date_str = $end_date_str = '';
			if( isset( $atts['start_date'] ) && $atts['start_date'] != '' ){
				try {
				    $start_date_str = strtotime( sanitize_text_field( $atts['start_date'] ));
				} catch (Exception $e) {
					$start_date_str = '';
				}	
			}
			if( isset( $atts['end_date'] ) && $atts['end_date'] != '' ){
				try {
				    $end_date_str = strtotime( sanitize_text_field( $atts['end_date'] ));
				} catch (Exception $e) {
					$end_date_str = '';
				}
			}

			
			if( $start_date_str != '' && $end_date_str != '' ){
				$eve_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						   'relation' => 'AND',                        
					        array(
					            'key' => 'end_ts',
					            'compare' => '>=',
					            'value' => $start_date_str,
					        ),
					        array(
					            'key' => 'end_ts',
					            'compare' => '<=',
					            'value' => $end_date_str,
					        ),
				        );
			}elseif(  $start_date_str != '' ){
				$eve_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					        array(
					            'key' => 'end_ts',
					            'compare' => '>=',
					            'value' => $start_date_str,
					        )
				        );
			}elseif(  $end_date_str != '' ){
				$eve_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						   'relation' => 'AND',                        
					        array(
					            'key' => 'end_ts',
					            'compare' => '>=',
					            'value' => strtotime( gmdate( 'Y-m-d' ) ),
					        ),
					        array(
					            'key' => 'end_ts',
					            'compare' => '<=',
					            'value' => $end_date_str,
					        ),
				        );
			}

		}else{
			if( isset( $atts['past_events'] ) && $atts['past_events'] == true ){
				$atts['past_events'] = "yes";
			}
			if( isset( $atts['past_events'] ) && $atts['past_events'] == 'yes' ){
				$eve_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						        array(
						            'key' => 'end_ts',
						            'compare' => '<=',
						            'value' => $current_date,
						        )
				            );
			}else{
				$eve_args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						        array(
						            'key' => 'end_ts',
						            'compare' => '>=',
						            'value' => $current_date,
						        )
				            );
			}
		}

		if ( ! empty( $atts['group_id'] ) ) {
			$group_slug = trim( $atts['group_id'], " \t\n\r\0\x0B/" );
			$group_slug = str_replace( array( 'https://www.meetup.com/', 'http://www.meetup.com/' ), '', $group_slug );
			$group_slug = trim( $group_slug, '/' );

			if ( ! isset( $eve_args['meta_query'] ) ) {
				$eve_args['meta_query'] = array();
			}
			$eve_args['meta_query'][] = array(
				'key'     => 'organizer_url',
				'value'   => $group_slug,
				'compare' => 'LIKE',
			);
		}

		// Filter sold out events
		if ( isset( $atts['display_sold_out'] ) && 'no' === $atts['display_sold_out'] ) {
			if ( ! isset( $eve_args['meta_query'] ) ) {
				$eve_args['meta_query'] = array();
			}
			$eve_args['meta_query'][] = array(
				'relation' => 'OR',
				array(
					'key'     => 'wpea_is_sold_out',
					'value'   => 'yes',
					'compare' => '!=',
				),
				array(
					'key'     => 'wpea_is_sold_out',
					'compare' => 'NOT EXISTS',
				),
			);
		}

		// Filter online events
		if ( isset( $atts['display_online'] ) ) {
			if ( ! isset( $eve_args['meta_query'] ) ) {
				$eve_args['meta_query'] = array();
			}
			if ( 'yes' === $atts['display_online'] ) {
				$eve_args['meta_query'][] = array(
					'key'     => 'online_event',
					'value'   => array( 'yes', '1', true ),
					'compare' => 'IN',
				);
			} elseif ( 'no' === $atts['display_online'] ) {
				$eve_args['meta_query'][] = array(
					'relation' => 'OR',
					array(
						'key'     => 'online_event',
						'value'   => array( 'yes', '1', true ),
						'compare' => 'NOT IN',
					),
					array(
						'key'     => 'online_event',
						'compare' => 'NOT EXISTS',
					),
				);
			}
		}
		
		if( isset( $atts['category'] ) && $atts['category'] != '' ){
			$categories = explode(',', $atts['category'] );
			$tax_field = 'slug';
			if( is_numeric( implode('', $categories ) ) ){
				$tax_field = 'term_id';
			}
			if( !empty( $categories ) ){
				$eve_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query, WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'taxonomy' => $this->event_category,
						'field'    => $tax_field,
						'terms'    => $categories,
					)
				);
			}
		}

		// Order by
		if( isset( $atts['orderby'] ) && $atts['orderby'] != '' ){
			if( $atts['orderby'] == 'event_start_date' || $atts['orderby'] == 'event_end_date' ){
				$eve_args['orderby'] = 'meta_value';
			}else{
				$eve_args['orderby'] = sanitize_text_field( $atts['orderby'] );
			}
		}else{
			$eve_args['orderby'] = 'meta_value';
		}

		// Order
		if( isset( $atts['order'] ) && $atts['order'] != '' ){
			if( strtoupper( $atts['order'] ) == 'DESC' || strtoupper( $atts['order'] ) == 'ASC' ){
				$eve_args['order'] = sanitize_text_field( $atts['order'] );
			}
		}else{
			if( isset( $atts['past_events'] ) && $atts['past_events'] == true ){
				$atts['past_events'] = "yes";
			}
			if( isset( $atts['past_events'] ) && $atts['past_events'] == 'yes' && $eve_args['orderby'] == 'meta_value' ){
				$eve_args['order'] = 'DESC';
			}else{
				$eve_args['order'] = 'ASC';
			}
		}

		$col = 2;
        $css_class = 'col-wpea-md-6';
        if( isset( $atts['col'] ) && $atts['col'] != '' && is_numeric( $atts['col'] ) ){
             $col = $atts['col'];
                switch ( $col ) {
                case '1':
                    $css_class = 'col-wpea-md-12';
                    break;

                case '2':
                    $css_class = 'col-wpea-md-6';
                    break;

                case '3':
                    $css_class = 'col-wpea-md-4';
                    break;

                case '4':
                    $css_class = 'col-wpea-md-3';
                    break;
               
                default:
                    $css_class = 'col-wpea-md-4';
                    break;
            }
        }  

        $wp_events = new WP_Query( $eve_args );
		
		$wp_list_events = '';
		/* Start the Loop */
		if( is_front_page() ){
			$curr_paged = $paged;
			global $paged;
			$temp_paged = $paged;
			$paged = $curr_paged;
        }
		$wpea_options = get_option( WPEA_OPTIONS );
		$accent_color = isset( $wpea_options['wpea']['accent_color'] ) ? $wpea_options['wpea']['accent_color'] : '#039ED7';
        $direct_link = isset($wpea_options['wpea']['direct_link']) ? $wpea_options['wpea']['direct_link'] : 'no';
		$wpea_ed_image = isset( $wpea_options['wpea']['wpea_event_default_thumbnail'] ) ? $wpea_options['wpea']['wpea_event_default_thumbnail'] : '';
        if (!wpea_is_pro()) {
            $direct_link = 'no';
        }

		$wpea_ap_options     = get_option( defined( 'WPEA_AP_OPTIONS' ) ? WPEA_AP_OPTIONS : 'wpea_ap_options', array() );
		$next_event_text     = ! empty( $atts['next_event_text'] ) ? $atts['next_event_text'] : ( ! empty( $wpea_options['wpea']['next_event_text'] ) ? $wpea_options['wpea']['next_event_text'] : ( ! empty( $wpea_ap_options['next_event_text'] ) ? $wpea_ap_options['next_event_text'] : __( 'Next Events', 'wp-event-aggregator' ) ) );
		$previous_event_text = ! empty( $atts['previous_event_text'] ) ? $atts['previous_event_text'] : ( ! empty( $wpea_options['wpea']['previous_event_text'] ) ? $wpea_options['wpea']['previous_event_text'] : ( ! empty( $wpea_ap_options['previous_event_text'] ) ? $wpea_ap_options['previous_event_text'] : __( 'Previous Events', 'wp-event-aggregator' ) ) );
		ob_start();
		?>
		<div class="row_grid wpea_frontend_archive" data-paged="<?php echo esc_attr( $paged ); ?>" data-shortcode="<?php echo esc_attr( wp_json_encode($atts, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ); ?>" >
			<?php
			$template_args = array();
            $template_args['css_class'] = $css_class;
            $template_args['direct_link'] = $direct_link;
			$template_args['wpea_ed_image'] = $wpea_ed_image;
			if( $wp_events->have_posts() ):
				while ( $wp_events->have_posts() ) : $wp_events->the_post();
					
					if( isset( $atts['layout'] ) && $atts['layout'] == 'style2' && wpea_is_pro() ){
						get_wpea_template( 'wpea-archive-content2.php', $template_args );
					}elseif( isset( $atts['layout'] ) && $atts['layout'] == 'style3' ){
						get_wpea_template( 'wpea-archive-content3.php', $template_args );
					}elseif( isset( $atts['layout'] ) && $atts['layout'] == 'style4' ){
						get_wpea_template( 'wpea-archive-content4.php', $template_args );
					}elseif( isset( $atts['layout'] ) && $atts['layout'] == 'style5' ){
						get_wpea_template( 'wpea-archive-content5.php', $template_args );
					}elseif( isset( $atts['layout'] ) && $atts['layout'] == 'style6' ){
						get_wpea_template( 'wpea-archive-content6.php', $template_args );
					}else{
						get_wpea_template( 'wpea-archive-content.php', $template_args );
					}
					
				endwhile; // End of the loop.

				if ( isset( $atts['ajaxpagi'] ) && $atts['ajaxpagi'] == 'yes' ) {
					if ( $wp_events->max_num_pages > 1 ) { ?>
						<div class="col-wpea-md-12">
							<nav class="prev-next-posts">
								<div class="prev-posts-link alignright">
									<?php if( $paged < $wp_events->max_num_pages ) : ?>
										<a href="#" class="wpea-next-page" data-page="<?php echo esc_html( $paged + 1 ); ?>"><?php echo esc_html( $next_event_text ); ?> &raquo;</a>
									<?php endif; ?>
								</div>
								<div class="next-posts-link alignleft">
									<?php if( $paged > 1 ) : ?>
										<a href="#" class="wpea-prev-page" data-page="<?php echo esc_html( $paged - 1 ); ?>">&laquo; <?php echo esc_html( $previous_event_text ); ?></a>
									<?php endif; ?>
								</div>
							</nav>
						</div>
						<?php
					}
				}else{
					if ( $wp_events->max_num_pages > 1 ) : // custom pagination
					?>
						<div class="col-wpea-md-12">
							<nav class="prev-next-posts">
								<div class="prev-posts-link alignright">
									<?php
									$next_events_link = get_next_posts_link( esc_html( $next_event_text ) . ' &raquo;', $wp_events->max_num_pages );
									if ( $next_events_link ) {
										echo wp_kses_post( $next_events_link );
									}
									?>
								</div>
								<div class="next-posts-link alignleft">
									<?php
									$prev_events_link = get_previous_posts_link( '&laquo; ' . esc_html( $previous_event_text ) );
									if ( $prev_events_link ) {
										echo wp_kses_post( $prev_events_link );
									}
									?>
								</div>
							</nav>
						</div>
					<?php
					endif;
				}
			else:
				echo esc_html( apply_filters( 'wpea_no_events_found_message', __( "No Events are found.", 'wp-event-aggregator' ) ) );
			endif;

			?>
		</div>
		<style type="text/css">
			.wpea_frontend_archive .event_date{
			    background-color: <?php echo esc_attr( $accent_color ); ?>;
			}
			.wpea_frontend_archive .event_desc .event_title, .wpea_frontend_archive .event_desc a{
			    color: <?php echo esc_attr( $accent_color ); ?>;
			}
		</style>
		<?php
		do_action( 'wpea_after_event_list', $wp_events );
		$wp_list_events = ob_get_contents();
		ob_end_clean();
		wp_reset_postdata();
		if( is_front_page() ){
			global $paged;
			$paged = $temp_paged;
		}
		return $wp_list_events;

	}
}