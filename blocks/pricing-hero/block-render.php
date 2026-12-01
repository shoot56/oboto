<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-hero-' . $block['id'];

$eyebrow = oboto_pricing_text( get_field( 'eyebrow' ) );
$title   = oboto_pricing_text( get_field( 'title' ) );
$text    = oboto_pricing_text( get_field( 'text' ) );

if ( '' === $eyebrow && '' === $title && '' === $text ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing Hero', 'oboto' ) );
	}

	return;
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-hero is-style-has-overlay',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="pricing-pill"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $title ) : ?>
			<h1 class="pricing-hero__title"><?php echo nl2br( esc_html( $title ) ); ?></h1>
		<?php endif; ?>

		<?php if ( '' !== $text ) : ?>
			<p class="pricing-hero__text"><?php echo nl2br( esc_html( $text ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
