<?php
/**
 * Câmpurile paginii „Trail și ultra".
 *
 * Proprietate: agentul „trail" (vezi site-nou/WP-CONTRACT.md §1). Fiecare câmp
 * are `default_value` egal cu textul exact din
 * site-nou/htdocs/trail-si-ultra.html, iar șablonul (page-trail-si-ultra.php)
 * repetă aceeași valoare ca fallback - pagina randează identic și cu baza
 * golită.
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

	$page = get_page_by_path( 'trail-si-ultra' );
	$id   = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_trail',
			'title'    => __( 'Pagina: Trail și ultra', 'academia' ),
			'location' => array(
				array(
					array(
						'param'    => 'page',
						'operator' => '==',
						'value'    => $id,
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// 1. HERO.
				array(
					'key'       => 'field_academia_trail_tab_hero',
					'label'     => __( '1. Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_hero_on',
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
					'key'          => 'field_academia_trail_hero_eyebrow',
					'label'        => __( 'Hero - eticheta mică', 'academia' ),
					'name'         => 'hero_eyebrow',
					'type'         => 'text',
					'instructions' => __( 'Rândul scris de mână, portocaliu, deasupra titlului.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_hero_title',
					'label'        => __( 'Hero - titlu', 'academia' ),
					'name'         => 'hero_title',
					'type'         => 'text',
					'instructions' => __( 'Titlul principal (H1) din capul paginii.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_hero_lead',
					'label'        => __( 'Hero - text introductiv', 'academia' ),
					'name'         => 'hero_lead',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Paragraful de sub titlu.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_hero_cta',
					'label'        => __( 'Hero - text buton', 'academia' ),
					'name'         => 'hero_cta',
					'type'         => 'text',
					'instructions' => __( 'Butonul principal din hero. Duce spre contact, cu drumul „trail" presetat.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_hero_trust',
					'label'        => __( 'Hero - rând de încredere', 'academia' ),
					'name'         => 'hero_trust',
					'type'         => 'text',
					'instructions' => __( 'Rândul mic de sub buton, lângă săgeată.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_trail_hero_photo',
					'label'         => __( 'Fotografie de fundal - înlocuire', 'academia' ),
					'name'          => 'hero_photo',
					'type'          => 'image',
					'instructions'  => __( 'Fotografia pe toată lățimea, din spatele titlului. Opțional - las-o goală ca să rămână fotografia aprobată. Se decupează pe toată înălțimea secțiunii; preferă o fotografie de peisaj (orizontală).', 'academia' ),
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'          => 'field_academia_trail_hero_alt',
					'label'        => __( 'Fotografie de fundal - text alternativ', 'academia' ),
					'name'         => 'hero_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ),
					
				),

				// 2. OBIECTIVUL TĂU.
				array(
					'key'       => 'field_academia_trail_tab_goals',
					'label'     => __( '2. Obiectivul tău', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_goals_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_goals_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_goals_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'goals_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_trail_goals_text',
							'label' => __( 'Text', 'academia' ),
							'name'  => 'text',
							'type'  => 'text',
						),
					),
					
				),

				// 3. CE CERE CU ADEVĂRAT ALERGAREA MONTANĂ.
				array(
					'key'       => 'field_academia_trail_tab_demands',
					'label'     => __( '3. Ce cere cu adevărat alergarea montană', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_demands_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_demands_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_demands_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'demands_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_demands_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'demands_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_demands_intro',
					'label'        => __( 'Paragraf introductiv', 'academia' ),
					'name'         => 'demands_intro',
					'type'         => 'textarea',
					'rows'         => 3,
					
				),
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
						array(
							'key'   => 'field_academia_trail_demands_item_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_trail_demands_item_text',
							'label' => __( 'Descriere', 'academia' ),
							'name'  => 'text',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
					
				),
				array(
					'key'           => 'field_academia_trail_demands_photo_1',
					'label'         => __( 'Ce cere alergarea montană - fotografia 1 (polaroid)', 'academia' ),
					'name'          => 'demands_photo_1',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Dacă o lași goală, rămâne fotografia din design. Rama polaroid decupează fotografia la raport 4:3 - o fotografie cu alt raport se va decupa pe laturi sau sus-jos.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_trail_demands_photo_1_alt',
					'label'        => __( 'Fotografia 1 - text alternativ', 'academia' ),
					'name'         => 'demands_photo_1_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_trail_demands_photo_2',
					'label'         => __( 'Ce cere alergarea montană - fotografia 2 (polaroid)', 'academia' ),
					'name'          => 'demands_photo_2',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Dacă o lași goală, rămâne fotografia din design. Rama polaroid decupează fotografia la raport 4:3 - o fotografie cu alt raport se va decupa pe laturi sau sus-jos.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_trail_demands_photo_2_alt',
					'label'        => __( 'Fotografia 2 - text alternativ', 'academia' ),
					'name'         => 'demands_photo_2_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ),
					
				),

				// 4. CUM FUNCȚIONEAZĂ PREGĂTIREA.
				array(
					'key'       => 'field_academia_trail_tab_steps',
					'label'     => __( '4. Cum funcționează pregătirea', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_steps_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_steps_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_steps_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'steps_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_trail_steps_item_title',
							'label' => __( 'Titlu pas', 'academia' ),
							'name'  => 'title',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_academia_trail_steps_item_text',
							'label' => __( 'Descriere', 'academia' ),
							'name'  => 'text',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
					
				),
				array(
					'key'          => 'field_academia_trail_steps_cta',
					'label'        => __( 'Text buton CTA', 'academia' ),
					'name'         => 'steps_cta',
					'type'         => 'text',
					'instructions' => __( 'Butonul de sub lista de pași.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_steps_cta_note',
					'label'        => __( 'Notă lângă buton', 'academia' ),
					'name'         => 'steps_cta_note',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_plan_pointer_text',
					'label'        => __( 'Trimitere spre planuri - text', 'academia' ),
					'name'         => 'plan_pointer_text',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Nota de sub buton, care trimite spre planurile ADVANCED/PRO.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_trail_plan_pointer_link',
					'label'        => __( 'Trimitere spre planuri - text link', 'academia' ),
					'name'         => 'plan_pointer_link',
					'type'         => 'text',
					'instructions' => __( 'Linkul duce automat spre pagina „Planuri de antrenament".', 'academia' ),
					
				),

				// 5. O POVESTE REALĂ.
				array(
					'key'       => 'field_academia_trail_tab_story',
					'label'     => __( '5. O poveste reală', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_story_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_story_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_story_title',
					'label'        => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'         => 'story_title',
					'type'         => 'text',
					
				),
				array(
					'key'           => 'field_academia_trail_story_photo',
					'label'         => __( 'Fotografia secțiunii - înlocuire', 'academia' ),
					'name'          => 'story_photo',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Fotografia de deasupra citatului. Opțional - las-o goală ca să rămână fotografia din design. Nu e decupată; o fotografie îngustă, pe verticală (gen portret), se încadrează cel mai bine.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_trail_story_photo_alt',
					'label'        => __( 'Fotografia secțiunii - text alternativ', 'academia' ),
					'name'         => 'story_photo_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie fotografia pentru cei care nu o pot vedea. Dacă încarci o fotografie nouă mai sus, rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ),
					
				),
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
						array(
							'key'   => 'field_academia_trail_story_quote_text',
							'label' => __( 'Paragraf (verbatim)', 'academia' ),
							'name'  => 'text',
							'type'  => 'textarea',
							'rows'  => 3,
						),
					),
					
				),
				array(
					'key'          => 'field_academia_trail_story_name',
					'label'        => __( 'Nume, sub citat', 'academia' ),
					'name'         => 'story_name',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_story_caption',
					'label'        => __( 'Descriere, sub nume', 'academia' ),
					'name'         => 'story_caption',
					'type'         => 'text',
					
				),
				array(
					'key'           => 'field_academia_trail_story_avatar_img',
					'label'         => __( 'Portret (lângă nume) - înlocuire', 'academia' ),
					'name'          => 'story_avatar_img',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Dacă rămâne gol, apare portretul implicit al lui Laurențiu din temă. Încarcă o fotografie doar dacă schimbi persoana din citat. E rotund și decupat - o fotografie de portret, pătrată, se încadrează cel mai bine.', 'academia' ),
				),
				array(
					'key'          => 'field_academia_trail_story_avatar_alt',
					'label'        => __( 'Portret - text alternativ', 'academia' ),
					'name'         => 'story_avatar_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie portretul pentru cei care nu-l pot vedea. Dacă încarci o fotografie nouă mai sus (a altei persoane), rescrie și acest text - descrierea veche nu mai e corectă.', 'academia' ),
					
				),

				// 6. FAQ.
				array(
					'key'       => 'field_academia_trail_tab_faq',
					'label'     => __( '6. Întrebări frecvente', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_faq_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_faq_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_faq_label',
					'label'        => __( 'Etichetă secțiune', 'academia' ),
					'name'         => 'faq_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_faq_title',
					'label'        => __( 'Titlu secțiune', 'academia' ),
					'name'         => 'faq_title',
					'type'         => 'text',
					
				),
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
						array(
							'key'   => 'field_academia_trail_faq_item_question',
							'label' => __( 'Întrebare', 'academia' ),
							'name'  => 'question',
							'type'  => 'text',
						),
						array(
							'key'          => 'field_academia_trail_faq_item_answer',
							'label'        => __( 'Răspuns', 'academia' ),
							'name'         => 'answer',
							'type'         => 'textarea',
							'rows'         => 2,
							'new_lines'    => '',
							'instructions' => __( 'Poate conține <span class="ph">…</span> pentru un text neconfirmat.', 'academia' ),
						),
					),
					
				),

				// 7. CTA FINAL.
				array(
					'key'       => 'field_academia_trail_tab_final',
					'label'     => __( '7. CTA final', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_trail_section_final_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_final_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_trail_final_label',
					'label'        => __( 'Etichetă', 'academia' ),
					'name'         => 'final_label',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_final_title',
					'label'        => __( 'Titlu', 'academia' ),
					'name'         => 'final_title',
					'type'         => 'text',
					
				),
				array(
					'key'          => 'field_academia_trail_final_cta',
					'label'        => __( 'Text buton', 'academia' ),
					'name'         => 'final_cta',
					'type'         => 'text',
					
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_trail_fields' );
