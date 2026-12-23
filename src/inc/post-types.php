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
		$version = filemtime( plugin_dir_path( __FILE__ ) . 'assets/js/admin-edit.js' );
		wp_enqueue_script( 'wpad-quick-edit', plugins_url( 'assets/js/admin-edit.js', __FILE__ ), false, $version, true );
	}
}
add_action( 'admin_enqueue_scripts', 'wpad_enqueue_quickedit_scripts' );
