<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) exit;
global $importevents;
$wpea_options = get_option( WPEA_OPTIONS );
$wpea_eventbrite_options = isset($wpea_options['eventbrite'])?$wpea_options['eventbrite']:array();
$wpea_meetup_options = isset($wpea_options['meetup'])? $wpea_options['meetup'] : array();
$wpea_facebook_options = isset($wpea_options['facebook'])? $wpea_options['facebook'] : array();
$wpea_ical_options = isset($wpea_options['ical'])? $wpea_options['ical'] : array();
$wpea_aggregator_options = isset($wpea_options['wpea'])? $wpea_options['wpea'] : array();
$wpea_facebook_app_id = isset( $wpea_facebook_options['facebook_app_id'] ) ? $wpea_facebook_options['facebook_app_id'] : '';
$wpea_facebook_app_secret = isset( $wpea_facebook_options['facebook_app_secret'] ) ? $wpea_facebook_options['facebook_app_secret'] : '';
$wpea_user_token_options = get_option( 'wpea_user_token_options', array() );
$wpea_fb_authorize_user = get_option( 'wpea_fb_authorize_user', array() );

$wpea_meetup_oauth_key = isset( $wpea_meetup_options['meetup_oauth_key'] ) ? $wpea_meetup_options['meetup_oauth_key'] : '';
$wpea_meetup_oauth_secret = isset( $wpea_meetup_options['meetup_oauth_secret'] ) ? $wpea_meetup_options['meetup_oauth_secret'] : '';
$wpea_meetup_user_token_options = get_option( 'wpea_muser_token_options', array() );
$wpea_meetup_meetup_authorized_user = get_option( 'wpea_mauthorized_user', array() );
$wpea_google_maps_api_key = get_option( 'wpea_google_maps_api_key', array() );

if( is_object( $wpea_meetup_meetup_authorized_user ) ){
    $wpea_meetup_meetup_authorized_user = (array)$wpea_meetup_meetup_authorized_user;
}

