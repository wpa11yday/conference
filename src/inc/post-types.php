<?php
/**
 * Post type functions.
 *
 * @package wpcsp
 */

register_deactivation_hook( PLUGIN_FILE_URL, 'flush_rewrite_rules' );
register_activation_hook( PLUGIN_FILE_URL, 'wpcs_flush_rewrites' );
/**
 * Flush rewrite rules on activation.
 */
function wpcs_flush_rewrites() {
	// call your CPT registration function here (it should also be hooked into 'init').
	wpcs_register_post_types();
	flush_rewrite_rules(); // phpcs:ignore WordPressVIPMinimum.Functions.RestrictedFunctions.flush_rewrite_rules_flush_rewrite_rules
}

/**
 * Redirect low level sponsors singular pages.
 *
 * @return void
 */
function wpcs_redirect_sponsors() {
	if ( is_singular( 'wpcsp_sponsor' ) ) {
		if ( has_term( 'micro', 'wpcsp_sponsor_level' ) ) {
			wp_safe_redirect( get_option( 'wpcsp_field_sponsors_page_url', home_url() ) );
			exit;
		}
	}
}
add_action( 'template_redirect', 'wpcs_redirect_sponsors' );

add_action( 'init', 'wpcs_register_post_types' );
/**
 * Registers the custom post types, runs during init.
 *
 * @return void
 */
