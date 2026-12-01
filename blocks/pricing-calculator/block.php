<?php

oboto_pricing_add_block_style( 'pricing-calculator' );

function pricing_calculator_register_script() {
	$script_path = get_template_directory() . '/blocks/pricing-calculator/view-script.js';

	wp_register_script(
		'pricing-calculator-script',
		get_template_directory_uri() . '/blocks/pricing-calculator/view-script.js',
		array(),
		filemtime( $script_path ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'pricing_calculator_register_script' );

function pricing_calculator_get_resources( $rows ) {
	$resources = array();

	if ( ! is_array( $rows ) ) {
		return $resources;
	}

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$label = oboto_pricing_text( $row['label'] ?? '' );
		$parts = array();

		foreach ( (array) ( $row['parts'] ?? array() ) as $part ) {
			if ( ! is_array( $part ) ) {
				continue;
			}

			$parts[] = array(
				'base'    => (float) oboto_pricing_number( $part['base'] ?? '' ),
				'perUser' => (float) oboto_pricing_number( $part['per_user'] ?? '' ),
				'perUnit' => (float) oboto_pricing_number( $part['per_unit'] ?? '' ),
				'unit'    => oboto_pricing_text( $part['unit'] ?? '' ),
			);
		}

		if ( '' !== $label && $parts ) {
			$resources[] = array(
				'label'     => $label,
				'separator' => oboto_pricing_text( $row['separator'] ?? '' ),
				'parts'     => $parts,
			);
		}
	}

	return $resources;
}

function pricing_calculator_resource_value( $resource, $added_users, $compute_units ) {
	$values = array();

	foreach ( $resource['parts'] as $part ) {
		$amount = round( $part['base'] + $part['perUser'] * $added_users + $part['perUnit'] * $compute_units, 2 );

		if ( $amount > 0 ) {
			$values[] = trim( oboto_pricing_format_number( $amount ) . ' ' . $part['unit'] );
		}
	}

	$separator = '' !== $resource['separator'] ? ' ' . $resource['separator'] . ' ' : ' ';

	return implode( $separator, $values );
}

function pricing_calculator_format_price( $amount, $currency ) {
	$decimals = abs( $amount - round( $amount ) ) > 0.001 ? 2 : 0;

	return $currency . number_format( $amount, $decimals );
}
