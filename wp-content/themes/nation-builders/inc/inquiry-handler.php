<?php
/**
 * Receiving an inquiry.
 *
 * A plain form post to admin-post.php, so it works with JavaScript switched
 * off and is never served from a page cache. Every submission is both
 * emailed and stored, because email is the part that fails quietly: a wrong
 * address or a host that cannot send mail would otherwise lose the enquiry
 * with nobody any the wiser.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

const NATION_BUILDERS_INQUIRY_ACTION = 'nation_builders_inquiry';

/**
 * Where inquiries are emailed.
 *
 * @return string
 */
function nation_builders_inquiry_recipient() {
	$address = trim( (string) nation_builders_text( 'contact_email' ) );

	if ( '' === $address || ! is_email( $address ) ) {
		$address = (string) get_option( 'admin_email' );
	}

	return $address;
}

/**
 * Store inquiries so none is lost when mail fails.
 */
function nation_builders_register_inquiry_type() {
	register_post_type(
		'nb_inquiry',
		array(
			'labels'              => array(
				'name'               => __( 'Inquiries', 'nation-builders' ),
				'singular_name'      => __( 'Inquiry', 'nation-builders' ),
				'edit_item'          => __( 'Inquiry', 'nation-builders' ),
				'menu_name'          => __( 'Inquiries', 'nation-builders' ),
				'not_found'          => __( 'No inquiries yet.', 'nation-builders' ),
				'not_found_in_trash' => __( 'No inquiries in the trash.', 'nation-builders' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 25,
			'supports'            => array( 'title' ),
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'nation_builders_register_inquiry_type' );

/**
 * The fields an inquiry carries, in the order they are shown and emailed.
 *
 * @return array<string,string>
 */
function nation_builders_inquiry_fields() {
	return array(
		'name'     => __( 'Name', 'nation-builders' ),
		'email'    => __( 'Email', 'nation-builders' ),
		'phone'    => __( 'Phone', 'nation-builders' ),
		'location' => __( 'Location', 'nation-builders' ),
		'type'     => __( 'Selected option', 'nation-builders' ),
		'details'  => __( 'Details', 'nation-builders' ),
	);
}

/**
 * Handle the submission.
 */
function nation_builders_handle_inquiry() {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified immediately below.
	$posted = wp_unslash( $_POST );
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	$fail = static function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'nb_inquiry', $code, remove_query_arg( 'nb_inquiry', $back ) ) . '#contact' );
		exit;
	};

	if ( empty( $posted['nb_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( $posted['nb_nonce'] ), NATION_BUILDERS_INQUIRY_ACTION ) ) {
		$fail( 'expired' );
	}

	// A field no person sees, and a form no person could fill in that fast.
	// Together these stop the overwhelming majority of automated posts
	// without putting a puzzle in front of a real customer.
	if ( ! empty( $posted['nb_website'] ) ) {
		$fail( 'sent' ); // Say nothing useful to a robot.
	}

	$started = isset( $posted['nb_t'] ) ? (int) $posted['nb_t'] : 0;

	if ( $started && ( time() - $started ) < 3 ) {
		$fail( 'sent' );
	}

	if ( ! nation_builders_inquiry_rate_ok() ) {
		$fail( 'toomany' );
	}

	$name  = sanitize_text_field( isset( $posted['name'] ) ? $posted['name'] : '' );
	$email = sanitize_email( isset( $posted['email'] ) ? $posted['email'] : '' );
	$type  = sanitize_text_field( isset( $posted['type'] ) ? $posted['type'] : '' );

	if ( '' === $name || ! is_email( $email ) || '' === $type ) {
		$fail( 'incomplete' );
	}

	// The chosen option has to be one the page actually offered.
	if ( ! in_array( $type, nation_builders_all_inquiry_options(), true ) ) {
		$fail( 'incomplete' );
	}

	$mode  = isset( $posted['inquiry-mode'] ) ? sanitize_key( $posted['inquiry-mode'] ) : 'quote';
	$modes = nation_builders_inquiry_modes();

	if ( ! isset( $modes[ $mode ] ) ) {
		$mode = 'quote';
	}

	/*
	 * The hidden field only changes when the visitor arrives through one of
	 * the mode buttons and the script has run. Someone who scrolls to the
	 * form and picks a partnership option straight from the list would
	 * otherwise be filed as a project estimate. The choice itself is the
	 * better evidence — the three lists share no entry — so it wins.
	 */
	$implied = nation_builders_mode_for_option( $type );

	if ( '' !== $implied ) {
		$mode = $implied;
	}

	$values = array(
		'name'     => $name,
		'email'    => $email,
		'phone'    => sanitize_text_field( isset( $posted['phone'] ) ? $posted['phone'] : '' ),
		'location' => sanitize_text_field( isset( $posted['location'] ) ? $posted['location'] : '' ),
		'type'     => $type,
		'details'  => sanitize_textarea_field( isset( $posted['details'] ) ? $posted['details'] : '' ),
	);

	$labels = array(
		'quote'      => __( 'Project estimate', 'nation-builders' ),
		'apprentice' => __( 'Apprenticeship interest', 'nation-builders' ),
		'partner'    => __( 'Partnership inquiry', 'nation-builders' ),
	);
	$label  = isset( $labels[ $mode ] ) ? $labels[ $mode ] : $labels['quote'];

	$post_id   = nation_builders_store_inquiry( $values, $mode, $label );
	$mailed    = nation_builders_mail_inquiry( $values, $mode, $label );
	$confirmed = nation_builders_confirm_inquiry( $values, $mode, $label );

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_nb_mailed', $mailed ? '1' : '0' );
		update_post_meta( $post_id, '_nb_confirmed', $confirmed );
	}

	wp_safe_redirect(
		add_query_arg( 'nb_inquiry', $mailed ? 'sent' : 'stored', remove_query_arg( 'nb_inquiry', $back ) ) . '#contact'
	);
	exit;
}
add_action( 'admin_post_nopriv_' . NATION_BUILDERS_INQUIRY_ACTION, 'nation_builders_handle_inquiry' );
add_action( 'admin_post_' . NATION_BUILDERS_INQUIRY_ACTION, 'nation_builders_handle_inquiry' );

/**
 * Allow a handful of submissions per hour from one address.
 *
 * The address itself is never stored: only a hash of it, which is enough to
 * recognise a flood and useless for anything else, and it expires after an
 * hour.
 *
 * @return bool
 */
function nation_builders_inquiry_rate_ok() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	if ( '' === $ip ) {
		return true;
	}

	$key   = 'nb_inq_' . md5( $ip . wp_salt() );
	$count = (int) get_transient( $key );

	if ( $count >= 5 ) {
		return false;
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return true;
}

/**
 * Save the inquiry.
 *
 * @param array  $values Field values.
 * @param string $mode   Inquiry mode.
 * @param string $label  Human label for the mode.
 * @return int|WP_Error
 */
function nation_builders_store_inquiry( $values, $mode, $label ) {
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'nb_inquiry',
			'post_status' => 'publish',
			/* translators: 1: inquiry type, 2: sender name. */
			'post_title'  => sprintf( __( '%1$s — %2$s', 'nation-builders' ), $label, $values['name'] ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	update_post_meta( $post_id, '_nb_mode', $mode );

	foreach ( $values as $key => $value ) {
		update_post_meta( $post_id, '_nb_' . $key, $value );
	}

	return $post_id;
}

/**
 * Email the inquiry.
 *
 * @param array  $values Field values.
 * @param string $mode   Inquiry mode.
 * @param string $label  Human label for the mode.
 * @return bool
 */
function nation_builders_mail_inquiry( $values, $mode, $label ) {
	$modes  = nation_builders_inquiry_modes();
	$config = isset( $modes[ $mode ] ) ? $modes[ $mode ] : $modes['quote'];
	$none   = __( 'Not provided', 'nation-builders' );

	$lines = array(
		strtoupper( wp_strip_all_tags( nation_builders_text( 'brand_name' ) ) ) . ' — ' . strtoupper( $label ),
		'',
		__( 'Name', 'nation-builders' ) . ': ' . $values['name'],
		__( 'Email', 'nation-builders' ) . ': ' . $values['email'],
		__( 'Phone', 'nation-builders' ) . ': ' . ( $values['phone'] ? $values['phone'] : $none ),
		$config['location'] . ': ' . ( $values['location'] ? $values['location'] : $none ),
		str_replace( ' *', '', $config['title'] ) . ': ' . $values['type'],
		'',
		__( 'Details', 'nation-builders' ) . ':',
		$values['details'] ? $values['details'] : $none,
		'',
		'--',
		/* translators: 1: site name, 2: site URL. */
		sprintf( __( 'Sent from %1$s (%2$s)', 'nation-builders' ), get_bloginfo( 'name' ), home_url( '/' ) ),
	);

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = $host ? preg_replace( '/^www\./', '', $host ) : 'localhost';

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'From: %s <wordpress@%s>', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $host ),
		sprintf( 'Reply-To: %s <%s>', $values['name'], $values['email'] ),
	);

	return (bool) wp_mail(
		nation_builders_inquiry_recipient(),
		/* translators: 1: inquiry type, 2: sender name. */
		sprintf( __( '%1$s — %2$s', 'nation-builders' ), $label, $values['name'] ),
		implode( "\n", $lines ),
		$headers
	);
}

/**
 * Acknowledge the inquiry to the person who sent it.
 *
 * Separate from the notification to the business, and deliberately
 * best-effort: if this fails the submission is still stored and the business
 * is still told. A customer never loses an inquiry because their own
 * acknowledgement bounced.
 *
 * @param array  $values Field values.
 * @param string $mode   Inquiry mode.
 * @param string $label  Human label for the mode.
 * @return string '1' sent, '0' failed, 'off' switched off.
 */
function nation_builders_confirm_inquiry( $values, $mode, $label ) {
	if ( ! nation_builders_enabled( 'contact_autoreply' ) ) {
		return 'off';
	}

	if ( ! is_email( $values['email'] ) ) {
		return '0';
	}

	/*
	 * The site title, not the wordmark: the wordmark is set in capitals
	 * because that is how the logo is drawn, and "Thank you for contacting
	 * NATION BUILDERS" reads as shouting in an email.
	 */
	$brand = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	if ( '' === trim( $brand ) ) {
		$brand = wp_strip_all_tags( nation_builders_text( 'brand_name' ) );
	}

	$none = __( 'Not provided', 'nation-builders' );

	$replacements = array(
		'{name}'    => $values['name'],
		'{type}'    => $values['type'],
		'{details}' => '' !== $values['details'] ? $values['details'] : $none,
		'{brand}'   => $brand,
		'{label}'   => $label,
	);

	$subject = strtr( (string) nation_builders_text( 'contact_autoreply_subject' ), $replacements );
	$body    = strtr( (string) nation_builders_text( 'contact_autoreply_body' ), $replacements );

	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = $host ? preg_replace( '/^www\./', '', $host ) : 'localhost';

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'From: %s <wordpress@%s>', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $host ),
		// Replies to the acknowledgement reach the business, not a dead address.
		sprintf( 'Reply-To: %s', nation_builders_inquiry_recipient() ),
	);

	return wp_mail( $values['email'], $subject, $body, $headers ) ? '1' : '0';
}

