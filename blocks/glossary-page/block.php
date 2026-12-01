<?php

function oboto_glossary_page_register_assets() {
	wp_register_style(
		'glossary-page',
		get_template_directory_uri() . '/css/glossary-page.css',
		array(),
		filemtime( get_template_directory() . '/css/glossary-page.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'oboto_glossary_page_register_assets' );
add_action( 'admin_enqueue_scripts', 'oboto_glossary_page_register_assets' );

function oboto_glossary_page_enqueue_editor_assets() {
	oboto_glossary_page_register_assets();
	wp_enqueue_style( 'glossary-page' );
}
add_action( 'enqueue_block_editor_assets', 'oboto_glossary_page_enqueue_editor_assets' );

function oboto_glossary_page_find_block( $blocks, $block_name ) {
	foreach ( $blocks as $block ) {
		if ( $block_name === $block['blockName'] ) {
			return $block;
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$found = oboto_glossary_page_find_block( $block['innerBlocks'], $block_name );

			if ( $found ) {
				return $found;
			}
		}
	}

	return null;
}

function oboto_glossary_page_get_block_data( $post_id, $block_name ) {
	$post = get_post( $post_id );

	if ( ! $post || ! has_block( $block_name, $post ) ) {
		return null;
	}

	$block = oboto_glossary_page_find_block( parse_blocks( $post->post_content ), $block_name );

	return ( $block && isset( $block['attrs']['data'] ) && is_array( $block['attrs']['data'] ) ) ? $block['attrs']['data'] : null;
}

function oboto_glossary_page_get_glossary( $post_id ) {
	$parent_id = (int) wp_get_post_parent_id( $post_id );

	if ( $parent_id ) {
		return get_post( $parent_id );
	}

	$page = get_page_by_path( 'glossary' );

	return ( $page && (int) $page->ID !== (int) $post_id ) ? $page : null;
}

function oboto_glossary_page_get_entries( $glossary_id ) {
	static $cache = array();

	if ( isset( $cache[ $glossary_id ] ) ) {
		return $cache[ $glossary_id ];
	}

	$data = (array) oboto_glossary_page_get_block_data( $glossary_id, 'oboto/glossary' );

	$taxonomies = ( ! empty( $data['term_sources'] ) && is_array( $data['term_sources'] ) )
		? $data['term_sources']
		: array_map( 'trim', explode( ',', OBOTO_GLOSSARY_DEFAULT_TAXONOMIES ) );

	$exclude_slugs = array_filter(
		array_map(
			'sanitize_title',
			preg_split( '/[\s,]+/', isset( $data['exclude_slugs'] ) ? (string) $data['exclude_slugs'] : '' )
		)
	);

	$cache[ $glossary_id ] = oboto_glossary_collect_terms(
		array(
			'taxonomies'          => $taxonomies,
			'hide_empty'          => ! empty( $data['hide_empty'] ),
			'require_description' => ! empty( $data['require_description'] ),
			'exclude_slugs'       => $exclude_slugs,
		)
	);

	return $cache[ $glossary_id ];
}

function oboto_glossary_page_get_term_pages( $glossary_id ) {
	$pages = get_pages(
		array(
			'parent'      => $glossary_id,
			'post_status' => 'publish',
		)
	);
	$map   = array();

	foreach ( $pages as $page ) {
		$data = oboto_glossary_page_get_block_data( $page->ID, 'oboto/glossary-page' );

		if ( null === $data ) {
			continue;
		}

		$url   = get_permalink( $page );
		$names = array( get_the_title( $page ) );

		foreach ( array( 'lc_category' => 'learning-center-category', 'blog_tag' => 'post_tag' ) as $field => $taxonomy ) {
			$term = ! empty( $data[ $field ] ) ? get_term( (int) $data[ $field ], $taxonomy ) : null;

			if ( $term && ! is_wp_error( $term ) ) {
				$names[] = $term->name;
			}
		}

		foreach ( $names as $name ) {
			$key = strtolower( trim( wp_strip_all_tags( $name ) ) );

			if ( '' !== $key && ! isset( $map[ $key ] ) ) {
				$map[ $key ] = $url;
			}
		}
	}

	return $map;
}

function oboto_glossary_page_get_posts( $post_type, $taxonomy, $term_id, $count = 3 ) {
	$base_args = array(
		'post_type'           => $post_type,
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$posts     = array();

	if ( $term_id ) {
		$posts = get_posts(
			$base_args + array(
				'tax_query' => array(
					array(
						'taxonomy' => $taxonomy,
						'terms'    => (int) $term_id,
					),
				),
			)
		);
	}

	if ( count( $posts ) < $count ) {
		$posts = array_merge(
			$posts,
			get_posts(
				array_merge(
					$base_args,
					array(
						'posts_per_page' => $count - count( $posts ),
						'post__not_in'   => wp_list_pluck( $posts, 'ID' ),
					)
				)
			)
		);
	}

	return $posts;
}

function oboto_glossary_page_get_related_terms( $source_terms, $exclude_names, $glossary_id, $limit = 6 ) {
	if ( empty( $source_terms ) ) {
		return array();
	}

	$tax_query = array( 'relation' => 'OR' );

	foreach ( $source_terms as $term ) {
		$tax_query[] = array(
			'taxonomy' => $term->taxonomy,
			'terms'    => (int) $term->term_id,
		);
	}

	$post_ids = get_posts(
		array(
			'post_type'      => array( 'post', 'learning-center' ),
			'post_status'    => 'publish',
			'posts_per_page' => 300,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'tax_query'      => $tax_query,
		)
	);

	if ( empty( $post_ids ) ) {
		return array();
	}

	$object_terms = wp_get_object_terms(
		$post_ids,
		array( 'post_tag', 'learning-center-category' ),
		array( 'fields' => 'all_with_object_id' )
	);

	if ( is_wp_error( $object_terms ) ) {
		return array();
	}

	$scores = array();

	foreach ( $object_terms as $object_term ) {
		$key = strtolower( trim( $object_term->name ) );

		$scores[ $key ][ $object_term->object_id ] = true;
	}

	$entries = array();

	foreach ( oboto_glossary_page_get_entries( $glossary_id ) as $entry ) {
		$entries[ strtolower( $entry['name'] ) ] = $entry;
	}

	$candidates = array();

	foreach ( $scores as $key => $posts ) {
		if ( ! isset( $entries[ $key ] ) || in_array( $key, $exclude_names, true ) ) {
			continue;
		}

		$candidates[] = array(
			'entry' => $entries[ $key ],
			'score' => count( $posts ),
		);
	}

	usort(
		$candidates,
		function ( $first, $second ) {
			if ( $first['score'] !== $second['score'] ) {
				return $second['score'] - $first['score'];
			}

			if ( $first['entry']['count'] !== $second['entry']['count'] ) {
				return $second['entry']['count'] - $first['entry']['count'];
			}

			return strcasecmp( $first['entry']['name'], $second['entry']['name'] );
		}
	);

	$term_pages   = oboto_glossary_page_get_term_pages( $glossary_id );
	$glossary_url = get_permalink( $glossary_id );
	$related      = array();

	foreach ( array_slice( $candidates, 0, $limit ) as $candidate ) {
		$entry = $candidate['entry'];
		$key   = strtolower( $entry['name'] );

		$related[] = array(
			'name' => $entry['name'],
			'url'  => isset( $term_pages[ $key ] ) ? $term_pages[ $key ] : $glossary_url . '#' . $entry['anchor'],
		);
	}

	return $related;
}
