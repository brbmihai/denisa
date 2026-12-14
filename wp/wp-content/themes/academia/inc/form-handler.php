<?php
/**
 * Formularul de contact - handler server-side.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Tipul de postare privat în care se salvează cererile. */
function academia_register_lead_cpt() {
	register_post_type(
		'academia_lead',
		array(
			'labels' => array(
				'name'          => __( 'Cereri de discuție', 'academia' ),
				'singular_name' => __( 'Cerere de discuție', 'academia' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'academia_register_lead_cpt' );

/**
 * Numele acțiunii din admin-post.php.
 */
const ACADEMIA_DISCUSSION_ACTION = 'academia_discussion';

/**
 * Turnstile e activ doar când ambele chei sunt setate în Date generale.
 */
function academia_turnstile_enabled() {
	$opt  = academia_options_id();
	$site = academia_field( 'turnstile_site_key', $opt );
	$secret = academia_field( 'turnstile_secret_key', $opt );

	return is_string( $site ) && '' !== trim( $site )
		&& is_string( $secret ) && '' !== trim( $secret );
}

/**
 * @return string
 */
function academia_turnstile_site_key() {
	if ( ! academia_turnstile_enabled() ) {
		return '';
	}

	$key = academia_field( 'turnstile_site_key', academia_options_id() );

	return is_string( $key ) ? trim( $key ) : '';
}

/**
 * @return string
 */
function academia_turnstile_secret_key() {
	if ( ! academia_turnstile_enabled() ) {
		return '';
	}

	$key = academia_field( 'turnstile_secret_key', academia_options_id() );

	return is_string( $key ) ? trim( $key ) : '';
}

/**
 * Validează token-ul Turnstile la Cloudflare (server-side obligatoriu).
 *
 * @param string $token Valoarea din cf-turnstile-response.
 * @return bool
 */
function academia_turnstile_verify_token( $token ) {
	if ( ! academia_turnstile_enabled() ) {
		return true;
	}

	$token = trim( (string) $token );

	if ( '' === $token ) {
		return false;
	}

	$response = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 12,
			'body'    => array(
				'secret'   => academia_turnstile_secret_key(),
				'response' => $token,
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	return is_array( $body ) && ! empty( $body['success'] );
}

/**
 * Formularul include un nonce, un marcaj de timp și un UUID per afișare.
 */
function academia_discussion_nocache_contact() {
	if ( is_page( 'contact' ) ) {
		nocache_headers();
	}
}
add_action( 'template_redirect', 'academia_discussion_nocache_contact' );

/**
 * Mesajele afișate lângă formular pentru erorile de trimitere.
 */
function academia_discussion_message( $code ) {
	$messages = array(
		'validare'  => __( 'Verifică datele completate și încearcă din nou.', 'academia' ),
		'turnstile' => __( 'Verificarea anti-spam nu a reușit. Reîncearcă verificarea.', 'academia' ),
		'sesiune'   => __( 'Sesiunea a expirat. Reîncarcă pagina înainte de a trimite din nou.', 'academia' ),
		'trimitere' => __( 'Mesajul nu a putut fi trimis. Încearcă din nou.', 'academia' ),
	);

	return $messages[ $code ] ?? '';
}

/**
 * Validează și igienizează datele trimise. Nu are încredere în client.
 *
 * @param array $raw $_POST (sau $_REQUEST) brut.
 * @return array{ok: bool, data: array, error: string}
 */
function academia_validate_discussion_submission( array $raw ) {
	$drum_allowed = array( 'incepator', 'obiectiv', 'trail' );
	$plan_allowed = array( '', 'basic', 'advanced', 'pro' );

	$drum = isset( $raw['drum'] ) ? sanitize_key( wp_unslash( $raw['drum'] ) ) : '';
	$plan = isset( $raw['plan'] ) ? sanitize_key( wp_unslash( $raw['plan'] ) ) : '';
	$name = isset( $raw['name'] ) ? trim( sanitize_text_field( wp_unslash( $raw['name'] ) ) ) : '';
	$email = isset( $raw['email'] ) ? trim( sanitize_email( wp_unslash( $raw['email'] ) ) ) : '';
	$phone = isset( $raw['phone'] ) ? trim( sanitize_text_field( wp_unslash( $raw['phone'] ) ) ) : '';
	$goal = isset( $raw['goal'] ) ? trim( sanitize_textarea_field( wp_unslash( $raw['goal'] ) ) ) : '';
	$consent = isset( $raw['consent'] ) ? sanitize_key( wp_unslash( $raw['consent'] ) ) : '';

	if ( ! in_array( $drum, $drum_allowed, true ) ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( ! in_array( $plan, $plan_allowed, true ) ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( '' === $name ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( '' === $email || ! is_email( $email ) || ! preg_match( '/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $email ) ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( '' === $phone || ! preg_match( '/^[+()\d\s.\-]+$/', $phone ) ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	$phone_digits = preg_match_all( '/\d/', $phone );

	if ( $phone_digits < 9 || $phone_digits > 15 ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( '' === $goal ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	if ( 'da' !== $consent ) {
		return array( 'ok' => false, 'data' => array(), 'error' => 'validare' );
	}

	return array(
		'ok'    => true,
		'data'  => compact( 'drum', 'plan', 'name', 'email', 'phone', 'goal', 'consent' ),
		'error' => '',
	);
}

/* -------------------------------------------------------------------------
 * 4. Handler-ul admin-post.php.
 * ---------------------------------------------------------------------- */

/**
 * Trimite eroarea ca JSON sau revine la formular în cazul unui POST nativ.
 */
function academia_discussion_fail( $code, $status, $is_ajax ) {
	if ( $is_ajax ) {
		wp_send_json_error(
			array( 'code' => $code, 'message' => academia_discussion_message( $code ) ),
			$status
		);
	}

	wp_safe_redirect( academia_page_url( 'contact', array( 'eroare' => $code ) ) );
	exit;
}

/**
 * Salvează cererea o singură dată. Blocarea după UUID acoperă inclusiv o
 * reîncercare în timp ce primul POST se termină pe server.
 */
function academia_store_discussion( $request_id, $data ) {
	global $wpdb;

	$slug = 'discussion-' . $request_id;
	$lock = 'academia_' . md5( $wpdb->posts . ':' . $slug );

	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) ) ) {
		return false;
	}

	try {
		if ( get_page_by_path( $slug, OBJECT, array( 'academia_lead' ) ) ) {
			return true;
		}

		$data['consent_at'] = gmdate( 'c' );
		$lead_id = wp_insert_post(
			array(
				'post_type'   => 'academia_lead',
				'post_status' => 'private',
				'post_title'  => sprintf( '%s - %s', $data['name'], date_i18n( 'd.m.Y H:i' ) ),
				'post_name'   => $slug,
				'meta_input'  => $data,
			),
			true
		);

		if ( is_wp_error( $lead_id ) || ! $lead_id ) {
			return false;
		}
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}

	academia_send_discussion_notification( $data );

	return true;
}

/**
 * Handler-ul admin-post.php pentru vizitatori autentificați și neautentificați.
 */
function academia_handle_discussion_submission() {
	$is_ajax = ! empty( $_POST['ajax'] );
	$nonce = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, ACADEMIA_DISCUSSION_ACTION ) ) {
		academia_discussion_fail( 'sesiune', 403, $is_ajax );
	}

	$rendered_at = isset( $_POST['ts'] ) ? (int) $_POST['ts'] : 0;
	if ( $rendered_at <= 0 || ( time() - $rendered_at ) < 2 ) {
		// Browserul poate reîncerca după ce a trecut pragul.
		academia_discussion_fail( 'trimitere', 400, $is_ajax );
	}

	$request_id = isset( $_POST['request_id'] ) ? sanitize_text_field( wp_unslash( $_POST['request_id'] ) ) : '';
	$result = academia_validate_discussion_submission( $_POST );
	if ( ! wp_is_uuid( $request_id, 4 ) || ! $result['ok'] ) {
		academia_discussion_fail( 'validare', 422, $is_ajax );
	}

	$turnstile_token = isset( $_POST['cf-turnstile-response'] )
		? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) )
		: '';
	if ( ! academia_turnstile_verify_token( $turnstile_token ) ) {
		academia_discussion_fail( 'turnstile', 403, $is_ajax );
	}

	if ( ! academia_store_discussion( strtolower( $request_id ), $result['data'] ) ) {
		academia_discussion_fail( 'trimitere', 500, $is_ajax );
	}

	$redirect = academia_page_url( 'multumim' );
	if ( $is_ajax ) {
		wp_send_json_success( array( 'redirect' => $redirect ) );
	}

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_nopriv_' . ACADEMIA_DISCUSSION_ACTION, 'academia_handle_discussion_submission' );
add_action( 'admin_post_' . ACADEMIA_DISCUSSION_ACTION, 'academia_handle_discussion_submission' );

/**
 * Trimite notificarea pe email, într-un text simplu, ușor de citit.
 *
 * @param array $data Datele validate din formular.
 * @return void
 */
function academia_send_discussion_notification( array $data ) {
	$drum_labels = array(
		'incepator' => 'Este la început',
		'obiectiv'  => 'Are un obiectiv personal',
		'trail'     => 'Se pregătește pentru trail sau concurs',
	);

	$plan_labels = array(
		''         => 'Nu a ales încă un plan',
		'basic'    => 'BASIC',
		'advanced' => 'ADVANCED',
		'pro'      => 'PRO',
	);

	$to = academia_field( 'email', academia_options_id() );

	$subject = sprintf( 'Cerere nouă de discuție - %s', $data['name'] );

	$body = "Ai o cerere nouă de discuție prin formularul de pe site.\n\n"
		. 'Nume: ' . $data['name'] . "\n"
		. 'Email: ' . $data['email'] . "\n"
		. 'Telefon: ' . $data['phone'] . "\n\n"
		. 'De unde pornește: ' . ( $drum_labels[ $data['drum'] ] ?? $data['drum'] ) . "\n"
		. 'Plan la care s-a uitat: ' . ( $plan_labels[ $data['plan'] ] ?? $data['plan'] ) . "\n\n"
		. "Obiectivul ei/lui:\n" . $data['goal'] . "\n\n"
		. 'Trimis pe ' . date_i18n( 'd.m.Y H:i' ) . '.';

	$headers = array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' );

	wp_mail( $to, $subject, $body, $headers );
}

/* -------------------------------------------------------------------------
 * 5. Admin: o listă utilizabilă pentru „Cereri de discuție".
 * ---------------------------------------------------------------------- */

/**
 * Coloanele listei din admin.
 *
 * @param array $columns Coloanele implicite.
 * @return array
 */
function academia_lead_columns( $columns ) {
	$columns = array(
		'cb'    => $columns['cb'],
		'title' => __( 'Nume', 'academia' ),
	);

	$columns['lead_email'] = __( 'Email', 'academia' );
	$columns['lead_phone'] = __( 'Telefon', 'academia' );
	$columns['lead_drum']  = __( 'Drum', 'academia' );
	$columns['lead_plan']  = __( 'Plan', 'academia' );
	$columns['date']       = __( 'Data', 'academia' );

	return $columns;
}
add_filter( 'manage_academia_lead_posts_columns', 'academia_lead_columns' );

/**
 * Conținutul fiecărei coloane proprii.
 *
 * @param string $column  Numele coloanei.
 * @param int    $post_id ID-ul cererii.
 * @return void
 */
function academia_lead_column_content( $column, $post_id ) {
	$drum_labels = array(
		'incepator' => 'La început',
		'obiectiv'  => 'Obiectiv personal',
		'trail'     => 'Trail / concurs',
	);

	$plan_labels = array(
		''         => '-',
		'basic'    => 'BASIC',
		'advanced' => 'ADVANCED',
		'pro'      => 'PRO',
	);

	switch ( $column ) {
		case 'lead_email':
			echo esc_html( get_post_meta( $post_id, 'email', true ) );
			break;
		case 'lead_phone':
			echo esc_html( get_post_meta( $post_id, 'phone', true ) );
			break;
		case 'lead_drum':
			$drum = get_post_meta( $post_id, 'drum', true );
			echo esc_html( $drum_labels[ $drum ] ?? $drum );
			break;
		case 'lead_plan':
			$plan = get_post_meta( $post_id, 'plan', true );
			echo esc_html( $plan_labels[ $plan ] ?? $plan );
			break;
	}
}
add_action( 'manage_academia_lead_posts_custom_column', 'academia_lead_column_content', 10, 2 );
