<?php
/**
 * Câmpurile SCF pentru pagina Contact.
 *
 * PROPRIETAR: agentul „contact". Vezi site-nou/WP-CONTRACT.md §1 și §4.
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

function academia_register_contact_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page = get_page_by_path( 'contact' );
	$id   = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_contact',
			'title'    => __( 'Pagina: Contact', 'academia' ),
			'location' => array(
				array(
					array(
						'param'    => 'page',
						'operator' => '==',
						'value'    => $id,
					),
				),
			),
			'fields'   => array(

				/* ---------------------------------------------------- 1. BUN VENIT */
				array(
					'key'       => 'field_academia_contact_tab_hero',
					'label'     => __( '1. Bun venit', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_section_hero_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_hero_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'           => 'field_academia_contact_hero_label',
					'label'         => __( 'Etichetă (deasupra titlului)', 'academia' ),
					'name'          => 'contact_hero_label',
					'type'          => 'text',
					'instructions'  => __( 'Rândul mic de sus, pe fond întunecat. Dacă lași gol și salvezi, eticheta nu mai apare în pagină.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_hero_title',
					'label'         => __( 'Titlu (H1)', 'academia' ),
					'name'          => 'contact_hero_title',
					'type'          => 'text',
					'instructions'  => __( 'Titlul principal al paginii de contact.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_hero_lead',
					'label'         => __( 'Text introductiv', 'academia' ),
					'name'          => 'contact_hero_lead',
					'type'          => 'textarea',
					'rows'          => 3,
					'instructions'  => __( 'Paragraful de sub titlu, pe fond întunecat.', 'academia' ),
					
				),

				/* -------------------------------------------- 2. FORMULAR - intro */
				array(
					'key'       => 'field_academia_contact_tab_form',
					'label'     => __( '2. Formular - text general', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_section_form_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_form_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'           => 'field_academia_contact_form_title',
					'label'         => __( 'Titlul formularului', 'academia' ),
					'name'          => 'contact_form_title',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_msg_required',
					'label'         => __( 'Mesaj de eroare - câmp necompletat', 'academia' ),
					'name'          => 'contact_msg_required',
					'type'          => 'text',
					'instructions'  => __( 'Același mesaj apare la câmpurile obligatorii pentru nivel, nume, e-mail, telefon și obiectiv când sunt lăsate necompletate.', 'academia' ),
					
				),

				/* ---------------------------------------- 2a. Formular - „De unde pornești" */
				array(
					'key'       => 'field_academia_contact_tab_drum',
					'label'     => __( '2a. Formular - „De unde pornești acum?"', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_drum_legend',
					'label'         => __( 'Întrebare (legendă grup)', 'academia' ),
					'name'          => 'contact_drum_legend',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_drum_help',
					'label'         => __( 'Text ajutător', 'academia' ),
					'name'          => 'contact_drum_help',
					'type'          => 'text',
					
				),
				array(
					'key'          => 'field_academia_contact_drum1_title',
					'label'        => __( 'Varianta 1 (începător) - titlu', 'academia' ),
					'name'         => 'contact_drum1_title',
					'type'         => 'text',
					'instructions' => __( 'Corespunde opțiunii radio cu value="incepator" - nu schimba ordinea cardurilor.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_contact_drum2_title',
					'label'        => __( 'Varianta 2 (obiectiv) - titlu', 'academia' ),
					'name'         => 'contact_drum2_title',
					'type'         => 'text',
					'instructions' => __( 'Corespunde opțiunii radio cu value="obiectiv".', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_contact_drum3_title',
					'label'        => __( 'Varianta 3 (trail) - titlu', 'academia' ),
					'name'         => 'contact_drum3_title',
					'type'         => 'text',
					'instructions' => __( 'Corespunde opțiunii radio cu value="trail".', 'academia' ),
					
				),

				/* -------------------------------------------- 2b. Formular - plan */
				array(
					'key'       => 'field_academia_contact_tab_plan',
					'label'     => __( '2b. Formular - plan preferat', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_plan_label',
					'label'         => __( 'Etichetă câmp (fără „(opțional)", care e fix)', 'academia' ),
					'name'          => 'contact_plan_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_plan_help',
					'label'         => __( 'Text ajutător', 'academia' ),
					'name'          => 'contact_plan_help',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_plan_basic',
					'label'         => __( 'Opțiune plan BASIC', 'academia' ),
					'name'          => 'contact_plan_basic',
					'type'          => 'text',
					'instructions'  => __( 'Corespunde value="basic". Prețul vine din faptele confirmate - nu-l schimba fără decizie de client.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_plan_advanced',
					'label'         => __( 'Opțiune plan ADVANCED', 'academia' ),
					'name'          => 'contact_plan_advanced',
					'type'          => 'text',
					'instructions'  => __( 'Corespunde value="advanced".', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_plan_pro',
					'label'         => __( 'Opțiune plan PRO', 'academia' ),
					'name'          => 'contact_plan_pro',
					'type'          => 'text',
					'instructions'  => __( 'Corespunde value="pro".', 'academia' ),
					
				),

				/* -------------------------------------- 2c. Formular - Despre tine */
				array(
					'key'       => 'field_academia_contact_tab_about',
					'label'     => __( '2c. Formular - „Despre tine"', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_section_title',
					'label'         => __( 'Titlul secțiunii', 'academia' ),
					'name'          => 'contact_section_title',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_name_label',
					'label'         => __( 'Nume - etichetă', 'academia' ),
					'name'          => 'contact_name_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_name_placeholder',
					'label'         => __( 'Nume - placeholder', 'academia' ),
					'name'          => 'contact_name_placeholder',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_email_label',
					'label'         => __( 'Email - etichetă', 'academia' ),
					'name'          => 'contact_email_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_email_placeholder',
					'label'         => __( 'Email - placeholder', 'academia' ),
					'name'          => 'contact_email_placeholder',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_phone_label',
					'label'         => __( 'Telefon - etichetă', 'academia' ),
					'name'          => 'contact_phone_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_phone_placeholder',
					'label'         => __( 'Telefon - placeholder', 'academia' ),
					'name'          => 'contact_phone_placeholder',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_phone_help',
					'label'         => __( 'Telefon - text ajutător', 'academia' ),
					'name'          => 'contact_phone_help',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_goal_label',
					'label'         => __( 'Obiectiv - etichetă', 'academia' ),
					'name'          => 'contact_goal_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_goal_placeholder',
					'label'         => __( 'Obiectiv - placeholder', 'academia' ),
					'name'          => 'contact_goal_placeholder',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_goal_help',
					'label'         => __( 'Obiectiv - text ajutător', 'academia' ),
					'name'          => 'contact_goal_help',
					'type'          => 'text',
					
				),

				/* ------------------------------------ 2d. Formular - consimțământ */
				array(
					'key'       => 'field_academia_contact_tab_consent',
					'label'     => __( '2d. Formular - consimțământ și acțiuni', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_consent_text',
					'label'         => __( 'Text început bifă', 'academia' ),
					'name'          => 'contact_consent_text',
					'type'          => 'textarea',
					'rows'          => 2,
					'instructions'  => __( 'Începutul textului de lângă bifă, fără link. Șablonul adaugă linkul „politica de confidențialitate”. Exemplu: Am citit', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_submit_label',
					'label'         => __( 'Text buton trimitere', 'academia' ),
					'name'          => 'contact_submit_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_form_note',
					'label'         => __( 'Notă sub buton', 'academia' ),
					'name'          => 'contact_form_note',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_success_title',
					'label'         => __( 'Succes - titlu', 'academia' ),
					'name'          => 'contact_success_title',
					'type'          => 'text',
					'instructions'  => __( 'Apare după ce formularul e trimis cu succes, înainte de redirecționarea spre pagina de mulțumire.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_success_text',
					'label'         => __( 'Succes - text', 'academia' ),
					'name'          => 'contact_success_text',
					'type'          => 'text',
					
				),

				/* -------------------------------------------------- 2e. Date de contact */
				array(
					'key'       => 'field_academia_contact_tab_info',
					'label'     => __( '2e. Date de contact reale', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_info_title',
					'label'         => __( 'Titlu bloc contact direct', 'academia' ),
					'name'          => 'contact_info_title',
					'type'          => 'text',
					'instructions'  => __( 'Email-ul, telefonul, WhatsApp-ul și orașul de mai jos NU se editează aici - vin din „Date generale" (meniul Date generale din admin), ca să fie identice cu subsolul.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_contact_aside_photo',
					'label'         => __( 'Date de contact - fotografie', 'academia' ),
					'name'          => 'aside_photo',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Fotografia de lângă formular. Dacă o lași goală, rămâne cea din design.', 'academia' ),
				),
				array(
					'key'           => 'field_academia_contact_aside_photo_alt',
					'label'         => __( 'Date de contact - fotografie, text alternativ', 'academia' ),
					'name'          => 'aside_photo_alt',
					'type'          => 'text',
					'instructions'  => __( 'Descrie fotografia pentru persoanele care nu o pot vedea (cititoare de ecran). Rescrie-l când înlocuiești fotografia de mai sus.', 'academia' ),
					
				),

				/* -------------------------------------------- 3. CE URMEAZĂ */
				array(
					'key'       => 'field_academia_contact_tab_next',
					'label'     => __( '3. Ce urmează după ce trimiți', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_contact_section_next_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_next_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'           => 'field_academia_contact_next_label',
					'label'         => __( 'Etichetă secțiune', 'academia' ),
					'name'          => 'contact_next_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_contact_next_title',
					'label'         => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'          => 'contact_next_title',
					'type'          => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_contact_step_title',
							'label' => __( 'Titlu pas', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_contact_step_text',
							'label' => __( 'Text pas', 'academia' ),
							'name'  => 'text',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
					
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_contact_fields' );