?>
<div class="wpea-settings-page-wrap" style="margin-top:20px;" >
	<div class="wpea-settings-tabs-card">
		<div class="wpea-app" >
			<div class="wpea-tabs" >
			<div class="tabs-scroller">
				<div class="var-tabs var-tabs--item-horizontal var-tabs--layout-horizontal-padding">
					<div class="var-tabs__tab-wrap var-tabs--layout-horizontal aggregator-setting-tags">
                        <a href="javascript:void(0)" class="var-settings-tab var-tab  var-tab--active" data-tab="eventbritesetting">
                            <span class="tab-label"><?php esc_attr_e( 'Eventbrite', 'wp-event-aggregator' ); ?></span>
                        </a>
                        <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="meetupsetting">
                            <span class="tab-label"><?php esc_attr_e( 'Meetup', 'wp-event-aggregator' ); ?></span>
                        </a>
                        <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="facebooksetting">
                            <span class="tab-label"><?php esc_attr_e( 'Facebook', 'wp-event-aggregator' ); ?></span>
                        </a>
                        <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="icalsettings">
                            <span class="tab-label"><?php esc_attr_e( 'iCalendar / .ics', 'wp-event-aggregator' ); ?></span>
                        </a>

                        <?php do_action( 'wpea_setting_page_tabs' ); ?>

                        <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="aggregatorsetting">
                            <span class="tab-label"><?php esc_attr_e( 'General Settings', 'wp-event-aggregator' ); ?></span>
                        </a>
                        <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="googlemapsetting">
                            <span class="tab-label"><?php esc_attr_e( 'Google Maps API', 'wp-event-aggregator' ); ?></span>
                        </a>
                        <?php if( wpea_is_pro() ){ ?>
                            <a href="javascript:void(0)" class="var-settings-tab var-tab var-tab--inactive" data-tab="licensesection">
                                <span class="tab-label"><?php esc_attr_e( 'License Key', 'wp-event-aggregator' ); ?></span>
                            </a>
                        <?php } ?>

                        <?php do_action( 'wpea_setting_license_page_tabs' ); ?>
                    </div>
				</div>
			</div>
		</div>
	</div>
	</div>
    
    <form method="post" id="wpea_setting_form">
        <!-- Eventbrite Tab Section -->
        <div id="eventbritesetting" class="wpea-setting-tab-content">
            <div class="wpea-card" >
                <div class="header">
                    <div class="text">
                        <div class="header-title"><?php esc_html_e( 'Eventbrite Settings', 'wp-event-aggregator' ); ?></div>
                    </div>
                </div>
                <div class="wpea-content wpea_source_import" >

                    <div class="wpea-inner-main-section wpea-new-feature" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text">
                                <?php esc_attr_e( 'Import Event With Standard API', 'wp-event-aggregator' ); ?>
                                <br/>
                                <?php esc_attr_e( '(No Private Token Required)', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                        <div class="wpea-inner-section-2" >
                            <?php
                                $wpea_using_standard_api = isset( $wpea_eventbrite_options['using_standard_api'] ) ? $wpea_eventbrite_options['using_standard_api'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[using_standard_api]" value="yes" <?php if( $wpea_using_standard_api == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <strong><?php esc_attr_e( 'Using "Import Event With Standard API" lets you fetch events directly. No Eventbrite private token is required.', 'wp-event-aggregator' ); ?></strong>
                            </span>
                        </div>
                    </div>

                    <div class="wpea-inner-main-section" >
                        <div class="aggregator_or_keyandsecrate">
                            <span class="wpea-title-text" ><?php esc_attr_e( '- OR -', 'wp-event-aggregator' ); ?></span>
                        </div>
                    </div> 

                    <!-- Eventbrite Notice Section -->
                    <div class="widefat wpea_settings_notice">
                        <p style="margin:0;">
                            <strong><?php esc_attr_e( 'Note:', 'wp-event-aggregator' ); ?></strong>
                            <?php echo wp_kses_post( __( 'You need an Eventbrite Personal OAuth token to import your events. You can get your Eventbrite private token from <strong><a href="http://www.eventbrite.com/myaccount/apps/" target="_blank" rel="noopener noreferrer">Here</a></strong>.', 'wp-event-aggregator' ) ); ?>
                        </p>
                    </div>

                    <!-- Eventbrite Private Token Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Eventbrite Private token','wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="eventbrite_oauth_token" name="eventbrite[oauth_token]" type="text" value="<?php if ( isset( $wpea_eventbrite_options['oauth_token'] ) ) { echo esc_attr( $wpea_eventbrite_options['oauth_token'] ); } ?>" />
                        </div>
                    </div>

                    <!-- Display ticket option Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Display ticket option after event', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_enable_ticket_sec = isset( $wpea_eventbrite_options['enable_ticket_sec'] ) ? $wpea_eventbrite_options['enable_ticket_sec'] : 'no';
                                $wpea_ticket_model = isset( $wpea_eventbrite_options['ticket_model'] ) ? $wpea_eventbrite_options['ticket_model'] : '0';
                                ?>
                                <label class="wpea-switch">
                                    <input type="checkbox" class="enable_ticket_sec" name="eventbrite[enable_ticket_sec]" value="yes" <?php if ( $wpea_enable_ticket_sec == 'yes' ) { echo 'checked="checked"'; } ?> />
                                    <span class="wpea-slider"></span>
                                </label>
                                <span>
                                    <?php esc_attr_e( 'Check to display ticket option after event.', 'wp-event-aggregator' ); ?>
                                </span>
                            <?php 
                                if( is_ssl() ){ ?>
                                    <div class="wpea_small checkout_model_option">
                                        <input type="radio" name="eventbrite[ticket_model]" value="0" <?php checked( $wpea_ticket_model, '0'); ?>>
                                            <?php esc_attr_e( 'Non-Modal Checkout', 'wp-event-aggregator' ); ?><br/>
                                        <input type="radio" name="eventbrite[ticket_model]" value="1" <?php checked( $wpea_ticket_model, '1'); ?>>
                                            <?php esc_attr_e( 'Popup Checkout Widget (Display your checkout as a modal popup)', 'wp-event-aggregator' ); ?><br/>
                                    </div>
                            <?php 
                                } ?>
                        </div>
                    </div>

                    <!-- Update existing events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Update existing events', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_update_eventbrite_events = isset( $wpea_eventbrite_options['update_events'] ) ? $wpea_eventbrite_options['update_events'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[update_events]" value="yes" <?php if( $wpea_update_eventbrite_events == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to updates existing events.', 'wp-event-aggregator' ); ?>
                                <?php printf( "( <em>%s</em> )", esc_attr__( 'Not Recommend', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <div class="wpea-inner-main-section"  >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Automatically Import and Assign Eventbrite Categories', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_eventbritre_category = isset( $wpea_eventbrite_options['eventbritre_category'] ) ? $wpea_eventbrite_options['eventbritre_category'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[eventbritre_category]" value="yes" <?php if ( $wpea_eventbritre_category == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_html_e( 'Enable this option to automatically import Eventbrite categories and assign them in events.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <div class="wpea-inner-main-section"  >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Automatically Import and Assign Eventbrite Tags', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_eventbritre_tags = isset( $wpea_eventbrite_options['eventbritre_tags'] ) ? $wpea_eventbrite_options['eventbritre_tags'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[eventbritre_tags]" value="yes" <?php if ( $wpea_eventbritre_tags == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_html_e( 'Enable this option to automatically import Eventbrite tags and assign them in events.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Private Events Section -->
                    <?php
                        $wpea_private_events     = isset( $wpea_eventbrite_options['private_events'] ) ? $wpea_eventbrite_options['private_events'] : 'no';
                        $wpea_using_standard_api = isset( $wpea_eventbrite_options['using_standard_api'] ) ? $wpea_eventbrite_options['using_standard_api'] : 'no';
                        $wpea_disable_section    = ( $wpea_using_standard_api === 'yes' );
                    ?>
                    <div class="wpea-inner-main-section" <?php echo $wpea_disable_section ? 'style="opacity:0.5; pointer-events:none;"' : ''; ?> >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Import Private Events', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_private_eventbrite_events = isset( $wpea_eventbrite_options['private_events'] ) ? $wpea_eventbrite_options['private_events'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" <?php if ( $wpea_private_events == 'yes' ) { echo 'checked="checked"'; } if ( $wpea_disable_section ) { echo 'disabled="disabled"'; }  ?>  name="eventbrite[private_events]" value="yes" <?php if( $wpea_private_eventbrite_events == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Tick to import Private events, Untick to not import private event.', 'wp-event-aggregator' ); ?>
                                <?php printf( "( <em>%s</em> )", esc_attr__( 'Not Recommend', 'wp-event-aggregator' ) ); ?>
                            </span>
                            <?php if ( $wpea_disable_section ): ?>
                                <div class="wpea_notice" style="margin-top:5px; color:#d63638; font-size:13px;">
                                    <?php esc_html_e( 'This option only works with a eventbrite private token.', 'wp-event-aggregator' ); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Small Event Thumbnail Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Import Small Event Thumbnail', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_small_thumbnail = isset( $wpea_eventbrite_options['small_thumbnail'] ) ? $wpea_eventbrite_options['small_thumbnail'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[small_thumbnail]" value="yes" <?php if ( $wpea_small_thumbnail == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'You can import small thumbnails of events into an event by enabling this option.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Import Structured Content Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Import Structured Content', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_import_sc = isset( $wpea_eventbrite_options['import_structured_content'] ) ? $wpea_eventbrite_options['import_structured_content'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[import_structured_content]" value="yes" <?php if ( $wpea_import_sc == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Enable this option to import structured content (like FAQ, Video, Image gallery, Agenda, etc.) from Eventbrite.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Import Promotional Codes Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Import Promotional Codes', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_import_promo_codes = isset( $wpea_eventbrite_options['import_promo_codes'] ) ? $wpea_eventbrite_options['import_promo_codes'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[import_promo_codes]" value="yes" <?php if ( $wpea_import_promo_codes == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Enable this option to import promo/discount codes from Eventbrite. This will make an additional API call per event.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Live Sold Out Check Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Check Live Ticket Sold Out Status', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_live_sold_out_check = isset( $wpea_eventbrite_options['live_sold_out_check'] ) ? $wpea_eventbrite_options['live_sold_out_check'] : 'no';
                                $wpea_live_sold_out_duration = isset( $wpea_eventbrite_options['live_sold_out_duration'] ) ? $wpea_eventbrite_options['live_sold_out_duration'] : '30';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="eventbrite[live_sold_out_check]" value="yes" <?php if ( $wpea_live_sold_out_check == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Enable real-time background checking for sold-out tickets when events are viewed.', 'wp-event-aggregator' ); ?>
                            </span>
                            <div style="margin-top: 10px;">
                                <label style="font-weight: 600; font-size: 13px;">
                                    <?php esc_attr_e( 'Cache Duration (minutes):', 'wp-event-aggregator' ); ?>
                                    <input type="number" name="eventbrite[live_sold_out_duration]" min="1" max="1440" style="width: 80px; margin-left: 8px;" value="<?php echo esc_attr( $wpea_live_sold_out_duration ); ?>" />
                                </label>
                                <span class="wpea_small" style="display:block; margin-top:4px;">
                                    <?php esc_attr_e( 'How long to cache sold-out status before checking Eventbrite API again (default 30 mins).', 'wp-event-aggregator' ); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Advanced Synchronization Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Advanced Synchronization', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                if( wpea_is_pro() ){
                                    $wpea_advanced_esync = isset( $wpea_eventbrite_options['advanced_sync'] ) ? $wpea_eventbrite_options['advanced_sync'] : 'no';
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="eventbrite[advanced_sync]" value="yes" <?php if( $wpea_advanced_esync == 'yes' ) { echo 'checked="checked"'; } ?> />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }else{
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="" disabled="disabled" />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }
                            ?>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to enable advanced synchronization, this will delete events which are removed from source calendar. Also, it deletes passed events if source calendar is provide only upcoming events.', 'wp-event-aggregator' ); ?>
                            </span>
                            <?php do_action( 'wpea_render_pro_notice' ); ?>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="">
                        <input type="hidden" name="wpea_action" value="wpea_save_settings" />
                        <?php wp_nonce_field( 'wpea_setting_form_nonce_action', 'wpea_setting_form_nonce' ); ?>
                        <input type="submit" class="wpea_button xtei_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Meetup Tab Section -->
        <div id="meetupsetting" class="wpea-setting-tab-content">
            <div class="wpea-card" >
                <div class="header">
                    <div class="text">
                        <div class="header-title"><?php esc_html_e( 'Meetup Settings', 'wp-event-aggregator' ); ?></div>
                    </div>
                </div>
                <div class="wpea-content wpea_source_import" >

                    <!-- Connect Meetup App Section -->
                    <?php
                        if( $wpea_meetup_oauth_key != '' && $wpea_meetup_oauth_secret != '' ){
                            ?>
                            <div> 
                                <div class="wpea-inner-main-section" >
                                    <div class="wpea-inner-section-1" >
                                        <span class="wpea-title-text" ><?php esc_attr_e( 'Meetup Authorization','wp-event-aggregator' ); ?></span>
                                    </div>
                                    <div class="wpea-inner-section-2">
                                        <?php
                                            if( !empty($wpea_meetup_meetup_authorized_user) && isset($wpea_meetup_meetup_authorized_user['name']) ) {
                                                $wpea_email = isset($wpea_meetup_meetup_authorized_user['email']) ? $wpea_meetup_meetup_authorized_user['email'] : '';
                                                $wpea_name = $wpea_meetup_meetup_authorized_user['name'];
                                                ?>
                                                <div class="wpea_connection_wrapper">
                                                    <div class="name_wrap">
                                                        <?php 
                                                            // translators: %s: Connected user name
                                                            printf( esc_attr__('Connected as: %s', 'wp-event-aggregator'), '<strong>'. esc_attr( $wpea_name ) .'</strong>' ); 
                                                        ?>
                                                        <br/>
                                                        <?php echo esc_attr( $wpea_email ); ?>
                                                        <br/>
                                                        <a href="<?php echo esc_url( admin_url( 'admin-post.php?action=wpea_mdeauthorize_action&_wpnonce=' . wp_create_nonce( 'wpea_deauthorize_nonce' ) ) ); ?>">
                                                            <?php esc_attr_e('Remove Connection', 'wp-event-aggregator'); ?>
                                                        </a>
                                                    </div>
                                                </div>
                                                <?php
                                            }else{
                                                ?>
                                                <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=wpea_mauthorize_action' ), 'wpea_mauthorize_action', 'wpea_mauthorize_nonce' ) ); ?>" class="wpea_button wpea_button-a">
                                                    <?php esc_attr_e('Connect', 'wp-event-aggregator'); ?>
                                                </a>
                                                <span class="wpea_small">
                                                    <?php esc_attr_e( 'Please connect your meetup account for import meetup events.','wp-event-aggregator' ); ?>
                                                </span>
                                        <?php 
                                            } ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    ?>

                    <div class="wpea-inner-main-section wpea-new-feature" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" >
                                <?php esc_attr_e( 'Import Event With Meetup API Key ', 'wp-event-aggregator' ); ?>
                                <br/>
                                <?php esc_attr_e( '(No Auth Required) ', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                        <div class="wpea-inner-section-2" >
                            <?php
                                $wpea_using_public_api = isset( $wpea_meetup_options['using_public_api'] ) ? $wpea_meetup_options['using_public_api'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="meetup[using_public_api]" value="yes" <?php if( $wpea_using_public_api == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <strong><?php esc_attr_e( 'Using "Import Event With Meetup API Key (No Auth Required)" lets you fetch events directly. No Key or authorization needed.', 'wp-event-aggregator' ); ?></strong>
                            </span>
                        </div>
                    </div>

                    <div class="wpea-inner-main-section" >
                        <div class="meetup_or_keyandsecrate">
                            <span class="wpea-title-text" ><?php esc_attr_e( '- OR -', 'wp-event-aggregator' ); ?></span>
                        </div>
                    </div>

                    <!-- Meetup Notice Section -->
                    <div class="widefat wpea_settings_notice">
                        <?php
                            printf(
                                /* translators: 1: Note label, 2: Message, 3: Link text, 4: Additional info */
                                '<b>%1$s</b> %2$s <b><a href="https://www.meetup.com/api/oauth/list/" target="_blank">%3$s</a></b> %4$s',
                                esc_html__( 'Note:', 'wp-event-aggregator' ),
                                esc_html__( 'You have to create a Meetup OAuth Consumer before filling the following details.', 'wp-event-aggregator' ),
                                esc_html__( 'Click here', 'wp-event-aggregator' ),
                                esc_html__( 'to create new OAuth Consumer.', 'wp-event-aggregator' )
                            );
                        ?>
                        <br/>
                        <?php esc_attr_e( 'For detailed step by step instructions ', 'wp-event-aggregator' ); ?>
                        <strong><a href="http://docs.xylusthemes.com/docs/import-meetup-events/creating-oauth-consumer/" target="_blank"><?php esc_attr_e( 'Click here', 'wp-event-aggregator' ); ?></a></strong>.
                        <br/>
                        <?php echo  '<strong>' . esc_attr__( 'Set the Application Website as : ', 'wp-event-aggregator' ). '</strong>'; ?>
                        <span style="color: green;"><?php echo esc_url( get_site_url() ); ?></span>
                        <span class="dashicons dashicons-admin-page wpea-btn-copy-shortcode wpea_link_cp" data-value='<?php echo esc_url( get_site_url() ); ?>' ></span>
                        <br/>
                        <?php echo  '<strong>' . esc_attr__( 'Set Redirect URI : ', 'wp-event-aggregator' ). '</strong>'; ?>
                        <span style="color: green;"><?php echo esc_url( admin_url( 'admin-post.php?action=wepa_meetup_authorize_callback' ) ); ?></span>
                        <span class="dashicons dashicons-admin-page wpea-btn-copy-shortcode wpea_link_cp" data-value='<?php echo esc_url( admin_url( 'admin-post.php?action=wepa_meetup_authorize_callback' ) ); ?>' ></span>
                    </div>

                    <!-- Meetup OAuth Key Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Meetup OAuth Key', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="meetup_api_key" name="meetup[meetup_oauth_key]" type="text" value="<?php echo esc_attr( $wpea_meetup_oauth_key ); ?>" />
                            <span class="wpea_small">
                                <?php printf('%s <a href="https://www.meetup.com/api/oauth/list/" target="_blank">%s</a>', esc_attr__( 'Insert your meetup.com OAuth Key you can get it from', 'wp-event-aggregator' ), esc_attr__( 'here', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Meetup OAuth Secret Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Meetup OAuth Secret', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="meetup_api_key" name="meetup[meetup_oauth_secret]" type="text" value="<?php echo esc_attr( $wpea_meetup_oauth_secret ); ?>" />
                            <span class="wpea_small">
                                <?php printf('%s <a href="https://www.meetup.com/api/oauth/list/" target="_blank">%s</a>', esc_attr__( 'Insert your meetup.com OAuth Secret you can get it from', 'wp-event-aggregator' ), esc_attr__( 'here', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Meetup OAuth Secret Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="meetup_or_keyandsecrate">
                            <span class="wpea-title-text" ><?php esc_attr_e( '- OR -', 'wp-event-aggregator' ); ?></span>
                        </div>
                    </div>

                    <!-- Meetup OAuth Secret Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Meetup API key', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="meetup_api_key" name="meetup[meetup_api_key]" type="text" value="<?php if ( isset( $wpea_meetup_options['meetup_api_key'] ) ) { echo esc_attr( $wpea_meetup_options['meetup_api_key'] ); } ?>" />
                            <span class="wpea_small">
                                <?php printf('%s <a href="https://www.meetup.com/api/oauth/list" target="_blank">%s</a>', esc_attr__( 'Insert your meetup.com API key you can get it from', 'wp-event-aggregator' ), esc_attr__( 'here', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Update Existing Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Update existing events', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_update_meetup_events = isset( $wpea_meetup_options['update_events'] ) ? $wpea_meetup_options['update_events'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="meetup[update_events]" value="yes" <?php if( $wpea_update_meetup_events == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to updates existing events.', 'wp-event-aggregator' ); ?>
                                <?php printf( "( <em>%s</em> )", esc_attr__( 'Not Recommend', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Past Events Import Limit Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Past Events Import Limit', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $past_events_limit = isset( $wpea_meetup_options['import_past_events_limit'] ) ? $wpea_meetup_options['import_past_events_limit'] : '500';
                            ?>
                            <input type="number" name="meetup[import_past_events_limit]" value="<?php echo esc_attr( $past_events_limit ); ?>" min="50" step="50" />
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Maximum number of past events to import per group when "Import Past Events" is checked (default 500). Higher limits may cause timeouts on large groups.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Meetup Category Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Automatically Import and Assign Meetup Categories', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_meetup_category = isset( $wpea_meetup_options['import_category'] ) ? $wpea_meetup_options['import_category'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="meetup[import_category]" value="yes" <?php if ( $wpea_meetup_category == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_html_e( 'Enable this option to automatically import Meetup categories and assign them to events.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Meetup Tags Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Automatically Import and Assign Meetup Tags', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_meetup_tags = isset( $wpea_meetup_options['import_tags'] ) ? $wpea_meetup_options['import_tags'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="meetup[import_tags]" value="yes" <?php if ( $wpea_meetup_tags == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_html_e( 'Enable this option to automatically import Meetup event topics as tags and assign them to events.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Advanced Synchronization Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Advanced Synchronization', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                if( wpea_is_pro() ){
                                    $wpea_advanced_msync = isset( $wpea_meetup_options['advanced_sync'] ) ? $wpea_meetup_options['advanced_sync'] : 'no';
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="meetup[advanced_sync]" value="yes" <?php if( $wpea_advanced_msync == 'yes' ) { echo 'checked="checked"'; } ?> />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }else{
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="" disabled="disabled" />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }
                            ?>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to enable advanced synchronization, this will delete events which are removed from source calendar. Also, it deletes passed events if source calendar is provide only upcoming events.', 'wp-event-aggregator' ); ?>
                            </span>
                            <?php do_action( 'wpea_render_pro_notice' ); ?>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="">
                        <input type="hidden" name="wpea_action" value="wpea_save_settings" />
                        <?php wp_nonce_field( 'wpea_setting_form_nonce_action', 'wpea_setting_form_nonce' ); ?>
                        <input type="submit" class="wpea_button xtei_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                    </div>

                </div>
            </div>
        </div>

        <!-- Facebook Tab Section -->
        <div id="facebooksetting" class="wpea-setting-tab-content">
            <div class="wpea-card" >
                <div class="header">
                    <div class="text">
                        <div class="header-title"><?php esc_html_e( 'Facebook Settings', 'wp-event-aggregator' ); ?></div>
                    </div>
                </div>
                <div class="wpea-content wpea_source_import" >
                    
                    <!-- Facebook Notice Section -->
                    <?php
                        $wpea_site_url = get_home_url();
                        if( !isset( $_SERVER['HTTPS'] ) && false === stripos( $wpea_site_url, 'https' ) ) {
                            ?>
                            <div class="widefat wpea_settings_error">
                                <?php
                                    printf(
                                        /* translators: 1: Message, 2: Link text, 3: Additional info */
                                        '%1$s <b><a href="https://developers.facebook.com/blog/post/2018/06/08/enforce-https-facebook-login/" target="_blank">%2$s</a></b> %3$s',
                                        esc_html__( "It looks like you don't have HTTPS enabled on your website. Please enable it. HTTPS is required to authorize your Facebook account.", 'wp-event-aggregator' ),
                                        esc_html__( 'Click here', 'wp-event-aggregator' ),
                                        esc_html__( 'for more information.', 'wp-event-aggregator' )
                                    ); 
                                ?>
                            </div>
                    <?php
                        } ?>
                        <div class="widefat wpea_settings_notice" >
                                <?php
                                printf(
                                    /* translators: 1: 'Note :', 2: Facebook app instruction, 3: 'Click here' link text, 4: final sentence */
                                    '<b>%1$s</b> %2$s <b><a href="https://developers.facebook.com/apps" target="_blank">%3$s</a></b> %4$s',
                                    esc_html__( 'Note :', 'wp-event-aggregator' ),
                                    esc_html__( 'You have to create a Facebook application before filling the following details.', 'wp-event-aggregator' ),
                                    esc_html__( 'Click here', 'wp-event-aggregator' ),
                                    esc_html__( 'to create new Facebook application.', 'wp-event-aggregator' )
                                );
                            ?>
                            <br/>
                            <?php esc_attr_e( 'For detailed step by step instructions ', 'wp-event-aggregator' ); ?>
                            <strong><a href="http://docs.xylusthemes.com/docs/import-facebook-events/creating-facebook-application/" target="_blank"><?php esc_attr_e( 'Click here', 'wp-event-aggregator' ); ?></a></strong>.
                            <br/>
                            <?php echo  '<strong>' . esc_attr__( 'Set the site url as : ', 'wp-event-aggregator' ). '</strong>'; ?>
                            <span style="color: green;"><?php echo esc_url( get_site_url() ); ?></span>
                            <span class="dashicons dashicons-admin-page wpea-btn-copy-shortcode wpea_link_cp" data-value='<?php echo esc_url( get_site_url() ); ?>' ></span>
                            <br/>
                            <?php echo  '<strong>' . esc_attr__( 'Set Valid OAuth redirect URI : ', 'wp-event-aggregator' ). '</strong>'; ?>
                            <span style="color: green;"><?php echo esc_url( admin_url( 'admin-post.php?action=wpea_facebook_authorize_callback' ) ) ?></span>
                            <span class="dashicons dashicons-admin-page wpea-btn-copy-shortcode wpea_link_cp" data-value='<?php echo esc_url( admin_url( 'admin-post.php?action=wpea_facebook_authorize_callback' ) ); ?>' ></span>
                        </div>

                        <!-- Facebook Authorization Section -->
                        <?php 
                            if( $wpea_facebook_app_id != '' && $wpea_facebook_app_secret != '' ){
                                ?>

                                <div class="wpea-inner-main-section" >
                                    <div class="wpea-inner-section-1" >
                                        <span class="wpea-title-text" ><?php esc_attr_e( 'Facebook Authorization','wp-event-aggregator' ); ?></span>
                                    </div>
                                    <div class="wpea-inner-section-2">
                                        <input type="hidden" name="action" value="wpea_facebook_authorize_action"/>
                                        <?php wp_nonce_field('wpea_facebook_authorize_action', 'wpea_facebook_authorize_nonce'); ?>
                                        <?php 
                                        $wpea_button_value = esc_attr__('Authorize', 'wp-event-aggregator');
                                        if( isset( $wpea_user_token_options['authorize_status'] ) && $wpea_user_token_options['authorize_status'] == 1 && isset(  $wpea_user_token_options['access_token'] ) &&  $wpea_user_token_options['access_token'] != '' ){
                                            $wpea_button_value = esc_attr__('Reauthorize', 'wp-event-aggregator');
                                        }
                                        ?>
                                        <button type="button" class="wpea_button" id="wpea-facebook-auth-btn"><?php echo esc_attr($wpea_button_value); ?></button>
                                        <?php 
                                        if( !empty( $wpea_fb_authorize_user ) && isset( $wpea_fb_authorize_user['name'] ) && $importevents->common->has_authorized_user_token() ){
                                            $wpea_fbauthname = sanitize_text_field( $wpea_fb_authorize_user['name'] );
                                            if( $wpea_fbauthname != '' ){
                                                // translators: %s: Authorized user name
                                                printf( esc_attr__(' ( Authorized as: %s )', 'wp-event-aggregator'), '<b>'. esc_attr( $wpea_fbauthname ) .'</b>' );
                                            }   
                                        }
                                        ?>
                                        <span class="wpea_small">
                                            <?php esc_attr_e( 'Please authorize your facebook account for import facebook events.','wp-event-aggregator' ); ?>
                                        </span>
                                    </div>
                                </div>
                                <?php
                            }
                        ?>

                        <!-- Facebook App ID Section -->
                        <div class="wpea-inner-main-section" >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( 'Facebook App ID','wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <input class="facebook_app_id" name="facebook[facebook_app_id]" type="text" value="<?php if ( $wpea_facebook_app_id != '' ) { echo esc_attr( $wpea_facebook_app_id ); } ?>" />
                                <span class="wpea_small">
                                    <?php
                                    printf( '%s <a href="https://developers.facebook.com/apps" target="_blank">%s</a>', 
                                        esc_attr__('You can view or create your Facebook Apps from', 'wp-event-aggregator'),
                                        esc_attr__(' here', 'wp-event-aggregator')
                                    );
                                    ?>
                                </span>
                            </div>
                        </div>

                        <!-- Facebook App Secret Section -->
                        <div class="wpea-inner-main-section" >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( 'Facebook App secret','wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <input class="facebook_app_secret" name="facebook[facebook_app_secret]" type="text" value="<?php if ( $wpea_facebook_app_secret != '' ) { echo esc_attr( $wpea_facebook_app_secret ); } ?>" />
                                <span class="wpea_small">
                                    <?php
                                    printf( '%s <a href="https://developers.facebook.com/apps" target="_blank">%s</a>', 
                                        esc_attr__('You can view or create your Facebook Apps from', 'wp-event-aggregator'),
                                        esc_attr__(' here', 'wp-event-aggregator')
                                    );
                                    ?>
                                </span>
                            </div>
                        </div>

                        <!-- Update Existing Events Section -->
                        <div class="wpea-inner-main-section" >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( 'Update existing events', 'wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <?php 
                                    $wpea_update_facebook_events = isset( $wpea_facebook_options['update_events'] ) ? $wpea_facebook_options['update_events'] : 'no';
                                ?>
                                <label class="wpea-switch">
                                    <input type="checkbox" name="facebook[update_events]" value="yes" <?php if( $wpea_update_facebook_events == 'yes' ) { echo 'checked="checked"'; } ?> />
                                    <span class="wpea-slider"></span>
                                </label>
                                <span class="wpea_small">
                                    <?php esc_attr_e( 'Check to updates existing events.', 'wp-event-aggregator' ); ?>
                                    <?php printf( "( <em>%s</em> )", esc_attr__( 'Not Recommend', 'wp-event-aggregator' ) ); ?>
                                </span>
                            </div>
                        </div>

                        <div class="wpea-inner-main-section"  >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( "Import Facebook's Event Category", 'wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <?php
                                $wpea_import_fb_event_cats = isset( $wpea_facebook_options['import_fb_event_cats'] ) ? $wpea_facebook_options['import_fb_event_cats'] : 'no';
                                ?>
                                <label class="wpea-switch">
                                    <input type="checkbox" id="import_fb_event_cats" name="facebook[import_fb_event_cats]" value="yes" <?php echo( ( 'yes' === $wpea_import_fb_event_cats ) ? 'checked="checked"' : '' ); ?> />
                                    <span class="wpea-slider"></span>
                                </label>
                                <span class="wpea_small">
                                    <?php esc_attr_e( 'Check to import the Facebook event category and assign it to events.', 'wp-event-aggregator' ); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Import Past Events Section -->
                        <div class="wpea-inner-main-section" >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( 'Import Past Events', 'wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <?php
                                $wpea_fb_import_past_events = isset( $wpea_facebook_options['import_past_events'] ) ? $wpea_facebook_options['import_past_events'] : 'no';
                                ?>
                                <label class="wpea-switch">
                                    <input type="checkbox" id="wpea_fb_import_past_events" name="facebook[import_past_events]" value="yes" <?php echo( ( 'yes' === $wpea_fb_import_past_events ) ? 'checked="checked"' : '' ); if (!wpea_is_pro()) {echo 'disabled="disabled"'; } ?> />
                                    <span class="wpea-slider"></span>
                                </label>
                                <span class="wpea_small">
                                    <?php esc_attr_e( 'Check to import past events this option will import events from the last 2 years and upcoming events.', 'wp-event-aggregator' ); ?>
                                </span>
                                <?php do_action( 'wpea_render_pro_notice' ); ?>
                            </div>
                        </div>

                        <!-- Advanced Synchronization Section -->
                        <div class="wpea-inner-main-section" >
                            <div class="wpea-inner-section-1" >
                                <span class="wpea-title-text" ><?php esc_attr_e( 'Advanced Synchronization', 'wp-event-aggregator' ); ?></span>
                            </div>
                            <div class="wpea-inner-section-2">
                                <?php 
                                    if( wpea_is_pro() ){
                                        $wpea_advanced_fsync = isset( $wpea_facebook_options['advanced_sync'] ) ? $wpea_facebook_options['advanced_sync'] : 'no';
                                        ?>
                                        <label class="wpea-switch">
                                            <input type="checkbox" name="facebook[advanced_sync]" value="yes" <?php if( $wpea_advanced_fsync == 'yes' ) { echo 'checked="checked"'; } ?> />
                                            <span class="wpea-slider"></span>
                                        </label>
                                        <?php
                                    }else{
                                        ?>
                                        <label class="wpea-switch">
                                            <input type="checkbox" name="" disabled="disabled" />
                                            <span class="wpea-slider"></span>
                                        </label>
                                        <?php
                                    }
                                ?>
                                <span class="wpea_small">
                                    <?php esc_attr_e( 'Check to enable advanced synchronization, this will delete events which are removed from source calendar. Also, it deletes passed events if source calendar is provide only upcoming events.', 'wp-event-aggregator' ); ?>
                                </span>
                                <?php do_action( 'wpea_render_pro_notice' ); ?>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="">
                            <input type="hidden" name="wpea_action" value="wpea_save_settings" />
                            <?php wp_nonce_field( 'wpea_setting_form_nonce_action', 'wpea_setting_form_nonce' ); ?>
                            <input type="submit" class="wpea_button xtei_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                        </div>
                </div>
            </div>
        </div>

        <!-- iCal Tab Section -->
        <div id="icalsettings" class="wpea-setting-tab-content">
            <div class="wpea-card" >
                <div class="header">
                    <div class="text">
                        <div class="header-title"><?php esc_html_e( 'iCalendar / .ics Settings', 'wp-event-aggregator' ); ?></div>
                    </div>
                </div>
                <div class="wpea-content wpea_source_import" >
                    <!-- Microsoft Authorization Section -->
                    <?php do_action( 'wpea_microsoft_authorize' ); ?>
                    
                    <!-- Update Existing Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Update existing events', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_update_ical_events = isset( $wpea_ical_options['update_events'] ) ? $wpea_ical_options['update_events'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="ical[update_events]" value="yes" <?php if( $wpea_update_ical_events == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to updates existing events.', 'wp-event-aggregator' ); ?>
                                <?php printf( "( <em>%s</em> )", esc_attr__( 'Not Recommend', 'wp-event-aggregator' ) ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Advanced Synchronization Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Advanced Synchronization', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                if( wpea_is_pro() ){
                                    $wpea_advanced_sync = isset( $wpea_ical_options['advanced_sync'] ) ? $wpea_ical_options['advanced_sync'] : 'no';
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="ical[advanced_sync]" value="yes" <?php if( $wpea_advanced_sync == 'yes' ) { echo 'checked="checked"'; } ?> />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }else{
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="" disabled="disabled" />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }
                            ?>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to enable advanced synchronization, this will delete events which are removed from source calendar. Also, it deletes passed events if source calendar is provide only upcoming events.', 'wp-event-aggregator' ); ?>
                            </span>
                            <?php do_action( 'wpea_render_pro_notice' ); ?>
                        </div>
                    </div>

                    <!-- Advanced Synchronization Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Import iCal Category', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                if( wpea_is_pro() ){
                                    $wpea_advanced_sync = isset( $wpea_ical_options['ical_cat_import'] ) ? $wpea_ical_options['ical_cat_import'] : 'no';
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="ical[ical_cat_import]" value="yes" <?php if( $wpea_advanced_sync == 'yes' ) { echo 'checked="checked"'; } ?> />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }else{
                                    ?>
                                    <label class="wpea-switch">
                                        <input type="checkbox" name="" disabled="disabled" />
                                        <span class="wpea-slider"></span>
                                    </label>
                                    <?php
                                }
                            ?>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to enable importing the iCal category, this will import and assign the iCal category to the events.', 'wp-event-aggregator' ); ?>
                            </span>
                            <?php do_action( 'wpea_render_pro_notice' ); ?>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="">
                        <input type="hidden" name="wpea_action" value="wpea_save_settings" />
                        <?php wp_nonce_field( 'wpea_setting_form_nonce_action', 'wpea_setting_form_nonce' ); ?>
                        <input type="submit" class="wpea_button xtei_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                    </div>

                </div>
            </div>
        </div>

        <!-- Addon tab Section -->
         <?php do_action( 'wpea_addon_source_settings' ); ?>

        <!-- Aggregator General Tab Section -->
        <div id="aggregatorsetting" class="wpea-setting-tab-content">
            <div class="wpea-card" >
                <div class="header">
                    <div class="text">
                        <div class="header-title"><?php esc_html_e( 'General Settings', 'wp-event-aggregator' ); ?></div>
                    </div>
                </div>
                <div class="wpea-content wpea_source_import" >
                    
                    <!-- Move past events in trash -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Move past events in trash', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_move_peit = isset( $wpea_aggregator_options['move_peit'] ) ? $wpea_aggregator_options['move_peit'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[move_peit]" value="yes" <?php if ( $wpea_move_peit == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to move past events in the trash, Automatically move events to the trash 24 hours after their end date using wp-cron. This runs once daily in the background.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Direct link to Event Source Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e('Direct link to Event Source', 'wp-event-aggregator'); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_direct_link = isset($wpea_aggregator_options['direct_link']) ? $wpea_aggregator_options['direct_link'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[direct_link]" value="yes" <?php if ($wpea_direct_link == 'yes') { echo 'checked="checked"'; }if (!wpea_is_pro()) {echo 'disabled="disabled"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e('Check to enable direct event link to Event Source instead of event detail page.', 'wp-event-aggregator'); ?>
                            </span>
                            <?php do_action('wpea_render_pro_notice'); ?>
                        </div>
                    </div>

                    <!-- Event Slug Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e('Event Slug', 'wp-event-aggregator'); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_events_slug = isset($wpea_aggregator_options['events_slug']) ? $wpea_aggregator_options['events_slug'] : 'wp-event';
                            ?>
                            <input type="text" name="wpea[events_slug]" value="<?php if ( $wpea_events_slug ) { echo esc_attr( $wpea_events_slug ); } ?>" <?php if (!wpea_is_pro()) { echo 'disabled="disabled"'; } ?> />
                            <span class="wpea_small">
                                <?php esc_attr_e('Slug for the event.', 'wp-event-aggregator'); ?>
                            </span>
                            <?php do_action('wpea_render_pro_notice'); ?>
                        </div>
                    </div>

                    <!-- Skip Trashed Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e('Skip Trashed Events', 'wp-event-aggregator'); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_skip_trash = isset($wpea_aggregator_options['skip_trash']) ? $wpea_aggregator_options['skip_trash'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[skip_trash]" value="yes" <?php if ($wpea_skip_trash == 'yes') { echo 'checked="checked"'; }if (!wpea_is_pro()) {echo 'disabled="disabled"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e('Check to enable skip-the-trash events during importing.', 'wp-event-aggregator'); ?>
                            </span>
                            <?php do_action('wpea_render_pro_notice'); ?>
                        </div>
                    </div>

                    <!-- Event Display Time Format Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Event Display Time Format', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_time_format = isset( $wpea_aggregator_options['time_format'] ) ? $wpea_aggregator_options['time_format'] : '12hours';
                            ?>
                            <select name="wpea[time_format]">
                                    <option value="12hours" <?php selected( '12hours', $wpea_time_format ); ?>><?php esc_attr_e( '12 Hours', 'wp-event-aggregator' );  ?></option>
                                    <option value="24hours" <?php selected( '24hours', $wpea_time_format ); ?>><?php esc_attr_e( '24 Hours', 'wp-event-aggregator' ); ?></option>						
                                    <option value="wordpress_default" <?php selected( 'wordpress_default', $wpea_time_format ); ?>><?php esc_attr_e( 'WordPress Default', 'wp-event-aggregator' ); ?></option>
                            </select>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Choose event display time format for front-end.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Accent Color Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Accent Color', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_accent_color = isset( $wpea_aggregator_options['accent_color'] ) ? $wpea_aggregator_options['accent_color'] : '#039ED7';
                            ?>
                            <input class="wpea_color_field" type="text" name="wpea[accent_color]" value="<?php echo esc_attr( $wpea_accent_color ); ?>"/>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Choose accent color for front-end event grid and event widget.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Image Import Method Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Image Import Method', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_image_import_method = isset( $wpea_aggregator_options['image_import_method'] ) ? $wpea_aggregator_options['image_import_method'] : ( isset( $wpea_aggregator_options['skip_image_import'] ) && $wpea_aggregator_options['skip_image_import'] === 'yes' ? 'external_url' : 'download' );
                            ?>
                            <label style="display:block; margin-bottom:5px;">
                                <input type="radio" name="wpea[image_import_method]" value="download" <?php checked( $wpea_image_import_method, 'download' ); ?> />
                                <?php esc_attr_e( 'Download image and set as Featured Image (Default)', 'wp-event-aggregator' ); ?>
                            </label>
                            <label style="display:block; margin-bottom:5px;">
                                <input type="radio" name="wpea[image_import_method]" value="external_url" <?php checked( $wpea_image_import_method, 'external_url' ); ?> />
                                <?php esc_attr_e( 'Store external image URL only (No download)', 'wp-event-aggregator' ); ?>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Choose how event images are handled during import. "Download" saves images to your media library and sets them as featured images. "Store external URL" saves only the image URL in post meta without downloading, reducing server storage usage.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Single Event Details Layout -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Single Event Details Layout', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_details_layout = isset( $wpea_aggregator_options['details_layout'] ) ? $wpea_aggregator_options['details_layout'] : 'default';
                            $is_pro = wpea_is_pro();
                            ?>
                            <select name="wpea[details_layout]" id="wpea_details_layout">
                                <option value="default" <?php selected( $wpea_details_layout, 'default' ); ?>><?php esc_html_e( 'Default Template', 'wp-event-aggregator' ); ?></option>
                                <option value="template2" <?php selected( $wpea_details_layout, 'template2' ); ?> <?php echo ! $is_pro ? 'disabled' : ''; ?>><?php esc_html_e( 'Template 2 (Sidebar Layout)', 'wp-event-aggregator' ); ?><?php echo ! $is_pro ? ' — Pro' : ''; ?></option>
                                <option value="template3" <?php selected( $wpea_details_layout, 'template3' ); ?> <?php echo ! $is_pro ? 'disabled' : ''; ?>><?php esc_html_e( 'Template 3 (Modern Grid Layout)', 'wp-event-aggregator' ); ?><?php echo ! $is_pro ? ' — Pro' : ''; ?></option>
                                <option value="template4" <?php selected( $wpea_details_layout, 'template4' ); ?> <?php echo ! $is_pro ? 'disabled' : ''; ?>><?php esc_html_e( 'Template 4 (Split Screen Layout)', 'wp-event-aggregator' ); ?><?php echo ! $is_pro ? ' — Pro' : ''; ?></option>
                                <option value="template5" <?php selected( $wpea_details_layout, 'template5' ); ?> <?php echo ! $is_pro ? 'disabled' : ''; ?>><?php esc_html_e( 'Template 5 (Premium Elegant Layout)', 'wp-event-aggregator' ); ?><?php echo ! $is_pro ? ' — Pro' : ''; ?></option>
                                <option value="template6" <?php selected( $wpea_details_layout, 'template6' ); ?> <?php echo ! $is_pro ? 'disabled' : ''; ?>><?php esc_html_e( 'Template 6 (Modern Immersive Layout)', 'wp-event-aggregator' ); ?><?php echo ! $is_pro ? ' — Pro' : ''; ?></option>
                            </select>
                            <br/>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Choose the layout template for the single event details page across all event sources.', 'wp-event-aggregator' ); ?>
                            </span>
                            <?php if ( ! $is_pro ) : ?>
                            <br/>
                            <span class="wpea_small" style="color: #e67e22; font-weight: 600;">
                                🔒 <?php printf( esc_html__( 'Premium templates are available in the Pro version. %s', 'wp-event-aggregator' ), '<a href="' . esc_url( WPEA_PLUGIN_BUY_NOW_URL ) . '" target="_blank" style="color: #039ED7; font-weight: 700;">' . esc_html__( 'Upgrade to Pro', 'wp-event-aggregator' ) . '</a>' ); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar Position (Template 2) -->
                    <div class="wpea-inner-main-section" id="wpea_sidebar_position_select" style="display: <?php echo ( $wpea_details_layout === 'template2' && wpea_is_pro() ) ? 'flex' : 'none'; ?>;">
                        <div class="wpea-inner-section-1">
                            <span class="wpea-title-text"><?php esc_attr_e( 'Sidebar Position', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_sidebar_pos = isset( $wpea_aggregator_options['sidebar_position'] ) ? $wpea_aggregator_options['sidebar_position'] : 'right';
                            ?>
                            <select name="wpea[sidebar_position]" id="wpea_sidebar_position">
                                <option value="right" <?php selected( $wpea_sidebar_pos, 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'wp-event-aggregator' ); ?></option>
                                <option value="left" <?php selected( $wpea_sidebar_pos, 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'wp-event-aggregator' ); ?></option>
                            </select>
                            <br/>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Choose whether the sidebar should be on the left or the right side for Template 2.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Appearance Customizer Options -->
                    <div class="wpea-inner-main-section">
                        <div class="wpea-inner-section-1">
                            <span class="wpea-title-text"><?php esc_attr_e( 'Ticket Button Text', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="wpea_input_w25" name="wpea[ticket_button_text]" type="text" value="<?php echo esc_attr( ! empty( $wpea_aggregator_options['ticket_button_text'] ) ? $wpea_aggregator_options['ticket_button_text'] : __( 'Buy Tickets', 'wp-event-aggregator' ) ); ?>" />
                            <span class="wpea_small" style="display:block; margin-top:4px;">
                                <?php esc_attr_e( 'Custom label for event ticket/registration button.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <div class="wpea-inner-main-section">
                        <div class="wpea-inner-section-1">
                            <span class="wpea-title-text"><?php esc_attr_e( 'Next Events Text', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="wpea_input_w25" name="wpea[next_event_text]" type="text" value="<?php echo esc_attr( ! empty( $wpea_aggregator_options['next_event_text'] ) ? $wpea_aggregator_options['next_event_text'] : __( 'Next Events', 'wp-event-aggregator' ) ); ?>" />
                        </div>
                    </div>

                    <div class="wpea-inner-main-section">
                        <div class="wpea-inner-section-1">
                            <span class="wpea-title-text"><?php esc_attr_e( 'Previous Events Text', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="wpea_input_w25" name="wpea[previous_event_text]" type="text" value="<?php echo esc_attr( ! empty( $wpea_aggregator_options['previous_event_text'] ) ? $wpea_aggregator_options['previous_event_text'] : __( 'Previous Events', 'wp-event-aggregator' ) ); ?>" />
                        </div>
                    </div>

                    <div class="wpea-inner-main-section">
                        <div class="wpea-inner-section-1">
                            <span class="wpea-title-text"><?php esc_attr_e( 'Display Buy Ticket section in Past Event', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            $wpea_sbntb = isset( $wpea_aggregator_options['sbntb'] ) ? $wpea_aggregator_options['sbntb'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[sbntb]" value="yes" <?php if ( $wpea_sbntb === 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to enable showing the buy ticket / registration section even for past events.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Do Not Update Data Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Do not update these data', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                                $wpea_dont_update_fields = isset( $wpea_aggregator_options['dont_update'] ) && is_array( $wpea_aggregator_options['dont_update'] ) ? $wpea_aggregator_options['dont_update'] : array();
                                $wpea_dont_update_options = array(
                                    'title'              => __( 'Title', 'wp-event-aggregator' ),
                                    'description'        => __( 'Description', 'wp-event-aggregator' ),
                                    'image'              => __( 'Image', 'wp-event-aggregator' ),
                                    'status'             => __( 'Status', 'wp-event-aggregator' ),
                                    'categories'         => __( 'Categories', 'wp-event-aggregator' ),
                                    'tags'               => __( 'Tags', 'wp-event-aggregator' ),
                                    'structured_content' => __( 'Structured Content', 'wp-event-aggregator' ),
                                    'video'              => __( 'Featured Video', 'wp-event-aggregator' ),
                                    'faqs'               => __( 'FAQs', 'wp-event-aggregator' ),
                                    'gallery'            => __( 'Image Gallery / Carousel', 'wp-event-aggregator' ),
                                );
                            ?>
                            <?php foreach ( $wpea_dont_update_options as $wpea_field_key => $wpea_field_label ) { ?>
                                <label style="display:block; margin-bottom:5px;">
                                    <input type="checkbox" name="wpea[dont_update][<?php echo esc_attr( $wpea_field_key ); ?>]" value="yes" <?php checked( isset( $wpea_dont_update_fields[ $wpea_field_key ] ) ? $wpea_dont_update_fields[ $wpea_field_key ] : 'no', 'yes' ); ?> />
                                    <?php echo esc_html( $wpea_field_label ); ?>
                                </label>
                            <?php } ?>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Checked fields will be preserved when an existing imported event is updated.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Default Event Thumbnail Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Default Event Thumbnail', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php
                            wp_enqueue_media();

                            $wpea_cfulb     = ' upload-button button-add-media button-add-site-icon ';
                            $wpea_cfub      = ' button  ';
                            $wpea_options   = get_option( WPEA_OPTIONS );
                            $wpea_edt_id    = isset( $wpea_options['wpea']['wpea_event_default_thumbnail'] ) ? $wpea_options['wpea']['wpea_event_default_thumbnail'] : '';
                            $wpea_edt_url   = !empty( $wpea_edt_id ) ? wp_get_attachment_url( $wpea_edt_id ) : '';
                            $wpea_button_text    = empty( $wpea_edt_url ) ? 'Choose Event Thumbnail' : 'Change Event Thumbnail';
                            $wpea_remove_class   = empty( $wpea_edt_url ) ? 'hidden' : '';
                            ?>

                            <div id="wpea-event-thumbnail-preview" class="wp-clearfix settings-page-preview <?php echo esc_attr( ! empty( $wpea_edt_url ) ? '' : 'hidden' ); ?>">
                                <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                                <img id="wpea-event-thumbnail-img" src="<?php echo esc_url( $wpea_edt_url ); ?>" alt="<?php esc_attr_e( 'Event Thumbnail', 'wp-event-aggregator' ); ?>" style="max-width:100%;width: 15%;height: auto;" >
                            </div>

                            <input type="hidden" name="wpea[wpea_event_default_thumbnail]" id="wpea-event_thumbnail_hidden_field" value="<?php echo esc_attr( $wpea_edt_id ); ?>" />

                            <div class="action-buttons" style="display:flex; gap:10px; flex-wrap:wrap; margin-top:8px;">
                                <button type="button" id="wpea-choose-from-library-button" class="button-add-site-icon wpea_button secondary" style="margin-top:0; padding: 6px 14px !important; min-height: 32px; font-size: 13px;" >
                                    <?php echo esc_attr( $wpea_button_text ); ?>
                                </button>
                                <button id="wpea-js-remove-thumbnail" type="button" class="reset wpea_button danger <?php echo esc_attr( $wpea_remove_class ); ?><?php echo esc_attr( $wpea_cfub ); ?>" style="margin-top:0; padding: 6px 14px !important; min-height: 32px; font-size: 13px;" >
                                    <?php esc_attr_e( 'Remove Event Thumbnail', 'wp-event-aggregator' ); ?>
                                </button>
                            </div>
                            <span class="wpea_small">
                                <?php esc_attr_e( "This option will display this image in the event's grid view if the event does not have a featured image.", 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Disable WP Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Disable WP Events', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_deactive_wpevents = isset( $wpea_aggregator_options['deactive_wpevents'] ) ? $wpea_aggregator_options['deactive_wpevents'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[deactive_wpevents]" value="yes" <?php if( $wpea_deactive_wpevents == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Check to disable inbuilt event management system.', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Disable WP Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Delete WP Event Aggregator data on Uninstall', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <?php 
                                $wpea_delete_wpdata = isset( $wpea_aggregator_options['delete_wpdata'] ) ? $wpea_aggregator_options['delete_wpdata'] : 'no';
                            ?>
                            <label class="wpea-switch">
                                <input type="checkbox" name="wpea[delete_wpdata]" value="yes" <?php if( $wpea_delete_wpdata == 'yes' ) { echo 'checked="checked"'; } ?> />
                                <span class="wpea-slider"></span>
                            </label>
                            <span class="wpea_small">
                                <?php esc_attr_e( 'Delete WP Event Aggregator data like settings, scheduled imports, import history on Uninstall', 'wp-event-aggregator' ); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="">
                        <input type="hidden" name="wpea_action" value="wpea_save_settings" />
                        <?php wp_nonce_field( 'wpea_setting_form_nonce_action', 'wpea_setting_form_nonce' ); ?>
                        <input type="submit" class="wpea_button xtei_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                    </div>

                </div>
            </div>
        </div>
    </form>

    <!-- Google Maps Tab Section -->
    <div id="googlemapsetting" class="wpea-setting-tab-content">
        <div class="wpea-card" >
            <div class="header">
                <div class="text">
                    <div class="header-title"><?php esc_html_e( 'Google Maps API Settings', 'wp-event-aggregator' ); ?></div>
                </div>
            </div>
            <form method="post" id="wpea_gma_setting_form">
                <div class="wpea-content wpea_source_import" >
                    <!-- Disable WP Events Section -->
                    <div class="wpea-inner-main-section" >
                        <div class="wpea-inner-section-1" >
                            <span class="wpea-title-text" ><?php esc_attr_e( 'Google Maps API', 'wp-event-aggregator' ); ?></span>
                        </div>
                        <div class="wpea-inner-section-2">
                            <input class="wpea_google_maps_api_key" name="wpea_google_maps_api_key" Placeholder="Enter Google Maps API Key Here..." type="text" value="<?php echo( ! empty( $wpea_google_maps_api_key ) ? esc_attr( $wpea_google_maps_api_key ) : '' ); ?>" />
                            <span class="wpea_check_key"><a href="javascript:void(0)" > Check Google Maps Key</a><span class="wpea_loader" id="wpea_loader"></span></span>
                            <span id="wpea_gmap_error_message"></span>
                            <span id="wpea_gmap_success_message"></span><br/>
                            <span class="wpea_small wpea_mt_10" >
                                <?php
                                    printf(
                                        '%s <a href="https://developers.google.com/maps/documentation/embed/get-api-key#create-api-keys" target="_blank">%s</a> / %s',
                                        esc_attr__( 'Google maps API Key (Required)', 'wp-event-aggregator' ),
                                        esc_attr__( 'How to get an API Key', 'wp-event-aggregator' ),
                                        '<a href="https://developers.google.com/maps/documentation/embed/get-api-key#restrict_key" target="_blank">' . esc_attr__( 'Find out more about API Key restrictions', 'wp-event-aggregator' ) . '</a>'
                                    );
                                ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div>
                        <input type="hidden" name="wpea_gma_action" value="wpea_save_gma_settings" />
                        <?php wp_nonce_field( 'wpea_gma_setting_form_nonce_action', 'wpea_gma_setting_form_nonce' ); ?>
                        <input type="submit" class="wpea_button xtei_gma_submit_button" style=""  value="<?php esc_attr_e( 'Save Settings', 'wp-event-aggregator' ); ?>" />
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- License Tab Section -->
    <div id="licensesection" class="wpea-setting-tab-content">
        <div class="wpea-card" >
            <div class="header">
                <div class="text">
                    <div class="header-title"><?php esc_html_e( 'License Key', 'wp-event-aggregator' ); ?></div>
                </div>
            </div>
            <?php
                if( class_exists( 'WP_Event_Aggregator_Pro_Common' ) && method_exists( $importevents->common_pro, 'wpea_licence_page_in_setting' ) ){
                    $importevents->common_pro->wpea_licence_page_in_setting(); 
                }else{
                    $wpea_license_section = sprintf(
                        '<h3 class="setting_bar" >Once you have updated the plugin Pro version <a href="%s">%s</a>, you will be able to access this section.</h3>',
                        esc_url( admin_url( 'plugins.php?s=WP+Event+Aggregator+Pro' ) ),
                        esc_html__( 'Here', 'wp-event-aggregator' )
                    );
                    echo wp_kses_post( $wpea_license_section );
                }
            ?>
        </div>
    </div>

    <?php do_action( 'wpea_addon_license_settings' ); ?>

</div>