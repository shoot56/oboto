<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-faq-' . $block['id'];

$eyebrow     = oboto_pricing_text( get_field( 'eyebrow' ) );
$title       = oboto_pricing_text( get_field( 'title' ) );
$footer_text = oboto_pricing_text( get_field( 'footer_text' ) );
$footer_link = oboto_pricing_link( get_field( 'footer_link' ) );

$items     = array();
$item_rows = get_field( 'items' );

if ( is_array( $item_rows ) ) {
	foreach ( $item_rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$question = oboto_pricing_text( $row['question'] ?? '' );

		if ( '' === $question ) {
			continue;
		}

		$items[] = array(
			'question' => $question,
			'answer'   => oboto_pricing_text( $row['answer'] ?? '' ),
			'open'     => ! empty( $row['open'] ),
		);
	}
}

if ( '' === $eyebrow && '' === $title && ! $items && '' === $footer_text && ! $footer_link ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing FAQ', 'oboto' ) );
	}

	return;
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-faq',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<?php oboto_pricing_section_header( $eyebrow, $title, '' ); ?>

		<?php if ( $items ) : ?>
			<div class="pricing-faq__list">
				<?php foreach ( $items as $item ) : ?>
					<details class="pricing-faq__item"<?php echo $item['open'] ? ' open' : ''; ?>>
						<summary class="pricing-faq__question"><?php echo esc_html( $item['question'] ); ?></summary>
						<?php if ( '' !== $item['answer'] ) : ?>
							<div class="pricing-faq__answer"><?php echo wp_kses_post( $item['answer'] ); ?></div>
						<?php endif; ?>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $footer_text || $footer_link ) : ?>
			<p class="pricing-faq__footer">
				<?php echo esc_html( $footer_text ); ?>
				<?php if ( $footer_link ) : ?>
					<a <?php echo oboto_pricing_link_attributes( $footer_link ); ?>><?php echo esc_html( $footer_link['title'] ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</section>