/**
 * The message to show after a submission, if any.
 *
 * @return array{tone:string,text:string}|null
 */
function nation_builders_inquiry_notice() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$code = isset( $_GET['nb_inquiry'] ) ? sanitize_key( wp_unslash( $_GET['nb_inquiry'] ) ) : '';

	if ( '' === $code ) {
		return null;
	}

	$messages = array(
		'sent'       => array(
			'tone' => 'good',
			'text' => nation_builders_text( 'contact_success' ),
		),
		'stored'     => array(
			'tone' => 'good',
			'text' => nation_builders_text( 'contact_success' ),
		),
		'incomplete' => array(
			'tone' => 'bad',
			'text' => __( 'Please add your name, a valid email address and the type of work, then send again.', 'nation-builders' ),
		),
		'expired'    => array(
			'tone' => 'bad',
			'text' => __( 'That form had been open a long time, so it was not sent. Please try once more.', 'nation-builders' ),
		),
		'toomany'    => array(
			'tone' => 'bad',
			'text' => __( 'Several messages have already been sent from here. Please try again later, or call instead.', 'nation-builders' ),
		),
	);

	return isset( $messages[ $code ] ) ? $messages[ $code ] : null;
}

/**
 * Columns for the Inquiries list.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function nation_builders_inquiry_columns( $columns ) {
	return array(
		'cb'        => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'     => __( 'Inquiry', 'nation-builders' ),
		'nb_email'  => __( 'Email', 'nation-builders' ),
		'nb_phone'  => __( 'Phone', 'nation-builders' ),
		'nb_type'   => __( 'Selected option', 'nation-builders' ),
		'nb_mailed' => __( 'Emailed', 'nation-builders' ),
		'date'      => __( 'Received', 'nation-builders' ),
	);
}
add_filter( 'manage_nb_inquiry_posts_columns', 'nation_builders_inquiry_columns' );

/**
 * Fill those columns.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 */
