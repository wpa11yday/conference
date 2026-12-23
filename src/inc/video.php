<?php
/**
 * Load video & caption functions.
 *
 * @package wpcsp
 */

/**
 * Register supported caption languages and provide labels. English version of language is used in admin; native is used on front-end.
 *
 * @param string $lang Language code or `false` to return entire array.
 *
 * @return string|array
 */
function wpcs_get_languages( $lang = false ) {
	$labels = array(
		// $langcode => [English version, Native version].
		'bg' => array( 'Bulgarian', 'Български' ),
		'de' => array( 'German', 'Deutsch' ),
		'en' => array( 'English', 'English' ),
		'es' => array( 'Spanish', 'Español' ),
		'fr' => array( 'French', 'Français' ),
		'he' => array( 'Hebrew', 'עִברִית' ),
		'hu' => array( 'Hungarian', 'Magyar' ),
		'it' => array( 'Italian', 'Italiano' ),
		'ja' => array( 'Japanese', '日本語' ),
		'ms' => array( 'Malay', 'Melayu' ),
		'nl' => array( 'Dutch', 'Nederlands' ),
		'no' => array( 'Norwegian', 'Norsk' ),
		'pt' => array( 'Portuguese', 'Português' ),
	);
	if ( ! $lang ) {
		return $labels;
	}

	return ( isset( $labels[ $lang ] ) ) ? $labels[ $lang ] : array( $lang, $lang );
}

/**
 * Get video HTML.
 *
 * @return string
 */
function wpcs_get_video() {
	$captions  = wpcs_get_captions();
	$count     = 0;
	$subtitles = '';
	$chapters  = '';
	if ( ! empty( $captions ) ) {
		foreach ( $captions as $lang => $caption ) {
			$label = wpcs_get_languages( $lang )[1];
			if ( 'chapters' === substr( $lang, -8 ) ) {
				$chapters .= '<track kind="chapters" src="' . esc_url( $caption ) . '" srclang="' . esc_attr( $lang ) . '" label="' . $label . '">';
			} elseif ( $caption ) {
				$subtitles .= '<track kind="captions" src="' . esc_url( $caption ) . '" srclang="' . esc_attr( $lang ) . '" label="' . $label . '">';
			}
		}
		$count = count( $captions );
	}
	if ( $count <= 1 ) {
		// translators: Link to translation interest form.
		$translate = sprintf( __( 'This session is only available in English! Can you <a href="%s">help translate it</a>?', 'wpa-conference' ), 'https://wpaccessibility.day/translate/' );
	} else {
		// translators: Number of translations available; Link to translation interest form.
		$translate = sprintf( __( 'This session is available in %1$d languages! Can you <a href="%2$s">help translate more</a>?', 'wpa-conference' ), $count, 'https://wpaccessibility.day/translate/' );
	}
	$sign_src = wpcs_get_asl();
	if ( $sign_src ) {
		$sign_src = ' data-youtube-sign-src="' . esc_attr( $sign_src ) . '"';
	}
	$holder = $sign_src ? '<div class="holder"><p><em>Space for positioning sign language player</em></p></div>' : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$vts = ( ( current_user_can( 'edit_captions' ) || current_user_can( 'manage_options' ) ) && isset( $_GET['editor'] ) && 'vts' === $_GET['editor'] ) ? '<div id="able-vts"></div>' : '';

	if ( 'true' === get_option( 'wpcs_videos_published' ) ) {
		$show_videos = true;
	} else {
		$show_videos = ( current_user_can( 'edit_posts' ) ) ? true : false;
	}
	if ( ! $show_videos ) {
		return '';
	}
	$class = '';
	// When VTS enabled, replace the holder with the VTS container.
	if ( $vts ) {
		$holder = $vts;
		$class  = ' has-vts';
	}

	return '
	<div class="wp-block-group alignwide wpad-video-player">
		<h2>Session Video</h2>
		<div class="video-wrapper' . $class . '">
			<video id="able-player-' . get_the_ID() . '" data-heading-level="0" data-able-player data-transcript-div="able-player-transcript-' . get_the_ID() . '" preload="auto" poster="' . wpcs_get_poster() . '" data-youtube-id="' . wpcs_get_youtube() . '"' . $sign_src . '>
				' . $subtitles . '
				' . $chapters . '
			</video>
			' . $holder . '
		</div>
		<div id="able-player-transcript-' . get_the_ID() . '"></div>
		<div class="please-translate">
			<p>
				' . $translate . '
			</p>
		</div>
	</div>';
}

