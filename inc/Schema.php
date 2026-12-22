<?php
/**
 * Einzige Quelle für Typen, Grenzen und Standardwerte. Kein WordPress, kein ACF:
 * dadurch ohne laufende Website testbar.
 *
 * @package Acme\Options
 */

namespace Acme\Options;

final class Schema {

	/** Feldname in ACF = Präfix + Schlüssel, gespeichert als options_acme_<schlüssel>. */
	public const PREFIX = 'acme_';

	/** Paletten: Schlüssel => Farben. Redakteure wählen den Schlüssel, nie einen Farbwert. */
	public const PALETTES = array(
		'ink'    => array( 'accent' => '#4338ca', 'surface' => '#eef2ff' ),
		'ocean'  => array( 'accent' => '#0f766e', 'surface' => '#f0fdfa' ),
		'garnet' => array( 'accent' => '#9f1239', 'surface' => '#fff1f2' ),
	);

	/**
	 * Alle einfachen Optionen: type + Grenzen + default.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function all(): array {
		return array(
			'palette'       => array( 'type' => 'enum', 'choices' => array_keys( self::PALETTES ), 'default' => 'ink' ),
			'radius'        => array( 'type' => 'int', 'min' => 0, 'max' => 24, 'default' => 10 ),
			'container'     => array( 'type' => 'int', 'min' => 960, 'max' => 1600, 'default' => 1240 ),
			'sticky_header' => array( 'type' => 'bool', 'default' => true ),
			'email'         => array( 'type' => 'email', 'default' => '' ),
			'cta_label'     => array( 'type' => 'text', 'max' => 40, 'default' => 'Kontakt aufnehmen' ),
			'notice_on'     => array( 'type' => 'bool', 'default' => false ),
			'notice_text'   => array( 'type' => 'text', 'max' => 140, 'default' => '' ),
		);
	}

	/**
	 * Prüft einen Wert. Ungültiges wird nie „passend gemacht“, sondern abgelehnt.
	 *
	 * @param array<string, mixed> $spec  Eintrag aus all().
	 * @param mixed                $value Rohwert.
	 * @return array{0: bool, 1: mixed} [gültig, normalisierter Wert].
	 */
	public static function check( array $spec, mixed $value ): array {
		$bad = array( false, null );
		switch ( $spec['type'] ) {
			case 'enum':
				return is_string( $value ) && in_array( $value, $spec['choices'], true ) ? array( true, $value ) : $bad;
			case 'int':
				if ( ! is_int( $value ) && ! ( is_string( $value ) && preg_match( '/^\d{1,9}$/', $value ) ) ) {
					return $bad;
				}
				$int = (int) $value;
				return $int >= $spec['min'] && $int <= $spec['max'] ? array( true, $int ) : $bad;
			case 'bool':
				return in_array( $value, array( true, false, 1, 0, '1', '0' ), true ) ? array( true, (bool) (int) $value ) : $bad;
			case 'email':
				return is_string( $value ) && ( '' === $value || false !== filter_var( $value, FILTER_VALIDATE_EMAIL ) ) ? array( true, $value ) : $bad;
			case 'text':
				$ok = is_string( $value ) && ! preg_match( '/[<>\r\n]/', $value ) && mb_strlen( $value ) <= $spec['max'];
				return $ok ? array( true, trim( $value ) ) : $bad;
		}
		return $bad;
	}
}
