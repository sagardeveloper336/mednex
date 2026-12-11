<?php
/**
 * Custom meta fields for theme CPTs.
 *
 * @package mednex
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon slugs available in the bundled mednexicon icon font
 * (library/pt-mednex-icon/font/mednexicon.css). Shared with the Elementor
 * icon-picker tab registered in inc/elementor-core.php so both places stay
 * in sync with the font.
 *
 * @return string[]
 */
function mednex_get_service_icon_choices() {
	return array(
		'running-track',
		'rowing-machine',
		'fruits',
		'shower',
		'sport-bag',
		'dumbbell',
		'diet',
		'salad',
		'treadmill',
		'diet-1',
		'running',
		'water-bottle',
		'swedish-wall',
		'muscle',
		'gym',
		'weight',
		'barbell',
		'fitness-step',
		'gloves',
		'gym-1',
		'hand-grip',
		'medal',
		'scale',
		'bench',
		'lockers',
		'bars',
		'running-1',
		'push-up',
		'kettlebell',
		'jumping-rope',
		'juice',
		'heart-rate',
		'no-smoking',
		'punching-ball',
		'push-up-1',
		'shorts',
		'smartwatch',
		'stationary-bike',
		'stopwatch',
		'boxing-gloves',
		'vitamins',
		'vitamins-1',
		'yoga-mat',
		'diet-2',
		'yoga-ball',
		'yoga-ball-1',
		'whistle',
		'wheel',
		'weightlift',
		'diet-3',
	);
}

/**
 * Every icon library the "Icon Library" picker can offer: Font Awesome
 * Regular/Solid/Brands (bundled with Elementor) plus our own mednexicon set.
 * Any other plugin's tab registered on `elementor/icons_manager/additional_tabs`
 * shows up here too, for free.
 *
 * Each tab is either "static" (an `icons` array we can render immediately)
 * or "remote" (a `fetchJson` URL the browser fetches on demand — this is how
 * Elementor itself lists the 1,500+ Font Awesome icons without shipping them
 * all to every page load).
 *
 * @return array<string,array<string,mixed>>
 */
function mednex_get_icon_library_tabs() {
	static $tabs = null;

	if ( null !== $tabs ) {
		return $tabs;
	}

	$tabs = class_exists( '\Elementor\Icons_Manager' ) ? \Elementor\Icons_Manager::get_icon_manager_tabs() : array();

	// Fallback for the (unlikely) case Elementor is inactive: our own tab is
	// normally already present via the `additional_tabs` filter in
	// inc/elementor-core.php, which only fires through Icons_Manager.
	if ( ! isset( $tabs['pt-mednex-icon'] ) ) {
		$tabs['pt-mednex-icon'] = array(
			'name'          => 'pt-mednex-icon',
			'label'         => esc_html__( 'Mednex Special Icons', 'mednex' ),
			'prefix'        => 'mednexicon-',
			'displayPrefix' => 'mednexicon',
			'url'           => get_template_directory_uri() . '/library/pt-mednex-icon/font/mednexicon.css',
			'icons'         => mednex_get_service_icon_choices(),
			'ver'           => '1.0.1',
		);
	}

	return $tabs;
}

/**
 * Register the "Icon Library" meta box on the pt-service CPT edit screen.
 */
function mednex_add_service_icon_meta_box() {
	add_meta_box(
		'mednex-service-icon',
		esc_html__( 'Icon Library', 'mednex' ),
		'mednex_render_service_icon_meta_box',
		'pt-service',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'mednex_add_service_icon_meta_box' );

/**
 * Enqueue every icon library's stylesheet on the pt-service edit screen so
 * the picker's previews render correctly (outside Elementor's own editor,
 * nothing else loads Font Awesome / the mednexicon font in wp-admin).
 *
 * @param string $hook Current admin page hook.
 */
function mednex_service_icon_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'pt-service' !== $screen->post_type ) {
		return;
	}

	$shared_handles = array();

	foreach ( mednex_get_icon_library_tabs() as $key => $tab ) {
		if ( empty( $tab['url'] ) ) {
			continue;
		}

		$deps = array();

		foreach ( (array) ( $tab['enqueue'] ?? array() ) as $shared_url ) {
			if ( ! isset( $shared_handles[ $shared_url ] ) ) {
				$shared_handle                    = 'mednex-icon-admin-shared-' . count( $shared_handles );
				$shared_handles[ $shared_url ]     = $shared_handle;
				wp_register_style( $shared_handle, $shared_url, array(), $tab['ver'] ?? '1.0.0' );
			}

			$deps[] = $shared_handles[ $shared_url ];
		}

		wp_enqueue_style( 'mednex-icon-admin-' . $key, $tab['url'], $deps, $tab['ver'] ?? '1.0.0' );
	}
}
add_action( 'admin_enqueue_scripts', 'mednex_service_icon_admin_assets' );

