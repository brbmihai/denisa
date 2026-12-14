<?php
/**
 * Câmpurile SCF pentru pagina Contact.
 *
 * Formularul însuși (id-uri, name-uri, value-uri, data-*) NU e editabil de
 * aici - e hardcodat în page-contact.php, pentru că conversion.js și
 * contact.js se leagă de el exact. Aici devine câmp doar TEXTUL: etichete,
 * titluri/descrieri de opțiuni, texte ajutătoare, mesaje de eroare, textul de
 * consimțământ, eticheta butonului și textul de succes.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Înregistrează grupul de câmpuri al paginii Contact.
 */
function academia_register_contact_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_contact',
			'title'    => __( 'Pagina: Contact', 'academia' ),
			'location' => academia_field_page_location( 'contact' ),
			'fields'   => array(

				/* ---------------------------------------------------- 1. BUN VENIT */
				...academia_field_section( 'contact', 'hero', __( '1. Bun venit', 'academia' ) ),
				academia_field_text( '', 'contact_hero_label', __( 'Etichetă (deasupra titlului)', 'academia' ), __( 'Rândul mic de sus, pe fond întunecat. Dacă lași gol și salvezi, eticheta nu mai apare în pagină.', 'academia' ) ),
				academia_field_text( '', 'contact_hero_title', __( 'Titlu (H1)', 'academia' ), __( 'Titlul principal al paginii de contact.', 'academia' ) ),
				academia_field_textarea( '', 'contact_hero_lead', __( 'Text introductiv', 'academia' ), 3, __( 'Paragraful de sub titlu, pe fond întunecat.', 'academia' ) ),

				/* -------------------------------------------- 2. FORMULAR - intro */
				...academia_field_section( 'contact', 'form', __( '2. Formular - text general', 'academia' ) ),
				academia_field_text( '', 'contact_form_title', __( 'Titlul formularului', 'academia' ) ),
				academia_field_text( '', 'contact_msg_required', __( 'Mesaj de eroare - câmp necompletat', 'academia' ), __( 'Același mesaj apare la câmpurile obligatorii pentru nivel, nume, e-mail, telefon și obiectiv când sunt lăsate necompletate.', 'academia' ) ),

				/* ---------------------------------------- 2a. Formular - „De unde pornești" */
				academia_field_tab( 'contact', 'drum', __( '2a. Formular - „De unde pornești acum?"', 'academia' ) ),
				academia_field_text( '', 'contact_drum_legend', __( 'Întrebare (legendă grup)', 'academia' ) ),
				academia_field_text( '', 'contact_drum_help', __( 'Text ajutător', 'academia' ) ),
				academia_field_text( '', 'contact_drum1_title', __( 'Varianta 1 (începător) - titlu', 'academia' ), __( 'Corespunde opțiunii radio cu value="incepator" - nu schimba ordinea cardurilor.', 'academia' ) ),
				academia_field_text( '', 'contact_drum2_title', __( 'Varianta 2 (obiectiv) - titlu', 'academia' ), __( 'Corespunde opțiunii radio cu value="obiectiv".', 'academia' ) ),
				academia_field_text( '', 'contact_drum3_title', __( 'Varianta 3 (trail) - titlu', 'academia' ), __( 'Corespunde opțiunii radio cu value="trail".', 'academia' ) ),

				/* -------------------------------------------- 2b. Formular - plan */
				academia_field_tab( 'contact', 'plan', __( '2b. Formular - plan preferat', 'academia' ) ),
				academia_field_text( '', 'contact_plan_label', __( 'Etichetă câmp (fără „(opțional)", care e fix)', 'academia' ) ),
				academia_field_text( '', 'contact_plan_help', __( 'Text ajutător', 'academia' ) ),
				academia_field_text( '', 'contact_plan_basic', __( 'Opțiune plan BASIC', 'academia' ), __( 'Corespunde value="basic". Prețul vine din faptele confirmate - nu-l schimba fără decizie de client.', 'academia' ) ),
				academia_field_text( '', 'contact_plan_advanced', __( 'Opțiune plan ADVANCED', 'academia' ), __( 'Corespunde value="advanced".', 'academia' ) ),
				academia_field_text( '', 'contact_plan_pro', __( 'Opțiune plan PRO', 'academia' ), __( 'Corespunde value="pro".', 'academia' ) ),

				/* -------------------------------------- 2c. Formular - Despre tine */
				academia_field_tab( 'contact', 'about', __( '2c. Formular - „Despre tine"', 'academia' ) ),
				academia_field_text( '', 'contact_section_title', __( 'Titlul secțiunii', 'academia' ) ),
				academia_field_text( '', 'contact_name_label', __( 'Nume - etichetă', 'academia' ) ),
				academia_field_text( '', 'contact_name_placeholder', __( 'Nume - placeholder', 'academia' ) ),
				academia_field_text( '', 'contact_email_label', __( 'Email - etichetă', 'academia' ) ),
				academia_field_text( '', 'contact_email_placeholder', __( 'Email - placeholder', 'academia' ) ),
				academia_field_text( '', 'contact_phone_label', __( 'Telefon - etichetă', 'academia' ) ),
				academia_field_text( '', 'contact_phone_placeholder', __( 'Telefon - placeholder', 'academia' ) ),
				academia_field_text( '', 'contact_phone_help', __( 'Telefon - text ajutător', 'academia' ) ),
				academia_field_text( '', 'contact_goal_label', __( 'Obiectiv - etichetă', 'academia' ) ),
				academia_field_text( '', 'contact_goal_placeholder', __( 'Obiectiv - placeholder', 'academia' ) ),
				academia_field_text( '', 'contact_goal_help', __( 'Obiectiv - text ajutător', 'academia' ) ),

				/* ------------------------------------ 2d. Formular - consimțământ */
				academia_field_tab( 'contact', 'consent', __( '2d. Formular - consimțământ și acțiuni', 'academia' ) ),
				academia_field_textarea( '', 'contact_consent_text', __( 'Text început bifă', 'academia' ), 2, __( 'Începutul textului de lângă bifă, fără link. Șablonul adaugă linkul „politica de confidențialitate”. Exemplu: Am citit', 'academia' ) ),
				academia_field_text( '', 'contact_submit_label', __( 'Text buton trimitere', 'academia' ) ),
				academia_field_text( '', 'contact_form_note', __( 'Notă sub buton', 'academia' ) ),
				academia_field_text( '', 'contact_success_title', __( 'Succes - titlu', 'academia' ), __( 'Apare după ce formularul e trimis cu succes, înainte de redirecționarea spre pagina de mulțumire.', 'academia' ) ),
				academia_field_text( '', 'contact_success_text', __( 'Succes - text', 'academia' ) ),

				/* -------------------------------------------------- 2e. Date de contact */
				academia_field_tab( 'contact', 'info', __( '2e. Date de contact reale', 'academia' ) ),
				academia_field_text( '', 'contact_info_title', __( 'Titlu bloc contact direct', 'academia' ), __( 'Email-ul, telefonul, WhatsApp-ul și orașul de mai jos NU se editează aici - vin din „Date generale" (meniul Date generale din admin), ca să fie identice cu subsolul.', 'academia' ) ),
				academia_field_image( 'contact', 'aside_photo', __( 'Date de contact - fotografie', 'academia' ), __( 'Fotografia de lângă formular. Dacă o lași goală, rămâne cea din design.', 'academia' ) ),
				academia_field_text( 'contact', 'aside_photo_alt', __( 'Date de contact - fotografie, text alternativ', 'academia' ), __( 'Descrie fotografia pentru persoanele care nu o pot vedea (cititoare de ecran). Rescrie-l când înlocuiești fotografia de mai sus.', 'academia' ) ),

				/* -------------------------------------------- 3. CE URMEAZĂ */
				...academia_field_section( 'contact', 'next', __( '3. Ce urmează după ce trimiți', 'academia' ) ),
				academia_field_text( '', 'contact_next_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( '', 'contact_next_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_contact_steps',
					'label'        => __( 'Pașii (exact 3)', 'academia' ),
					'name'         => 'contact_steps',
					'type'         => 'repeater',
					'instructions' => __( 'Cei 3 pași afișați în ordine. Nu publică durata, formatul (telefon/video/email) sau cine răspunde - decizie client 2026-12-08.', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă pas', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'contact_step', 'title', __( 'Titlu pas', 'academia' ) ),
						academia_field_textarea( 'contact_step', 'text', __( 'Text pas', 'academia' ), 2 ),
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_contact_fields' );
