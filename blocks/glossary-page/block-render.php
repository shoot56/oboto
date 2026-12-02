<?php

/**
 * Block template file: block-render.php
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

$page_id = (int) ( $post_id ? $post_id : get_the_ID() );

$text_field = function ( $field_name ) {
	$value = get_field( $field_name );

	return is_string( $value ) ? trim( $value ) : '';
};

$link_field = function ( $field_name ) {
	$link = get_field( $field_name );

	if ( ! is_array( $link ) || empty( $link['url'] ) || '' === trim( (string) $link['title'] ) ) {
		return null;
	}

	return array(
		'url'    => $link['url'],
		'title'  => trim( $link['title'] ),
		'target' => '_blank' === $link['target'] ? ' target="_blank" rel="noopener"' : '',
	);
};

$used_anchors = array();
$make_anchor  = function ( $label ) use ( &$used_anchors ) {
	$base   = sanitize_title( $label );
	$base   = '' !== $base ? $base : 'section';
	$anchor = $base;
	$suffix = 2;

	while ( isset( $used_anchors[ $anchor ] ) ) {
		$anchor = $base . '-' . $suffix;
		$suffix++;
	}

	$used_anchors[ $anchor ] = true;

	return $anchor;
};

$title        = get_the_title( $page_id );
$alias        = $text_field( 'alias' );
$definition   = $text_field( 'definition' );
$glossary     = oboto_glossary_page_get_glossary( $page_id );
$glossary_url = $glossary ? get_permalink( $glossary ) : '';
$learning_url = get_post_type_archive_link( 'learning-center' );
$blog_url     = get_post_type_archive_link( 'post' );

$sections = array();
$rows     = get_field( 'sections' );

if ( is_array( $rows ) ) {
	foreach ( $rows as $row ) {
		$heading = trim( (string) $row['heading'] );
		$text    = trim( (string) $row['text'] );
		$image   = (int) $row['image'];

		if ( '' === $heading && '' === $text && ! $image ) {
			continue;
		}

		$nav_label = trim( (string) $row['nav_label'] );
		$nav_label = '' !== $nav_label ? $nav_label : $heading;

		$sections[] = array(
			'id'           => $make_anchor( $nav_label ),
			'nav_label'    => $nav_label,
			'heading'      => $heading,
			'text'         => $text,
			'image'        => $image,
			'image_mobile' => (int) $row['image_mobile'],
		);
	}
}

$lc_term  = get_field( 'lc_category' ) ? get_term( (int) get_field( 'lc_category' ), 'learning-center-category' ) : null;
$lc_term  = ( $lc_term && ! is_wp_error( $lc_term ) ) ? $lc_term : null;
$tag_term = get_field( 'blog_tag' ) ? get_term( (int) get_field( 'blog_tag' ), 'post_tag' ) : null;
$tag_term = ( $tag_term && ! is_wp_error( $tag_term ) ) ? $tag_term : null;

$lc_posts   = oboto_glossary_page_get_posts( 'learning-center', 'learning-center-category', $lc_term ? $lc_term->term_id : 0 );
$blog_posts = oboto_glossary_page_get_posts( 'post', 'post_tag', $tag_term ? $tag_term->term_id : 0 );
$lc_title   = $text_field( 'lc_title' );
$blog_title = $text_field( 'blog_title' );
$lc_id      = $make_anchor( 'learning-center' );
$blog_id    = $make_anchor( 'from-the-blog' );

$cta_title = $text_field( 'cta_title' );
$cta_text  = $text_field( 'cta_text' );
$cta_id    = $make_anchor( 'how-obot-helps' );
$cta_items = array();

foreach ( (array) get_field( 'cta_items' ) as $cta_item ) {
	if ( is_array( $cta_item ) && '' !== trim( (string) $cta_item['text'] ) ) {
		$cta_items[] = trim( $cta_item['text'] );
	}
}

$cta_primary   = $link_field( 'cta_primary_link' );
$cta_secondary = $link_field( 'cta_secondary_link' );
$cta_github    = $link_field( 'cta_github_link' );
$side_cta_text = $text_field( 'side_cta_text' );
$side_cta_link = $link_field( 'side_cta_link' );

$toc = array();

foreach ( $sections as $section ) {
	if ( '' !== $section['nav_label'] ) {
		$toc[ $section['id'] ] = $section['nav_label'];
	}
}

if ( ! empty( $lc_posts ) ) {
	$toc[ $lc_id ] = __( 'Learning Center', 'oboto' );
}

if ( ! empty( $blog_posts ) ) {
	$toc[ $blog_id ] = __( 'From the blog', 'oboto' );
}

if ( '' !== $cta_title ) {
	$toc[ $cta_id ] = __( 'How Obot helps', 'oboto' );
}

$related = array();

if ( $glossary ) {
	$source_terms  = array_filter( array( $lc_term, $tag_term ) );
	$exclude_names = array( strtolower( $title ) );

	foreach ( $source_terms as $source_term ) {
		$exclude_names[] = strtolower( $source_term->name );
	}

	$related = oboto_glossary_page_get_related_terms( $source_terms, $exclude_names, $glossary->ID );
}

$diagram_image = function ( $image_id, $mobile_id ) {
	$desktop = wp_get_attachment_image_src( $image_id, 'full' );

	if ( ! $desktop ) {
		return '';
	}

	$image = sprintf(
		'<img class="glossary-page__diagram-image" src="%1$s" width="%2$d" height="%3$d" alt="%4$s" loading="lazy" decoding="async">',
		esc_url( $desktop[0] ),
		(int) $desktop[1],
		(int) $desktop[2],
		esc_attr( trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) )
	);

	$mobile = $mobile_id ? wp_get_attachment_image_src( $mobile_id, 'full' ) : false;

	if ( ! $mobile ) {
		return $image;
	}

	return sprintf(
		'<picture><source media="(max-width: 767px)" srcset="%1$s" width="%2$d" height="%3$d">%4$s</picture>',
		esc_url( $mobile[0] ),
		(int) $mobile[1],
		(int) $mobile[2],
		$image
	);
};

$icon_book   = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2z"></path><path d="M4 19V5M8 7h7"></path></svg>';
$icon_pen    = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"></path><path d="M13 7l4 4"></path></svg>';
$icon_check  = '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 10.5l4 4 8-9"></path></svg>';
$icon_arrow  = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12L12 4M6 4h6v6"></path></svg>';
$icon_github = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 19c-4 1.5-4-2-6-2.5m12 4.5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 00-1.3-3.2 4.2 4.2 0 00-.1-3.2s-1-.3-3.4 1.3a11.6 11.6 0 00-6 0C6.8 2.8 5.8 3.1 5.8 3.1a4.2 4.2 0 00-.1 3.2A4.6 4.6 0 004.4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"></path></svg>';

$render_toc = function ( $modifier ) use ( $toc ) {
	if ( empty( $toc ) ) {
		return;
	}
	?>
	<nav class="glossary-page__box <?php echo esc_attr( $modifier ); ?>" aria-label="<?php esc_attr_e( 'On this page', 'oboto' ); ?>">
		<p class="glossary-page__box-title"><?php esc_html_e( 'On this page', 'oboto' ); ?></p>
		<div class="glossary-page__toc">
			<?php foreach ( $toc as $toc_id => $toc_label ) : ?>
				<a href="#<?php echo esc_attr( $toc_id ); ?>"><?php echo esc_html( $toc_label ); ?></a>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php
};

$render_side_cta = function ( $modifier ) use ( $side_cta_text, $side_cta_link ) {
	if ( '' === $side_cta_text && ! $side_cta_link ) {
		return;
	}
	?>
	<div class="glossary-page__box glossary-page__box--accent <?php echo esc_attr( $modifier ); ?>">
		<?php if ( '' !== $side_cta_text ) : ?>
			<p class="glossary-page__side-text"><?php echo esc_html( $side_cta_text ); ?></p>
		<?php endif; ?>
		<?php if ( $side_cta_link ) : ?>
			<a class="glossary-page__side-button" href="<?php echo esc_url( $side_cta_link['url'] ); ?>"<?php echo $side_cta_link['target']; ?>><?php echo esc_html( $side_cta_link['title'] ); ?></a>
		<?php endif; ?>
	</div>
	<?php
};
?>

<div <?php echo get_block_wrapper_attributes( array( 'class' => 'glossary-page' ) ); ?>>
	<nav class="glossary-page__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'oboto' ); ?>">
		<?php if ( $learning_url ) : ?>
			<a href="<?php echo esc_url( $learning_url ); ?>"><?php esc_html_e( 'Learning Center', 'oboto' ); ?></a>
			<span aria-hidden="true">/</span>
		<?php endif; ?>
		<?php if ( $glossary ) : ?>
			<a href="<?php echo esc_url( $glossary_url ); ?>"><?php echo esc_html( get_the_title( $glossary ) ); ?></a>
			<span aria-hidden="true">/</span>
		<?php endif; ?>
		<span class="glossary-page__breadcrumbs-current" aria-current="page"><?php echo esc_html( $title ); ?></span>
	</nav>

	<div class="glossary-page__layout">
		<article class="glossary-page__main">
			<p class="glossary-page__eyebrow"><?php esc_html_e( 'Glossary', 'oboto' ); ?></p>
			<h1 class="glossary-page__title"><?php echo esc_html( $title ); ?></h1>

			<?php if ( '' !== $alias ) : ?>
				<p class="glossary-page__alias"><?php echo esc_html( $alias ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $definition ) : ?>
				<div class="glossary-page__definition">
					<p class="glossary-page__definition-label"><?php esc_html_e( 'Definition', 'oboto' ); ?></p>
					<p class="glossary-page__definition-text"><?php echo esc_html( $definition ); ?></p>
				</div>
			<?php endif; ?>

			<?php $render_toc( 'glossary-page__inline glossary-page__inline--toc' ); ?>

			<?php foreach ( $sections as $section ) : ?>
				<section class="glossary-page__section" id="<?php echo esc_attr( $section['id'] ); ?>">
					<?php if ( '' !== $section['heading'] ) : ?>
						<h2 class="glossary-page__heading"><?php echo esc_html( $section['heading'] ); ?></h2>
					<?php endif; ?>

					<?php if ( '' !== $section['text'] ) : ?>
						<div class="glossary-page__text"><?php echo wp_kses_post( wpautop( $section['text'] ) ); ?></div>
					<?php endif; ?>

					<?php if ( $section['image'] ) : ?>
						<div class="glossary-page__diagram"><?php echo $diagram_image( $section['image'], $section['image_mobile'] ); ?></div>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>

			<?php $render_side_cta( 'glossary-page__inline glossary-page__inline--cta' ); ?>

			<?php if ( ! empty( $lc_posts ) ) : ?>
				<section class="glossary-page__learn" id="<?php echo esc_attr( $lc_id ); ?>">
					<p class="glossary-page__label"><?php echo $icon_book; ?><?php esc_html_e( 'Learning Center', 'oboto' ); ?></p>
					<div class="glossary-page__section-head">
						<?php if ( '' !== $lc_title ) : ?>
							<h2 class="glossary-page__heading"><?php echo esc_html( $lc_title ); ?></h2>
						<?php endif; ?>
						<?php if ( $learning_url ) : ?>
							<a class="glossary-page__more" href="<?php echo esc_url( $learning_url ); ?>"><?php esc_html_e( 'All Learning Center articles →', 'oboto' ); ?></a>
						<?php endif; ?>
					</div>
					<ol class="glossary-page__articles">
						<?php foreach ( $lc_posts as $index => $lc_post ) : ?>
							<li>
								<a class="glossary-page__article" href="<?php echo esc_url( get_permalink( $lc_post ) ); ?>">
									<span class="glossary-page__article-title">
										<span class="glossary-page__article-number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
										<span><?php echo esc_html( get_the_title( $lc_post ) ); ?></span>
									</span>
									<span class="glossary-page__article-more"><?php esc_html_e( 'Read article →', 'oboto' ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $blog_posts ) ) : ?>
				<section class="glossary-page__blog" id="<?php echo esc_attr( $blog_id ); ?>">
					<p class="glossary-page__label"><?php echo $icon_pen; ?><?php esc_html_e( 'From the blog', 'oboto' ); ?></p>
					<div class="glossary-page__section-head">
						<?php if ( '' !== $blog_title ) : ?>
							<h2 class="glossary-page__heading"><?php echo esc_html( $blog_title ); ?></h2>
						<?php endif; ?>
						<?php if ( $blog_url ) : ?>
							<a class="glossary-page__more" href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'View all posts →', 'oboto' ); ?></a>
						<?php endif; ?>
					</div>
					<div class="glossary-page__posts">
						<?php foreach ( $blog_posts as $blog_post ) : ?>
							<a class="glossary-page__post" href="<?php echo esc_url( get_permalink( $blog_post ) ); ?>">
								<span class="glossary-page__post-label"><?php esc_html_e( 'Blog', 'oboto' ); ?></span>
								<span class="glossary-page__post-title"><?php echo esc_html( get_the_title( $blog_post ) ); ?></span>
								<span class="glossary-page__post-more"><?php esc_html_e( 'Read post →', 'oboto' ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( '' !== $cta_title ) : ?>
				<section class="glossary-page__cta" id="<?php echo esc_attr( $cta_id ); ?>">
					<p class="glossary-page__eyebrow glossary-page__eyebrow--soft"><?php esc_html_e( 'How Obot helps', 'oboto' ); ?></p>
					<h2 class="glossary-page__cta-title"><?php echo esc_html( $cta_title ); ?></h2>

					<?php if ( '' !== $cta_text ) : ?>
						<p class="glossary-page__cta-text"><?php echo esc_html( $cta_text ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $cta_items ) ) : ?>
						<ul class="glossary-page__cta-list">
							<?php foreach ( $cta_items as $cta_item ) : ?>
								<li><?php echo $icon_check; ?><span><?php echo esc_html( $cta_item ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $cta_primary || $cta_secondary || $cta_github ) : ?>
						<div class="glossary-page__cta-actions">
							<?php if ( $cta_primary ) : ?>
								<a class="glossary-page__button glossary-page__button--primary" href="<?php echo esc_url( $cta_primary['url'] ); ?>"<?php echo $cta_primary['target']; ?>>
									<?php echo esc_html( $cta_primary['title'] ); ?>
									<span class="glossary-page__button-icon"><?php echo $icon_arrow; ?></span>
								</a>
							<?php endif; ?>
							<?php if ( $cta_secondary ) : ?>
								<a class="glossary-page__button" href="<?php echo esc_url( $cta_secondary['url'] ); ?>"<?php echo $cta_secondary['target']; ?>><?php echo esc_html( $cta_secondary['title'] ); ?></a>
							<?php endif; ?>
							<?php if ( $cta_github ) : ?>
								<a class="glossary-page__button" href="<?php echo esc_url( $cta_github['url'] ); ?>"<?php echo $cta_github['target']; ?>>
									<?php echo $icon_github; ?>
									<?php echo esc_html( $cta_github['title'] ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</section>
			<?php endif; ?>
		</article>

		<aside class="glossary-page__aside" aria-label="<?php esc_attr_e( 'Related', 'oboto' ); ?>">
			<?php $render_toc( 'glossary-page__side-only' ); ?>

			<?php if ( ! empty( $related ) ) : ?>
				<div class="glossary-page__box">
					<p class="glossary-page__box-title"><?php esc_html_e( 'Related terms', 'oboto' ); ?></p>
					<div class="glossary-page__chips">
						<?php foreach ( $related as $related_term ) : ?>
							<a href="<?php echo esc_url( $related_term['url'] ); ?>"><?php echo esc_html( $related_term['name'] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php $render_side_cta( 'glossary-page__side-only' ); ?>

			<?php if ( $glossary ) : ?>
				<a class="glossary-page__back" href="<?php echo esc_url( $glossary_url ); ?>"><?php esc_html_e( '← Back to the full glossary', 'oboto' ); ?></a>
			<?php endif; ?>
		</aside>
	</div>

	<?php if ( '' !== $definition && ! $is_preview ) : ?>
		<?php
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'DefinedTerm',
			'name'        => $title,
			'description' => $definition,
			'url'         => get_permalink( $page_id ),
		);

		if ( $glossary ) {
			$schema['inDefinedTermSet'] = array(
				'@type' => 'DefinedTermSet',
				'name'  => get_the_title( $glossary ),
				'url'   => $glossary_url,
			);
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
	<?php endif; ?>
</div>
