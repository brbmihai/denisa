<?php
/**
 * Câmpurile paginii „Trail și ultra" (page-trail-si-ultra.php).
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Înregistrează grupul de câmpuri al paginii „trail-si-ultra".
 */
function academia_register_trail_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_trail',
			'title'      => __( 'Pagina: Trail și ultra', 'academia' ),
			'location'   => academia_field_page_location( 'trail-si-ultra' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// 1. HERO.
				...academia_field_section( 'trail', 'hero', __( '1. Hero', 'academia' ) ),
				academia_field_text( 'trail', 'hero_eyebrow', __( 'Hero - eticheta mică', 'academia' ), __( 'Rândul scris de mână, portocaliu, deasupra titlului.', 'academia' ) ),
				academia_field_text( 'trail', 'hero_title', __( 'Hero - titlu', 'academia' ), __( 'Titlul principal (H1) din capul paginii.', 'academia' ) ),
				academia_field_textarea( 'trail', 'hero_lead', __( 'Hero - text introductiv', 'academia' ), 2, __( 'Paragraful de sub titlu.', 'academia' ) ),
				academia_field_text( 'trail', 'hero_cta', __( 'Hero - text buton', 'academia' ), __( 'Butonul principal din hero. Duce spre contact, cu drumul „trail" presetat.', 'academia' ) ),
				academia_field_text( 'trail', 'hero_trust', __( 'Hero - rând de încredere', 'academia' ), __( 'Rândul mic de sub buton, lângă săgeată.', 'academia' ) ),
				academia_field_image( 'trail', 'hero_photo', __( 'Fotografie de fundal - înlocuire', 'academia' ), __( 'Fotografia pe toată lățimea, din spatele titlului. Opțional - las-o goală ca să rămână fotografia aprobată. Se decupează pe toată înălțimea secțiunii; preferă o fotografie de peisaj (orizontală).', 'academia' ) ),
				academia_field_text( 'trail', 'hero_alt', __( 'Fotografie de fundal - text alternativ', 'academia' ), __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ) ),

				// 2. OBIECTIVUL TĂU.
				...academia_field_section( 'trail', 'goals', __( '2. Obiectivul tău', 'academia' ) ),
				academia_field_text( 'trail', 'goals_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_trail_goals',
					'label'        => __( 'Listă - de unde pornești', 'academia' ),
					'name'         => 'goals',
					'type'         => 'repeater',
					'instructions' => __( 'Cele 3 situații de start, afișate ca listă simplă.', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'layout'       => 'table',
					'button_label' => __( 'Adaugă rând', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'trail_goals', 'text', __( 'Text', 'academia' ) ),
					),
				),

				// 3. CE CERE CU ADEVĂRAT ALERGAREA MONTANĂ.
				...academia_field_section( 'trail', 'demands', __( '3. Ce cere cu adevărat alergarea montană', 'academia' ) ),
				academia_field_text( 'trail', 'demands_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'trail', 'demands_title', __( 'Titlu secțiune', 'academia' ) ),
				academia_field_textarea( 'trail', 'demands_intro', __( 'Paragraf introductiv', 'academia' ), 3 ),
				array(
					'key'          => 'field_academia_trail_demands',
					'label'        => __( 'Cele 5 cerințe ale muntelui', 'academia' ),
					'name'         => 'demands',
					'type'         => 'repeater',
					'instructions' => __( 'Lista „Urcările / Coborârile / …", lângă cele două fotografii polaroid. Fotografiile au propriile câmpuri, mai jos.', 'academia' ),
					'min'          => 5,
					'max'          => 5,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă rând', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'trail_demands_item', 'title', __( 'Titlu', 'academia' ) ),
						academia_field_textarea( 'trail_demands_item', 'text', __( 'Descriere', 'academia' ), 2 ),
					),
				),
				academia_field_image( 'trail', 'demands_photo_1', __( 'Ce cere alergarea montană - fotografia 1 (polaroid)', 'academia' ), __( 'Dacă o lași goală, rămâne fotografia din design. Rama polaroid decupează fotografia la raport 4:3 - o fotografie cu alt raport se va decupa pe laturi sau sus-jos.', 'academia' ) ),
				academia_field_text( 'trail', 'demands_photo_1_alt', __( 'Fotografia 1 - text alternativ', 'academia' ), __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ) ),
				academia_field_image( 'trail', 'demands_photo_2', __( 'Ce cere alergarea montană - fotografia 2 (polaroid)', 'academia' ), __( 'Dacă o lași goală, rămâne fotografia din design. Rama polaroid decupează fotografia la raport 4:3 - o fotografie cu alt raport se va decupa pe laturi sau sus-jos.', 'academia' ) ),
				academia_field_text( 'trail', 'demands_photo_2_alt', __( 'Fotografia 2 - text alternativ', 'academia' ), __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ) ),

				// 4. CUM FUNCȚIONEAZĂ PREGĂTIREA.
				...academia_field_section( 'trail', 'steps', __( '4. Cum funcționează pregătirea', 'academia' ) ),
				academia_field_text( 'trail', 'steps_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_trail_steps',
					'label'        => __( 'Pașii pregătirii', 'academia' ),
					'name'         => 'steps',
					'type'         => 'repeater',
					'instructions' => __( 'Cei 4 pași, numerotați automat 1-4 în ordinea rândurilor.', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă pas', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'trail_steps_item', 'title', __( 'Titlu pas', 'academia' ) ),
						academia_field_textarea( 'trail_steps_item', 'text', __( 'Descriere', 'academia' ), 2 ),
					),
				),
				academia_field_text( 'trail', 'steps_cta', __( 'Text buton CTA', 'academia' ), __( 'Butonul de sub lista de pași.', 'academia' ) ),
				academia_field_text( 'trail', 'steps_cta_note', __( 'Notă lângă buton', 'academia' ) ),
				academia_field_textarea( 'trail', 'plan_pointer_text', __( 'Trimitere spre planuri - text', 'academia' ), 2, __( 'Nota de sub buton, care trimite spre planurile ADVANCED/PRO.', 'academia' ) ),
				academia_field_text( 'trail', 'plan_pointer_link', __( 'Trimitere spre planuri - text link', 'academia' ), __( 'Linkul duce automat spre pagina „Planuri de antrenament".', 'academia' ) ),

				// 5. O POVESTE REALĂ.
				...academia_field_section( 'trail', 'story', __( '5. O poveste reală', 'academia' ) ),
				academia_field_text( 'trail', 'story_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				array(
					'key'          => 'field_academia_trail_story_quote',
					'label'        => __( 'Citatul, paragraf cu paragraf', 'academia' ),
					'name'         => 'story_quote',
					'type'         => 'repeater',
					'instructions' => __( 'ATENȚIE: citat VERBATIM al lui Laurențiu. Nu corecta greșeli de scriere, nu restaura diacritice, nu scurta, nu scoate emoji/emoticoane - sunt cuvintele lui exacte, iar consimțământul acoperă doar ce a scris el. Cele 5 paragrafe, în ordine.', 'academia' ),
					'min'          => 1,
					'layout'       => 'row',
					'button_label' => __( 'Adaugă paragraf', 'academia' ),
					'sub_fields'   => array(
						academia_field_textarea( 'trail_story_quote', 'text', __( 'Paragraf (verbatim)', 'academia' ), 3 ),
					),
				),
				academia_field_text( 'trail', 'story_name', __( 'Nume, sub citat', 'academia' ) ),
				academia_field_text( 'trail', 'story_caption', __( 'Descriere, sub nume', 'academia' ) ),
				academia_field_image( 'trail', 'story_avatar_img', __( 'Portret (lângă nume) - înlocuire', 'academia' ), __( 'Dacă rămâne gol, apare portretul implicit al lui Laurențiu din temă. Încarcă o fotografie doar dacă schimbi persoana din citat. E rotund și decupat - o fotografie de portret, pătrată, se încadrează cel mai bine.', 'academia' ) ),
				academia_field_text( 'trail', 'story_avatar_alt', __( 'Portret - text alternativ', 'academia' ), __( 'Descrie portretul pentru cei care nu-l pot vedea. Dacă încarci o fotografie nouă mai sus (a altei persoane), rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ) ),

				// 6. FAQ.
				...academia_field_section( 'trail', 'faq', __( '6. Întrebări frecvente', 'academia' ) ),
				academia_field_text( 'trail', 'faq_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'trail', 'faq_title', __( 'Titlu secțiune', 'academia' ) ),
				array(
					'key'          => 'field_academia_trail_faq',
					'label'        => __( 'Întrebări și răspunsuri', 'academia' ),
					'name'         => 'faq',
					'type'         => 'repeater',
					'instructions' => __( 'Cele 4 întrebări, în ordine. Prima rămâne deschisă implicit pe pagină.', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă întrebare', 'academia' ),
					'sub_fields'   => array(
						academia_field_text( 'trail_faq_item', 'question', __( 'Întrebare', 'academia' ) ),
						academia_field_textarea( 'trail_faq_item', 'answer', __( 'Răspuns', 'academia' ), 2, __( 'Poate conține <span class="ph">…</span> pentru un text neconfirmat.', 'academia' ), array( 'new_lines' => '' ) ),
					),
				),

				// 7. CTA FINAL.
				...academia_field_section( 'trail', 'final', __( '7. CTA final', 'academia' ) ),
				academia_field_text( 'trail', 'final_label', __( 'Etichetă', 'academia' ) ),
				academia_field_text( 'trail', 'final_title', __( 'Titlu', 'academia' ) ),
				academia_field_text( 'trail', 'final_cta', __( 'Text buton', 'academia' ) ),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_trail_fields' );
