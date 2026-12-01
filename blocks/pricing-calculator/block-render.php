<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-calculator-' . $block['id'];

$eyebrow = oboto_pricing_text( get_field( 'eyebrow' ) );
$title   = oboto_pricing_text( get_field( 'title' ) );
$text    = oboto_pricing_text( get_field( 'text' ) );

$addons     = array();
$addon_rows = get_field( 'addons' );

if ( is_array( $addon_rows ) ) {
	foreach ( $addon_rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$addon = array(
			'title'      => oboto_pricing_text( $row['title'] ?? '' ),
			'price'      => oboto_pricing_text( $row['price'] ?? '' ),
			'period'     => oboto_pricing_text( $row['period'] ?? '' ),
			'list_title' => oboto_pricing_text( $row['list_title'] ?? '' ),
			'items'      => oboto_pricing_list( $row['items'] ?? array() ),
			'note'       => oboto_pricing_text( $row['note'] ?? '' ),
		);

		if ( array_filter( $addon ) ) {
			$addons[] = $addon;
		}
	}
}

$base_price = oboto_pricing_number( get_field( 'base_price' ) );
$calculator = null;

if ( null !== $base_price ) {
	$included_users = (int) oboto_pricing_number( get_field( 'included_users' ) );
	$user_price     = oboto_pricing_number( get_field( 'user_price' ) );
	$compute_price  = oboto_pricing_number( get_field( 'compute_price' ) );
	$users_label    = oboto_pricing_text( get_field( 'users_label' ) );
	$compute_label  = oboto_pricing_text( get_field( 'compute_label' ) );

	$steppers = array();

	if ( '' !== $users_label && null !== $user_price ) {
		$steppers['users'] = array(
			'label' => $users_label,
			'note'  => oboto_pricing_text( get_field( 'users_note' ) ),
			'min'   => max( 0, $included_users ),
			'price' => $user_price,
		);
	}

	if ( '' !== $compute_label && null !== $compute_price ) {
		$steppers['compute'] = array(
			'label' => $compute_label,
			'note'  => oboto_pricing_text( get_field( 'compute_note' ) ),
			'min'   => 0,
			'price' => $compute_price,
		);
	}

	$calculator = array(
		'title'       => oboto_pricing_text( get_field( 'calc_title' ) ),
		'currency'    => oboto_pricing_text( get_field( 'currency' ) ),
		'base_price'  => $base_price,
		'period'      => oboto_pricing_text( get_field( 'period' ) ),
		'total_label' => oboto_pricing_text( get_field( 'total_label' ) ),
		'steppers'    => $steppers,
		'resources'   => pricing_calculator_get_resources( get_field( 'resources' ) ),
		'button'      => oboto_pricing_link( get_field( 'button' ) ),
		'note'        => oboto_pricing_text( get_field( 'note' ) ),
	);
}

