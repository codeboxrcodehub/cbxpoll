<?php
// Prevent direct file access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Cbx\Poll\Helpers\PollHelper;
use Cbx\Poll\PollSettings;

/**
 * Poll Listing widget for vc
 *
 * Class CBXPollListingVCWidget
 *
 * @since 2.0.6
 */
class CBXPollListingVCWidget extends \WPBakeryShortCode {
	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'bakery_shortcode_mapping' ], 12 );
	}//end of constructor

	/**
	 * Get WPBakery parameter default configuration.
	 *
	 * Supports legacy and newer WPBakery versions.
	 *
	 * @param mixed $default Default value.
	 *
	 * @return array
	 * @since 2.0.12
	 */
	function vc_default_setting_compatibility( $param ) {
		// Set this to the first WPBakery version that supports settings.default.
		$settings_default_version = '9.0';

		$wpbakery_version = defined( 'WPB_VC_VERSION' )
			? WPB_VC_VERSION
			: '0';

		$default = isset( $param['default'] ) ? $param['default'] : '';
		if ( ! isset( $param['settings'] ) ) {
			$param['settings'] = [];
		}

		if ( version_compare( $wpbakery_version, $settings_default_version, '>=' ) ) {
			$param['settings']['default'] = $default;

		} else {
			$param['std'] = $default;
		}

		return $param;
	}//end method vc_default_setting_compatibility


	/**
	 * Element Mapping
	 */
	public function bakery_shortcode_mapping() {
		// Check WPBakery availability.
		if ( ! function_exists( 'vc_map' ) ) {
			return;
		}

		$setting_api        = new PollSettings();
		$chart_type_default = $setting_api->get_field( 'result_chart_type', 'cbxpoll_global_settings', 'text' );
		$grid_default       = $setting_api->get_field( 'answer_grid_list',
			'cbxpoll_global_settings',
			0 ); //0 = list 1 = grid

		$poll_display_methods = PollHelper::cbxpoll_display_options();
		$chart_types          = [];
		foreach ( $poll_display_methods as $chart_type => $type_method ) {
			$chart_types[ $type_method['title'] ] = $chart_type;
		}

		$params = [];

		$checkbox_params = [
			[
				"type"        => "textfield",
				"holder"      => "div",
				"class"       => "",
				'admin_label' => false,
				"heading"     => esc_html__( "Per Page(For all -1)", 'cbxpoll' ),
				"param_name"  => "per_page",
				"default"     => 5,
			],
			[
				"type"        => "dropdown",
				'admin_label' => true,
				"heading"     => esc_html__( "Show Description", 'cbxpoll' ),
				"param_name"  => "description",
				'value'       => [
					esc_html__( 'No', 'cbxpoll' )  => 0,
					esc_html__( 'Yes', 'cbxpoll' ) => 1
				],
				'default'     => 1,
			],
			[
				"type"        => "dropdown",
				'admin_label' => true,
				"heading"     => esc_html__( "Show Poll Answer as Grid", 'cbxpoll' ),
				"param_name"  => "grid",
				'value'       => [
					esc_html__( 'No', 'cbxpoll' )  => 0,
					esc_html__( 'Yes', 'cbxpoll' ) => 1
				],
				'default'     => $grid_default,
			],
			[
				"type"        => "dropdown",
				'admin_label' => true,
				"heading"     => esc_html__( "Chart Type", 'cbxpoll' ),
				"param_name"  => "chart_type",
				'value'       => $chart_types,
				'default'     => $chart_type_default,
			],
			[
				"type"        => "textfield",
				"holder"      => "div",
				"class"       => "",
				'admin_label' => false,
				"heading"     => esc_html__( "Poll from any user id", 'cbxpoll' ),
				"param_name"  => "user_id",
				"default"     => '',
			],


		];

		$checkbox_params = apply_filters( 'cbxpoll_cbxpolls_vc_params', $checkbox_params );

		foreach ( $checkbox_params as $param ) {
			$params[] = $this->vc_default_setting_compatibility( $param );
		}

		// Map the block with vc_map()
		vc_map( [
			"name"        => esc_html__( "Poll listing display", 'cbxpoll' ),
			"description" => esc_html__( "CBX Poll listing display", 'cbxpoll' ),
			"base"        => "cbxpolls",
			"icon"        => CBXPOLL_ROOT_URL . 'assets/images/multipoll_icon.png',
			"category"    => esc_html__( 'CBX Poll', 'cbxpoll' ),
			"params"      => $params
		] );
	}//end bakery_shortcode_mapping
}//end class CBXPollListingVCWidget