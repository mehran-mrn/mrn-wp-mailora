<?php
/**
 * Lightweight bundled English and Persian localization helpers.
 *
 * @package MRN\Mailora
 */

namespace MRN\Mailora\Core;

defined( 'ABSPATH' ) || exit;

final class I18n {
	/**
	 * Use the WordPress translation, with a bundled Persian fallback.
	 * Call gettext with a literal at the call site for catalog extraction.
	 */
	public static function with_persian( string $translated, string $english, string $persian ): string {
		if ( $translated !== $english ) {
			return $translated;
		}

		return self::is_persian() ? $persian : $english;
	}

	/**
	 * Whether the current request uses a Persian locale.
	 */
	public static function is_persian(): bool {
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		return str_starts_with( strtolower( str_replace( '-', '_', $locale ) ), 'fa_' ) || 'fa' === strtolower( $locale );
	}

	/**
	 * Direction for the localized Email Delivery Hub interface.
	 */
	public static function direction(): string {
		return self::is_persian() ? 'rtl' : 'ltr';
	}
}
