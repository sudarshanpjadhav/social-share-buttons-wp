<?php

/**
 * Plugin Name: SocialShareButtons_WP
 * Description: Adds customizable social share buttons to your WordPress website.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SocialShareButtons_WP Class
 */
class SocialShareButtons_WP {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_shortcode( 'social_share_buttons', array( $this, 'social_share_buttons_shortcode' ) );
		add_filter( 'the_content', array( $this, 'add_buttons_to_content' ) ); // Automatically add to content
	}

	/**
	 * Add Admin Menu
	 */
	public function add_admin_menu() {
		add_options_page(
			'Social Share Buttons Settings',
			'Social Share Buttons',
			'manage_options',
			'social-share-buttons-wp',
			array( $this, 'settings_page' )
		);
	}

	/**
	 * Register Settings
	 */
	public function register_settings() {
		register_setting( 'social_share_buttons_settings_group', 'ssb_platforms', 'sanitize_platforms' );
		register_setting( 'social_share_buttons_settings_group', 'ssb_button_color', 'sanitize_hex_color' );
		register_setting( 'social_share_buttons_settings_group', 'ssb_button_position', 'sanitize_text_field' );
		register_setting( 'social_share_buttons_settings_group', 'ssb_float_side', 'sanitize_text_field' );
		register_setting( 'social_share_buttons_settings_group', 'ssb_display_on', 'sanitize_text_field' ); // New setting
	}

	/**
	 * Sanitize Platforms
	 */
	public function sanitize_platforms( $input ) {
		$allowed_platforms = array( 'facebook', 'twitter', 'whatsapp', 'linkedin', 'pinterest' );
		$sanitized_platforms = array();

		if ( is_array( $input ) ) {
			foreach ( $input as $platform ) {
				if ( in_array( $platform, $allowed_platforms, true ) ) {
					$sanitized_platforms[] = sanitize_text_field( $platform );
				}
			}
		}

		return $sanitized_platforms;
	}

	/**
	 * Sanitize Hex Color
	 */
	public function sanitize_hex_color( $color ) {
		if ( '' === $color ) {
			return '';
		}

		// 3 or 6 hex digits, or the empty string.
		if ( preg_match( '|^#([A-Fa-f0-9]{3}){1,2}$|', $color ) ) {
			return $color;
		}

		return '';
	}

	/**
	 * Settings Page
	 */
	public function settings_page() {
		