<?php if ( ! defined( 'ABSPATH' ) ) exit;

$current_tab = empty( $_GET['tab'] ) ? '' : urldecode( $_GET['tab'] );
$current_subtab = empty( $_GET['section'] ) ? '' : urldecode( $_GET['section'] ); ?>

<div id="fmwp-settings-wrap" class="wrap">
	<h2><?php printf( __( '%s - Settings', 'forumwp' ), fmwp_plugin_name ) ?></h2>

	<?php echo FMWP()->admin()->settings()->tabs_menu() . FMWP()->admin()->settings()->subtabs_menu( $current_tab );

	/**
	 * FMWP hook
	 *
	 * @hooktype action
	 * @title fmwp_settings_page_before_{$current_tab}_{$current_subtab}_content
	 * @description Show some content before settings page content
	 * @change_log
	 * ["Since: 2.0"]
	 * @usage add_action( 'fmwp_settings_page_before_{$current_tab}_{$current_subtab}_content', 'function_name', 10 );
	 * @example
	 * <?php
	 * add_action( 'fmwp_settings_page_before_{$current_tab}_{$current_subtab}_content', 'my_settings_page_before', 10 );
	 * function my_settings_page_before() {
	 *     // your code here
	 * }
	 * ?>
	 */
	do_action( "fmwp_before_settings_{$current_tab}_{$current_subtab}_content" );

	if ( in_array( $current_tab, apply_filters('fmwp_settings_custom_tabs', array( 'licenses', 'install_info' ) ) ) || in_array( $current_subtab, apply_filters( 'fmwp_settings_custom_subtabs', array(), $current_tab ) ) ) {

		/**
		 * FMWP hook
		 *
		 * @hooktype action
		 * @title fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section
		 * @description Show some content before section content at settings page
		 * @change_log
		 * ["Since: 2.0"]
		 * @usage add_action( 'fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section', 'function_name', 10 );
		 * @example
		 * <?php
		 * add_action( 'fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section', 'my_settings_page_before_section', 10 );
		 * function my_settings_page_before_section() {
		 *     // your code here
		 * }
		 * ?>
		 */
		do_action( "fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section" );

		$settings_section = FMWP()->admin()->settings()->display_section( $current_tab, $current_subtab );

		/**
		 * FMWP hook
		 *
		 * @hooktype filter
		 * @title fmwp_settings_section_{$current_tab}_{$current_subtab}_content
		 *
		 * @description Render settings section
		 * @input_vars
		 * [{"var":"$content","type":"string","desc":"Section content"},
		 * {"var":"$section_fields","type":"array","desc":"Section Fields"}]
		 * @change_log
		 * ["Since: 2.0"]
		 * @usage add_filter( 'fmwp_settings_section_{$current_tab}_{$current_subtab}_content', 'function_name', 10, 2 );
		 * @example
		 * <?php
		 * add_filter( 'fmwp_settings_section_{$current_tab}_{$current_subtab}_content', 'my_settings_section', 10, 2 );
		 * function my_settings_section( $content ) {
		 *     // your code here
		 *     return $content;
		 * }
		 * ?>
		 */
		echo apply_filters( "fmwp_settings_section_{$current_tab}_{$current_subtab}_content", $settings_section );

	} else { ?>

		<form method="post" action="" name="fmwp-settings-form" id="fmwp-settings-form">
			<input type="hidden" value="save" name="fmwp-settings-action" />

			<?php
			/**
			 * FMWP hook
			 *
			 * @hooktype action
			 * @title fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section
			 * @description Show some content before section content at settings page
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_action( 'fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section', 'function_name', 10 );
			 * @example
			 * <?php
			 * add_action( 'fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section', 'my_settings_page_before_section', 10 );
			 * function my_settings_page_before_section() {
			 *     // your code here
			 * }
			 * ?>
			 */
			do_action( "fmwp_settings_page_{$current_tab}_{$current_subtab}_before_section" );

			$settings_section = FMWP()->admin()->settings()->display_section( $current_tab, $current_subtab );

			/**
			 * FMWP hook
			 *
			 * @hooktype filter
			 * @title fmwp_settings_section_{$current_tab}_{$current_subtab}_content
			 * @description Render settings section
			 * @input_vars
			 * [{"var":"$content","type":"string","desc":"Section content"},
			 * {"var":"$section_fields","type":"array","desc":"Section Fields"}]
			 * @change_log
			 * ["Since: 2.0"]
			 * @usage add_filter( 'fmwp_settings_section_{$current_tab}_{$current_subtab}_content', 'function_name', 10, 2 );
			 * @example
			 * <?php
			 * add_filter( 'fmwp_settings_section_{$current_tab}_{$current_subtab}_content', 'my_settings_section', 10, 2 );
			 * function my_settings_section( $content ) {
			 *     // your code here
			 *     return $content;
			 * }
			 * ?>
			 */
			echo apply_filters( "fmwp_settings_section_{$current_tab}_{$current_subtab}_content", $settings_section ); ?>

			<p class="submit">
				<input type="submit" name="submit" id="submit" class="button button-primary" value="<?php esc_attr_e( 'Save Changes', 'forumwp' ) ?>" />
				<input type="hidden" name="__fmwpnonce" value="<?php echo wp_create_nonce( 'fmwp-settings-nonce' ); ?>" />
			</p>
		</form>

	<?php } ?>
</div>