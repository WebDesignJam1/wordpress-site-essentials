# Site Essentials for WordPress

A small plugin with the things I set up on a client site before launch. No build step, no dependencies, one option row in the database.

## What it does

| Module | Result |
| --- | --- |
| Branded login | The site logo replaces the WordPress logo on `wp-login.php`. Background and button colors are set in the admin, and the text color switches between black and white to stay readable. |
| Head cleanup | Removes the emoji script, the WordPress version number and the shortlink. |
| XML-RPC switch | Turns off XML-RPC methods and the `X-Pingback` header. |
| Schema | `Organization` on the front page, `BreadcrumbList` on pages and posts. |

The schema module turns itself off when Yoast SEO, Rank Math, All in One SEO or SEOPress is active, so the site never prints the same schema twice.

## Install

1. Download this repository as a ZIP.
2. In WordPress go to Plugins → Add New Plugin → Upload Plugin.
3. Activate it and open Settings → Site Essentials.

Turn off the XML-RPC switch if the site uses Jetpack or the WordPress mobile app with an older setup, because they may need it.

## Filters

```php
// Use a different logo on the login screen.
add_filter( 'site_essentials_login_logo', function () {
	return get_stylesheet_directory_uri() . '/assets/logo-white.svg';
} );

// Add contact details to the Organization schema.
add_filter( 'site_essentials_schema', function ( $graph ) {
	if ( isset( $graph['@type'] ) && 'Organization' === $graph['@type'] ) {
		$graph['telephone'] = '+1 555 010 0100';
	}
	return $graph;
} );
```

## Requirements

WordPress 6.2+, PHP 7.4+

## License

MIT
