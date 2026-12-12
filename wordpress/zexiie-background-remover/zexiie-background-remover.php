<?php
/**
 * Plugin Name:       ZEXIIE Background Remover
 * Plugin URI:        https://zexiie.com/api
 * Description:       Remove the background from Media Library images with one click. Saves the cut-out as a new image and keeps the original.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            ZEXIIE
 * Author URI:        https://zexiie.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zexiie-background-remover
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZEXIIE_BGR_API', 'https://api.zexiie.com' );
define( 'ZEXIIE_BGR_MAX_BYTES', 12 * 1024 * 1024 );

/**
 * Settings: API key, size and file type.
 */
function zexiie_bgr_options() {
	$defaults = array(
		'api_key' => '',
		'size'    => 'auto',
		'format'  => 'png',
	);
	return wp_parse_args( (array) get_option( 'zexiie_bgr_options', array() ), $defaults );
}

function zexiie_bgr_sanitize( $input ) {
	$old = zexiie_bgr_options();
	$out = array();
	$key = isset( $input['api_key'] ) ? trim( sanitize_text_field( $input['api_key'] ) ) : '';
	// An empty box keeps the saved key, so the key never has to be shown again.
	$out['api_key'] = '' === $key ? $old['api_key'] : $key;
	if ( ! empty( $input['forget_key'] ) ) {
		$out['api_key'] = '';
	}
	$out['size']   = isset( $input['size'] ) && in_array( $input['size'], array( 'preview', 'medium', 'hd', 'auto' ), true ) ? $input['size'] : 'auto';
	$out['format'] = isset( $input['format'] ) && in_array( $input['format'], array( 'png', 'webp' ), true ) ? $input['format'] : 'png';
	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'zexiie_bgr',
			'zexiie_bgr_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'zexiie_bgr_sanitize',
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'ZEXIIE Background Remover', 'zexiie-background-remover' ),
			__( 'Background Remover', 'zexiie-background-remover' ),
			'manage_options',
			'zexiie-bgr',
			'zexiie_bgr_settings_page'
		);
	}
);

function zexiie_bgr_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o       = zexiie_bgr_options();
	$account = '' !== $o['api_key'] ? zexiie_bgr_account( $o['api_key'] ) : null;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'ZEXIIE Background Remover', 'zexiie-background-remover' ); ?></h1>
		<p>
			<?php esc_html_e( 'Cut-outs are made by the ZEXIIE API. You need an API key.', 'zexiie-background-remover' ); ?>
			<a href="https://zexiie.com/api#key" target="_blank" rel="noopener"><?php esc_html_e( 'Request a key', 'zexiie-background-remover' ); ?></a>
		</p>
		<?php if ( is_wp_error( $account ) ) : ?>
			<div class="notice notice-error inline"><p><?php echo esc_html( $account->get_error_message() ); ?></p></div>
		<?php elseif ( is_array( $account ) ) : ?>
			<div class="notice notice-success inline"><p>
				<?php
				/* translators: 1: credits left, 2: free previews left this month */
				echo esc_html( sprintf( __( 'Key works. Credits left: %1$s. Free previews left this month: %2$s.', 'zexiie-background-remover' ), $account['credits'], $account['free'] ) );
				?>
			</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'zexiie_bgr' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="zexiie-key"><?php esc_html_e( 'API key', 'zexiie-background-remover' ); ?></label></th>
					<td>
						<input type="password" id="zexiie-key" name="zexiie_bgr_options[api_key]" value="" class="regular-text" autocomplete="off"
							placeholder="<?php echo '' !== $o['api_key'] ? esc_attr__( 'Saved. Type a new key to change it.', 'zexiie-background-remover' ) : ''; ?>" />
						<?php if ( '' !== $o['api_key'] ) : ?>
							<p><label><input type="checkbox" name="zexiie_bgr_options[forget_key]" value="1" /> <?php esc_html_e( 'Remove the saved key', 'zexiie-background-remover' ); ?></label></p>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="zexiie-size"><?php esc_html_e( 'Size', 'zexiie-background-remover' ); ?></label></th>
					<td>
						<select id="zexiie-size" name="zexiie_bgr_options[size]">
							<option value="preview" <?php selected( $o['size'], 'preview' ); ?>><?php esc_html_e( 'Preview, up to 0.25 megapixels (a quarter credit, or free)', 'zexiie-background-remover' ); ?></option>
							<option value="medium" <?php selected( $o['size'], 'medium' ); ?>><?php esc_html_e( 'Medium, up to 1.5 megapixels (1 credit)', 'zexiie-background-remover' ); ?></option>
							<option value="hd" <?php selected( $o['size'], 'hd' ); ?>><?php esc_html_e( 'HD, up to 4 megapixels (1 credit)', 'zexiie-background-remover' ); ?></option>
							<option value="auto" <?php selected( $o['size'], 'auto' ); ?>><?php esc_html_e( 'Full size, up to 25 megapixels (1 credit)', 'zexiie-background-remover' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="zexiie-format"><?php esc_html_e( 'File type', 'zexiie-background-remover' ); ?></label></th>
					<td>
						<select id="zexiie-format" name="zexiie_bgr_options[format]">
							<option value="png" <?php selected( $o['format'], 'png' ); ?>>PNG</option>
							<option value="webp" <?php selected( $o['format'], 'webp' ); ?>>WebP</option>
						</select>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p><?php esc_html_e( 'To use it: open Media, then Library, and choose "Remove background" under an image. The cut-out is saved as a new image. The original is not changed.', 'zexiie-background-remover' ); ?></p>
	</div>
	<?php
}

