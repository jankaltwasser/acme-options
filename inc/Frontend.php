<?php
/**
 * Ausgabe: CSS-Variablen, Breite im Block-Editor und Hinweisleiste.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class Frontend {

	public static function register(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'variables' ) );
		add_filter( 'wp_theme_json_data_theme', array( self::class, 'theme_json' ) );
		add_action( 'wp_body_open', array( self::class, 'notice' ) );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	/** Nur geprüfte Zahlen und Werte aus der eigenen Palette gelangen ins CSS. */
	public static function css(): string {
		$palette = Schema::PALETTES[ Options::get( 'palette' ) ];
		return sprintf(
			':root{--acme-accent:%s;--acme-surface:%s;--acme-radius:%dpx;--acme-container:%dpx}',
			$palette['accent'],
			$palette['surface'],
			Options::get( 'radius' ),
			Options::get( 'container' )
		);
	}

	public static function variables(): void {
		wp_register_style( 'acme-options', false, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- nur Inline-CSS.
		wp_enqueue_style( 'acme-options' );
		wp_add_inline_style( 'acme-options', self::css() );
	}

	/** Block-Themes: Die Breite gilt damit auch im Editor. */
	public static function theme_json( \WP_Theme_JSON_Data $data ): \WP_Theme_JSON_Data {
		return $data->update_with(
			array(
				'version'  => 3,
				'settings' => array( 'layout' => array( 'wideSize' => Options::get( 'container' ) . 'px' ) ),
			)
		);
	}

	public static function notice(): void {
		$text = Options::get( 'notice_on' ) ? Options::get( 'notice_text' ) : '';
		if ( '' !== $text ) {
			echo '<p class="acme-notice">' . esc_html( $text ) . '</p>';
		}
	}

	/** @param string[] $classes */
	public static function body_class( array $classes ): array {
		if ( Options::get( 'sticky_header' ) ) {
			$classes[] = 'has-sticky-header';
		}
		return $classes;
	}
}
