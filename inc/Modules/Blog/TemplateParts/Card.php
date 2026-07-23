<?php
/**
 * Post Card Template Part
 * 
 * Reusable component for rendering individual post cards in various layouts.
 * Includes Schema.org structured data for SEO.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blog\TemplateParts;

use SpeedX\Core\Bootstrap;

class Card {

	/**
	 * Render the post card.
	 *
	 * @param string $layout The layout context (grid, masonry, list).
	 * @since 1.0.0
	 */
	public function render( string $layout = 'grid' ): void {
		if ( ! have_posts() ) {
			return;
		}

		$post_id        = get_the_ID();
		$format         = get_post_format( $post_id ) ?: 'standard';
		$show_thumbnail = Bootstrap::get_option( 'blog-show-thumbnail', true );
		$show_meta      = Bootstrap::get_option( 'blog-show-meta', true );
		$show_excerpt   = Bootstrap::get_option( 'blog-show-excerpt', true );
		$excerpt_length = Bootstrap::get_option( 'blog-excerpt-length', 20 );
		
		$card_classes = [ 'speedx-post-card', 'speedx-post-card--' . $layout, 'speedx-format-' . $format ];
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( $card_classes ); ?>>
			
			<?php $this->output_schema_markup(); ?>

			<?php if ( $show_thumbnail && has_post_thumbnail() ) : ?>
				<div class="speedx-post-card__thumbnail">
					<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
						if ( 'list' === $layout ) {
							the_post_thumbnail( 'large', [ 'loading' => 'lazy', 'decoding' => 'async' ] );
						} else {
							the_post_thumbnail( 'medium', [ 'loading' => 'lazy', 'decoding' => 'async' ] );
						}
						?>
					</a>
					<?php $this->output_format_badge( $format ); ?>
				</div>
			<?php endif; ?>

			<div class="speedx-post-card__content">
				<?php if ( $show_meta ) : ?>
					<div class="speedx-post-card__meta">
						<?php $this->output_meta_info(); ?>
					</div>
				<?php endif; ?>

				<header class="speedx-post-card__header">
					<?php the_title( '<h2 class="speedx-post-card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
				</header>

				<?php if ( $show_excerpt ) : ?>
					<div class="speedx-post-card__excerpt">
						<?php echo wp_trim_words( get_the_excerpt(), intval( $excerpt_length ), '...' ); ?>
					</div>
				<?php endif; ?>

				<footer class="speedx-post-card__footer">
					<a href="<?php the_permalink(); ?>" class="speedx-read-more-btn">
						<?php esc_html_e( 'Read More', 'speedx' ); ?>
						<span aria-hidden="true">→</span>
					</a>
				</footer>
			</div>

		</article>
		<?php
	}

	/**
	 * Output Schema.org JSON-LD structured data.
	 *
	 * @since 1.0.0
	 */
	private function output_schema_markup(): void {
		$schema = [
			'@context'    => 'https://schema.org',
			'@type'       => 'BlogPosting',
			'headline'    => get_the_title(),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
			'author'      => [
				'@type' => 'Person',
				'name'  => get_the_author(),
			],
			'url'         => get_permalink(),
		];

		if ( has_post_thumbnail() ) {
			$schema['image'] = get_the_post_thumbnail_url( get_the_ID(), 'full' );
		}

		echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
	}

	/**
	 * Output format-specific badge/icon.
	 *
	 * @param string $format Post format.
	 * @since 1.0.0
	 */
	private function output_format_badge( string $format ): void {
		$icons = [
			'video'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>',
			'audio'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v9.28c-.47-.17-.97-.28-1.5-.28C8.01 12 6 14.01 6 16.5S8.01 21 10.5 21c2.31 0 4.2-1.75 4.45-4H15V6h4V3h-7z"/></svg>',
			'gallery' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z"/></svg>',
			'quote'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/></svg>',
		];

		if ( isset( $icons[ $format ] ) ) {
			echo '<span class="speedx-format-badge" aria-label="' . esc_attr( ucfirst( $format ) ) . '">' . $icons[ $format ] . '</span>';
		}
	}

	/**
	 * Output post meta information.
	 *
	 * @since 1.0.0
	 */
	private function output_meta_info(): void {
		?>
		<span class="speedx-meta-date">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</span>

		<?php if ( has_category() ) : ?>
			<span class="speedx-meta-category">
				<?php the_category( ', ' ); ?>
			</span>
		<?php endif; ?>

		<span class="speedx-meta-author">
			<?php esc_html_e( 'by', 'speedx' ); ?> <?php the_author_posts_link(); ?>
		</span>

		<?php if ( comments_open() && get_comments_number() > 0 ) : ?>
			<span class="speedx-meta-comments">
				<a href="<?php the_permalink(); ?>#comments">
					<?php printf( esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'speedx' ) ), number_format_i18n( get_comments_number() ) ); ?>
				</a>
			</span>
		<?php endif; ?>
		<?php
	}
}
