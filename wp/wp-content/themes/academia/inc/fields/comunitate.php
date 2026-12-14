<?php
/**
 * Grupul de câmpuri pentru pagina Comunitate.
 *
 * PROPRIETAR: agentul „comunitate". Vezi site-nou/WP-CONTRACT.md §1 și §4.
 *
 * Repeaterul `members` ține TOT ce apare despre fiecare din cei 9 membri -
 * numele, poziția pe harta de traseu, textul cardului ȘI citatul complet din
 * popup - într-un singur loc, ca să nu poată exista un rând desincronizat
 * între cardul din listă și panoul lui de poveste. `page-comunitate.php`
 * parcurge același repeater de două ori (carduri, apoi popup-uri).
 *
 * Harta de traseu e desenată pentru exact 9 poziții - de aceea repeaterul e
 * blocat min 9 / max 9. Citatele sunt VERBATIM (PAGE-CONTRACT.md §5): sursa e
 * academia-de-alergare/comunitate-alergatori/*.txt. Nu corecta nimic din ele.
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Înregistrează grupul de câmpuri al paginii Comunitate.
 */
function academia_register_fields_comunitate() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$page = get_page_by_path( 'comunitate' );
	$id   = $page ? $page->ID : 0;

	acf_add_local_field_group(
		array(
			'key'      => 'group_academia_comunitate',
			'title'    => __( 'Pagina: Comunitate', 'academia' ),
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

				// --- Tab: Hero ------------------------------------------------
				array(
					'key'       => 'field_academia_comunitate_tab_hero',
					'label'     => __( 'Hero', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_comunitate_section_hero_on',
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
					'key'          => 'field_academia_comunitate_hero_eyebrow',
					'label'        => __( 'Rândul mic de deasupra titlului', 'academia' ),
					'name'         => 'hero_eyebrow',
					'type'         => 'text',
					'instructions' => __( 'Scris cu fontul de mână, portocaliu, chiar peste titlul H1. Poate conține <span class="hand-underline">…</span> ca să sublinieze cu stilul de mână o parte a textului - restul rămâne text simplu. Scurt, o propoziție.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_hero_title',
					'label'        => __( 'Titlu (H1)', 'academia' ),
					'name'         => 'hero_title',
					'type'         => 'text',
					'instructions' => __( 'Titlul principal al paginii. Trebuie să reziste pe 3 rânduri pe mobil.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_hero_lead',
					'label'        => __( 'Text sub titlu', 'academia' ),
					'name'         => 'hero_lead',
					'type'         => 'textarea',
					'rows'         => 3,
					'instructions' => __( 'Paragraful de sub H1, care introduce poveștile de mai jos. Text simplu, fără markup.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_hero_cta_label',
					'label'        => __( 'Text buton CTA din hero', 'academia' ),
					'name'         => 'hero_cta_label',
					'type'         => 'text',
					'instructions' => __( 'Butonul principal din hero, care duce la pagina de contact. Ține-l scurt.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_hero_trust',
					'label'        => __( 'Rândul de încredere, sub buton', 'academia' ),
					'name'         => 'hero_trust',
					'type'         => 'text',
					'instructions' => __( 'O propoziție mică, sub butonul CTA. Nu publica aici durata, formatul sau cine răspunde la prima discuție - decizie client, 2026-12-08.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_hero_alt',
					'label'        => __( 'Textul alternativ al fotografiei din hero', 'academia' ),
					'name'         => 'hero_alt',
					'type'         => 'text',
					'instructions' => __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_comunitate_hero_photo',
					'label'         => __( 'Fotografia din hero - înlocuire', 'academia' ),
					'name'          => 'hero_photo',
					'type'          => 'image',
					'instructions'  => __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ),
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),

				// --- Tab: Separator -------------------------------------------
				array(
					'key'       => 'field_academia_comunitate_tab_sep',
					'label'     => __( 'Separator', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_comunitate_section_sep_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_sep_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_comunitate_sep_label',
					'label'        => __( 'Eticheta separatorului', 'academia' ),
					'name'         => 'sep_label',
					'type'         => 'text',
					'instructions' => __( 'Textul mic, cu majuscule spațiate, dintre cele două linii care separă hero-ul de poveștile membrilor. A înlocuit tab-urile de filtrare - decizie client; nu reintroduce filtrarea.', 'academia' ),
					
				),

				// --- Tab: Poveștile membrilor -----------------------------------
				array(
					'key'       => 'field_academia_comunitate_tab_stories',
					'label'     => __( 'Poveștile membrilor', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_comunitate_section_stories_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_stories_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_comunitate_stories_heading',
					'label'        => __( 'Titlu ascuns (pentru cititoarele de ecran)', 'academia' ),
					'name'         => 'stories_heading',
					'type'         => 'text',
					'instructions' => __( 'NU apare vizual pe pagină - e un H2 ascuns (clasa „visually-hidden"), citit doar de cititoarele de ecran, ca să existe o structură de titluri corectă.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_members',
					'label'        => __( 'Membrii comunității', 'academia' ),
					'name'         => 'members',
					'type'         => 'repeater',
					'instructions' => __( 'EXACT 9 rânduri - harta de traseu din fundal e desenată cu 9 poziții fixe (câmpurile „Poziție X" și „Poziție Y" de mai jos) și nu suportă mai multe sau mai puține carduri. Fiecare rând alimentează ȘI cardul din listă, ȘI panoul lui de poveste care se deschide la click - sunt același rând, nu le dubla. Ordinea rândurilor controlează numărul de poziționare „member--N" din CSS; nu le reordona fără motiv.', 'academia' ),
					'min'          => 9,
					'max'          => 9,
					'layout'       => 'block',
					'button_label' => __( 'Adaugă membru', 'academia' ),
					'sub_fields'   => array(
						array(
							'key'          => 'field_academia_comunitate_member_name',
							'label'        => __( 'Nume', 'academia' ),
							'name'         => 'name',
							'type'         => 'text',
							'instructions' => __( 'Prenumele afișat pe card și în popup.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_slug',
							'label'        => __( 'Slug (tehnic)', 'academia' ),
							'name'         => 'slug',
							'type'         => 'text',
							'instructions' => __( 'Doar litere mici, fără diacritice, fără spații (ex. „laurentiu"). Leagă cardul de popup-ul lui prin ancorele #membrul-{slug} și #cuvintele-{slug}. Dacă îl schimbi, popup-ul se rupe FĂRĂ nicio eroare în consolă.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_caption',
							'label'        => __( 'Rezumat într-o propoziție', 'academia' ),
							'name'         => 'caption',
							'type'         => 'textarea',
							'rows'         => 2,
							'instructions' => __( 'Apare sub nume pe card ȘI lângă fotografie în popup. O singură propoziție scurtă.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_quote',
							'label'        => __( 'Povestea completă (citat VERBATIM)', 'academia' ),
							'name'         => 'quote',
							'type'         => 'wysiwyg',
							'tabs'         => 'visual',
							'toolbar'      => 'basic',
							'media_upload' => 0,
							'instructions' => __( 'TEXT VERBATIM - sursa e academia-de-alergare/comunitate-alergatori/{slug}.txt. Nu corecta greșeli de scriere, nu restaura diacritice lipsă, nu scurta, nu scoate emoji, nu reformulezi. Consimțământul acoperă exact ce a scris persoana, nu o rescriere a ei. Fiecare paragraf separat e un <p> propriu - nu le uni.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_photo_slug',
							'label'        => __( 'Baza fișierelor foto (fallback tehnic)', 'academia' ),
							'name'         => 'photo_slug',
							'type'         => 'text',
							'instructions' => __( 'Numele de bază al fișierelor din assets/img/ (ex. „comunitate-adina" pentru comunitate-adina-240.jpg / -480.jpg / .webp). Nu intră în biblioteca media - e fotografia fixă de temă folosită cât timp „Portretul membrului" de mai jos rămâne gol. Nu schimba fără ca fișierele noi să existe deja pe disc.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_alt',
							'label'        => __( 'Text alternativ al fotografiei', 'academia' ),
							'name'         => 'alt',
							'type'         => 'text',
							'instructions' => __( 'Descrie fotografia pentru cititoarele de ecran. Rescrie-o când încarci un portret nou mai jos - descrierea veche nu mai e corectă.', 'academia' ),
						),
						array(
							'key'           => 'field_academia_comunitate_member_foto',
							'label'         => __( 'Portretul membrului - înlocuire', 'academia' ),
							'name'          => 'foto',
							'type'          => 'image',
							'instructions'  => __( 'Dacă o lași goală, rămâne fotografia din design („Baza fișierelor foto" de mai sus). Încarcă aici un portret nou al acestui membru ca să-l înlocuiești - pătrat, de cel puțin 480px, altfel se va decupa. Apare și pe cardul din listă, și în panoul de poveste.', 'academia' ),
							'return_format' => 'id',
							'preview_size'  => 'medium',
							'library'       => 'all',
						),
						array(
							'key'          => 'field_academia_comunitate_member_x',
							'label'        => __( 'Poziție pe hartă - X (%)', 'academia' ),
							'name'         => 'x',
							'type'         => 'number',
							'step'         => 1,
							'instructions' => __( 'Poziția orizontală a cardului pe harta de traseu din fundal, în procente (0–100) din lățimea secțiunii. Scris manual în static ca stil inline - e singura excepție admisă de la regula „fără style= inline". Nu modifica fără să verifici vizual pe hartă.', 'academia' ),
						),
						array(
							'key'          => 'field_academia_comunitate_member_y',
							'label'        => __( 'Poziție pe hartă - Y (%)', 'academia' ),
							'name'         => 'y',
							'type'         => 'number',
							'step'         => 1,
							'instructions' => __( 'Poziția verticală a cardului pe harta de traseu din fundal, în procente (0–100) din înălțimea secțiunii. Aceeași excepție ca la „Poziție X".', 'academia' ),
						),
					),
				),

				// --- Tab: Citat --------------------------------------------------
				array(
					'key'       => 'field_academia_comunitate_tab_quote',
					'label'     => __( 'Citat', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_comunitate_section_quote_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_quote_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_comunitate_quote_text',
					'label'        => __( 'Citatul decorativ', 'academia' ),
					'name'         => 'quote_text',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Citatul scris mare, cu ghilimele, între poveștile membrilor și CTA-ul final. Poate conține <br> pentru a rupe manual rândul exact unde vrei.', 'academia' ),
					
				),

				// --- Tab: CTA final ----------------------------------------------
				array(
					'key'       => 'field_academia_comunitate_tab_cta',
					'label'     => __( 'CTA final', 'academia' ),
					'type'      => 'tab',
					'name'      => '',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_academia_comunitate_section_cta_on',
					'label'         => __( 'Afișează secțiunea', 'academia' ),
					'name'          => 'section_cta_on',
					'type'          => 'true_false',
					'instructions'  => __( 'Oprit = secțiunea nu apare pe site. Textele rămân salvate.', 'academia' ),
					'ui'            => 1,
					'ui_on_text'    => __( 'Publicată', 'academia' ),
					'ui_off_text'   => __( 'Ascunsă', 'academia' ),
					'default_value' => 1,
				),
				array(
					'key'          => 'field_academia_comunitate_final_title',
					'label'        => __( 'Titlu secțiune finală', 'academia' ),
					'name'         => 'final_title',
					'type'         => 'text',
					'instructions' => __( 'Ultima propoziție de pe pagină, chiar deasupra butonului către contact.', 'academia' ),
					
				),
				array(
					'key'          => 'field_academia_comunitate_final_cta_label',
					'label'        => __( 'Text buton CTA final', 'academia' ),
					'name'         => 'final_cta_label',
					'type'         => 'text',
					'instructions' => __( 'Butonul final, care duce la pagina de contact.', 'academia' ),
					
				),
				array(
					'key'           => 'field_academia_comunitate_final_plans_link',
					'label'         => __( 'Link secundar spre planuri - text', 'academia' ),
					'name'          => 'final_plans_link',
					'type'          => 'text',
					'default_value' => __( 'Vezi planurile', 'academia' ),
					'instructions'  => __( 'Linkul duce automat spre pagina „Planuri de antrenament". Gol = fără link secundar.', 'academia' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_fields_comunitate' );
