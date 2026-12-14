<?php
/**
 * Câmpurile editabile pentru pagina „Planuri de antrenament".
 *
 * Proprietate: agent „planuri" (site-nou/WP-CONTRACT.md §1). Fiecare câmp are
 * `default_value` egal cu textul exact din site-nou/htdocs/planuri-de-antrenament.html,
 * iar șablonul (page-planuri-de-antrenament.php) are același text ca fallback -
 * pagina trebuie să randeze identic și cu baza de date goală.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Grupul de câmpuri al paginii „Planuri de antrenament".
 */
function academia_register_planuri_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page    = get_page_by_path( 'planuri-de-antrenament' );
	$page_id = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_planuri',
			'title'    => __( 'Pagina: Planuri de antrenament', 'academia' ),
			'location' => array(
				array(
					array(
						'param'    => 'page',
						'operator' => '==',
						'value'    => $page_id,
					),
				),
			),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// -------------------------------------------------- 1. HERO.
				array(
					'key'       => 'field_academia_planuri_tab_hero',
					'label'     => __( '1. Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_hero_on',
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
					'key'            => 'field_academia_planuri_hero_label',
					'label'          => __( 'Etichetă', 'academia' ),
					'name'           => 'hero_label',
					'type'           => 'text',
					'instructions'   => __( 'Rândul mic de deasupra titlului principal.', 'academia' ),
					
				),
				array(
					'key'            => 'field_academia_planuri_hero_title',
					'label'          => __( 'Titlu principal (H1)', 'academia' ),
					'name'           => 'hero_title',
					'type'           => 'text',
					'instructions'   => __( 'Titlul de la vârful paginii.', 'academia' ),
					
				),
				array(
					'key'            => 'field_academia_planuri_hero_lead',
					'label'          => __( 'Text introductiv', 'academia' ),
					'name'           => 'hero_lead',
					'type'           => 'textarea',
					'rows'           => 2,
					'instructions'   => __( 'Paragraful de sub titlu.', 'academia' ),
					
				),
				array(
					'key'            => 'field_academia_planuri_hero_cta',
					'label'          => __( 'Text buton', 'academia' ),
					'name'           => 'hero_cta_label',
					'type'           => 'text',
					'instructions'   => __( 'Butonul principal din hero; duce la pagina de contact.', 'academia' ),
					
				),

				// --------------------------------------- 2. CARDURILE DE PLAN.
				array(
					'key'       => 'field_academia_planuri_tab_pricing',
					'label'     => __( '2. Cardurile de plan', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_pricing_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_pricing_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'            => 'field_academia_planuri_pricing_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'pricing_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_pricing_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'pricing_title',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_pricing_note_1',
					'label'          => __( 'Notă comună - rândul 1', 'academia' ),
					'name'           => 'pricing_note_1',
					'type'           => 'textarea',
					'rows'           => 3,
					'instructions'   => __( 'Apare sub titlu, deasupra cardurilor. Beneficiile comune sunt deja pe fiecare card.', 'academia' ),
					
				),
				array(
					'key'            => 'field_academia_planuri_pricing_note_2',
					'label'          => __( 'Notă comună - sub carduri', 'academia' ),
					'name'           => 'pricing_note_2',
					'type'           => 'textarea',
					'rows'           => 3,
					'instructions'   => __( 'O singură propoziție, sub toate cardurile, pe fiecare pagină care le afișează. Nu o repeta pe card.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_planuri_pricing_6_label',
					'label'         => __( 'Carduri - eticheta rândului „6 luni"', 'academia' ),
					'name'          => 'pricing_6_label',
					'type'          => 'text',
					
				),
				array(
					'key'           => 'field_academia_planuri_pricing_month_label',
					'label'         => __( 'Carduri - eticheta rândului „lunar"', 'academia' ),
					'name'          => 'pricing_month_label',
					'type'          => 'text',
					
				),
				array(
					'key'          => 'field_academia_planuri_plans',
					'label'        => __( 'Carduri de plan', 'academia' ),
					'name'         => 'plans',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 3 carduri - BASIC, ADVANCED, PRO, în această ordine. Nu adăuga și nu șterge carduri.', 'academia' ),
					'min'          => 3,
					'max'          => 3,
					'layout'       => 'block',
					'button_label' => __( 'Card de plan', 'academia' ),
					'sub_fields'   => array(
						array(
							'key'           => 'field_academia_planuri_plan_name',
							'label'         => __( 'Nume plan', 'academia' ),
							'name'          => 'plan_name',
							'type'          => 'text',
							'instructions'  => __( 'Ex.: BASIC, ADVANCED, PRO. Apare și pe butonul de sub card ca "Programează o discuție despre planul …".', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_slug',
							'label'         => __( 'Identificator plan (în link)', 'academia' ),
							'name'          => 'plan_slug',
							'type'          => 'text',
							'instructions'  => __( 'Minuscule, fără diacritice: basic, advanced sau pro. Ajunge în linkul butonului ca ?plan=… și e citit de formularul de contact.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_featured',
							'label'         => __( 'Card recomandat', 'academia' ),
							'name'          => 'plan_featured',
							'type'          => 'true_false',
							'instructions'  => __( 'Activează evidențierea vizuală a cardului (fond distinct) și afișează eticheta de mai jos.', 'academia' ),
							'ui'            => 1,
						),
						array(
							'key'           => 'field_academia_planuri_plan_badge',
							'label'         => __( 'Etichetă card recomandat', 'academia' ),
							'name'          => 'plan_badge',
							'type'          => 'text',
							'instructions'  => __( 'Apare doar dacă "Card recomandat" e activat. Gol pentru celelalte carduri.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_for',
							'label'         => __( 'Pentru cine e', 'academia' ),
							'name'          => 'plan_for',
							'type'          => 'textarea',
							'rows'          => 2,
							'instructions'  => __( 'O propoziție care spune cui i se potrivește planul.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_amount',
							'label'         => __( 'Preț 12 luni - cifra', 'academia' ),
							'name'          => 'plan_amount',
							'type'          => 'text',
							'instructions'  => __( 'Prețul mare, la plata în avans pe 12 luni (−20%). Doar numărul, ex.: 280. Prețurile sunt confirmate - nu le schimba fără aprobarea clientului.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_unit',
							'label'         => __( 'Preț - unitate', 'academia' ),
							'name'          => 'plan_unit',
							'type'          => 'text',
							
						),
						array(
							'key'           => 'field_academia_planuri_plan_note',
							'label'         => __( 'Notă reducere', 'academia' ),
							'name'          => 'plan_note',
							'type'          => 'text',
							'instructions'  => __( 'Rândul mic de sub prețul mare, despre plata în avans pe 12 luni. Totalul (preț × 12) se adaugă singur - nu-l scrie aici.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_price_6',
							'label'         => __( 'Preț 6 luni - cifra', 'academia' ),
							'name'          => 'plan_price_6',
							'type'          => 'text',
							'instructions'  => __( 'Prețul pe lună la plata în avans pe 6 luni (−10%). Doar numărul, ex.: 315.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_planuri_plan_price_month',
							'label'         => __( 'Preț lunar - cifra', 'academia' ),
							'name'          => 'plan_price_month',
							'type'          => 'text',
							'instructions'  => __( 'Prețul pe lună fără plată în avans. Doar numărul, ex.: 350.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_planuri_plan_features',
							'label'        => __( 'Ce include', 'academia' ),
							'name'         => 'plan_features',
							'type'         => 'repeater',
							'instructions' => __( 'Doar ce e specific acestui plan. Beneficiile comune stau în tabul următor și apar compact pe fiecare card, separat de lista aceasta. Nu le înlocui cu o formulă de tipul „Tot ce include BASIC”.', 'academia' ),
							'min'          => 0,
							'layout'       => 'table',
							'button_label' => __( 'Rând', 'academia' ),
							'sub_fields'   => array(
								array(
									'key'   => 'field_academia_planuri_plan_feature_text',
									'label' => __( 'Text', 'academia' ),
									'name'  => 'feature_text',
									'type'  => 'text',
								),
							),
						),
						array(
							'key'           => 'field_academia_planuri_plan_cta_label',
							'label'         => __( 'Text buton', 'academia' ),
							'name'          => 'plan_cta_label',
							'type'          => 'text',
							
						),
						array(
							'key'           => 'field_academia_planuri_plan_pref_note',
							'label'         => __( 'Rând sub buton', 'academia' ),
							'name'          => 'plan_pref_note',
							'type'          => 'text',
							'instructions'  => __( 'Ex.: "Notăm BASIC ca preferință. O putem schimba la discuție."', 'academia' ),
						),
					),
				),

				// --------------------------------- 3. CE PRIMEȘTI ÎN FIECARE PLAN.
				array(
					'key'       => 'field_academia_planuri_tab_included',
					'label'     => __( '3. Ce primești în fiecare plan', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_included_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_included_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = blocul de sub carduri nu apare. Aceleași beneficii rămân pe fiecare card. Publicată = le repetă și dedesubt.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 0,
				),
				array(
					'key'            => 'field_academia_planuri_included_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'included_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_included_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'included_title',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_included_intro',
					'label'          => __( 'Text introductiv', 'academia' ),
					'name'           => 'included_intro',
					'type'           => 'textarea',
					'rows'           => 3,
					
				),
				array(
					'key'          => 'field_academia_planuri_benefits',
					'label'        => __( 'Beneficii', 'academia' ),
					'name'         => 'benefits',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 4 beneficii comune. Apar compact în fiecare card, sub lista specifică. Nu le înlocui cu o formulă de tipul „Tot ce include BASIC”.', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'layout'       => 'table',
					'button_label' => __( 'Beneficiu', 'academia' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_academia_planuri_benefit_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'benefit_title',
							'type'  => 'text',
						),
					),
				),

				// ------------------------------------------ 3b. O POVESTE REALĂ.
				array(
					'key'       => 'field_academia_planuri_tab_story',
					'label'     => __( '3b. O poveste reală', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_story_on',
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
					'key'            => 'field_academia_planuri_story_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'story_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_story_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'story_title',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_story_quote',
					'label'          => __( 'Citat', 'academia' ),
					'name'           => 'story_quote',
					'type'           => 'textarea',
					'rows'           => 6,
					'instructions'   => __( 'VERBATIM - cuvânt cu cuvânt, din academia-de-alergare/comunitate-alergatori/*.txt. Nu corecta greșeli de scriere, nu restaura diacritice, nu scurta, nu scoate emoji (inclusiv 😅 și ❤️). E textul unei persoane reale.', 'academia' ),
					
				),
				array(
					'key'            => 'field_academia_planuri_story_avatar_img',
					'label'          => __( 'Portret (opțional)', 'academia' ),
					'name'           => 'story_avatar_img',
					'type'           => 'image',
					'return_format'  => 'id',
					'instructions'   => __( 'Dacă rămâne gol, apare portretul implicit al Andradei din temă. Încarcă o fotografie doar dacă schimbi persoana din citat.', 'academia' ),
				),
				array(
					'key'            => 'field_academia_planuri_story_avatar_alt',
					'label'          => __( 'Portret - text alternativ', 'academia' ),
					'name'           => 'story_avatar_alt',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_story_name',
					'label'          => __( 'Nume', 'academia' ),
					'name'           => 'story_name',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_story_caption',
					'label'          => __( 'Descriere sub nume', 'academia' ),
					'name'           => 'story_caption',
					'type'           => 'text',
					
				),

				// --------------------------------------- 4. CUM LUCRĂM ÎMPREUNĂ.
				array(
					'key'       => 'field_academia_planuri_tab_steps',
					'label'     => __( '4. Cum lucrăm împreună', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_steps_on',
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
					'key'            => 'field_academia_planuri_steps_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'steps_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_steps_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'steps_title',
					'type'           => 'text',
					
				),
				array(
					'key'          => 'field_academia_planuri_steps',
					'label'        => __( 'Pași', 'academia' ),
					'name'         => 'steps',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 4 pași; numărul (1, 2, 3, 4) se generează automat din poziție.', 'academia' ),
					'min'          => 4,
					'max'          => 4,
					'layout'       => 'block',
					'button_label' => __( 'Pas', 'academia' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_academia_planuri_step_title',
							'label' => __( 'Titlu', 'academia' ),
							'name'  => 'step_title',
							'type'  => 'text',
						),
						array(
							'key'  => 'field_academia_planuri_step_text',
							'label' => __( 'Text', 'academia' ),
							'name'  => 'step_text',
							'type'  => 'textarea',
							'rows'  => 2,
						),
					),
				),
				array(
					'key'            => 'field_academia_planuri_steps_cta',
					'label'          => __( 'Text buton', 'academia' ),
					'name'           => 'steps_cta_label',
					'type'           => 'text',
					
				),

				// --------------------------------------------------- 5. GARANȚIE.
				array(
					'key'       => 'field_academia_planuri_tab_garantie',
					'label'     => __( '5. Garanție', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_garantie_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_garantie_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'            => 'field_academia_planuri_garantie_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'garantie_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_garantie_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'garantie_title',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_garantie_text',
					'label'          => __( 'Text', 'academia' ),
					'name'           => 'garantie_text',
					'type'           => 'text',
					
				),

				// -------------------------------------------------------- 6. FAQ.
				array(
					'key'       => 'field_academia_planuri_tab_faq',
					'label'     => __( '6. FAQ', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_faq_on',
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
					'key'            => 'field_academia_planuri_faq_label',
					'label'          => __( 'Etichetă secțiune', 'academia' ),
					'name'           => 'faq_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_faq_title',
					'label'          => __( 'Titlu secțiune (H2)', 'academia' ),
					'name'           => 'faq_title',
					'type'           => 'text',
					
				),
				array(
					'key'          => 'field_academia_planuri_faq',
					'label'        => __( 'Întrebări și răspunsuri', 'academia' ),
					'name'         => 'faq',
					'type'         => 'repeater',
					'instructions' => __( 'Exact 9 rânduri, în această ordine; primul rând rămâne deschis implicit la încărcarea paginii.', 'academia' ),
					'min'          => 9,
					'max'          => 9,
					'layout'       => 'block',
					'button_label' => __( 'Întrebare', 'academia' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_academia_planuri_faq_question',
							'label' => __( 'Întrebare', 'academia' ),
							'name'  => 'faq_question',
							'type'  => 'text',
						),
						array(
							'key'          => 'field_academia_planuri_faq_answer',
							'label'        => __( 'Răspuns', 'academia' ),
							'name'         => 'faq_answer',
							'type'         => 'textarea',
							'rows'         => 3,
							'instructions' => __( 'Poate conține link simplu, ex.: &lt;a href="alergare-pentru-incepatori.html"&gt;…&lt;/a&gt;, și span-ul &lt;span class="ph"&gt;[…, de confirmat]&lt;/span&gt;.', 'academia' ),
						),
					),
				),

				// --------------------------------------------------- 7. CTA FINAL.
				array(
					'key'       => 'field_academia_planuri_tab_final',
					'label'     => __( '7. CTA final', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_planuri_section_final_on',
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
					'key'            => 'field_academia_planuri_final_label',
					'label'          => __( 'Etichetă', 'academia' ),
					'name'           => 'final_label',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_final_title',
					'label'          => __( 'Titlu (H2)', 'academia' ),
					'name'           => 'final_title',
					'type'           => 'text',
					
				),
				array(
					'key'            => 'field_academia_planuri_final_cta',
					'label'          => __( 'Text buton', 'academia' ),
					'name'           => 'final_cta_label',
					'type'           => 'text',
					
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_planuri_fields' );
