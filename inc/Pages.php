<?php
/**
 * Liste der Einstellungsseiten. Menü, Tabs, Übersicht und Rechte entstehen aus dieser Liste.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class Pages {

	public const PARENT = 'acme-options';

	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 5 ); // Vor ACF (Priorität 99).
		add_action( 'acf/init', array( self::class, 'options_pages' ) );
		add_action( 'admin_notices', array( self::class, 'missing_acf' ) );
	}

	/**
	 * Slug => Titel, Beschreibung, Dashicon, Recht. Andere Pakete ergänzen Seiten per Filter.
	 *
	 * @return array<string, array{title: string, text: string, icon: string, cap: string}>
	 */
	public static function all(): array {
		return (array) apply_filters(
			'acme_options_pages',
			array(
				'acme-brand'   => array( 'title' => __( 'Marke', 'acme' ), 'text' => __( 'Farbwelt, Ecken und Logo.', 'acme' ), 'icon' => 'art', 'cap' => 'manage_options' ),
				'acme-layout'  => array( 'title' => __( 'Layout', 'acme' ), 'text' => __( 'Seitenbreite und Verhalten des Headers.', 'acme' ), 'icon' => 'layout', 'cap' => 'manage_options' ),
				'acme-contact' => array( 'title' => __( 'Kontakt', 'acme' ), 'text' => __( 'E-Mail, Button, Hinweisleiste und Social Links.', 'acme' ), 'icon' => 'email-alt', 'cap' => 'edit_pages' ),
			)
		);
	}

	/** Nur Seiten, die der aktuelle Benutzer öffnen darf. */
	public static function visible(): array {
		return array_filter( self::all(), static fn( $page ) => current_user_can( $page['cap'] ) );
	}

	public static function url( string $slug ): string {
		return admin_url( 'admin.php?page=' . $slug );
	}

	/** Slug der aktuellen Seite, wenn es eine eigene ist, sonst ''. */
	public static function current(): string {
		$slug = (string) ( $GLOBALS['plugin_page'] ?? '' );
		return self::PARENT === $slug || isset( self::all()[ $slug ] ) ? $slug : '';
	}

	private static function has_acf(): bool {
		return function_exists( 'acf_add_options_page' );
	}

	/** Elternseite ist die eigene Übersicht, keine ACF-Seite. */
	public static function menu(): void {
		$first = current( self::visible() );
		if ( ! self::has_acf() || ! $first ) {
			return;
		}
		add_menu_page( 'ACME', 'ACME', $first['cap'], self::PARENT, array( AdminUi::class, 'dashboard' ), 'dashicons-admin-customizer', 61 );
		add_submenu_page( self::PARENT, 'ACME', __( 'Übersicht', 'acme' ), $first['cap'], self::PARENT, array( AdminUi::class, 'dashboard' ) );
	}

	public static function options_pages(): void {
		if ( ! self::has_acf() ) {
			return;
		}
		foreach ( self::all() as $slug => $page ) {
			acf_add_options_page(
				array(
					'page_title'      => $page['title'],
					'menu_title'      => $page['title'],
					'menu_slug'       => $slug,
					'parent_slug'     => self::PARENT,
					'capability'      => $page['cap'], // Ohne Angabe gilt edit_posts, also auch Autoren.
					'autoload'        => true,         // Wenige kleine Werte, die jede Seite braucht.
					'update_button'   => __( 'Speichern', 'acme' ),
					'updated_message' => __( 'Einstellungen gespeichert.', 'acme' ),
				)
			);
		}
	}

	public static function missing_acf(): void {
		if ( ! self::has_acf() && current_user_can( 'activate_plugins' ) ) {
			wp_admin_notice( __( 'ACME Options braucht ACF PRO. Die Website läuft mit Standardwerten weiter.', 'acme' ), array( 'type' => 'warning' ) );
		}
	}
}