if ( '' === $eyebrow && '' === $title && '' === $text && ! $addons && ! $calculator ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing Calculator', 'oboto' ) );
	}

	return;
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-calculator',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<?php oboto_pricing_section_header( $eyebrow, $title, $text ); ?>

		<?php if ( $addons || $calculator ) : ?>
			<div class="pricing-calculator__body">
				<?php if ( $addons ) : ?>
					<div class="pricing-calculator__addons">
						<?php foreach ( $addons as $addon ) : ?>
							<article class="pricing-addon">
								<?php if ( '' !== $addon['title'] ) : ?>
									<h3 class="pricing-addon__title"><?php echo esc_html( $addon['title'] ); ?></h3>
								<?php endif; ?>

								<?php if ( '' !== $addon['price'] || '' !== $addon['period'] ) : ?>
									<div class="pricing-addon__price">
										<?php if ( '' !== $addon['price'] ) : ?>
											<span class="pricing-addon__amount"><?php echo esc_html( $addon['price'] ); ?></span>
										<?php endif; ?>

										<?php if ( '' !== $addon['period'] ) : ?>
											<span class="pricing-addon__period"><?php echo esc_html( $addon['period'] ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $addon['list_title'] || $addon['items'] ) : ?>
									<div class="pricing-divider" aria-hidden="true"></div>

									<?php if ( '' !== $addon['list_title'] ) : ?>
										<p class="pricing-label"><?php echo esc_html( $addon['list_title'] ); ?></p>
									<?php endif; ?>

									<?php if ( $addon['items'] ) : ?>
										<ul class="pricing-check-list pricing-addon__list">
											<?php foreach ( $addon['items'] as $item ) : ?>
												<li><?php echo oboto_pricing_check_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								<?php endif; ?>

								<?php if ( '' !== $addon['note'] ) : ?>
									<p class="pricing-addon__note"><?php echo nl2br( esc_html( $addon['note'] ) ); ?></p>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $calculator ) : ?>
					<?php
					$config = array(
						'currency'  => $calculator['currency'],
						'basePrice' => $calculator['base_price'],
						'steppers'  => $calculator['steppers'],
						'resources' => $calculator['resources'],
					);
					?>
					<div class="pricing-estimator" data-pricing-calculator="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
						<?php if ( '' !== $calculator['title'] ) : ?>
							<h3 class="pricing-estimator__title"><?php echo esc_html( $calculator['title'] ); ?></h3>
						<?php endif; ?>

						<?php foreach ( $calculator['steppers'] as $stepper_key => $stepper ) : ?>
							<div class="pricing-estimator__control">
								<div>
									<div class="pricing-estimator__label" id="<?php echo esc_attr( $id . '-' . $stepper_key ); ?>"><?php echo esc_html( $stepper['label'] ); ?></div>
									<?php if ( '' !== $stepper['note'] ) : ?>
										<div class="pricing-estimator__note"><?php echo esc_html( $stepper['note'] ); ?></div>
									<?php endif; ?>
								</div>

								<div class="pricing-stepper" role="group" aria-labelledby="<?php echo esc_attr( $id . '-' . $stepper_key ); ?>" data-pricing-stepper="<?php echo esc_attr( $stepper_key ); ?>">
									<button type="button" class="pricing-stepper__button" data-pricing-step="-1" disabled aria-label="<?php echo esc_attr( sprintf( /* translators: %s: calculator field label. */ __( 'Decrease %s', 'oboto' ), $stepper['label'] ) ); ?>">&minus;</button>
									<span class="pricing-stepper__value" aria-live="polite" data-pricing-value><?php echo esc_html( $stepper['min'] ); ?></span>
									<button type="button" class="pricing-stepper__button" data-pricing-step="1" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: calculator field label. */ __( 'Increase %s', 'oboto' ), $stepper['label'] ) ); ?>">+</button>
								</div>
							</div>
						<?php endforeach; ?>

						<?php if ( $calculator['resources'] ) : ?>
							<div class="pricing-divider" aria-hidden="true"></div>

							<dl class="pricing-estimator__resources">
								<?php foreach ( $calculator['resources'] as $resource_index => $resource ) : ?>
									<?php $resource_value = pricing_calculator_resource_value( $resource, 0, 0 ); ?>
									<div class="pricing-estimator__resource" data-pricing-resource="<?php echo esc_attr( $resource_index ); ?>"<?php echo '' === $resource_value ? ' hidden' : ''; ?>>
										<dt><?php echo esc_html( $resource['label'] ); ?></dt>
										<dd data-pricing-resource-value><?php echo esc_html( $resource_value ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>

						<div class="pricing-divider" aria-hidden="true"></div>

						<div class="pricing-estimator__total">
							<?php if ( '' !== $calculator['total_label'] ) : ?>
								<span class="pricing-estimator__total-label"><?php echo esc_html( $calculator['total_label'] ); ?></span>
							<?php endif; ?>

							<span class="pricing-estimator__total-value">
								<span class="pricing-estimator__amount" aria-live="polite" data-pricing-total><?php echo esc_html( pricing_calculator_format_price( $calculator['base_price'], $calculator['currency'] ) ); ?></span>
								<?php if ( '' !== $calculator['period'] ) : ?>
									<span class="pricing-estimator__period"><?php echo esc_html( $calculator['period'] ); ?></span>
								<?php endif; ?>
							</span>
						</div>

						<?php if ( $calculator['button'] ) : ?>
							<a class="pricing-button pricing-button--primary" <?php echo oboto_pricing_link_attributes( $calculator['button'] ); ?>><?php echo esc_html( $calculator['button']['title'] ); ?></a>
						<?php endif; ?>

						<?php if ( '' !== $calculator['note'] ) : ?>
							<p class="pricing-estimator__footnote"><?php echo esc_html( $calculator['note'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
