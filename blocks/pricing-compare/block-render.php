<?php

$id = ! empty( $block['anchor'] ) ? $block['anchor'] : 'pricing-compare-' . $block['id'];

$title         = oboto_pricing_text( get_field( 'title' ) );
$text          = oboto_pricing_text( get_field( 'text' ) );
$first_heading = oboto_pricing_text( get_field( 'first_column_heading' ) );

$columns     = array();
$column_rows = get_field( 'columns' );

if ( is_array( $column_rows ) ) {
	foreach ( $column_rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$columns[] = array(
			'theme'  => oboto_pricing_theme_class( $row['color'] ?? '' ),
			'tag'    => oboto_pricing_text( $row['tag'] ?? '' ),
			'name'   => oboto_pricing_text( $row['name'] ?? '' ),
			'price'  => oboto_pricing_text( $row['price'] ?? '' ),
			'button' => oboto_pricing_link( $row['button'] ?? null ),
		);
	}
}

$rows       = array();
$table_rows = get_field( 'rows' );

if ( $columns && is_array( $table_rows ) ) {
	foreach ( $table_rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$label       = oboto_pricing_text( $row['label'] ?? '' );
		$cell_rows   = is_array( $row['cells'] ?? null ) ? array_values( $row['cells'] ) : array();
		$cells       = array();
		$has_content = '' !== $label;

		foreach ( array_keys( $columns ) as $column_index ) {
			$cell = is_array( $cell_rows[ $column_index ] ?? null ) ? $cell_rows[ $column_index ] : array();
			$cell = array(
				'included' => ! empty( $cell['included'] ),
				'text'     => oboto_pricing_text( $cell['text'] ?? '' ),
			);

			if ( $cell['included'] || '' !== $cell['text'] ) {
				$has_content = true;
			}

			$cells[] = $cell;
		}

		if ( $has_content ) {
			$rows[] = array(
				'label' => $label,
				'cells' => $cells,
			);
		}
	}
}

$has_buttons = (bool) array_filter( array_column( $columns, 'button' ) );

if ( ! $columns || ( ! $rows && ! $has_buttons ) ) {
	if ( $is_preview ) {
		oboto_pricing_placeholder( __( 'Pricing Compare', 'oboto' ) );
	}

	return;
}

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'pricing-section pricing-compare',
	)
);

?>
<section id="<?php echo esc_attr( $id ); ?>" <?php echo $wrapper_attributes; ?>>
	<div class="pricing-section__inner">
		<?php oboto_pricing_section_header( '', $title, $text ); ?>

		<div class="pricing-compare__table-wrap">
			<table class="pricing-compare__table">
				<thead>
					<tr>
						<th scope="col" class="pricing-compare__feature-heading"><?php echo esc_html( $first_heading ); ?></th>
						<?php foreach ( $columns as $column ) : ?>
							<th scope="col" class="pricing-compare__column <?php echo esc_attr( $column['theme'] ); ?>">
								<?php if ( '' !== $column['tag'] ) : ?>
									<span class="pricing-compare__tag"><?php echo esc_html( $column['tag'] ); ?></span>
								<?php endif; ?>

								<?php if ( '' !== $column['name'] ) : ?>
									<span class="pricing-compare__name"><?php echo esc_html( $column['name'] ); ?></span>
								<?php endif; ?>

								<?php if ( '' !== $column['price'] ) : ?>
									<span class="pricing-compare__price"><?php echo esc_html( $column['price'] ); ?></span>
								<?php endif; ?>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
							<?php foreach ( $row['cells'] as $column_index => $cell ) : ?>
								<td class="pricing-compare__column <?php echo esc_attr( $columns[ $column_index ]['theme'] ); ?>">
									<?php if ( $cell['included'] ) : ?>
										<span class="pricing-compare__included">
											<?php echo oboto_pricing_check_icon( '' === $cell['text'] ? __( 'Included', 'oboto' ) : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<?php if ( '' !== $cell['text'] ) : ?>
												<span><?php echo esc_html( $cell['text'] ); ?></span>
											<?php endif; ?>
										</span>
									<?php else : ?>
										<?php echo esc_html( $cell['text'] ); ?>
									<?php endif; ?>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>

					<?php if ( $has_buttons ) : ?>
						<tr class="pricing-compare__actions">
							<td></td>
							<?php foreach ( $columns as $column ) : ?>
								<td class="pricing-compare__column <?php echo esc_attr( $column['theme'] ); ?>">
									<?php if ( $column['button'] ) : ?>
										<a class="pricing-button pricing-button--theme pricing-button--small" <?php echo oboto_pricing_link_attributes( $column['button'] ); ?>><?php echo esc_html( $column['button']['title'] ); ?></a>
									<?php endif; ?>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