/**
 * Render the "Icon Library" meta box: a preview tile plus a library switcher
 * and searchable icon grid (Font Awesome Regular/Solid/Brands, mednexicon, and
 * any other registered Elementor icon tab).
 *
 * @param WP_Post $post Current post.
 */
function mednex_render_service_icon_meta_box( $post ) {
	wp_nonce_field( 'mednex_save_service_icon', 'mednex_service_icon_nonce' );

	$tabs            = mednex_get_icon_library_tabs();
	$current_value   = get_post_meta( $post->ID, 'mednex_service_icon', true );
	$current_library = get_post_meta( $post->ID, 'mednex_service_icon_library', true );

	if ( ! $current_library || ! isset( $tabs[ $current_library ] ) ) {
		$current_library = '';
	}
	?>
	<div class="mednex-icon-picker">
		<p class="mednex-icon-picker__preview" style="display:flex; align-items:center; gap:10px;">
			<i id="mednex-icon-preview" class="<?php echo esc_attr( $current_value ); ?>" style="width:1.2em; font-size:28px; text-align:center;"></i>
			<span style="display:flex; flex-direction:column; gap:4px; font-size:13px; line-height:1.4;">
				<button type="button" class="button" id="mednex-icon-toggle"><?php esc_html_e( 'Change Icon', 'mednex' ); ?></button>
				<button type="button" class="button-link" id="mednex-icon-remove"><?php esc_html_e( 'Remove Icon', 'mednex' ); ?></button>
			</span>
		</p>

		<div id="mednex-icon-panel" style="display:none; border:1px solid #dcdcde; padding:10px; margin-top:8px; background:#fff;">
			<p>
				<select id="mednex-icon-library-select" style="width:100%;">
					<option value=""><?php esc_html_e( '— Select Icon Library —', 'mednex' ); ?></option>
					<?php foreach ( $tabs as $key => $tab ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current_library, $key ); ?>>
							<?php echo esc_html( $tab['label'] ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<input type="text" id="mednex-icon-search" placeholder="<?php esc_attr_e( 'Search icons…', 'mednex' ); ?>" style="width:100%;" />
			</p>
			<p class="description" id="mednex-icon-loading" style="display:none;"><?php esc_html_e( 'Loading icons…', 'mednex' ); ?></p>
			<div id="mednex-icon-grid" style="max-height:220px; overflow-y:auto; display:flex; flex-wrap:wrap; gap:6px;"></div>
		</div>

		<input type="hidden" name="mednex_service_icon" id="mednex-icon-value" value="<?php echo esc_attr( $current_value ); ?>" />
		<input type="hidden" name="mednex_service_icon_library" id="mednex-icon-library" value="<?php echo esc_attr( $current_library ); ?>" />
	</div>
	<script>
	( function () {
		var TABS = <?php echo wp_json_encode(
			array_map(
				function ( $tab ) {
					return array(
						'prefix'        => $tab['prefix'] ?? '',
						'displayPrefix' => $tab['displayPrefix'] ?? '',
						'icons'         => isset( $tab['icons'] ) ? array_values( $tab['icons'] ) : null,
						'fetchJson'     => $tab['fetchJson'] ?? null,
					);
				},
				$tabs
			)
		); ?>;

		var cache         = {};
		var toggleBtn     = document.getElementById( 'mednex-icon-toggle' );
		var removeBtn     = document.getElementById( 'mednex-icon-remove' );
		var panel         = document.getElementById( 'mednex-icon-panel' );
		var librarySelect = document.getElementById( 'mednex-icon-library-select' );
		var searchInput   = document.getElementById( 'mednex-icon-search' );
		var grid          = document.getElementById( 'mednex-icon-grid' );
		var loading       = document.getElementById( 'mednex-icon-loading' );
		var preview       = document.getElementById( 'mednex-icon-preview' );
		var valueInput    = document.getElementById( 'mednex-icon-value' );
		var libraryInput  = document.getElementById( 'mednex-icon-library' );

		function iconClass( tab, name ) {
			return ( tab.displayPrefix + ' ' + tab.prefix + name ).trim();
		}

		function selectIcon( libraryKey, name ) {
			var tab = TABS[ libraryKey ];

			if ( ! tab ) {
				return;
			}

			var cls = iconClass( tab, name );

			preview.className  = cls;
			valueInput.value   = cls;
			libraryInput.value = libraryKey;
			panel.style.display = 'none';
		}

		function renderGrid( libraryKey, icons ) {
			var tab = TABS[ libraryKey ];

			grid.innerHTML = '';

			icons.forEach( function ( name ) {
				var tile = document.createElement( 'span' );

				tile.title = name;
				tile.dataset.name = name.toLowerCase();
				tile.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid #dcdcde;border-radius:3px;cursor:pointer;font-size:16px;';
				tile.innerHTML = '<i class="' + iconClass( tab, name ) + '"></i>';
				tile.addEventListener( 'click', function () {
					selectIcon( libraryKey, name );
				} );

				grid.appendChild( tile );
			} );
		}

		function loadLibrary( libraryKey ) {
			var tab = TABS[ libraryKey ];

			grid.innerHTML = '';

			if ( ! tab ) {
				return;
			}

			if ( cache[ libraryKey ] ) {
				renderGrid( libraryKey, cache[ libraryKey ] );
				return;
			}

			if ( tab.icons ) {
				cache[ libraryKey ] = tab.icons;
				renderGrid( libraryKey, tab.icons );
				return;
			}

			if ( tab.fetchJson ) {
				loading.style.display = 'block';

				fetch( tab.fetchJson )
					.then( function ( response ) { return response.json(); } )
					.then( function ( json ) {
						cache[ libraryKey ] = json.icons || [];
						loading.style.display = 'none';
						renderGrid( libraryKey, cache[ libraryKey ] );
					} )
					.catch( function () {
						loading.style.display = 'none';
					} );
			}
		}

		toggleBtn.addEventListener( 'click', function () {
			var opening = 'none' === panel.style.display;

			panel.style.display = opening ? 'block' : 'none';

			if ( opening && librarySelect.value ) {
				loadLibrary( librarySelect.value );
			}
		} );

		removeBtn.addEventListener( 'click', function () {
			preview.className  = '';
			valueInput.value   = '';
			libraryInput.value = '';
		} );

		librarySelect.addEventListener( 'change', function () {
			searchInput.value = '';
			loadLibrary( this.value );
		} );

		searchInput.addEventListener( 'input', function () {
			var term = this.value.toLowerCase();

			Array.prototype.forEach.call( grid.children, function ( tile ) {
				tile.style.display = -1 !== tile.dataset.name.indexOf( term ) ? '' : 'none';
			} );
		} );
	} )();
	</script>
	<?php
}

/**
 * Every social platform the "Team Member Details" meta box offers a URL
 * field for. Shared between the render and save callbacks, and read by
 * mednex_sanitize_team_post_item() to build the `socials` array, so all three
 * stay in sync.
 *
 * @return array<string,string>
 */
function mednex_get_team_social_platforms() {
	return array(
		'facebook'  => esc_html__( 'Facebook', 'mednex' ),
		'twitter'   => esc_html__( 'Twitter / X', 'mednex' ),
		'linkedin'  => esc_html__( 'LinkedIn', 'mednex' ),
		'instagram' => esc_html__( 'Instagram', 'mednex' ),
		'youtube'   => esc_html__( 'YouTube', 'mednex' ),
	);
}

/**
 * Register the "Team Member Details" meta box on the pt-team-member CPT
 * edit screen.
 */
function mednex_add_team_meta_box() {
	add_meta_box(
		'mednex-team-details',
		esc_html__( 'Team Member Details', 'mednex' ),
		'mednex_render_team_meta_box',
		'pt-team-member',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mednex_add_team_meta_box' );

/**
 * Render the "Team Member Details" meta box: designation, contact info,
 * specialization/experience, and one URL field per social platform.
 *
 * @param WP_Post $post Current post.
 */
function mednex_render_team_meta_box( $post ) {
	wp_nonce_field( 'mednex_save_team_details', 'mednex_team_details_nonce' );

	$fields = array(
		'mednex_team_designation'    => array( esc_html__( 'Designation', 'mednex' ), 'text' ),
		'mednex_team_phone'          => array( esc_html__( 'Phone', 'mednex' ), 'text' ),
		'mednex_team_email'          => array( esc_html__( 'Email', 'mednex' ), 'email' ),
		'mednex_team_specialization' => array( esc_html__( 'Specialization', 'mednex' ), 'text' ),
		'mednex_team_experience'     => array( esc_html__( 'Experience', 'mednex' ), 'text' ),
		'mednex_team_description'    => array( esc_html__( 'Description', 'mednex' ), 'textarea' ),
	);
	?>
	<table class="form-table mednex-team-details-fields">
		<tbody>
			<?php foreach ( $fields as $key => $field ) : ?>
				<tr>
					<th><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
					<td>
						<?php if ( 'textarea' === $field[1] ) : ?>
							<textarea
								class="widefat"
								id="<?php echo esc_attr( $key ); ?>"
								name="<?php echo esc_attr( $key ); ?>"
								rows="4"
							><?php echo esc_textarea( get_post_meta( $post->ID, $key, true ) ); ?></textarea>
						<?php else : ?>
							<input
								type="<?php echo esc_attr( $field[1] ); ?>"
								class="widefat"
								id="<?php echo esc_attr( $key ); ?>"
								name="<?php echo esc_attr( $key ); ?>"
								value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>"
							/>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>

			<?php foreach ( mednex_get_team_social_platforms() as $platform => $label ) : ?>
				<?php $meta_key = 'mednex_team_social_' . $platform; ?>
				<tr>
					<th><label for="<?php echo esc_attr( $meta_key ); ?>"><?php echo esc_html( $label ); ?></label></th>
					<td>
						<input
							type="text"
							class="widefat"
							id="<?php echo esc_attr( $meta_key ); ?>"
							name="<?php echo esc_attr( $meta_key ); ?>"
							placeholder="https://"
							value="<?php echo esc_attr( get_post_meta( $post->ID, $meta_key, true ) ); ?>"
						/>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Save the "Team Member Details" meta box values.
 *
 * @param int $post_id Post ID being saved.
 */
function mednex_save_team_meta_box( $post_id ) {
	if ( ! isset( $_POST['mednex_team_details_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mednex_team_details_nonce'] ) ), 'mednex_save_team_details' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( 'mednex_team_designation', 'mednex_team_phone', 'mednex_team_specialization', 'mednex_team_experience' );

	foreach ( $text_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}

	$email = isset( $_POST['mednex_team_email'] ) ? sanitize_email( wp_unslash( $_POST['mednex_team_email'] ) ) : '';

	if ( '' === $email ) {
		delete_post_meta( $post_id, 'mednex_team_email' );
	} else {
		update_post_meta( $post_id, 'mednex_team_email', $email );
	}

	$description = isset( $_POST['mednex_team_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mednex_team_description'] ) ) : '';

	if ( '' === $description ) {
		delete_post_meta( $post_id, 'mednex_team_description' );
	} else {
		update_post_meta( $post_id, 'mednex_team_description', $description );
	}

	foreach ( mednex_get_team_social_platforms() as $platform => $label ) {
		$meta_key = 'mednex_team_social_' . $platform;
		$url      = isset( $_POST[ $meta_key ] ) ? esc_url_raw( wp_unslash( $_POST[ $meta_key ] ) ) : '';

		if ( '' === $url ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $url );
		}
	}
}
add_action( 'save_post_pt-team-member', 'mednex_save_team_meta_box' );

/**
 * Register the "Portfolio Details" meta box on the pt-portfolio CPT edit
 * screen.
 */
function mednex_add_portfolio_meta_box() {
	add_meta_box(
		'mednex-portfolio-details',
		esc_html__( 'Portfolio Details', 'mednex' ),
		'mednex_render_portfolio_meta_box',
		'pt-portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mednex_add_portfolio_meta_box' );

/**
 * Remove the default "Portfolio Category" taxonomy meta box from the
 * pt-portfolio edit screen sidebar — it's rendered inside the "Portfolio
 * Details" box instead, so editors have one place for everything.
 */
function mednex_remove_default_portfolio_category_meta_box() {
	remove_meta_box( 'pt-portfolio-categorydiv', 'pt-portfolio', 'side' );
}
add_action( 'add_meta_boxes_pt-portfolio', 'mednex_remove_default_portfolio_category_meta_box', 20 );

/**
 * Render the "Portfolio Details" meta box: category, project date, client,
 * and address. Category is a checklist against the existing
 * `pt-portfolio-category` taxonomy, saved via wp_set_post_terms() so
 * category archives/links keep working exactly as before.
 *
 * @param WP_Post $post Current post.
 */
function mednex_render_portfolio_meta_box( $post ) {
	wp_nonce_field( 'mednex_save_portfolio_details', 'mednex_portfolio_details_nonce' );

	$terms         = get_terms(
		array(
			'taxonomy'   => 'pt-portfolio-category',
			'hide_empty' => false,
		)
	);
	$terms         = is_wp_error( $terms ) ? array() : $terms;
	$current_terms = wp_get_post_terms( $post->ID, 'pt-portfolio-category' );
	$current_ids   = wp_list_pluck( is_wp_error( $current_terms ) ? array() : $current_terms, 'term_id' );

	$fields = array(
		'mednex_portfolio_date'    => array( esc_html__( 'Date', 'mednex' ), 'date' ),
		'mednex_portfolio_client'  => array( esc_html__( 'Client', 'mednex' ), 'text' ),
		'mednex_portfolio_address' => array( esc_html__( 'Address', 'mednex' ), 'text' ),
	);
	?>
	<table class="form-table mednex-portfolio-details-fields">
		<tbody>
			<tr>
				<th><?php esc_html_e( 'Category', 'mednex' ); ?></th>
				<td>
					<?php if ( empty( $terms ) ) : ?>
						<p class="description">
							<?php
							printf(
								/* translators: %s: link to add a new portfolio category */
								esc_html__( 'No categories yet. %s', 'mednex' ),
								'<a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=pt-portfolio-category&post_type=pt-portfolio' ) ) . '">' . esc_html__( 'Add one', 'mednex' ) . '</a>'
							);
							?>
						</p>
					<?php else : ?>
						<ul class="mednex-portfolio-category-checklist" style="margin:0; max-height:180px; overflow-y:auto;">
							<?php foreach ( $terms as $term ) : ?>
								<li>
									<label>
										<input
											type="checkbox"
											name="mednex_portfolio_category[]"
											value="<?php echo esc_attr( $term->term_id ); ?>"
											<?php checked( in_array( $term->term_id, $current_ids, true ) ); ?>
										/>
										<?php echo esc_html( $term->name ); ?>
									</label>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</td>
			</tr>
			<?php foreach ( $fields as $key => $field ) : ?>
				<tr>
					<th><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field[0] ); ?></label></th>
					<td>
						<input
							type="<?php echo esc_attr( $field[1] ); ?>"
							class="widefat"
							id="<?php echo esc_attr( $key ); ?>"
							name="<?php echo esc_attr( $key ); ?>"
							value="<?php echo esc_attr( get_post_meta( $post->ID, $key, true ) ); ?>"
						/>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Save the "Portfolio Details" meta box values.
 *
 * @param int $post_id Post ID being saved.
 */
function mednex_save_portfolio_meta_box( $post_id ) {
	if ( ! isset( $_POST['mednex_portfolio_details_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mednex_portfolio_details_nonce'] ) ), 'mednex_save_portfolio_details' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( current_user_can( 'assign_terms', $post_id ) ) {
		$category_ids = isset( $_POST['mednex_portfolio_category'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['mednex_portfolio_category'] ) ) : array();

		wp_set_post_terms( $post_id, $category_ids, 'pt-portfolio-category' );
	}

	$date = isset( $_POST['mednex_portfolio_date'] ) ? sanitize_text_field( wp_unslash( $_POST['mednex_portfolio_date'] ) ) : '';

	if ( '' === $date || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		delete_post_meta( $post_id, 'mednex_portfolio_date' );
	} else {
		update_post_meta( $post_id, 'mednex_portfolio_date', $date );
	}

	$text_fields = array( 'mednex_portfolio_client', 'mednex_portfolio_address' );

	foreach ( $text_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_pt-portfolio', 'mednex_save_portfolio_meta_box' );

/**
 * Save the "Icon Library" meta box value.
 *
 * @param int $post_id Post ID being saved.
 */
function mednex_save_service_icon_meta_box( $post_id ) {
	if ( ! isset( $_POST['mednex_service_icon_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mednex_service_icon_nonce'] ) ), 'mednex_save_service_icon' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$library = isset( $_POST['mednex_service_icon_library'] ) ? sanitize_key( wp_unslash( $_POST['mednex_service_icon_library'] ) ) : '';

	if ( ! array_key_exists( $library, mednex_get_icon_library_tabs() ) ) {
		$library = '';
	}

	$icon_value = isset( $_POST['mednex_service_icon'] ) ? sanitize_text_field( wp_unslash( $_POST['mednex_service_icon'] ) ) : '';
	$icon_value = preg_replace( '/[^a-zA-Z0-9\-\s]/', '', $icon_value );

	if ( '' === $library || '' === $icon_value ) {
		delete_post_meta( $post_id, 'mednex_service_icon' );
		delete_post_meta( $post_id, 'mednex_service_icon_library' );
		return;
	}

	update_post_meta( $post_id, 'mednex_service_icon', $icon_value );
	update_post_meta( $post_id, 'mednex_service_icon_library', $library );
}
add_action( 'save_post_pt-service', 'mednex_save_service_icon_meta_box' );
