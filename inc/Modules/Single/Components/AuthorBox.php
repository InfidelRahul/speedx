<?php
/**
 * Author Box Component
 *
 * Displays author biography, avatar, social links,
 * and link to author archive. Includes schema.org Person markup.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id       = get_the_author_meta( 'ID' );
$author_name     = get_the_author();
$author_bio      = get_the_author_meta( 'description' );
$author_avatar   = get_avatar( $author_id, 80, '', '', [ 'class' => 'author-avatar' ] );
$author_url      = get_author_posts_url( $author_id );
$website         = get_the_author_meta( 'user_url' );
$social_links    = [];

// Get social links from user meta
$social_fields = [
	'twitter'   => 'twitter',
	'facebook'  => 'facebook',
	'instagram' => 'instagram',
	'linkedin'  => 'linkedin',
];

foreach ( $social_fields as $meta_key => $platform ) {
	$value = get_the_author_meta( $meta_key );
	if ( $value ) {
		$social_links[ $platform ] = esc_url( $value );
	}
}

if ( ! $author_bio && empty( $social_links ) ) {
	return;
}
?>

<div class="speedx-author-box" itemscope itemtype="https://schema.org/Person">
	<div class="author-box-inner">
		<div class="author-avatar-wrapper">
			<?php echo wp_kses_post( $author_avatar ); ?>
		</div>

		<div class="author-info">
			<h3 class="author-name" itemprop="name">
				<a href="<?php echo esc_url( $author_url ); ?>" rel="author">
					<?php echo esc_html( $author_name ); ?>
				</a>
			</h3>

			<?php if ( $author_bio ) : ?>
				<p class="author-bio" itemprop="description">
					<?php echo esc_html( $author_bio ); ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $social_links ) ) : ?>
				<div class="author-social">
					<?php foreach ( $social_links as $platform => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" 
						   class="social-link social-<?php echo esc_attr( $platform ); ?>"
						   target="_blank"
						   rel="noopener noreferrer"
						   aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
							<i class="speedx-icon-<?php echo esc_attr( $platform ); ?>"></i>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<a href="<?php echo esc_url( $author_url ); ?>" class="author-archive-link">
				<?php esc_html_e( 'View all posts', 'speedx' ); ?>
				<i class="speedx-icon-arrow-right"></i>
			</a>
		</div>
	</div>
</div>