function wpcs_register_post_types() {
	// Speaker post type labels.
	$speakerlabels = array(
		'name'               => __( 'People', 'wpa-conference' ),
		'singular_name'      => __( 'Person', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Person', 'wpa-conference' ),
		'edit'               => __( 'Edit', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Person', 'wpa-conference' ),
		'new_item'           => __( 'New Person', 'wpa-conference' ),
		'view'               => __( 'View Person', 'wpa-conference' ),
		'view_item'          => __( 'View Person', 'wpa-conference' ),
		'search_items'       => __( 'Search People', 'wpa-conference' ),
		'not_found'          => __( 'No people found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No people found in Trash', 'wpa-conference' ),
		'parent_item_colon'  => __( 'Parent Person:', 'wpa-conference' ),
	);

	// Register speaker post type.
	register_post_type(
		'wpcsp_speaker',
		array(
			'labels'             => $speakerlabels,
			'rewrite'            => array( 'slug' => 'people' ),
			'supports'           => array( 'title', 'editor', 'revisions', 'thumbnail', 'page-attributes', 'excerpt' ),
			'menu_position'      => 20,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'can_export'         => true,
			'capability_type'    => 'post',
			'hierarchical'       => false,
			'query_var'          => true,
			'menu_icon'          => 'dashicons-groups',
			'show_in_rest'       => true,
			'rest_base'          => 'people',
			'has_archive'        => false,
		)
	);

	// Sponsor post type labels.
	$spnsorlabels = array(
		'name'               => __( 'Sponsors', 'wpa-conference' ),
		'singular_name'      => __( 'Sponsor', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Sponsor', 'wpa-conference' ),
		'edit'               => __( 'Edit', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Sponsor', 'wpa-conference' ),
		'new_item'           => __( 'New Sponsor', 'wpa-conference' ),
		'view'               => __( 'View Sponsor', 'wpa-conference' ),
		'view_item'          => __( 'View Sponsor', 'wpa-conference' ),
		'search_items'       => __( 'Search Sponsors', 'wpa-conference' ),
		'not_found'          => __( 'No sponsors found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No sponsors found in Trash', 'wpa-conference' ),
		'parent_item_colon'  => __( 'Parent Sponsor:', 'wpa-conference' ),
	);

	// Register sponsor post type.
	register_post_type(
		'wpcsp_sponsor',
		array(
			'labels'          => $spnsorlabels,
			'rewrite'         => array(
				'slug'       => 'sponsors',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'revisions', 'thumbnail' ),
			'menu_position'   => 21,
			'public'          => true,
			'show_ui'         => true,
			'can_export'      => true,
			'capability_type' => 'post',
			'hierarchical'    => false,
			'query_var'       => true,
			'menu_icon'       => 'dashicons-heart',
			'show_in_rest'    => true,
			'rest_base'       => 'sponsors',
		)
	);

	// Donor post type labels.
	$donorlabels = array(
		'name'               => __( 'Donors', 'wpa-conference' ),
		'singular_name'      => __( 'Donor', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Donor', 'wpa-conference' ),
		'edit'               => __( 'Edit', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Donor', 'wpa-conference' ),
		'new_item'           => __( 'New Donor', 'wpa-conference' ),
		'view'               => __( 'View Donor', 'wpa-conference' ),
		'view_item'          => __( 'View Donor', 'wpa-conference' ),
		'search_items'       => __( 'Search Donors', 'wpa-conference' ),
		'not_found'          => __( 'No Donors found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No Donors found in Trash', 'wpa-conference' ),
		'parent_item_colon'  => __( 'Parent Donor:', 'wpa-conference' ),
	);

	// Register donor post type.
	register_post_type(
		'wpcsp_donor',
		array(
			'labels'             => $donorlabels,
			'rewrite'            => array(
				'slug'       => 'donors',
				'with_front' => false,
			),
			'supports'           => array( 'title' ),
			'menu_position'      => 21,
			'public'             => true,
			'show_ui'            => true,
			'can_export'         => true,
			'capability_type'    => 'post',
			'hierarchical'       => false,
			'query_var'          => true,
			'menu_icon'          => 'dashicons-money',
			'show_in_rest'       => true,
			'rest_base'          => 'donors',
			'publicly_queryable' => false,
			'has_archive'        => false,
		)
	);

	// Session post type labels.
	$sessionlabels = array(
		'name'               => __( 'Sessions', 'wpa-conference' ),
		'singular_name'      => __( 'Session', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Session', 'wpa-conference' ),
		'edit'               => __( 'Edit', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Session', 'wpa-conference' ),
		'new_item'           => __( 'New Session', 'wpa-conference' ),
		'view'               => __( 'View Session', 'wpa-conference' ),
		'view_item'          => __( 'View Session', 'wpa-conference' ),
		'search_items'       => __( 'Search Sessions', 'wpa-conference' ),
		'not_found'          => __( 'No sessions found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No sessions found in Trash', 'wpa-conference' ),
		'parent_item_colon'  => __( 'Parent Session:', 'wpa-conference' ),
	);

	// Register session post type.
	register_post_type(
		'wpcs_session',
		array(
			'labels'          => $sessionlabels,
			'rewrite'         => array(
				'slug'       => 'sessions',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'author', 'revisions', 'thumbnail', 'custom-fields' ),
			'menu_position'   => 21,
			'public'          => true,
			'show_ui'         => true,
			'can_export'      => true,
			'capability_type' => 'post',
			'hierarchical'    => false,
			'query_var'       => true,
			'menu_icon'       => 'dashicons-schedule',
			'show_in_rest'    => false,
			'rest_base'       => 'sessions',
		)
	);

	$contentlabels = array(
		'name'               => __( 'Content Drafts', 'wpa-conference' ),
		'singular_name'      => __( 'Content Draft', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Content Draft', 'wpa-conference' ),
		'edit'               => __( 'Edit Draft', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Content Draft', 'wpa-conference' ),
		'new_item'           => __( 'New Draft', 'wpa-conference' ),
		'view'               => __( 'View Draft', 'wpa-conference' ),
		'view_item'          => __( 'View Draft', 'wpa-conference' ),
		'search_items'       => __( 'Search Content Drafts', 'wpa-conference' ),
		'not_found'          => __( 'No drafts found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No drafts found in Trash', 'wpa-conference' ),
		'parent_item_colon'  => __( 'Parent Draft:', 'wpa-conference' ),
	);

	// Register drafts post type.
	register_post_type(
		'wpcs_drafts',
		array(
			'labels'          => $contentlabels,
			'rewrite'         => array(
				'slug'       => 'drafts',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'author', 'revisions', 'thumbnail', 'custom-fields' ),
			'menu_position'   => 22,
			'public'          => false,
			'show_ui'         => true,
			'can_export'      => true,
			'capability_type' => 'post',
			'hierarchical'    => false,
			'query_var'       => true,
			'menu_icon'       => 'dashicons-edit',
			'show_in_rest'    => true,
			'rest_base'       => 'drafts',
		)
	);

	// Media Partner post type labels.
	$mediapartnerslabels = array(
		'name'               => __( 'Media Partners', 'wpa-conference' ),
		'singular_name'      => __( 'Media Partner', 'wpa-conference' ),
		'add_new'            => __( 'Add New', 'wpa-conference' ),
		'add_new_item'       => __( 'Create New Media Partner', 'wpa-conference' ),
		'edit'               => __( 'Edit', 'wpa-conference' ),
		'edit_item'          => __( 'Edit Media Partner', 'wpa-conference' ),
		'new_item'           => __( 'New Media Partner', 'wpa-conference' ),
		'view'               => __( 'View Media Partner', 'wpa-conference' ),
		'view_item'          => __( 'View Media Partner', 'wpa-conference' ),
		'search_items'       => __( 'Search Media Partners', 'wpa-conference' ),
		'not_found'          => __( 'No Media Partners found', 'wpa-conference' ),
		'not_found_in_trash' => __( 'No Media Partners found in Trash', 'wpa-conference' ),
	);

	// Media Partner sponsor post type.
	register_post_type(
		'wpcsp_media_partner',
		array(
			'labels'          => $mediapartnerslabels,
			'rewrite'         => array(
				'slug'       => 'media-partner',
				'with_front' => false,
			),
			'supports'        => array( 'title', 'editor', 'revisions', 'thumbnail' ),
			'menu_position'   => 23,
			'public'          => true,
			'show_ui'         => true,
			'can_export'      => true,
			'capability_type' => 'post',
			'hierarchical'    => false,
			'query_var'       => true,
			'menu_icon'       => 'dashicons-networking',
			'show_in_rest'    => true,
			'rest_base'       => 'media-partner',
		)
	);
}

add_action( 'gettext', 'wpcs_change_title_text' );
/**
 * Change CPT title text.
 *
 * @param  string $translation The title.
 * @return string
 */
function wpcs_change_title_text( $translation ) {
	global $post;
	if ( isset( $post ) ) {
		switch ( $post->post_type ) {
			case 'wpcs_session':
				if ( 'Add title' === $translation ) {
					return 'Session Title';
				}
				break;
		}
	}
	return $translation;
}

add_action( 'dashboard_glance_items', 'wpcs_cpt_at_glance' );
/**
 * Add CPTs to Dashboad At A Glance Metabox.
 *
 * @return void
 */
function wpcs_cpt_at_glance() {
	$args       = array(
		'public'   => true,
		'_builtin' => false,
	);
	$output     = '';
	$post_types = get_post_types( $args, 'object', 'and' );
	foreach ( $post_types as $post_type ) {
		$num_posts = wp_count_posts( $post_type->name );
		$num       = number_format_i18n( $num_posts->publish );
		$text      = intval( $num_posts->publish ) > 1 ? $post_type->labels->name : $post_type->labels->singular_name;
		if ( current_user_can( 'edit_posts' ) ) {
			$output = '<a href="edit.php?post_type=' . esc_attr( $post_type->name ) . '">' . esc_html( $num ) . ' ' . esc_html( $text ) . '</a>';
			echo wp_kses_post( '<li class="post-count ' . esc_attr( $post_type->name ) . '-count">' . $output . '</li>' );
		} else {
			$output = '<span>' . esc_html( $num ) . ' ' . esc_html( $text ) . '</span>';
			echo wp_kses_post( '<li class="post-count ' . esc_attr( $post_type->name ) . '-count">' . $output . '</li>' );
		}
	}
}

add_filter( 'single_template', 'wpcs_set_single_session_template' );
/**
 * Add page templates
 *
 * @param  string $single_template The template path.
 * @return string
 */
function wpcs_set_single_session_template( $single_template ) {
	global $post;

	if ( 'wpcs_session' === $post->post_type ) {
		$single_template = WPCS_DIR . '/templates/session-template.php';
	}

	return $single_template;
}


add_action( 'gettext', 'wpcsp_change_title_text' );
/**
 * Change CPT title text
 *
 * @param  string $translation Title text.
 * @return string
 */
function wpcsp_change_title_text( $translation ) {
	global $post;
	if ( isset( $post ) ) {
		switch ( $post->post_type ) {
			case 'wpcsp_speaker':
				if ( 'Add title' === $translation ) {
					return 'Speaker Full Name';
				}
				break;
			case 'wpcsp_sponsor':
				if ( 'Add title' === $translation ) {
					return 'Sponsoring Company Name';
				}
				break;
		}
	}
	return $translation;
}

add_filter( 'single_template', 'wpcsp_set_single_template' );
/**
 * Add page templates
 *
 * @param  string $single_template The template path.
 * @return string
 */
function wpcsp_set_single_template( $single_template ) {
	global $post;

	if ( 'wpcsp_speaker' === $post->post_type ) {
		$single_template = WPCS_DIR . '/templates/speaker-template.php';
	}
	if ( 'wpcsp_sponsor' === $post->post_type ) {
		$single_template = WPCS_DIR . '/templates/sponsor-template.php';
	}
	if ( 'wpcsp_media_partner' === $post->post_type ) {
		$single_template = WPCS_DIR . '/templates/media-partner-template.php';
	}
	return $single_template;
}

/**
 * Disable Gutenberg for simple content types.
 *
 * @param bool   $current_status Existing editor status.
 * @param string $post_type Post type being tested.
 *
 * @return bool
 */
function wpcs_disable_gutenberg( $current_status, $post_type ) {
	$post_types = array( 'wpcsp_speaker', 'wpcsp_sponsor', 'wpcsp_donor' );
	if ( in_array( $post_type, $post_types, true ) ) {
		return false;
	}

	return $current_status;
}
add_filter( 'use_block_editor_for_post_type', 'wpcs_disable_gutenberg', 10, 2 );

/**
 * Add custom box to Quick Edit.
 *
 * @param string $field_name Field name.
 */
function wpad_add_custom_quick_edit( $field_name ) {
	if ( 'conference_session_video' === $field_name ) {
		?>
		<fieldset class="inline-edit-col-right">
			<div class="inline-edit-col">
				<label id="edit_youtube_id"><span class="title"><?php esc_html_e( 'YouTube ID', 'wpa-conference' ); ?></span></label>
				<input class="widefat" type="text" id="edit_youtube_id" name="wpad_youtube_id" value="">
			</div>
		</fieldset>
		<?php
	}
	if ( 'conference_session_asl' === $field_name ) {
		?>
		<fieldset class="inline-edit-col-right">
			<div class="inline-edit-col">
				<label id="edit_asl_id"><span class="title"><?php esc_html_e( 'ASL ID', 'wpa-conference' ); ?></span></label>
				<input class="widefat" type="text" id="edit_asl_id" name="wpad_asl_id" value="">
			</div>
		</fieldset>
		<?php
	}
}
add_action( 'quick_edit_custom_box', 'wpad_add_custom_quick_edit', 10, 1 );

/**
 * Save custom quick edit fields.
 *
 * @param int     $post_id ID for current post.
 * @param WP_Post $post Post object.
 */
function wpad_save_custom_quick_edit( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'revision' === $post->post_type ) {
		return;
	}

	if ( empty( $_POST['_inline_edit'] ) ) {
		return;
	}
	if ( check_ajax_referer( 'inlineeditnonce', '_inline_edit' ) ) {
		if ( isset( $_POST['wpad_youtube_id'] ) ) {
			update_post_meta( $post_id, '_wpcs_youtube_id', sanitize_text_field( $_POST['wpad_youtube_id'] ) );
		}
		if ( isset( $_POST['wpad_asl_id'] ) ) {
			update_post_meta( $post_id, '_wpcs_asl_id', sanitize_text_field( $_POST['wpad_asl_id'] ) );
		}
	}
}
add_action( 'save_post', 'wpad_save_custom_quick_edit', 10, 2 );

/**
 * Enqueue custom scripts for saving quick edit fields.
 *
 * @param string $hook Hook for current post context.
 */
function wpad_enqueue_quickedit_scripts( $hook ) {
	$screen = get_current_screen();
	if ( 'edit.php' === $hook && 'edit' === $screen->base && 'wpcs_session' === $screen->post_type ) {
		$version = filemtime( trailingslashit( WPCS_DIR )  . 'assets/js/admin-edit.js' );
		wp_enqueue_script( 'wpad-quick-edit', plugins_url( 'assets/js/admin-edit.js', __FILE__ ), false, $version, true );
	}
}
add_action( 'admin_enqueue_scripts', 'wpad_enqueue_quickedit_scripts' );

/**
 * Execute the partners shortcode
 *
 * @return string
 */
function wpcsp_partners_shortcode() {
	ob_start();
	wpcsp_partners_list();
	return ob_get_clean();
}

/**
 * Function to retrieve and display the list of partners
 */
function wpcsp_partners_list() {
	$args = array(
		'post_type'      => 'wpcsp_media_partner',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	$query = new WP_Query( $args );

	if ( $query->have_posts() ) {
		echo '<div class="wpcsp-partners"><ul>';
		while ( $query->have_posts() ) {
			$query->the_post();

			echo '<li class="' . esc_attr( sanitize_title( get_the_title() ) ) . '">';
			echo '<a href="' . esc_url( get_the_permalink() ) . '">';
			echo '<figure>';
			the_post_thumbnail( 'medium', array( 'alt' => '' ) );
			echo '<figcaption>';
			the_title();
			echo '</figcaption>';
			echo '</figure>';
			echo '</a>';
			echo '</li>';
		}
		echo '</ul></div>';
		wp_reset_postdata();
	}
}

/**
 * Register the donors shortcode
 *
 * @param array $atts Shortcode attributes.
 *
 * @return string
 */
function wpcsp_donors_shortcode( $atts = array() ) {
	$args  = shortcode_atts(
		array(
			'term' => '',
		),
		$atts,
		'donors'
	);
	$query = array();
	if ( ! empty( $args['term'] ) ) {
		$query = array(
			'tax_query' => array(
				array(
					'taxonomy' => 'wpcsp_donor_campaign',
					'field'    => 'slug',
					'terms'    => $args['term'],
				),
			),
		);
	}
	ob_start();
	wpcsp_donors_list( $query );
	return ob_get_clean();
}


/**
 * Fetch conference attendees from Gravity Forms data.
 */
function wpad_get_attendees() {
	global $wpdb;
	$attendees = array();
	$query     = "SELECT * FROM {$wpdb->prefix}gf_entry WHERE form_id = 34";
	$entries   = $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	foreach ( $entries as $entry ) {
		$meta = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}gf_entry_meta WHERE entry_id = %d", $entry->id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared DB is known.
		$data = array(
			'first_name' => '',
			'last_name'  => '',
			'email'      => '',
			'company'    => '',
			'city'       => '',
			'state'      => '',
			'country'    => '',
			'job_title'  => '',
			'website'    => '',
			'twitter'    => '',
			'linkedin'   => '',
			'profile'    => '',
			'type'       => '',
			'attendee'   => '',
		);
		foreach ( $meta as $value ) {
			switch ( $value->meta_key ) {
				case '1.3':
					$data['first_name'] = $value->meta_value;
					break;
				case '1.6':
					$data['last_name'] = $value->meta_value;
					break;
				case '25':
					$data['email'] = $value->meta_value;
					break;
				case '6':
					$data['company'] = $value->meta_value;
					break;
				case '7.3':
					$data['city'] = $value->meta_value;
					break;
				case '7.4':
					$data['state'] = $value->meta_value;
					break;
				case '7.6':
					$data['country'] = $value->meta_value;
					break;
				case '5':
					$data['job_title'] = $value->meta_value;
					break;
				case '17':
					$data['twitter'] = $value->meta_value;
					break;
				case '18':
					$data['linkedin'] = $value->meta_value;
					break;
				case '19':
					$data['website'] = $value->meta_value;
					break;
				case '45':
					$data['profile'] = $value->meta_value;
					break;
				case '11':
					$data['type'] = $value->meta_value; // type of ticket.
					break;
				case '20':
					$data['attendee'] = $value->meta_value; // public attendee.
					break;
			}
		}
		$attendee_key = sanitize_key( $data['last_name'] . '-' . $data['first_name'] . '-' . $data['email'] );

		if ( isset( $data['attendee'] ) && 'Yes' === $data['attendee'] ) {
			$attendees[ $attendee_key ] = $data;
		}
	}
	ksort( $attendees );

	return $attendees;
}

/**
 * Function to retrieve and display the list of donors
 *
 * @param array $args Array of query arguments to override defaults.
 */
function wpcsp_donors_list( $args = array() ) {
	$defaults = array(
		'post_type'      => 'wpcsp_donor',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	$args         = array_merge( $defaults, $args );
	$donors_query = new WP_Query( $args );

	if ( $donors_query->have_posts() ) {
		$donors_output = '<div class="wpcsp-donors"><ul>';
		while ( $donors_query->have_posts() ) {
			$donors_query->the_post();
			$donor_company = get_post_meta( get_the_ID(), 'wpcsp_donor_company', true );
			$donor_city    = get_post_meta( get_the_ID(), 'wpcsp_donor_city', true );
			$donor_state   = get_post_meta( get_the_ID(), 'wpcsp_donor_state', true );
			$donor_country = get_post_meta( get_the_ID(), 'wpcsp_donor_country', true );

			$donors_output .= '<li>';
			$donors_output .= '<span class="donor-name">' . esc_html( get_the_title() );
			if ( ! empty( $donor_company ) ) {
				$donors_output .= ', ' . esc_html( $donor_company );
			}
			$donors_output .= '</span>';

			if ( ! empty( $donor_city ) || ! empty( $donor_state ) || ! empty( $donor_country ) ) {
				$donors_output .= '<span class="donor-location">';
				$location_parts = array_filter( array( $donor_city, $donor_state, $donor_country ) );
				$donors_output .= implode( ', ', array_map( 'esc_html', $location_parts ) );
				$donors_output .= '</span>';
			}
			$donors_output .= '</li>';
		}
		$donors_output .= '</ul></div>';
		echo wp_kses_post( $donors_output );
		wp_reset_postdata();
	}
}


/**
 * Generate speaker metaboxes.
 *
 * @return void
 */
function wpcsp_speaker_metabox() {

	if ( ! function_exists( 'new_cmb2_box' ) ) {
		return;
	}

	$cmb = new_cmb2_box(
		array(
			'id'           => 'wpcsp_speaker_metabox',
			'title'        => __( 'Speaker Information', 'wpa-conference' ),
			'object_types' => array( 'wpcsp_speaker' ), // Post type.
			'context'      => 'normal',
			'priority'     => 'high',
			'show_names'   => true, // Show field names on the left.
		)
	);

	// First name.
	$cmb->add_field(
		array(
			'name' => __( 'First Name', 'wpa-conference' ),
			'id'   => 'wpcsp_first_name',
			'type' => 'text',
		)
	);

	// Last name.
	$cmb->add_field(
		array(
			'name' => __( 'Last Name', 'wpa-conference' ),
			'id'   => 'wpcsp_last_name',
			'type' => 'text',
		)
	);

	// Title.
	$cmb->add_field(
		array(
			'name' => __( 'Title', 'wpa-conference' ),
			'id'   => 'wpcsp_title',
			'type' => 'text',
		)
	);

	// Organization.
	$cmb->add_field(
		array(
			'name' => __( 'Organization', 'wpa-conference' ),
			'id'   => 'wpcsp_organization',
			'type' => 'text',
		)
	);

	// Country.
	$cmb->add_field(
		array(
			'name' => __( 'Country', 'wpa-conference' ),
			'id'   => 'wpcsp_country',
			'type' => 'text',
		)
	);

	// Pronouns.
	$cmb->add_field(
		array(
			'name' => __( 'Pronouns', 'wpa-conference' ),
			'id'   => 'wpcsp_pronouns',
			'type' => 'text',
		)
	);

	// Author email.
	$cmb->add_field(
		array(
			'name' => __( 'Author email', 'wpa-conference' ),
			'id'   => 'wpcsp_user_email',
			'type' => 'text_email',
		)
	);

	// Mastodon.
	$cmb->add_field(
		array(
			'name' => __( 'Mastodon', 'wpa-conference' ),
			'id'   => 'wpcsp_mastodon_url',
			'type' => 'text_url',
		)
	);

	// Bluesky.
	$cmb->add_field(
		array(
			'name' => __( 'Bluesky', 'wpa-conference' ),
			'id'   => 'wpcsp_bluesky_url',
			'type' => 'text_url',
		)
	);

	// Threads.
	$cmb->add_field(
		array(
			'name' => __( 'Threads', 'wpa-conference' ),
			'id'   => 'wpcsp_threads_url',
			'type' => 'text_url',
		)
	);

	// Facebook URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Facebook URL', 'wpa-conference' ),
			'id'        => 'wpcsp_facebook_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Twitter URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Twitter URL', 'wpa-conference' ),
			'id'        => 'wpcsp_twitter_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Github URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Github URL', 'wpa-conference' ),
			'id'        => 'wpcsp_github_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// WordPress Profile URL.
	$cmb->add_field(
		array(
			'name'      => __( 'WordPress Profile URL', 'wpa-conference' ),
			'id'        => 'wpcsp_wordpress_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Instagram URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Instagram URL', 'wpa-conference' ),
			'id'        => 'wpcsp_instagram_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Linkedin URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Linkedin URL', 'wpa-conference' ),
			'id'        => 'wpcsp_linkedin_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// YouTube URL.
	$cmb->add_field(
		array(
			'name'      => __( 'YouTube URL', 'wpa-conference' ),
			'id'        => 'wpcsp_youtube_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Website URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Website URL', 'wpa-conference' ),
			'id'        => 'wpcsp_website_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);
}

/**
 * Generate donor metabox.
 *
 * @return void
 */
function wpcsp_donor_metabox() {

	if ( ! function_exists( 'new_cmb2_box' ) ) {
		return;
	}

	$cmb = new_cmb2_box(
		array(
			'id'           => 'wpcsp_donor_metabox',
			'title'        => __( 'Donor Information', 'wpa-conference' ),
			'object_types' => array( 'wpcsp_donor' ), // Post type.
			'context'      => 'normal',
			'priority'     => 'high',
			'show_names'   => true, // Show field names on the left.
		)
	);

	// Donor Company.
	$cmb->add_field(
		array(
			'name' => __( 'Company', 'wpa-conference' ),
			'id'   => 'wpcsp_donor_company',
			'type' => 'text',
		)
	);

	// Donor City.
	$cmb->add_field(
		array(
			'name' => __( 'City', 'wpa-conference' ),
			'id'   => 'wpcsp_donor_city',
			'type' => 'text',
		)
	);

	// Donor State/Province/Region.
	$cmb->add_field(
		array(
			'name' => __( 'State / Province / Region', 'wpa-conference' ),
			'id'   => 'wpcsp_donor_state',
			'type' => 'text',
		)
	);

	// Donor Country.
	$cmb->add_field(
		array(
			'name' => __( 'Country', 'wpa-conference' ),
			'id'   => 'wpcsp_donor_country',
			'type' => 'text',
		)
	);

	// Donor Twitter/X.
	$cmb->add_field(
		array(
			'name' => __( 'Twitter/X Handle (Must include @ symbol)', 'wpa-conference' ),
			'id'   => 'wpcsp_donor_twitter',
			'type' => 'text',
		)
	);
}

/**
 * Generate media partner metaboxes.
 *
 * @return void
 */
function wpcsp_media_partner_metabox() {

	if ( ! function_exists( 'new_cmb2_box' ) ) {
		return;
	}

	$cmb = new_cmb2_box(
		array(
			'id'           => 'wpcsp_media_partner_metabox',
			'title'        => __( 'Media Partner Information', 'wpa-conference' ),
			'object_types' => array( 'wpcsp_media_partner' ), // Post type.
			'context'      => 'normal',
			'priority'     => 'high',
			'show_names'   => true, // Show field names on the left.
		)
	);

	// Website URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Website URL', 'wpa-conference' ),
			'id'        => 'wpcsp_website_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Instagram URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Instagram URL', 'wpa-conference' ),
			'id'        => 'wpcsp_instagram_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Facebook URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Facebook URL', 'wpa-conference' ),
			'id'        => 'wpcsp_facebook_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Linkedin URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Linkedin URL', 'wpa-conference' ),
			'id'        => 'wpcsp_linkedin_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// YouTube URL.
	$cmb->add_field(
		array(
			'name'      => __( 'YouTube URL', 'wpa-conference' ),
			'id'        => 'wpcsp_youtube_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Bluesky URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Bluesky URL', 'wpa-conference' ),
			'id'        => 'wpcsp_bluesky_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Threads URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Threads URL', 'wpa-conference' ),
			'id'        => 'wpcsp_threads_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Twitter URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Twitter URL', 'wpa-conference' ),
			'id'        => 'wpcsp_twitter_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);
}

/**
 * Generate sponsor metaboxes.
 *
 * @return void
 */
function wpcsp_sponsor_metabox() {

	if ( ! function_exists( 'new_cmb2_box' ) ) {
		return;
	}

	$cmb = new_cmb2_box(
		array(
			'id'           => 'wpcsp_sponsor_metabox',
			'title'        => __( 'Sponsor Information', 'wpa-conference' ),
			'object_types' => array( 'wpcsp_sponsor' ), // Post type.
			'context'      => 'normal',
			'priority'     => 'high',
			'show_names'   => true, // Show field names on the left.
		)
	);

	// Website URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Website URL', 'wpa-conference' ),
			'id'        => 'wpcsp_website_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Instagram URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Instagram URL', 'wpa-conference' ),
			'id'        => 'wpcsp_instagram_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Facebook URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Facebook URL', 'wpa-conference' ),
			'id'        => 'wpcsp_facebook_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Linkedin URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Linkedin URL', 'wpa-conference' ),
			'id'        => 'wpcsp_linkedin_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// YouTube URL.
	$cmb->add_field(
		array(
			'name'      => __( 'YouTube URL', 'wpa-conference' ),
			'id'        => 'wpcsp_youtube_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Bluesky URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Bluesky URL', 'wpa-conference' ),
			'id'        => 'wpcsp_bluesky_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Threads URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Threads URL', 'wpa-conference' ),
			'id'        => 'wpcsp_threads_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Twitter URL.
	$cmb->add_field(
		array(
			'name'      => __( 'Twitter URL', 'wpa-conference' ),
			'id'        => 'wpcsp_twitter_url',
			'type'      => 'text_url',
			'protocols' => array( 'http', 'https' ), // Array of allowed protocols.
		)
	);

	// Sponsor Swag.
	$cmb->add_field(
		array(
			'name' => __( 'Digital Swag', 'wpa-conference' ),
			'desc' => __( 'Use this field to add swag for attendees.', 'wpa-conference' ),
			'id'   => 'wpcsp_sponsor_swag',
			'type' => 'wysiwyg',
		)
	);
}

/**
 * Generate the sponsor level metabox.
 *
 * @return void
 */
function wpcsp_sponsor_level_metabox() {

	if ( ! function_exists( 'new_cmb2_box' ) ) {
		return;
	}

	$cmb = new_cmb2_box(
		array(
			'id'           => 'wpcsp_sponsor_level_metabox',
			'title'        => esc_html__( 'Category Metabox', 'wpa-conference' ), // Doesn't output for term boxes.
			'object_types' => array( 'term' ), // Tells CMB2 to use term_meta vs post_meta.
			'taxonomies'   => array( 'wpcsp_sponsor_level' ), // Tells CMB2 which taxonomies should have these fields.
		)
	);

	// Logo Height.
	$cmb->add_field(
		array(
			'name'       => __( 'Logo Height', 'wpa-conference' ),
			'desc'       => __( 'Pixels', 'wpa-conference' ),
			'id'         => 'wpcsp_logo_height',
			'type'       => 'text_small',
			'attributes' => array(
				'type'    => 'number',
				'pattern' => '\d*',
			),
		)
	);
}
