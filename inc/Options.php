<?php
/**
 * Leseschicht. Templates fragen nur diese Klasse, nie ACF direkt.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

defined( 'ABSPATH' ) || exit;

final class Options {

	/** @var array<string, mixed>|null */
	private static ?array $cache = null;

	/**
	 * Geprüfter Wert; fehlt er oder ist er ungültig, gilt der Standardwert.
	 */
	public static function get( string $key ): mixed {
		if ( null === self::$cache ) {
			self::$cache = array();
			foreach ( Schema::all() as $name => $spec ) {
				$raw                  = get_option( 'options_' . Schema::PREFIX . $name, null );
				list( $ok, $value )   = null === $raw ? array( false, null ) : Schema::check( $spec, $raw );
				$empty                = 'text' === $spec['type'] && '' === $value; // Leeres Textfeld = Standardtext.
				self::$cache[ $name ] = $ok && ! $empty ? $value : $spec['default'];
			}
		}
		return self::$cache[ $key ] ?? null;
	}

	/**
	 * Repeater „Social Links“. Hier lohnt get_field(): ACF setzt die Zeilen zusammen.
	 *
	 * @return array<int, array{label: string, url: string}>
	 */
	public static function social(): array {
		$rows = function_exists( 'get_field' ) ? get_field( Schema::PREFIX . 'social', 'option' ) : array();
		return is_array( $rows ) ? $rows : array();
	}

	/** Logo als fertiges Bild oder, wenn keins gewählt ist, der Name der Website. */
	public static function logo(): string {
		$image = wp_get_attachment_image( (int) get_option( 'options_' . Schema::PREFIX . 'logo', 0 ), 'medium' );
		return '' !== $image ? $image : esc_html( get_bloginfo( 'name' ) );
	}

	public static function flush(): void {
		self::$cache = null;
	}
}
