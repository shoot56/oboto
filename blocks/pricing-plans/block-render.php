<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-plans-' . $block['id'];

$plans     = array();
$plan_rows = get_field( 'plans' );

if ( is_array( $plan_rows ) ) {
	foreach ( $plan_rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$plan = array(
			'theme'          => oboto_pricing_theme_class( $row['color'] ?? '' ),
			'tag'            => oboto_pricing_text( $row['tag'] ?? '' ),
			'badge'          => oboto_pricing_text( $row['badge'] ?? '' ),
			'title'          => oboto_pricing_text( $row['title'] ?? '' ),
			'text'           => oboto_pricing_text( $row['text'] ?? '' ),
			'price'          => oboto_pricing_text( $row['price'] ?? '' ),
			'period'         => oboto_pricing_text( $row['period'] ?? '' ),
			'price_note'     => oboto_pricing_text( $row['price_note'] ?? '' ),
			'button'         => oboto_pricing_link( $row['button'] ?? null ),
			'button_icon'    => oboto_pricing_image_url( $row['button_icon'] ?? null ),
			'secondary_link' => oboto_pricing_link( $row['secondary_link'] ?? null ),
			'features_title' => oboto_pricing_text( $row['features_title'] ?? '' ),
			'features'       => oboto_pricing_list( $row['features'] ?? array() ),
			'features_link'  => oboto_pricing_link( $row['features_link'] ?? null ),
		);

		$has_features = '' !== $plan['features_title'] || $plan['features'] || $plan['features_link'];

		$plan['sections'] = array(
			'head'     => '' !== $plan['tag'] || '' !== $plan['badge'],
			'intro'    => '' !== $plan['title'] || '' !== $plan['text'],
			'price'    => '' !== $plan['price'] || '' !== $plan['period'] || '' !== $plan['price_note'],
			'actions'  => $plan['button'] || $plan['secondary_link'],
			'divider'  => $has_features,
			'features' => $has_features,
		);

		if ( in_array( true, $plan['sections'], true ) ) {
			$plans[] = $plan;
		}
	}
}

if ( ! $plans ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing Plans', 'oboto' ) );
	}

	return;
}

$used_sections = array();
foreach ( array_keys( $plans[0]['sections'] ) as $section ) {
	if ( in_array( true, array_column( array_column( $plans, 'sections' ), $section ), true ) ) {
		$used_sections[] = $section;
	}
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-plans',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<div class="pricing-plans__grid" style="--pricing-plan-rows: <?php echo esc_attr( count( $used_sections ) ); ?>;">
			<?php foreach ( $plans as $plan ) : ?>
				<article class="pricing-plan <?php echo esc_attr( $plan['theme'] ); ?>">
					<?php foreach ( $used_sections as $section ) : ?>
						<?php if ( 'head' === $section ) : ?>
							<div class="pricing-plan__head">
								<?php if ( '' !== $plan['tag'] ) : ?>
									<span class="pricing-plan__tag"><?php echo esc_html( $plan['tag'] ); ?></span>
								<?php endif; ?>

								<?php if ( '' !== $plan['badge'] ) : ?>
									<span class="pricing-plan__badge"><?php echo esc_html( $plan['badge'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php elseif ( 'intro' === $section ) : ?>
							<div class="pricing-plan__intro">
								<?php if ( '' !== $plan['title'] ) : ?>
									<h2 class="pricing-plan__title"><?php echo esc_html( $plan['title'] ); ?></h2>
								<?php endif; ?>

								<?php if ( '' !== $plan['text'] ) : ?>
									<p class="pricing-plan__text"><?php echo nl2br( esc_html( $plan['text'] ) ); ?></p>
								<?php endif; ?>
							</div>
						<?php elseif ( 'price' === $section ) : ?>
							<div class="pricing-plan__price">
								<?php if ( '' !== $plan['price'] || '' !== $plan['period'] ) : ?>
									<div class="pricing-plan__amount-row">
										<?php if ( '' !== $plan['price'] ) : ?>
											<span class="pricing-plan__amount"><?php echo esc_html( $plan['price'] ); ?></span>
										<?php endif; ?>

										<?php if ( '' !== $plan['period'] ) : ?>
											<span class="pricing-plan__period"><?php echo esc_html( $plan['period'] ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $plan['price_note'] ) : ?>
									<p class="pricing-plan__price-note"><?php echo esc_html( $plan['price_note'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php elseif ( 'actions' === $section ) : ?>
							<div class="pricing-plan__actions">
								<?php if ( $plan['button'] ) : ?>
									<a class="pricing-button pricing-button--theme" <?php echo oboto_pricing_link_attributes( $plan['button'] ); ?>>
										<?php if ( '' !== $plan['button_icon'] ) : ?>
											<span class="pricing-button__icon" style="--pricing-icon: url('<?php echo esc_url( $plan['button_icon'] ); ?>');" aria-hidden="true"></span>
										<?php endif; ?>
										<span><?php echo esc_html( $plan['button']['title'] ); ?></span>
									</a>
								<?php endif; ?>

								<?php if ( $plan['secondary_link'] ) : ?>
									<a class="pricing-plan__secondary-link" <?php echo oboto_pricing_link_attributes( $plan['secondary_link'] ); ?>><?php echo esc_html( $plan['secondary_link']['title'] ); ?></a>
								<?php endif; ?>
							</div>
						<?php elseif ( 'divider' === $section ) : ?>
							<div<?php echo $plan['sections']['divider'] ? ' class="pricing-divider"' : ''; ?> aria-hidden="true"></div>
						<?php else : ?>
							<div class="pricing-plan__features">
								<?php if ( '' !== $plan['features_title'] ) : ?>
									<p class="pricing-label"><?php echo esc_html( $plan['features_title'] ); ?></p>
								<?php endif; ?>

								<?php if ( $plan['features'] ) : ?>
									<ul class="pricing-check-list">
										<?php foreach ( $plan['features'] as $feature ) : ?>
											<li><?php echo oboto_pricing_check_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $feature ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ( $plan['features_link'] ) : ?>
									<a class="pricing-plan__features-link" <?php echo oboto_pricing_link_attributes( $plan['features_link'] ); ?>><?php echo esc_html( $plan['features_link']['title'] ); ?></a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
