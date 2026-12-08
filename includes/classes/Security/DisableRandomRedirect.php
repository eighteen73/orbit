<?php
/**
 * Disable the random content redirect added in WordPress 7.2.
 *
 * WordPress 7.2 redirects front-end requests such as `?random` to a random
 * published post. Sites built on Orbit have no use for it, and it gives anyone
 * an uncached URL that queries the database on every hit, so it is off.
 * Turn it back on with the `orbit_enable_random_redirect` filter.
 *
 * @package Orbit
 */

namespace Eighteen73\Orbit\Security;

use Eighteen73\Orbit\Singleton;

/**
 * Disable the random content redirect.
 */
class DisableRandomRedirect {

	use Singleton;

	/**
	 * Wire hooks.
	 *
	 * @return void
	 */
	public function setup(): void {
		add_filter( 'wp_enable_random_content_redirect', [ $this, 'filter' ] );
	}

	/**
	 * Turn the redirect off, unless the filter keeps it.
	 *
	 * Checked when core asks rather than at setup, so a theme can add the
	 * Orbit filter too.
	 *
	 * @param bool $enabled Whether core's random content redirect is enabled.
	 * @return bool
	 */
	public function filter( $enabled ): bool {
		/**
		 * Filters whether WordPress's random content redirect stays enabled.
		 *
		 * @param bool $enabled False.
		 */
		if ( apply_filters( 'orbit_enable_random_redirect', false ) ) {
			return (bool) $enabled;
		}

		return false;
	}
}
