<?php
/**
 * Câmpurile editabile pentru pagina „Planuri de antrenament"
 * (page-planuri-de-antrenament.php).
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

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_planuri',
			'title'      => __( 'Pagina: Planuri de antrenament', 'academia' ),
			'location'   => academia_field_page_location( 'planuri-de-antrenament' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// -------------------------------------------------- 1. HERO.
				...academia_field_section( 'planuri', 'hero', __( '1. Hero', 'academia' ) ),
				academia_field_text( 'planuri', 'hero_title', __( 'Titlu principal (H1)', 'academia' ), __( 'Titlul de la vârful paginii.', 'academia' ) ),
				academia_field_textarea( 'planuri', 'hero_lead', __( 'Text introductiv', 'academia' ), 2, __( 'Paragraful de sub titlu.', 'academia' ) ),

				// --------------------------------------- 2. CARDURILE DE PLAN.
				...academia_field_section( 'planuri', 'pricing', __( '2. Cardurile de plan', 'academia' ) ),
				academia_field_text( 'planuri', 'pricing_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'pricing_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				academia_field_textarea( 'planuri', 'pricing_note_1', __( 'Notă comună - rândul 1', 'academia' ), 3, __( 'Apare sub titlu, deasupra cardurilor. Beneficiile comune sunt deja pe fiecare card.', 'academia' ) ),
				academia_field_textarea( 'planuri', 'pricing_note_2', __( 'Notă comună - sub carduri', 'academia' ), 3, __( 'O singură propoziție, sub toate cardurile, pe fiecare pagină care le afișează. Nu o repeta pe card.', 'academia' ) ),
				academia_field_text( 'planuri', 'pricing_6_label', __( 'Carduri - eticheta rândului „6 luni"', 'academia' ) ),
				academia_field_text( 'planuri', 'pricing_month_label', __( 'Carduri - eticheta rândului „lunar"', 'academia' ) ),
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
						academia_field_text( 'planuri', 'plan_name', __( 'Nume plan', 'academia' ), __( 'Ex.: BASIC, ADVANCED, PRO. Apare și pe butonul de sub card ca "Programează o discuție despre planul …".', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_slug', __( 'Identificator plan (în link)', 'academia' ), __( 'Minuscule, fără diacritice: basic, advanced sau pro. Ajunge în linkul butonului ca ?plan=… și e citit de formularul de contact.', 'academia' ) ),
						array(
							'key'           => 'field_academia_planuri_plan_featured',
							'label'         => __( 'Card recomandat', 'academia' ),
							'name'          => 'plan_featured',
							'type'          => 'true_false',
							'instructions'  => __( 'Activează evidențierea vizuală a cardului (fond distinct) și afișează eticheta de mai jos.', 'academia' ),
							'ui'            => 1,
						),
						academia_field_text( 'planuri', 'plan_badge', __( 'Etichetă card recomandat', 'academia' ), __( 'Apare doar dacă "Card recomandat" e activat. Gol pentru celelalte carduri.', 'academia' ) ),
						academia_field_textarea( 'planuri', 'plan_for', __( 'Pentru cine e', 'academia' ), 2, __( 'O propoziție care spune cui i se potrivește planul.', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_amount', __( 'Preț 12 luni - cifra', 'academia' ), __( 'Prețul mare, la plata în avans pe 12 luni (−20%). Doar numărul, ex.: 280. Prețurile sunt confirmate - nu le schimba fără aprobarea clientului.', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_unit', __( 'Preț - unitate', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_note', __( 'Notă reducere', 'academia' ), __( 'Rândul mic de sub prețul mare, despre plata în avans pe 12 luni. Totalul (preț × 12) se adaugă singur - nu-l scrie aici.', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_price_6', __( 'Preț 6 luni - cifra', 'academia' ), __( 'Prețul pe lună la plata în avans pe 6 luni (−10%). Doar numărul, ex.: 315.', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_price_month', __( 'Preț lunar - cifra', 'academia' ), __( 'Prețul pe lună fără plată în avans. Doar numărul, ex.: 350.', 'academia' ) ),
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
								academia_field_text( 'planuri_plan', 'feature_text', __( 'Text', 'academia' ) ),
							),
						),
						academia_field_text( 'planuri', 'plan_cta_label', __( 'Text buton', 'academia' ) ),
						academia_field_text( 'planuri', 'plan_pref_note', __( 'Rând sub buton', 'academia' ), __( 'Ex.: "Notăm BASIC ca preferință. O putem schimba la discuție."', 'academia' ) ),
					),
				),

				// --------------------------------- 3. CE PRIMEȘTI ÎN FIECARE PLAN.
				...academia_field_section( 'planuri', 'included', __( '3. Ce primești în fiecare plan', 'academia' ), array( 'instructions' => __( 'Oprit = blocul de sub carduri nu apare. Aceleași beneficii rămân pe fiecare card. Publicată = le repetă și dedesubt.', 'academia' ), 'default_value' => 0 ) ),
				academia_field_text( 'planuri', 'included_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'included_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				academia_field_textarea( 'planuri', 'included_intro', __( 'Text introductiv', 'academia' ), 3 ),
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
						academia_field_text( 'planuri', 'benefit_title', __( 'Titlu', 'academia' ) ),
					),
				),

				// ------------------------------------------ 3b. O POVESTE REALĂ.
				...academia_field_section( 'planuri', 'story', __( '3b. O poveste reală', 'academia' ) ),
				academia_field_text( 'planuri', 'story_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'story_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				academia_field_textarea( 'planuri', 'story_quote', __( 'Citat', 'academia' ), 6, __( 'VERBATIM - cuvânt cu cuvânt, din academia-de-alergare/comunitate-alergatori/*.txt. Nu corecta greșeli de scriere, nu restaura diacritice, nu scurta, nu scoate emoji (inclusiv 😅 și ❤️). E textul unei persoane reale.', 'academia' ) ),
				academia_field_image( 'planuri', 'story_avatar_img', __( 'Portret (opțional)', 'academia' ), __( 'Dacă rămâne gol, apare portretul implicit al Andradei din temă. Încarcă o fotografie doar dacă schimbi persoana din citat.', 'academia' ), array( 'preview_size' => null, 'library' => null ) ),
				academia_field_text( 'planuri', 'story_avatar_alt', __( 'Portret - text alternativ', 'academia' ) ),
				academia_field_text( 'planuri', 'story_name', __( 'Nume', 'academia' ) ),
				academia_field_text( 'planuri', 'story_caption', __( 'Descriere sub nume', 'academia' ) ),

				// --------------------------------------- 4. CUM LUCRĂM ÎMPREUNĂ.
				...academia_field_section( 'planuri', 'steps', __( '4. Cum lucrăm împreună', 'academia' ) ),
				academia_field_text( 'planuri', 'steps_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'steps_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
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
						academia_field_text( 'planuri', 'step_title', __( 'Titlu', 'academia' ) ),
						academia_field_textarea( 'planuri', 'step_text', __( 'Text', 'academia' ), 2 ),
					),
				),
				array(
					'key'            => 'field_academia_planuri_steps_cta',
					'label'          => __( 'Text buton', 'academia' ),
					'name'           => 'steps_cta_label',
					'type'           => 'text',
				),

				// --------------------------------------------------- 5. GARANȚIE.
				...academia_field_section( 'planuri', 'garantie', __( '5. Garanție', 'academia' ) ),
				academia_field_text( 'planuri', 'garantie_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'garantie_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
				academia_field_text( 'planuri', 'garantie_text', __( 'Text', 'academia' ) ),

				// -------------------------------------------------------- 6. FAQ.
				...academia_field_section( 'planuri', 'faq', __( '6. FAQ', 'academia' ) ),
				academia_field_text( 'planuri', 'faq_label', __( 'Etichetă secțiune', 'academia' ) ),
				academia_field_text( 'planuri', 'faq_title', __( 'Titlu secțiune (H2)', 'academia' ) ),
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
						academia_field_text( 'planuri', 'faq_question', __( 'Întrebare', 'academia' ) ),
						academia_field_textarea( 'planuri', 'faq_answer', __( 'Răspuns', 'academia' ), 3, __( 'Poate conține link simplu, ex.: &lt;a href="alergare-pentru-incepatori.html"&gt;…&lt;/a&gt;, și span-ul &lt;span class="ph"&gt;[…, de confirmat]&lt;/span&gt;.', 'academia' ) ),
					),
				),

				// --------------------------------------------------- 7. CTA FINAL.
				...academia_field_section( 'planuri', 'final', __( '7. CTA final', 'academia' ) ),
				academia_field_text( 'planuri', 'final_label', __( 'Etichetă', 'academia' ) ),
				academia_field_text( 'planuri', 'final_title', __( 'Titlu (H2)', 'academia' ) ),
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