/**
 * Talk to the API.
 */
function zexiie_bgr_error_from( $response ) {
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'zexiie_http', __( 'Could not reach the ZEXIIE API. Please try again in a minute.', 'zexiie-background-remover' ) );
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	$map  = array(
		402 => __( 'No credits left on this API key.', 'zexiie-background-remover' ),
		403 => __( 'The API key is missing or wrong. Check it under Settings, Background Remover.', 'zexiie-background-remover' ),
		429 => __( 'Too many cut-outs in a minute. Please wait a moment.', 'zexiie-background-remover' ),
	);
	if ( isset( $map[ $code ] ) ) {
		return new WP_Error( 'zexiie_' . $code, $map[ $code ] );
	}
	$body  = json_decode( wp_remote_retrieve_body( $response ), true );
	$title = isset( $body['errors'][0]['title'] ) ? (string) $body['errors'][0]['title'] : '';
	/* translators: 1: error from the API, 2: HTTP status code */
	return new WP_Error( 'zexiie_' . $code, sprintf( __( 'The cut-out failed: %1$s (%2$d).', 'zexiie-background-remover' ), $title ? $title : __( 'unknown reason', 'zexiie-background-remover' ), $code ) );
}

function zexiie_bgr_account( $key ) {
	$response = wp_remote_get(
		ZEXIIE_BGR_API . '/v1.0/account',
		array(
			'timeout' => 15,
			'headers' => array( 'X-Api-Key' => $key ),
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return zexiie_bgr_error_from( $response );
	}
	$d = json_decode( wp_remote_retrieve_body( $response ), true );
	return array(
		'credits' => isset( $d['data']['attributes']['credits']['total'] ) ? $d['data']['attributes']['credits']['total'] : 0,
		'free'    => isset( $d['data']['attributes']['api']['free_calls'] ) ? $d['data']['attributes']['api']['free_calls'] : 0,
	);
}

/**
 * Make a cut-out of one attachment and save it as a new attachment.
 *
 * @return int|WP_Error New attachment id.
 */
function zexiie_bgr_cut( $attachment_id ) {
	$o = zexiie_bgr_options();
	if ( '' === $o['api_key'] ) {
		return new WP_Error( 'zexiie_key', __( 'Add your API key first, under Settings, Background Remover.', 'zexiie-background-remover' ) );
	}
	if ( ! wp_attachment_is_image( $attachment_id ) ) {
		return new WP_Error( 'zexiie_type', __( 'This file is not an image.', 'zexiie-background-remover' ) );
	}
	$file = get_attached_file( $attachment_id );
	if ( ! $file || ! is_readable( $file ) ) {
		return new WP_Error( 'zexiie_file', __( 'The image file could not be read.', 'zexiie-background-remover' ) );
	}
	if ( filesize( $file ) > ZEXIIE_BGR_MAX_BYTES ) {
		return new WP_Error( 'zexiie_big', __( 'The image is bigger than 12 MB.', 'zexiie-background-remover' ) );
	}
	$bytes = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file.
	if ( false === $bytes ) {
		return new WP_Error( 'zexiie_file', __( 'The image file could not be read.', 'zexiie-background-remover' ) );
	}

	$response = wp_remote_post(
		ZEXIIE_BGR_API . '/v1.0/removebg',
		array(
			'timeout' => 120,
			'headers' => array(
				'X-Api-Key'    => $o['api_key'],
				'Content-Type' => 'application/json',
				'Accept'       => 'application/json',
			),
			'body'    => wp_json_encode(
				array(
					'image_file_b64' => base64_encode( $bytes ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- the API takes the image as base64 JSON.
					'size'           => $o['size'],
					'format'         => $o['format'],
				)
			),
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return zexiie_bgr_error_from( $response );
	}
	$d   = json_decode( wp_remote_retrieve_body( $response ), true );
	$out = isset( $d['data']['result_b64'] ) ? base64_decode( $d['data']['result_b64'], true ) : false; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- the API returns the image as base64 JSON.
	if ( ! $out ) {
		return new WP_Error( 'zexiie_empty', __( 'The API sent back no image.', 'zexiie-background-remover' ) );
	}

	$name   = pathinfo( $file, PATHINFO_FILENAME ) . '-cutout.' . $o['format'];
	$upload = wp_upload_bits( $name, null, $out );
	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'zexiie_save', $upload['error'] );
	}
	$filetype = wp_check_filetype( $upload['file'] );
	$new_id   = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'],
			/* translators: %s: title of the original image */
			'post_title'     => sprintf( __( '%s (cut-out)', 'zexiie-background-remover' ), get_the_title( $attachment_id ) ),
			'post_status'    => 'inherit',
			'post_parent'    => (int) wp_get_post_parent_id( $attachment_id ),
		),
		$upload['file'],
		0,
		true
	);
	if ( is_wp_error( $new_id ) ) {
		return $new_id;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $new_id, wp_generate_attachment_metadata( $new_id, $upload['file'] ) );
	update_post_meta( $new_id, '_zexiie_bgr_source', (int) $attachment_id );
	return $new_id;
}

