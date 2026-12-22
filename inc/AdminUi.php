<?php
/**
 * Aussehen: Kopfbereich mit Tabs, Übersicht, CSS und JS. Wirkt nur auf eigenen Seiten.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class AdminUi {

	public static function register(): void {
		add_filter( 'admin_body_class', array( self::class, 'body_class' ) );
		add_action( 'in_admin_header', array( self::class, 'header' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'styles' ) );
		add_action( 'acf/input/admin_enqueue_scripts', array( self::class, 'scripts' ) );
	}

	/** Diese Klasse begrenzt das gesamte admin.css. */
	public static function body_class( $classes ): string {
		return $classes . ( '' !== Pages::current() ? ' acme-admin' : '' );
	}

	private static function version( string $file ): string {
		return (string) filemtime( ACME_OPTIONS_DIR . '/' . $file );
	}

	public static function styles(): void {
		if ( '' !== Pages::current() ) {
			wp_enqueue_style( 'acme-admin', ACME_OPTIONS_URL . '/assets/admin.css', array(), self::version( 'assets/admin.css' ) );
		}
	}

	/** Läuft nur, wo ACF Felder ausgibt; acf-input stellt window.acf bereit. */
	public static function scripts(): void {
		if ( '' === Pages::current() ) {
			return;
		}
		wp_enqueue_script( 'acme-admin', ACME_OPTIONS_URL . '/assets/admin.js', array( 'acf-input' ), self::version( 'assets/admin.js' ), true );
		wp_add_inline_script( 'acme-admin', 'window.acmePalettes = ' . wp_json_encode( Schema::PALETTES ) . ';', 'before' );
	}

	public static function header(): void {
		$current = Pages::current();
		if ( '' === $current ) {
			return;
		}
		$links = array( Pages::PARENT => __( 'Übersicht', 'acme' ) ) + array_map( static fn( $page ) => $page['title'], Pages::visible() );
		echo '<div class="acme-header"><strong class="acme-logo">ACME</strong><nav aria-label="' . esc_attr__( 'Einstellungen', 'acme' ) . '">';
		foreach ( $links as $slug => $label ) {
			printf( '<a href="%s"%s>%s</a>', esc_url( Pages::url( $slug ) ), $slug === $current ? ' aria-current="page"' : '', esc_html( $label ) );
		}
		echo '</nav></div>';
	}

	public static function dashboard(): void {
		echo '<div class="wrap"><h1>' . esc_html__( 'Übersicht', 'acme' ) . '</h1><ul class="acme-cards">';
		foreach ( Pages::visible() as $slug => $page ) {
			printf(
				'<li class="acme-card"><span class="dashicons dashicons-%s" aria-hidden="true"></span><h2><a href="%s">%s</a></h2><p>%s</p></li>',
				esc_attr( $page['icon'] ),
				esc_url( Pages::url( $slug ) ),
				esc_html( $page['title'] ),
				esc_html( $page['text'] )
			);
		}
		echo '</ul></div>';
	}
}
