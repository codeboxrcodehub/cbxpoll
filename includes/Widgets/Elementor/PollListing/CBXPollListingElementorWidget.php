<?php
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

use Cbx\Poll\Helpers\PollHelper;
use Cbx\Poll\PollSettings;

/**
 * CBX Poll - Poll listing Elementor Widget
 *
 * @since 2.0.6
 */
class CBXPollListingElementorWidget extends \Elementor\Widget_Base {
	/**
	 * Retrieve widget name.
	 *
	 * @return string Widget name.
	 * @since  2.0.6
	 * @access public
	 *
	 */
	public function get_name() {
		return 'cbxpoll_listing';
	}//end method get_name

	/**
	 * Retrieve widget title.
	 *
	 * @return string Widget title.
	 * @since  2.0.6
	 * @access public
	 *
	 */
	public function get_title() {
		return esc_html__( 'CBXPoll Listing Widget', 'cbxpoll' );
	}//end method get_title

	/**
	 * Get widget categories.
	 *
	 * Retrieve the widget categories.
	 *
	 * @return array Widget categories.
	 * @since  1.0.10
	 * @access public
	 *
	 */
	public function get_categories() {
		return [ 'codeboxr' ];
	}//end method get_categories

	/**
	 * Retrieve widget icon.
	 *
	 * @return string Widget icon.
	 * @since  2.0.6
	 * @access public
	 *
	 */
	public function get_icon() {
		return 'cbxpolllisting-icon';
	}//end method get_icon

	/**
	 * Register widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since  2.0.6
	 * @access protected
	 */
	protected function register_controls() {
		$setting_api        = new PollSettings();
		$chart_type_default = $setting_api->get_field( 'result_chart_type', 'cbxpoll_global_settings', 'text' );
		$grid_default       = $setting_api->get_field( 'answer_grid_list',
			'cbxpoll_global_settings',
			0 ); //0 = list 1 = grid

		$this->start_controls_section(
			'section_cbxpolllisting',
			[
				'label' => esc_html__( 'CBXPoll Listing Widget Setting', 'cbxpoll' ),
			]
		);

		$this->add_control(
			'cbxpoll_user_id',
			[
				'label'       => esc_html__( 'User ID', 'cbxpoll' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'description' => esc_html__( 'Display polls from any user id', 'cbxpoll' ),
				'label_block' => true
			]
		);

		$this->add_control(
			'cbxpoll_per_page',
			[
				'label'       => esc_html__( 'Per Page', 'cbxpoll' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 5,
				'description' => esc_html__( 'Number of polls to display per page', 'cbxpoll' ),
				'label_block' => true
			]
		);

		$poll_display_methods = PollHelper::cbxpoll_display_options();
		$display_methods_arr  = [];

		foreach ( $poll_display_methods as $key => $method ) {
			$display_methods_arr[ $key ] = esc_attr( $method['title'] );
		}

		$display_methods_arr[''] = esc_html__( 'Use from poll post setting', 'cbxpoll' );


		$this->add_control(
			'cbxpoll_chart_type',
			[
				'label'       => esc_html__( 'Chart Type', 'cbxpoll' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'placeholder' => esc_html__( 'Select Chart Type', 'cbxpoll' ),
				'default'     => $chart_type_default,
				'options'     => $display_methods_arr,
				'label_block' => true
			]
		);

		$this->add_control(
			'cbxpoll_description',
			[
				'label'       => esc_html__( 'Show Poll description', 'cbxpoll' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => [
					1 => esc_html__( 'Yes', 'cbxpoll' ),
					0 => esc_html__( 'No', 'cbxpoll' ),
					2 => esc_html__( 'Use from poll post setting', 'cbxpoll' ),
				],
				'default'     => 1,
				'label_block' => true
			]
		);

		$this->add_control(
			'cbxpoll_grid',
			[
				'label'       => esc_html__( 'Answer Format', 'cbxpoll' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => [
					0 => esc_html__( 'List', 'cbxpoll' ),
					1 => esc_html__( 'Grid', 'cbxpoll' ),
				],
				'default'     => $grid_default,
				'label_block' => true
			]
		);

		$this->end_controls_section();
	}//end method register_controls

	/**
	 * Render widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since  2.0.6
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings();

		$user_id     = $settings['cbxpoll_user_id'];
		$per_page    = absint( $settings['cbxpoll_per_page'] );
		$description = absint( $settings['cbxpoll_description'] );
		$chart_type  = sanitize_text_field( wp_unslash( $settings['cbxpoll_chart_type'] ) );
		$grid        = absint( $settings['cbxpoll_grid'] );

		echo do_shortcode( '[cbxpolls user_id="' . esc_attr($user_id) . '" per_page="' . esc_attr($per_page) . '" description="' . esc_attr($description) . '" chart_type="' . esc_attr($chart_type) . '" grid="' . esc_attr($grid) . '"]' );
	}//end method render
}//end class CBXPollListingElementorWidget