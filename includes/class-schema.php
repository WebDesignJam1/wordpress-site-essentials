<?php
/**
 * JSON-LD output.
 *
 * @package SiteEssentials
 */

namespace Site_Essentials;

defined( 'ABSPATH' ) || exit;

/**
 * Organization schema on the front page, BreadcrumbList on inner pages.
 */
class Schema {

	/**
	 * Hook into WordPress.
	 */
	public function register() {
		add_action( 'wp_head', array( $this, 'output' ), 20 );
	}

	/**
	 * Print the schema, unless an SEO plugin already does it.
	 */
	public function output() {
		if ( $this->seo_plugin_active() ) {
			return;
		}

		$graph = is_front_page() ? $this->organization() : $this->breadcrumbs();

		/**
		 * Filters the schema array. Return an empty array to print nothing.
		 *
		 * @param array $graph Schema.org data.
		 */
		$graph = apply_filters( 'site_essentials_schema', $graph );

		if ( empty( $graph ) ) {
			return;
		}

		// JSON_HEX_TAG keeps a "</script>" inside a title from closing the tag.
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	/**
	 * Two sources of the same schema confuse search engines, so step aside.
	 *
	 * @return bool
	 */
	private function seo_plugin_active() {
		return defined( 'WPSEO_VERSION' )
			|| defined( 'RANK_MATH_VERSION' )
			|| defined( 'AIOSEO_VERSION' )
			|| defined( 'SEOPRESS_VERSION' );
	}

	/**
	 * Organization data.
	 *
	 * @return array<string, mixed>
	 */
	private function organization() {
		$data = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => $this->plain( get_bloginfo( 'name' ) ),
			'url'      => home_url( '/' ),
		);

		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
		if ( $logo ) {
			$data['logo'] = $logo;
		}

		return $data;
	}

	/**
	 * Breadcrumbs for pages and posts.
	 *
	 * @return array<string, mixed>
	 */
	private function breadcrumbs() {
		if ( ! is_singular() ) {
			return array();
		}

		$post  = get_queried_object();
		$trail = array( array( __( 'Home', 'site-essentials' ), home_url( '/' ) ) );

		if ( 'post' === $post->post_type ) {
			$blog_id = (int) get_option( 'page_for_posts' );
			if ( $blog_id ) {
				$trail[] = array( get_the_title( $blog_id ), get_permalink( $blog_id ) );
			}
		}

		foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor_id ) {
			$trail[] = array( get_the_title( $ancestor_id ), get_permalink( $ancestor_id ) );
		}

		$trail[] = array( get_the_title( $post ), get_permalink( $post ) );

		$items = array();
		foreach ( $trail as $index => $crumb ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $this->plain( $crumb[0] ),
				'item'     => $crumb[1],
			);
		}

		return array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		);
	}

	/**
	 * Titles arrive with HTML entities; JSON-LD needs plain text.
	 *
	 * @param string $text Raw title.
	 * @return string
	 */
	private function plain( $text ) {
		return html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES, 'UTF-8' );
	}
}