/**
 * Append video to end of session post if has captions & video.
 *
 * @param string $content The content.
 *
 * @return string
 */
function wpcs_add_video( $content ) {
	if ( ! wpcs_get_captions() || ! wpcs_get_youtube() ) {
		return $content;
	} else {
		return wpcs_get_video() . $content;
	}
}
add_filter( 'the_content', 'wpcs_add_video' );

/**
 * Get video poster (the post thumbnail URL).
 *
 * @return string
 */
function wpcs_get_poster() {
	$poster = get_the_post_thumbnail_url();

	return $poster;
}

/**
 * Get captions URLs.
 *
 * @return bool|array
 */
function wpcs_get_captions() {
	$cache_break = ( current_user_can( 'manage_options' ) ) ? true : false;
	$post_id     = get_the_ID();
	$languages   = wpcs_get_languages( false );
	$captions    = array();
	$has_caption = false;
	$args        = array(
		'fields' => 'slugs',
	);
	$terms       = wp_get_object_terms( $post_id, 'wpcs_session_lang', $args );
	foreach ( $languages as $key => $language ) {
		$filename          = get_post_field( 'post_name', $post_id ) . '-' . $key;
		$chapters          = get_post_field( 'post_name', $post_id ) . '-chapters-' . $key;
		$year              = gmdate( 'Y', strtotime( get_option( 'wpad_start_time' ) ) );
		$filepath          = plugin_dir_path( __FILE__ ) . 'assets/captions/' . $year . '/' . $filename . '.vtt';
		$chapters_filepath = plugin_dir_path( __FILE__ ) . 'assets/captions/' . $year . '/' . $chapters . '.vtt';
		$file_url          = plugins_url( '/assets/captions/' . $year . '/' . $filename . '.vtt', __FILE__ );
		$chapters_file_url = plugins_url( '/assets/captions/' . $year . '/' . $chapters . '.vtt', __FILE__ );
		global $wp_filesystem;
		require_once ABSPATH . '/wp-admin/includes/file.php';
		WP_Filesystem();
		if ( $wp_filesystem->exists( $filepath ) ) {
			if ( ! has_term( $key, 'wpcs_session_lang' ) ) {
				$terms[] = $key;
				wp_set_object_terms( $post_id, $terms, 'wpcs_session_lang' );
			}
			$has_caption      = ( 'en' === $key ) ? true : $has_caption;
			$captions[ $key ] = ( $cache_break ) ? add_query_arg( 'version', wp_rand( 10000, 99999 ), $file_url ) : $file_url;
		}
		if ( $wp_filesystem->exists( $chapters_filepath ) ) {
			$captions[ $key . '-chapters' ] = ( $cache_break ) ? add_query_arg( 'version', wp_rand( 10000, 99999 ), $chapters_file_url ) : $chapters_file_url;
		}
	}
	// We only display videos if they have English captions, first. Translations are secondary.
	if ( ! $has_caption ) {
		return false;
	}

	return $captions;
}

/**
 * Get the ASL version of a video.
 *
 * @return string
 */
function wpcs_get_asl() {
	$asl = get_post_meta( get_the_ID(), '_wpcs_asl_id', true );

	return $asl;
}

/**
 * Get youtube ID from meta.
 *
 * @param string $type 'main' or 'asl'.
 *
 * @return string
 */
function wpcs_get_youtube( $type = 'main' ) {
	$post_id = get_the_ID();
	if ( 'main' === $type ) {
		$session_youtube = get_post_meta( $post_id, '_wpcs_youtube_id', true );
	} else {
		$session_youtube = get_post_meta( $post_id, '_wpcs_asl_id', true );
	}

	return $session_youtube;
}
