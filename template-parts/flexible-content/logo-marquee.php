<?php
/**
 * Logo Marquee Template Part
 *
 * @package Custom_Theme
 */

$section_settings = custom_theme_get_section_settings();
$section_id = !empty($section_settings['id']) ? $section_settings['id'] : 'logo-marquee-' . wp_rand(100, 999);
$section_class = !empty($section_settings['class']) ? ' ' . $section_settings['class'] : '';
$section_style = !empty($section_settings['style']) ? ' style="' . esc_attr($section_settings['style']) . '"' : '';

$heading = get_sub_field('heading');
$logos = get_sub_field('logos');

/*
 * Client logos are only shown when a site explicitly confirms they are real clients:
 *   add_filter( 'custom_theme_show_client_logos', '__return_true' );
 * Until then this block renders a truthful "what we build and teach" strip built from the company's own offerings
 * (a "Trusted by" row with placeholder icons claims something nobody has verified).
 */
if ( ! apply_filters( 'custom_theme_show_client_logos', false ) ) {
	$focus_items = apply_filters(
		'custom_theme_focus_strip_items',
		array(
			array( 'label' => __( 'AI agents & agentic workflows', 'custom-theme' ), 'icon' => 'fa-robot', 'url' => '/solutions/agentic-ai-workflows/' ),
			array( 'label' => __( 'Business process automation', 'custom-theme' ), 'icon' => 'fa-diagram-project', 'url' => '/solutions/ai-powered-business-automation/' ),
			array( 'label' => __( 'Playwright test automation', 'custom-theme' ), 'icon' => 'fa-clipboard-check', 'url' => '/solutions/548/' ),
			array( 'label' => __( 'Modern web applications', 'custom-theme' ), 'icon' => 'fa-code', 'url' => '/services/' ),
			array( 'label' => __( 'Claude Code & AI-assisted engineering', 'custom-theme' ), 'icon' => 'fa-terminal', 'url' => '/trainings/claude-code-masterclass/' ),
			array( 'label' => __( 'Corporate training', 'custom-theme' ), 'icon' => 'fa-graduation-cap', 'url' => '/trainings/' ),
		)
	);
	?>
	<section class="section-logo-marquee sarathi-focus-strip<?php echo esc_attr( $section_class ); ?>" id="<?php echo esc_attr( $section_id ); ?>"<?php echo $section_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="<?php echo esc_attr( $section_id ); ?>-title">
		<div class="logo-marquee-container sarathi-section-container">
			<h2 class="sarathi-focus-strip__title" id="<?php echo esc_attr( $section_id ); ?>-title"><?php esc_html_e( 'What we build and teach', 'custom-theme' ); ?></h2>
			<ul class="sarathi-focus-strip__list">
				<?php foreach ( $focus_items as $item ) : ?>
					<li>
						<a class="sal-focus-pill" href="<?php echo esc_url( home_url( $item['url'] ) ); ?>">
							<i class="fa-solid <?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></i>
							<span><?php echo esc_html( $item['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
	<?php
	return;
}

?>

<section class="section-logo-marquee <?php echo esc_attr($section_class); ?>"
	id="<?php echo esc_attr($section_id); ?>" <?php echo $section_style; ?>>
	<div class="logo-marquee-container sarathi-section-container">

		<?php if ($heading): ?>
			<div class="logo-marquee-header">
				<h3 class="logo-marquee-heading"><?php echo esc_html($heading); ?></h3>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $logos ) ) : ?>
			<div class="logo-grid-container">
				<?php foreach ( $logos as $logo_item ) : 
					$image = $logo_item['logo_image'];
					$url = $logo_item['logo_url'];

						if ( ! $image ) {
							continue;
						}
						
						$alt_text = !empty($image['alt']) ? $image['alt'] : (!empty($image['title']) ? $image['title'] : 'Partner logo');
					?>
						<div class="logo-marquee-item">
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo wp_get_attachment_image( $image['ID'], 'full', false, array( 'class' => 'marquee-img', 'alt' => esc_attr($alt_text) ) ); ?>
								</a>
							<?php else : ?>
								<?php echo wp_get_attachment_image( $image['ID'], 'full', false, array( 'class' => 'marquee-img', 'alt' => esc_attr($alt_text) ) ); ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>