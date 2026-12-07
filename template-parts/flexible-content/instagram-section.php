<?php
/**
 * Instagram Section Template Part
 *
 * @package Custom_Theme
 */

$headings   = custom_theme_get_heading_fields();
$heading    = ! empty( $headings['heading'] ) ? $headings['heading'] : '';
$subheading = ! empty( $headings['subheading'] ) ? $headings['subheading'] : '';
$eyebrow    = ! empty( $headings['eyebrow'] ) ? $headings['eyebrow'] : '';

$section_settings = custom_theme_get_section_settings();
$section_id       = ! empty( $section_settings['id'] ) ? $section_settings['id'] : 'instagram-section-' . wp_rand( 100, 999 );
$section_class    = ! empty( $section_settings['class'] ) ? ' ' . $section_settings['class'] : '';
$section_style = !empty($section_settings['style']) ? ' style="' . esc_attr($section_settings['style']) . '"' : '';

$description    = custom_theme_get_sub_field( 'description' );
$cta_button     = custom_theme_instagram_cta( custom_theme_get_sub_field( 'cta_button' ) );
$features       = custom_theme_get_sub_field( 'features_list' );
$signature_text = custom_theme_get_sub_field( 'signature_text' );
$feed_shortcode = trim( (string) custom_theme_get_sub_field( 'feed_shortcode' ) );

?>

<section class="sarathi-instagram-section<?php echo esc_attr( $section_class ); ?>" id="<?php echo esc_attr( $section_id ); ?>"<?php echo $section_style; ?>>
	<div class="sarathi-instagram-section-container sarathi-section-container">
		
		<div class="sarathi-instagram-left">
			<div class="sarathi-instagram-content">
				<?php if ( $eyebrow ) : ?>
					<div class="sarathi-hero-eyebrow-wrapper">
						<p class="sarathi-hero-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					</div>
				<?php endif; ?>
				
				<?php if ( $heading ) : ?>
					<h2 class="sarathi-instagram-heading"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
				
				<?php if ( $subheading ) : ?>
					<h3 class="sarathi-instagram-subheading"><?php echo esc_html( $subheading ); ?></h3>
				<?php endif; ?>
				
				<?php if ( $description ) : ?>
					<div class="sarathi-instagram-description">
						<p><?php echo wp_kses_post( $description ); ?></p>
					</div>
				<?php endif; ?>
				
				<?php if ( $cta_button ) : ?>
					<div class="sarathi-instagram-cta">
						<a href="<?php echo esc_url( $cta_button['url'] ); ?>" class="sarathi-btn sarathi-btn-gradient" target="<?php echo esc_attr( $cta_button['target'] ? $cta_button['target'] : '_self' ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sarathi-icon">
								<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
								<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
								<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
							</svg>
							<?php echo esc_html( $cta_button['title'] ); ?>
							<span class="sarathi-btn-arrow">&rarr;</span>
						</a>
					</div>
				<?php endif; ?>
				
				<?php if ( $features ) : ?>
					<div class="sarathi-instagram-features">
						<?php foreach ( $features as $feature ) : ?>
							<div class="sarathi-insta-feature-item">
								<?php if ( ! empty( $feature['icon'] ) ) : ?>
									<div class="sarathi-insta-feature-icon">
										<?php echo wp_get_attachment_image( $feature['icon'], 'thumbnail' ); ?>
									</div>
								<?php endif; ?>
								<div class="sarathi-insta-feature-text">
									<?php if ( ! empty( $feature['title'] ) ) : ?>
										<h4 class="sarathi-insta-feature-title"><?php echo esc_html( $feature['title'] ); ?></h4>
									<?php endif; ?>
									<?php if ( ! empty( $feature['subtitle'] ) ) : ?>
										<p class="sarathi-insta-feature-subtitle"><?php echo esc_html( $feature['subtitle'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				
				<?php if ( $signature_text ) : ?>
					<div class="sarathi-instagram-signature">
						<?php echo esc_html( $signature_text ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		
		<div class="sarathi-instagram-right">
			<?php
			$sal_feed_html = '';
			if ( '' !== $feed_shortcode ) {
				$sal_rendered = do_shortcode( $feed_shortcode );
				// Avoid printing raw unparsed shortcode text when the target plugin is inactive.
				if ( $sal_rendered !== $feed_shortcode ) {
					$sal_feed_html = $sal_rendered;
				}
			} else {
				// Auto-detect fallback when no shortcode is provided: try "Demo Instagram Feed"
				// ([ust_instagram_feed], Graph API) then Smash Balloon "Instagram Feed" ([instagram-feed]).
				if ( shortcode_exists( 'ust_instagram_feed' ) ) {
					$sal_feed_html = do_shortcode( '[ust_instagram_feed mode="latest" count="8" carousel="yes" autoplay="no" show_caption="no"]' );
				}
				if ( '' === trim( wp_strip_all_tags( $sal_feed_html, true ) ) && false === strpos( $sal_feed_html, '<img' ) && shortcode_exists( 'instagram-feed' ) ) {
					// Use the first feed that actually exists instead of a hard-coded ID (a missing ID prints "No feed with the ID 1 found").
					global $wpdb;
					$sal_prev_suppress = $wpdb->suppress_errors( true ); // the table may not exist on every site
					$sal_sbi_feed_id   = (int) $wpdb->get_var( "SELECT id FROM {$wpdb->prefix}sbi_feeds ORDER BY id ASC LIMIT 1" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$wpdb->suppress_errors( $sal_prev_suppress );
					$sal_feed_html = do_shortcode( $sal_sbi_feed_id ? '[instagram-feed feed=' . $sal_sbi_feed_id . ']' : '[instagram-feed]' );
				}
			}
			if ( '' !== trim( $sal_feed_html ) ) :
				?>
			<div class="sarathi-instagram-feed-wrapper">
				<?php echo $sal_feed_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php endif; ?>
		</div>

	</div>
</section>