/**
 * Media Library: a "Remove background" link under each image, and a bulk action.
 */
function zexiie_bgr_link( $attachment_id ) {
	return wp_nonce_url(
		admin_url( 'admin-post.php?action=zexiie_bgr&id=' . (int) $attachment_id ),
		'zexiie_bgr_' . (int) $attachment_id
	);
}

add_filter(
	'media_row_actions',
	function ( $actions, $post ) {
		if ( wp_attachment_is_image( $post ) && current_user_can( 'upload_files' ) && current_user_can( 'edit_post', $post->ID ) ) {
			$actions['zexiie_bgr'] = '<a href="' . esc_url( zexiie_bgr_link( $post->ID ) ) . '">' . esc_html__( 'Remove background', 'zexiie-background-remover' ) . '</a>';
		}
		return $actions;
	},
	10,
	2
);

add_filter(
	'attachment_fields_to_edit',
	function ( $fields, $post ) {
		if ( wp_attachment_is_image( $post ) && current_user_can( 'upload_files' ) && current_user_can( 'edit_post', $post->ID ) ) {
			$fields['zexiie_bgr'] = array(
				'label' => __( 'Background', 'zexiie-background-remover' ),
				'input' => 'html',
				'html'  => '<a class="button" href="' . esc_url( zexiie_bgr_link( $post->ID ) ) . '">' . esc_html__( 'Remove background', 'zexiie-background-remover' ) . '</a>',
			);
		}
		return $fields;
	},
	10,
	2
);

