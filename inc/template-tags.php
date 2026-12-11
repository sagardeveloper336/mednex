<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'mednex_meta_icon' ) ) :
	/**
	 * Returns the inline SVG icon used by the post meta card.
	 *
	 * @param string $name One of date, author, tag, comment.
	 * @return string
	 */
	function mednex_meta_icon( $name ) {
		$icons = array(
			'date'    => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/>',
			'author'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'tag'     => '<path d="M12 3H5a2 2 0 0 0-2 2v7l9 9 9-9-9-9Z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
			'comment' => '<path d="M21 12a8 8 0 0 1-8 8H8l-5 3 1.5-5A8 8 0 1 1 21 12Z"/>',
		);

		if ( empty( $icons[ $name ] ) ) {
			return '';
		}

		return '<span class="pt-meta-icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $icons[ $name ] . '</svg></span>';
	}
endif;

if ( ! function_exists( 'mednex_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function mednex_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>';

		echo '<span class="pt-blog-meta posted-on">' . mednex_meta_icon( 'date' ) . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mednex_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function mednex_posted_by() {
		$byline = '<span class="byline-prefix">' . esc_html_x( 'by', 'post author', 'mednex' ) . '<a class="pt-admin" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';

		echo '<span class="pt-blog-meta byline">' . mednex_meta_icon( 'author' ) . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'mednex_entry_category' ) ) :
	/**
	 * Prints the post's category list as a linked badge.
	 */
	function mednex_entry_category() {
		if ( 'post' !== get_post_type() ) {
			return;
		}

		/* translators: used between list items, there is a space after the comma */
		$categories_list = get_the_category_list( esc_html__( ', ', 'mednex' ) );
		if ( $categories_list ) {
			echo '<span class="pt-blog-meta cat-links">' . mednex_meta_icon( 'tag' ) . wp_kses_post( $categories_list ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
endif;

if ( ! function_exists( 'mednex_comment_count' ) ) :
	/**
	 * Prints a linked comment count for the current post.
	 */
	function mednex_comment_count() {
		if ( post_password_required() || ( ! comments_open() && ! get_comments_number() ) ) {
			return;
		}

		echo '<span class="pt-blog-meta comments-count">' . mednex_meta_icon( 'comment' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		comments_popup_link(
			esc_html__( '0 Comments', 'mednex' ),
			esc_html__( '1 Comment', 'mednex' ),
			esc_html__( '% Comments', 'mednex' )
		);
		echo '</span>';
	}
endif;

if ( ! function_exists( 'mednex_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the tags and comments.
	 */
	function mednex_entry_footer() {
		// Hide tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'mednex' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'mednex' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'mednex' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'mednex_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function mednex_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		$show_date_badge = 'post' === get_post_type();
		?>
		<div class="pt-img-wrapper">
			<div class="post-thumbnail">
				<?php if ( is_singular() ) : ?>
					<?php the_post_thumbnail(); ?>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php
							the_post_thumbnail(
								'post-thumbnail',
								array(
									'alt' => the_title_attribute(
										array(
											'echo' => false,
										)
									),
								)
							);
						?>
					</a>
				<?php endif; ?>

				<?php if ( $show_date_badge ) : ?>
					<div class="entry-date-badge">
						<span class="entry-date-day"><?php echo esc_html( get_the_date( 'j' ) ); ?></span>
						<span class="entry-date-month"><?php echo esc_html( get_the_date( 'M' ) ); ?></span>
					</div><!-- .entry-date-badge -->
				<?php endif; ?>
			</div><!-- .post-thumbnail -->
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'mednex_nav_arrow_icon' ) ) :
	/**
	 * Returns the diamond arrow icon markup used in single post prev/next navigation.
	 *
	 * @param string $direction 'prev' or 'next'.
	 * @return string
	 */
	function mednex_nav_arrow_icon( $direction ) {
		$path = 'prev' === $direction
			? 'M15 8H1M1 8L7 2M1 8L7 14'
			: 'M1 8H15M15 8L9 2M15 8L9 14';

		return '<span class="nav-arrow"><span class="nav-arrow-icon"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="' . esc_attr( $path ) . '" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></span>';
	}
endif;

if ( ! function_exists( 'mednex_get_titlebar_data' ) ) :
	/**
	 * Works out the title/subtitle text for the current request.
	 *
	 * Shared by the default titlebar fallback (template-parts/titlebar-default.php)
	 * and the Page Title Elementor widget (inc/elementor/header-footer/page-title-element.php)
	 * so both stay in sync.
	 *
	 * @return array{title:string,subtitle:string}
	 */
	function mednex_get_titlebar_data() {
		$title    = '';
		$subtitle = '';

		if ( is_home() ) {
			$page_for_posts = (int) get_option( 'page_for_posts' );
			$title          = $page_for_posts ? get_the_title( $page_for_posts ) : esc_html__( 'Blog', 'mednex' );
		} elseif ( is_singular() ) {
			$title     = get_the_title();
			$post_type = get_post_type();

			if ( $post_type && ! in_array( $post_type, array( 'post', 'page' ), true ) ) {
				$post_type_object = get_post_type_object( $post_type );
				if ( $post_type_object ) {
					$subtitle = $post_type_object->labels->singular_name;
				}
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$title = single_term_title( '', false );
		} elseif ( is_author() ) {
			$title = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
		} elseif ( is_post_type_archive() ) {
			$title = post_type_archive_title( '', false );
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$title = sprintf( esc_html__( 'Search Results for: %s', 'mednex' ), get_search_query() );
		} elseif ( is_404() ) {
			$title = esc_html__( 'Page Not Found', 'mednex' );
		} elseif ( is_archive() ) {
			$title = esc_html__( 'Archives', 'mednex' );
		} else {
			$title = get_the_title();
		}

		return array(
			'title'    => $title,
			'subtitle' => $subtitle,
		);
	}
endif;

if ( ! function_exists( 'mednex_render_breadcrumb_trail' ) ) :
	/**
	 * Prints the theme's built-in breadcrumb trail: Home > Archive/Category > Current.
	 *
	 * Shared by the default titlebar fallback (template-parts/titlebar-default.php)
	 * and the Breadcrumb Elementor widget (inc/elementor/header-footer/breadcrumb-element.php).
	 *
	 * @param string $home_label Label for the home link.
	 * @param string $separator  Separator between crumbs.
	 */
	function mednex_render_breadcrumb_trail( $home_label = '', $separator = '/' ) {
		if ( is_front_page() ) {
			return;
		}

		$home_label = '' !== $home_label ? $home_label : esc_html__( 'Home', 'mednex' );

		$crumbs   = array();
		$crumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( $home_label ) . '</a>';

		if ( is_category() || is_tag() || is_tax() ) {
			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html( single_term_title( '', false ) ) . '</span>';
		} elseif ( is_singular() ) {
			$post_type = get_post_type();

			if ( $post_type && ! in_array( $post_type, array( 'post', 'page' ), true ) ) {
				$post_type_object = get_post_type_object( $post_type );
				if ( $post_type_object && ! empty( $post_type_object->has_archive ) ) {
					$crumbs[] = '<a href="' . esc_url( get_post_type_archive_link( $post_type ) ) . '">' . esc_html( $post_type_object->labels->name ) . '</a>';
				}
			} elseif ( 'post' === $post_type ) {
				$categories = get_the_category();
				if ( ! empty( $categories ) ) {
					$crumbs[] = '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
				}
			}

			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html( get_the_title() ) . '</span>';
		} elseif ( is_post_type_archive() ) {
			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html( post_type_archive_title( '', false ) ) . '</span>';
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html( sprintf( __( 'Search Results for: %s', 'mednex' ), get_search_query() ) ) . '</span>';
		} elseif ( is_404() ) {
			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html__( 'Page Not Found', 'mednex' ) . '</span>';
		} elseif ( is_home() && ! is_front_page() ) {
			$crumbs[] = '<span class="mednex-hf-breadcrumb-current">' . esc_html__( 'Blog', 'mednex' ) . '</span>';
		}

		echo wp_kses_post( implode( ' <span class="mednex-hf-breadcrumb-sep">' . esc_html( $separator ) . '</span> ', $crumbs ) );
	}
endif;

if ( ! function_exists( 'mednex_related_posts' ) ) :
	/**
	 * Prints up to 3 other posts sharing the current post's first category.
	 */
	function mednex_related_posts() {
		if ( 'post' !== get_post_type() ) {
			return;
		}

		$categories = get_the_category();
		if ( empty( $categories ) ) {
			return;
		}

		$related = new WP_Query(
			array(
				'category__in'        => array( $categories[0]->term_id ),
				'post__not_in'        => array( get_the_ID() ),
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);

		if ( ! $related->have_posts() ) {
			return;
		}
		?>
		<div class="entry-related-posts">
			<h2 class="entry-related-posts-title"><?php esc_html_e( 'Related Posts', 'mednex' ); ?></h2>

			<div class="entry-related-posts-grid">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					?>
					<article class="entry-related-post">
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="entry-related-post-thumbnail" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'post-thumbnail' ); ?>
							</a>
						<?php endif; ?>
						<h3 class="entry-related-post-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<span class="entry-related-post-date"><?php echo esc_html( get_the_date() ); ?></span>
					</article>
					<?php
				endwhile;
				?>
			</div><!-- .entry-related-posts-grid -->
		</div><!-- .entry-related-posts -->
		<?php
		wp_reset_postdata();
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;
