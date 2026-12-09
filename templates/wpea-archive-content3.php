<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Template for displaying events
 */

$wpea_start_date_str      = get_post_meta( get_the_ID(), 'start_ts', true );
$wpea_event_address       = get_post_meta( get_the_ID(), 'venue_name', true );
$wpea_venue_address       = get_post_meta( get_the_ID(), 'venue_address', true );
if ( $wpea_event_address != '' && $wpea_venue_address != '' ) {
	$wpea_event_address .= ' - ' . $wpea_venue_address;
} elseif ( $wpea_venue_address != '' ) {
	$wpea_event_address = $wpea_venue_address;
}

$wpea_options = get_option( WPEA_OPTIONS );
$wpea_accent_color = isset( $wpea_options['wpea']['accent_color'] ) ? $wpea_options['wpea']['accent_color'] : '#039ED7';
$wpea_time_format  = isset( $wpea_options['wpea']['time_format'] ) ? $wpea_options['wpea']['time_format'] : '12hours';
// Define the time format string based on the selected option
if ($wpea_time_format === '12hours') {
	$wpea_time_format_string = 'h:i A';
} elseif ($wpea_time_format === '24hours') {
	$wpea_time_format_string = 'H:i';
} else {
	$wpea_time_format_string = get_option('time_format');
}

// Format the start and end dates
$wpea_start_date        = gmdate('l, j F, ' . $wpea_time_format_string, $wpea_start_date_str);
$wpea_event_url         = get_permalink();
$wpea_target            = '';
if ( 'yes' === $direct_link ){
	$wpea_event_url = get_post_meta( get_the_ID(), 'wpea_event_link', true );
	$wpea_target = 'target="_blank"';
}

?>
<div <?php post_class( array( $css_class, 'archive-event' ) ); ?> >
    <div class="wpea-card" style="position: relative;">
        <div class="wpea-card-body" >
            <?php
            $is_sold_out = get_post_meta( get_the_ID(), 'wpea_is_sold_out', true );
            $is_online   = get_post_meta( get_the_ID(), 'online_event', true );
            if ( 'yes' === $is_sold_out || 'yes' === $is_online ) {
                echo '<div class="wpea-badges-wrapper" style="position: absolute; top: 12px; right: 15px; left: auto; z-index: 10;">';
                if ( 'yes' === $is_sold_out ) { echo '<span class="wpea-badge">' . esc_html__( 'Sold Out', 'wp-event-aggregator' ) . '</span>'; }
                if ( 'yes' === $is_online ) { echo '<span class="wpea-badge">' . esc_html__( 'Online', 'wp-event-aggregator' ) . '</span>'; }
                echo '</div>';
            }
            ?>
            <div class="wpea-d-flex wpea-border-bottom wpea-pb-3 wpea-align-items" >
                <div class="wpea-date-badge wpea-bg-label wpea-d-flex wpea-flex-column wpea-justify-content-center wpea-px-3 wpea-rounded-3 wpea-me-3 wpea-align-items" >
                    <span class="wpea-fw-bold wpea-mt-5" ><?php echo esc_attr( date_i18n( 'M', $wpea_start_date_str ) ); ?></span>
                    <span class="wpea-fw-bold wpea-mt-0 wpea-mb-5 " ><?php echo esc_attr( date_i18n( 'd', $wpea_start_date_str ) ); ?></span>
                </div>
                <div class="wpea-w-75 wpea-text-limit wpea-fw-bold" >
                    <a class="wpea-text-deco" style="color:<?php echo esc_attr( $wpea_accent_color ); ?>;" href="<?php echo esc_url( $wpea_event_url ); ?>" <?php echo esc_attr( $wpea_target ); ?> ><span class="wpea-card-title wpea-mb-1" ><?php echo esc_html( get_the_title() ); ?></span></a>
                </div>
            </div>
            <div class="wpea-h-60">
                <div class="wpea-d-flex wpea-mt-3 wpea-gap-2 wpea-align-items" >
                    <span class="wpea-d-flex" >
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                            <path fill="<?php echo esc_attr( $wpea_accent_color ); ?>" d="M12 20a8 8 0 0 0 8-8a8 8 0 0 0-8-8a8 8 0 0 0-8 8a8 8 0 0 0 8 8m0-18a10 10 0 0 1 10 10a10 10 0 0 1-10 10C6.47 22 2 17.5 2 12A10 10 0 0 1 12 2m.5 5v5.25l4.5 2.67l-.75 1.23L11 13V7z"/>
                        </svg>
                    </span>
                    <div >
                        <p class="wpea-mb-0"><?php echo esc_attr( $wpea_start_date ); ?></p>
                    </div>
                </div>
                <div class="wpea-d-flex wpea-gap-2 wpea-align-items" >
                    <?php if( !empty( $wpea_event_address ) ){ ?>
                        <span class="wpea-d-flex" >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                                <path fill="<?php echo esc_attr( $wpea_accent_color ); ?>" d="M12 6.5A2.5 2.5 0 0 1 14.5 9a2.5 2.5 0 0 1-2.5 2.5A2.5 2.5 0 0 1 9.5 9A2.5 2.5 0 0 1 12 6.5M12 2a7 7 0 0 1 7 7c0 5.25-7 13-7 13S5 14.25 5 9a7 7 0 0 1 7-7m0 2a5 5 0 0 0-5 5c0 1 0 3 5 9.71C17 12 17 10 17 9a5 5 0 0 0-5-5"/>
                            </svg>
                        </span>
                        <div class="wpea-w-90" >
                            <p class="wpea-mb-0 wpea-text-limit" ><?php echo esc_attr( ucfirst( $wpea_event_address ) ); ?></p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>  
</div>
<style>
.wpea-bg-label {
	background-color: <?php echo esc_attr( $wpea_accent_color ); ?>;
	color: #fff;
}
.wpea-date-badge {
	background: <?php echo esc_attr( $wpea_accent_color ); ?>;
	border-color: <?php echo esc_attr( $wpea_accent_color ); ?>;
	color: #fff;
}
</style>