add_action(
	'admin_post_zexiie_bgr',
	function () {
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'zexiie_bgr_' . $id );
		if ( ! current_user_can( 'upload_files' ) || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'zexiie-background-remover' ) );
		}
		$result = zexiie_bgr_cut( $id );
		if ( is_wp_error( $result ) ) {
			zexiie_bgr_notice( 'error', $result->get_error_message() );
			wp_safe_redirect( admin_url( 'upload.php?mode=list' ) );
		} else {
			zexiie_bgr_notice( 'success', __( 'Background removed. The cut-out is saved as a new image.', 'zexiie-background-remover' ) );
			wp_safe_redirect( admin_url( 'post.php?post=' . (int) $result . '&action=edit' ) );
		}
		exit;
	}
);

add_filter(
	'bulk_actions-upload',
	function ( $actions ) {
		$actions['zexiie_bgr'] = __( 'Remove background', 'zexiie-background-remover' );
		return $actions;
	}
);

add_filter(
	'handle_bulk_actions-upload',
	function ( $redirect, $action, $ids ) {
		if ( 'zexiie_bgr' !== $action ) {
			return $redirect;
		}
		$done   = 0;
		$errors = array();
		foreach ( array_slice( array_map( 'absint', (array) $ids ), 0, 10 ) as $id ) {
			if ( ! current_user_can( 'upload_files' ) || ! current_user_can( 'edit_post', $id ) || ! wp_attachment_is_image( $id ) ) {
				continue;
			}
			$result = zexiie_bgr_cut( $id );
			if ( is_wp_error( $result ) ) {
				$errors[] = $result->get_error_message();
				if ( in_array( $result->get_error_code(), array( 'zexiie_402', 'zexiie_403', 'zexiie_key' ), true ) ) {
					break;
				}
			} else {
				++$done;
			}
		}
		/* translators: %d: number of images */
		$msg = sprintf( _n( '%d cut-out made.', '%d cut-outs made.', $done, 'zexiie-background-remover' ), $done );
		if ( count( (array) $ids ) > 10 ) {
			$msg .= ' ' . __( 'Up to 10 images are done at a time.', 'zexiie-background-remover' );
		}
		if ( $errors ) {
			$msg .= ' ' . implode( ' ', array_unique( $errors ) );
		}
		zexiie_bgr_notice( $errors ? 'warning' : 'success', $msg );
		return $redirect;
	},
	10,
	3
);

/**
 * One notice shown on the next admin page, for this user only.
 */
function zexiie_bgr_notice( $type, $message ) {
	set_transient(
		'zexiie_bgr_notice_' . get_current_user_id(),
		array(
			'type'    => $type,
			'message' => $message,
		),
		60
	);
}

add_action(
	'admin_notices',
	function () {
		$key    = 'zexiie_bgr_notice_' . get_current_user_id();
		$notice = get_transient( $key );
		if ( ! $notice ) {
			return;
		}
		delete_transient( $key );
		$type = in_array( $notice['type'], array( 'error', 'warning', 'success' ), true ) ? $notice['type'] : 'info';
		echo '<div class="notice notice-' . esc_attr( $type ) . ' is-dismissible"><p>' . esc_html( $notice['message'] ) . '</p></div>';
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=zexiie-bgr' ) ) . '">' . esc_html__( 'Settings', 'zexiie-background-remover' ) . '</a>' );
		return $links;
	}
);