function nation_builders_inquiry_column( $column, $post_id ) {
	if ( 'nb_email' === $column ) {
		$email = (string) get_post_meta( $post_id, '_nb_email', true );

		if ( $email ) {
			printf( '<a href="mailto:%s">%s</a>', esc_attr( $email ), esc_html( $email ) );
		}
	}

	if ( 'nb_phone' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_nb_phone', true ) );
	}

	if ( 'nb_type' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_nb_type', true ) );
	}

	if ( 'nb_mailed' === $column ) {
		if ( '1' === (string) get_post_meta( $post_id, '_nb_mailed', true ) ) {
			esc_html_e( 'Yes', 'nation-builders' );
		} else {
			echo '<strong style="color:#b32d2e">' . esc_html__( 'No — saved only', 'nation-builders' ) . '</strong>';
		}
	}
}
add_action( 'manage_nb_inquiry_posts_custom_column', 'nation_builders_inquiry_column', 10, 2 );

/**
 * Show the whole inquiry on its edit screen.
 */
function nation_builders_inquiry_meta_box() {
	add_meta_box(
		'nation-builders-inquiry',
		__( 'Inquiry', 'nation-builders' ),
		static function ( $post ) {
			echo '<table class="form-table" role="presentation"><tbody>';

			$states = array(
				'1'   => __( 'Sent', 'nation-builders' ),
				'0'   => __( 'Failed — the site could not send it', 'nation-builders' ),
				'off' => __( 'Switched off', 'nation-builders' ),
			);
			$state  = (string) get_post_meta( $post->ID, '_nb_confirmed', true );

			printf(
				'<tr><th scope="row">%s</th><td>%s</td></tr>',
				esc_html__( 'Acknowledgement to sender', 'nation-builders' ),
				esc_html( isset( $states[ $state ] ) ? $states[ $state ] : __( 'Not recorded', 'nation-builders' ) )
			);

			foreach ( nation_builders_inquiry_fields() as $key => $label ) {
				$value = (string) get_post_meta( $post->ID, '_nb_' . $key, true );

				echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>';

				if ( 'email' === $key && $value ) {
					printf( '<a href="mailto:%s">%s</a>', esc_attr( $value ), esc_html( $value ) );
				} else {
					echo nl2br( esc_html( $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped here.
				}

				echo '</td></tr>';
			}

			echo '</tbody></table>';
		},
		'nb_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'nation_builders_inquiry_meta_box' );
