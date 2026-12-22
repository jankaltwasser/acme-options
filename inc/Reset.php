<?php
/**
 * „Auf Standard zurücksetzen“ neben dem Speichern-Button.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class Reset {

	private const ACTION = 'acme_options_reset';

	public static function register(): void {
		add_action( 'acf/options_page/submitbox_major_actions', array( self::class, 'button' ) );
		add_action( 'admin_footer', array( self::class, 'form' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
	}

	/** @param array<string, mixed> $page */
	public static function button( $page ): void {
		if ( isset( Pages::all()[ $page['menu_slug'] ] ) ) {
			// Formulare lassen sich nicht verschachteln: Der Button gehört per form-Attribut zum zweiten Formular.
			echo '<button type="submit" form="acme-reset" class="acme-reset">' . esc_html__( 'Auf Standard zurücksetzen', 'acme' ) . '</button>';
		}
	}

	public static function form(): void {
		$slug = Pages::current();
		if ( '' === $slug || Pages::PARENT === $slug ) {
			return;
		}
		echo '<form id="acme-reset" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( self::ACTION . $slug, '_wpnonce', false );
		echo '<input type="hidden" name="action" value="' . esc_attr( self::ACTION ) . '"><input type="hidden" name="slug" value="' . esc_attr( $slug ) . '"></form>';
	}

	public static function handle(): void {
		$slug = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- wird unten geprüft.
		$page = Pages::all()[ $slug ] ?? null;
		if ( null === $page || ! current_user_can( $page['cap'] ) ) {
			wp_die( esc_html__( 'Keine Berechtigung.', 'acme' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::ACTION . $slug );
		foreach ( acf_get_field_groups( array( 'options_page' => $slug ) ) as $group ) {
			foreach ( acf_get_fields( $group ) as $field ) {
				if ( '' !== $field['name'] ) { // Tabs und Hinweise haben keinen Namen.
					delete_field( $field['key'], 'option' );
				}
			}
		}
		Options::flush();
		do_action( 'acme_options_saved', $slug );
		wp_safe_redirect( Pages::url( $slug ) );
		exit;
	}
}
