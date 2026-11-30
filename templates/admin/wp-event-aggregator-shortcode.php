<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wpea_shortcodes = array(
	array(
		'title'     => __( 'Display All Events', 'wp-event-aggregator' ),
		'desc'      => __( 'Display all upcoming events in the default grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Ajax Pagination', 'wp-event-aggregator' ),
		'desc'      => __( 'Enable smooth AJAX pagination without reloading the page.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events ajaxpagi="yes"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Grid Layout Style 2', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events using the Style 2 grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events layout="style2"]',
		'pro'       => true,
	),
	array(
		'title'     => __( 'Grid Layout Style 3', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events using the Style 3 grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events layout="style3"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Grid Layout Style 4', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events using the Style 4 grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events layout="style4"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Grid Layout Style 5', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events using the Style 5 grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events layout="style5"]',
		'pro'       => true,
	),
	array(
		'title'     => __( 'Grid Layout Style 6', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events using the Style 6 grid layout.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events layout="style6"]',
		'pro'       => true,
	),
	array(
		'title'     => __( 'Display with Columns', 'wp-event-aggregator' ),
		'desc'      => __( 'Control the number of columns in the event grid.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events col="2"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Limit Events Per Page', 'wp-event-aggregator' ),
		'desc'      => __( 'Set how many events appear per page.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events posts_per_page="12"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Display Events by Order', 'wp-event-aggregator' ),
		'desc'      => __( 'Sort events in ascending or descending order.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events order="asc"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Filter by Category', 'wp-event-aggregator' ),
		'desc'      => __( 'Display events belonging to a specific category slug.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events category="cat1"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Display Past Events', 'wp-event-aggregator' ),
		'desc'      => __( 'Show past events instead of upcoming events.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events past_events="yes"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Order By Field', 'wp-event-aggregator' ),
		'desc'      => __( 'Order events by title, start date, or post date.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events order="asc" orderby="post_title"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Custom Pagination Text', 'wp-event-aggregator' ),
		'desc'      => __( 'Customize the Next and Previous pagination button labels.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events next_event_text="Next Events" previous_event_text="Previous Events"]',
		'pro'       => false,
	),
	array(
		'title'     => __( 'Full Shortcode Example', 'wp-event-aggregator' ),
		'desc'      => __( 'Combined example with all supported shortcode attributes.', 'wp-event-aggregator' ),
		'shortcode' => '[wp_events col="2" posts_per_page="12" category="cat1" past_events="yes" order="desc" orderby="post_title" start_date="YYYY-MM-DD" end_date="YYYY-MM-DD" next_event_text="Next Events" previous_event_text="Previous Events"]',
		'pro'       => false,
	),
);

?>

<div class="wpea-card wpea-xylus-promo-wrapper" style="margin-top: 20px;">
    <div class="header toggles wpea-promo-toggle-header" style="cursor: pointer;">
        <div class="text">
            <div class="header-title"><?php esc_attr_e( '🎉 Try Our New Plugin – Easy Events Calendar', 'wp-event-aggregator' ); ?></div>
        </div>
    </div>
    <div class="wpea-content wpea-promo-toggle-content">
        <div class="wpea-xylus-promo-header">
            <p><?php esc_attr_e( 'A modern, clean and powerful way to display events. Includes calendar view, search, filters, pagination, and tons of settings. And it’s 100% FREE!', 'wp-event-aggregator' ); ?></p>
        </div>
        <div class="wpea-xylus-main-inner-container">
            <div class="wpea-xylus-promo-left">
                <ul class="wpea-xylus-feature-list">
                    <li><?php esc_attr_e( '✅ Full Calendar Monthly View', 'wp-event-aggregator' ); ?></li>
                    <li><?php esc_attr_e( '🔍 Event Search & Filter Support', 'wp-event-aggregator' ); ?></li>
                    <li><?php esc_attr_e( '📅 Pagination & Multiple Layouts', 'wp-event-aggregator' ); ?></li>
                    <li><?php esc_attr_e( '⚙️ Tons of Settings for Customization', 'wp-event-aggregator' ); ?></li>
                    <li><?php esc_attr_e( '🎨 Frontend Styling Options', 'wp-event-aggregator' ); ?></li>
                    <li><?php esc_attr_e( '💯 100% Free Plugin', 'wp-event-aggregator' ); ?></li>
                </ul>
                <?php
                    $wpea_plugin_slug = 'xylus-events-calendar';
                    $wpea_plugin_file = 'xylus-events-calendar/xylus-events-calendar.php';
                    $wpea_current_page = admin_url( 'admin.php?page=import_events&tab=shortcodes' );
                    if ( ! file_exists( WP_PLUGIN_DIR . '/' . $wpea_plugin_file ) ) {
                        $wpea_install_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $wpea_plugin_slug ), 'install-plugin_' . $wpea_plugin_slug );
                        echo '<a href="' . esc_url( $wpea_install_url ) . '" class="wpea_button wpea-promo-btn">🚀 Install Now – It’s Free!</a>';
                    } elseif ( ! is_plugin_active( $wpea_plugin_file ) ) {
                        $wpea_activate_url = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . $wpea_plugin_file ), 'activate-plugin_' . $wpea_plugin_file );
                        echo '<a href="' . esc_url( $wpea_activate_url ) . '" class="wpea_button secondary wpea-promo-btn">⚡ Activate Plugin</a>';
                    } else {
                        echo '<div class="wpea-xylus-plugin-box">';
                        echo '<h3>✅ Easy Events Calendar is Active</h3>';
                        echo '<p>You can now display events anywhere using this shortcode:</p>';
                        echo '<div class="wpea-xylus-shortcode-row">';
                        echo '<span class="wpea_short_code">[easy_events_calendar]</span>';
                        echo '<button type="button" class="wpea-btn-copy-shortcode" data-value="[easy_events_calendar]">Copy</button>';
                        echo '</div>';
                        echo '</div>';
                    }
                ?>
            </div>
            <div class="wpea-xylus-screenshot-slider">
                <div class="wpea-screenshot-slide active">
                    <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                    <img src="<?php echo esc_url( WPEA_PLUGIN_URL.'assets/images/screenshot-1.jpg' ); ?>" alt="Monthly View">
                </div>
                <div class="wpea-screenshot-slide">
                    <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                    <img src="<?php echo esc_url( WPEA_PLUGIN_URL.'assets/images/screenshot-2.jpg' ); ?>" alt="Gid View">
                </div>
                <div class="wpea-screenshot-slide">
                    <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                    <img src="<?php echo esc_url( WPEA_PLUGIN_URL.'assets/images/screenshot-3.jpg' ); ?>" alt="List View">
                </div>
                <div class="wpea-screenshot-slide">
                    <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                    <img src="<?php echo esc_url( WPEA_PLUGIN_URL.'assets/images/screenshot-4.jpg' ); ?>" alt="Masonry View">
                </div>
                <div class="wpea-screenshot-slide">
                    <?php // phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage  ?>
                    <img src="<?php echo esc_url( WPEA_PLUGIN_URL.'assets/images/screenshot-5.jpg' ); ?>" alt="Event Settings">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="wpea-card" style="margin-top: 24px;">
    <div class="header">
        <div class="text">
            <div class="header-title"><?php esc_html_e( 'WP Event Aggregator Shortcodes', 'wp-event-aggregator' ); ?></div>
        </div>
    </div>
    <div class="wpea-content">
        <?php foreach ( $wpea_shortcodes as $wpea_sc ) : ?>
            <div class="wpea-inner-main-section">
                <div class="wpea-inner-section-1">
                    <span class="wpea-title-text">
                        <?php echo esc_html( $wpea_sc['title'] ); ?>
                        <?php if ( ! empty( $wpea_sc['pro'] ) ) : ?>
                            <span class="wpea-pro-badge" style="margin-left: 8px;"><?php esc_html_e( 'PRO', 'wp-event-aggregator' ); ?></span>
                        <?php endif; ?>
                    </span>
                    <span class="wpea_small"><?php echo esc_html( $wpea_sc['desc'] ); ?></span>
                </div>
                <div class="wpea-inner-section-2">
                    <div style="display: flex; gap: 12px; align-items: center; width: 100%;">
                        <input type="text" readonly="readonly" value="<?php echo esc_attr( $wpea_sc['shortcode'] ); ?>" class="wpea-shortcode-input" style="flex: 1; width: 100%; max-width: 100%;" />
                        <button type="button" class="wpea-btn-copy-shortcode" data-value="<?php echo esc_attr( $wpea_sc['shortcode'] ); ?>"><?php esc_html_e( 'Copy', 'wp-event-aggregator' ); ?></button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
    $('.wpea-promo-toggle-header').on('click', function() {
        $(this).next('.wpea-promo-toggle-content').slideToggle(200);
    });
});
</script>