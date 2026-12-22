<?php
/**
 * Feldgruppen aus Local JSON, Grenzen aus dem Schema, Prüfung beim Speichern.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class Fields {

	public static function register(): void {
		add_filter( 'acf/settings/load_json', array( self::class, 'load_path' ) );
		add_filter( 'acf/json/save_paths', array( self::class, 'save_path' ), 10, 2 );
		add_filter( 'acf/load_field', array( self::class, 'apply_schema' ) );
		add_filter( 'acf/validate_value', array( self::class, 'validate' ), 10, 3 );
		add_action( 'acf/options_page/save', array( self::class, 'saved' ), 10, 2 );
	}

	/** @param string[] $paths */
	public static function load_path( array $paths ): array {
		$paths[] = ACME_OPTIONS_DIR . '/acf-json';
		return $paths;
	}

	/**
	 * Nur eigene Gruppen landen in diesem Ordner, alle anderen bleiben, wo sie sind.
	 *
	 * @param string[]             $paths
	 * @param array<string, mixed> $post
	 */
	public static function save_path( array $paths, array $post ): array {
		return str_starts_with( (string) ( $post['key'] ?? '' ), 'group_acme_' ) ? array( ACME_OPTIONS_DIR . '/acf-json' ) : $paths;
	}

	/** Schema-Eintrag zu einem ACF-Feld oder null. */
	private static function spec( array $field ): ?array {
		$name = (string) ( $field['_name'] ?? $field['name'] ?? '' );
		return str_starts_with( $name, Schema::PREFIX ) ? ( Schema::all()[ substr( $name, strlen( Schema::PREFIX ) ) ] ?? null ) : null;
	}

	/**
	 * Grenzen und Standardwerte stehen nur im Schema und werden hier ins Feld übernommen.
	 *
	 * @param array<string, mixed>|false $field
	 */
	public static function apply_schema( $field ) {
		$spec = is_array( $field ) ? self::spec( $field ) : null;
		// Im Feldgruppen-Editor nicht eingreifen, sonst stünden die Werte auch im JSON.
		if ( null === $spec || ( function_exists( 'get_current_screen' ) && 'acf-field-group' === ( get_current_screen()->post_type ?? '' ) ) ) {
			return $field;
		}
		if ( 'text' === $spec['type'] ) {
			$field['placeholder'] = $spec['default']; // Leer lassen = Standardtext.
			$field['maxlength']   = $spec['max'];
		} else {
			$field['default_value'] = is_bool( $spec['default'] ) ? (int) $spec['default'] : $spec['default'];
		}
		if ( 'int' === $spec['type'] ) {
			$field['min'] = $spec['min'];
			$field['max'] = $spec['max'];
		}
		return $field;
	}

	/**
	 * @param bool|string          $valid
	 * @param mixed                $value
	 * @param array<string, mixed> $field
	 * @return bool|string
	 */
	public static function validate( $valid, $value, $field ) {
		$spec = self::spec( (array) $field );
		if ( true !== $valid || null === $spec ) {
			return $valid;
		}
		if ( Schema::check( $spec, is_string( $value ) ? wp_unslash( $value ) : $value )[0] ) {
			return $valid;
		}
		return match ( $spec['type'] ) {
			/* translators: 1: minimum, 2: maximum */
			'int'   => sprintf( __( 'Bitte eine ganze Zahl von %1$d bis %2$d eingeben.', 'acme' ), $spec['min'], $spec['max'] ),
			/* translators: %d: maximum length */
			'text'  => sprintf( __( 'Bitte nur Text ohne < und >, höchstens %d Zeichen.', 'acme' ), $spec['max'] ),
			'email' => __( 'Bitte eine gültige E-Mail-Adresse eingeben.', 'acme' ),
			default => __( 'Dieser Wert steht nicht zur Auswahl.', 'acme' ),
		};
	}

	/** Nach dem Speichern: eigenen Zwischenspeicher leeren und Seiten-Cache informieren. */
	public static function saved( $post_id, string $menu_slug ): void { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		if ( isset( Pages::all()[ $menu_slug ] ) ) {
			Options::flush();
			do_action( 'acme_options_saved', $menu_slug );
		}
	}
}
