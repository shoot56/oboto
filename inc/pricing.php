<?php

function oboto_pricing_register_base_style() {
	wp_register_style(
		'pricing-base',
		get_template_directory_uri() . '/css/pricing-base.css',
		array(),
		filemtime( get_template_directory() . '/css/pricing-base.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'oboto_pricing_register_base_style', 5 );
add_action( 'admin_enqueue_scripts', 'oboto_pricing_register_base_style', 5 );

function oboto_pricing_add_editor_style( $handle ) {
	$path = get_template_directory() . '/css/' . $handle . '.css';

	add_editor_style( add_query_arg( 'ver', filemtime( $path ), get_template_directory_uri() . '/css/' . $handle . '.css' ) );
}

function oboto_pricing_base_editor_style() {
	oboto_pricing_add_editor_style( 'pricing-base' );
}
add_action( 'after_setup_theme', 'oboto_pricing_base_editor_style' );

function oboto_pricing_add_block_style( $handle ) {
	$register = static function () use ( $handle ) {
		wp_register_style(
			$handle,
			get_template_directory_uri() . '/css/' . $handle . '.css',
			array( 'pricing-base' ),
			filemtime( get_template_directory() . '/css/' . $handle . '.css' )
		);
	};

	add_action( 'wp_enqueue_scripts', $register );
	add_action( 'admin_enqueue_scripts', $register );

	oboto_pricing_add_editor_style( $handle );
}

function oboto_pricing_text( $value ) {
	return is_scalar( $value ) ? trim( (string) $value ) : '';
}

function oboto_pricing_number( $value ) {
	return is_numeric( $value ) ? (float) $value : null;
}

function oboto_pricing_format_number( $number ) {
	return rtrim( rtrim( number_format( (float) $number, 2, '.', '' ), '0' ), '.' );
}

function oboto_pricing_list( $rows, $key = 'text' ) {
	$items = array();

	if ( ! is_array( $rows ) ) {
		return $items;
	}

	foreach ( $rows as $row ) {
		$text = is_array( $row ) ? oboto_pricing_text( $row[ $key ] ?? '' ) : '';

		if ( '' !== $text ) {
			$items[] = $text;
		}
	}

	return $items;
}

function oboto_pricing_link( $link ) {
	if ( ! is_array( $link ) ) {
		return null;
	}

	$url   = oboto_pricing_text( $link['url'] ?? '' );
	$title = oboto_pricing_text( $link['title'] ?? '' );

	if ( '' === $url || '' === $title ) {
		return null;
	}

	return array(
		'url'    => $url,
		'title'  => $title,
		'target' => oboto_pricing_text( $link['target'] ?? '' ),
	);
}

function oboto_pricing_link_attributes( $link ) {
	$attributes = 'href="' . esc_url( $link['url'] ) . '"';

	if ( '' !== $link['target'] ) {
		$attributes .= ' target="' . esc_attr( $link['target'] ) . '"';
	}

	if ( '_blank' === $link['target'] ) {
		$attributes .= ' rel="noopener noreferrer"';
	}

	return $attributes;
}

function oboto_pricing_theme_class( $color ) {
	$color = sanitize_key( (string) $color );

	return in_array( $color, array( 'green', 'blue', 'purple' ), true ) ? 'pricing-theme--' . $color : '';
}

function oboto_pricing_image_url( $image ) {
	if ( is_array( $image ) ) {
		return oboto_pricing_text( $image['url'] ?? '' );
	}

	if ( is_numeric( $image ) ) {
		return (string) wp_get_attachment_image_url( (int) $image, 'full' );
	}

	return oboto_pricing_text( $image );
}

function oboto_pricing_check_icon( $label = '' ) {
	$accessibility = '' === $label
		? 'aria-hidden="true"'
		: 'role="img" aria-label="' . esc_attr( $label ) . '"';

	return '<svg class="pricing-check" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" focusable="false" ' . $accessibility . '><path d="M20 6 9 17l-5-5"/></svg>';
}

function oboto_pricing_section_header( $eyebrow, $title, $text ) {
	if ( '' === $eyebrow && '' === $title && '' === $text ) {
		return;
	}
	?>
	<header class="pricing-section-header">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="pricing-pill"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $title ) : ?>
			<h2 class="pricing-section-header__title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<?php if ( '' !== $text ) : ?>
			<p class="pricing-section-header__text"><?php echo nl2br( esc_html( $text ) ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}

function oboto_pricing_placeholder( $block_title ) {
	printf(
		'<div class="pricing-placeholder">%s</div>',
		esc_html(
			sprintf(
				/* translators: %s: block title. */
				__( '%s: fill in the block fields to show this section.', 'oboto' ),
				$block_title
			)
		)
	);
}
