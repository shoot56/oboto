<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-cta-' . $block['id'];

$title            = oboto_pricing_text( get_field( 'title' ) );
$text             = oboto_pricing_text( get_field( 'text' ) );
$primary_button   = oboto_pricing_link( get_field( 'primary_button' ) );
$secondary_button = oboto_pricing_link( get_field( 'secondary_button' ) );

if ( '' === $title && '' === $text && ! $primary_button && ! $secondary_button ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing CTA', 'oboto' ) );
	}

	return;
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-cta',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<div class="pricing-cta__box">
			<?php if ( '' !== $title || '' !== $text ) : ?>
				<div class="pricing-cta__content">
					<?php if ( '' !== $title ) : ?>
						<h2 class="pricing-cta__title"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>

					<?php if ( '' !== $text ) : ?>
						<p class="pricing-cta__text"><?php echo nl2br( esc_html( $text ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $primary_button || $secondary_button ) : ?>
				<div class="pricing-cta__actions">
					<?php if ( $primary_button ) : ?>
						<a class="pricing-button pricing-button--primary" <?php echo oboto_pricing_link_attributes( $primary_button ); ?>><?php echo esc_html( $primary_button['title'] ); ?></a>
					<?php endif; ?>

					<?php if ( $secondary_button ) : ?>
						<a class="pricing-button pricing-button--secondary" <?php echo oboto_pricing_link_attributes( $secondary_button ); ?>><?php echo esc_html( $secondary_button['title'] ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
