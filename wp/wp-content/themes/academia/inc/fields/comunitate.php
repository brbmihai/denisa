<?php
/**
 * Grupul de câmpuri pentru pagina Comunitate.
 *
 * Repeaterul `members` ține TOT ce apare despre fiecare din cei 9 membri -
 * numele, poziția pe harta de traseu, textul cardului ȘI citatul complet din
 * popup - într-un singur loc, ca să nu poată exista un rând desincronizat
 * între cardul din listă și panoul lui de poveste. `page-comunitate.php`
 * parcurge același repeater de două ori (carduri, apoi popup-uri).
 *
 * Harta de traseu e desenată pentru exact 9 poziții - de aceea repeaterul e
 * blocat min 9 / max 9. Citatele sunt VERBATIM: sursa e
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

	acf_add_local_field_group(
		array(
			'key'        => 'group_academia_comunitate',
			'title'      => __( 'Pagina: Comunitate', 'academia' ),
			'location'   => academia_field_page_location( 'comunitate' ),
			'menu_order' => 0,
			'position'   => 'normal',
			'style'      => 'default',
			'fields'     => array(

				// --- Tab: Hero ------------------------------------------------
				...academia_field_section( 'comunitate', 'hero', __( 'Hero', 'academia' ) ),
				academia_field_text( 'comunitate', 'hero_eyebrow', __( 'Rândul mic de deasupra titlului', 'academia' ), __( 'Scris cu fontul de mână, portocaliu, chiar peste titlul H1. Poate conține <span class="hand-underline">…</span> ca să sublinieze cu stilul de mână o parte a textului - restul rămâne text simplu. Scurt, o propoziție.', 'academia' ) ),
				academia_field_text( 'comunitate', 'hero_title', __( 'Titlu (H1)', 'academia' ), __( 'Titlul principal al paginii. Trebuie să reziste pe 3 rânduri pe mobil.', 'academia' ) ),
				academia_field_textarea( 'comunitate', 'hero_lead', __( 'Text sub titlu', 'academia' ), 3, __( 'Paragraful de sub H1, care introduce poveștile de mai jos. Text simplu, fără markup.', 'academia' ) ),
				academia_field_text( 'comunitate', 'hero_cta_label', __( 'Text buton CTA din hero', 'academia' ), __( 'Butonul principal din hero, care duce la pagina de contact. Ține-l scurt.', 'academia' ) ),
				academia_field_text( 'comunitate', 'hero_trust', __( 'Rândul de încredere, sub buton', 'academia' ), __( 'O propoziție mică, sub butonul CTA. Nu publica aici durata, formatul sau cine răspunde la prima discuție - decizie client, 2026-12-08.', 'academia' ) ),
				academia_field_text( 'comunitate', 'hero_alt', __( 'Textul alternativ al fotografiei din hero', 'academia' ), __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
				academia_field_image( 'comunitate', 'hero_photo', __( 'Fotografia din hero - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ) ),

				// --- Tab: Separator -------------------------------------------
				...academia_field_section( 'comunitate', 'sep', __( 'Separator', 'academia' ) ),
				academia_field_text( 'comunitate', 'sep_label', __( 'Eticheta separatorului', 'academia' ), __( 'Textul mic, cu majuscule spațiate, dintre cele două linii care separă hero-ul de poveștile membrilor. A înlocuit tab-urile de filtrare - decizie client; nu reintroduce filtrarea.', 'academia' ) ),

				// --- Tab: Poveștile membrilor -----------------------------------
				...academia_field_section( 'comunitate', 'stories', __( 'Poveștile membrilor', 'academia' ) ),
				academia_field_text( 'comunitate', 'stories_heading', __( 'Titlu ascuns (pentru cititoarele de ecran)', 'academia' ), __( 'NU apare vizual pe pagină - e un H2 ascuns (clasa „visually-hidden"), citit doar de cititoarele de ecran, ca să existe o structură de titluri corectă.', 'academia' ) ),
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
						academia_field_text( 'comunitate_member', 'name', __( 'Nume', 'academia' ), __( 'Prenumele afișat pe card și în popup.', 'academia' ) ),
						academia_field_text( 'comunitate_member', 'slug', __( 'Slug (tehnic)', 'academia' ), __( 'Doar litere mici, fără diacritice, fără spații (ex. „laurentiu"). Leagă cardul de popup-ul lui prin ancorele #membrul-{slug} și #cuvintele-{slug}. Dacă îl schimbi, popup-ul se rupe FĂRĂ nicio eroare în consolă.', 'academia' ) ),
						academia_field_textarea( 'comunitate_member', 'caption', __( 'Rezumat într-o propoziție', 'academia' ), 2, __( 'Apare sub nume pe card ȘI lângă fotografie în popup. O singură propoziție scurtă.', 'academia' ) ),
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
						academia_field_text( 'comunitate_member', 'photo_slug', __( 'Baza fișierelor foto (fallback tehnic)', 'academia' ), __( 'Numele de bază al fișierelor din assets/img/ (ex. „comunitate-adina" pentru comunitate-adina-240.jpg / -480.jpg / .webp). Nu intră în biblioteca media - e fotografia fixă de temă folosită cât timp „Portretul membrului" de mai jos rămâne gol. Nu schimba fără ca fișierele noi să existe deja pe disc.', 'academia' ) ),
						academia_field_text( 'comunitate_member', 'alt', __( 'Text alternativ al fotografiei', 'academia' ), __( 'Descrie fotografia pentru cititoarele de ecran. Rescrie-o când încarci un portret nou mai jos - descrierea veche nu mai e corectă.', 'academia' ) ),
						academia_field_image( 'comunitate_member', 'foto', __( 'Portretul membrului - înlocuire', 'academia' ), __( 'Dacă o lași goală, rămâne fotografia din design („Baza fișierelor foto" de mai sus). Încarcă aici un portret nou al acestui membru ca să-l înlocuiești - pătrat, de cel puțin 480px, altfel se va decupa. Apare și pe cardul din listă, și în panoul de poveste.', 'academia' ) ),
						academia_field_text( 'comunitate_member', 'x', __( 'Poziție pe hartă - X (%)', 'academia' ), __( 'Poziția orizontală a cardului pe harta de traseu din fundal, în procente (0–100) din lățimea secțiunii. Scris manual în static ca stil inline - e singura excepție admisă de la regula „fără style= inline". Nu modifica fără să verifici vizual pe hartă.', 'academia' ), array( 'type' => 'number', 'step' => 1 ) ),
						academia_field_text( 'comunitate_member', 'y', __( 'Poziție pe hartă - Y (%)', 'academia' ), __( 'Poziția verticală a cardului pe harta de traseu din fundal, în procente (0–100) din înălțimea secțiunii. Aceeași excepție ca la „Poziție X".', 'academia' ), array( 'type' => 'number', 'step' => 1 ) ),
					),
				),

				// --- Tab: Citat --------------------------------------------------
				...academia_field_section( 'comunitate', 'quote', __( 'Citat', 'academia' ) ),
				academia_field_textarea( 'comunitate', 'quote_text', __( 'Citatul decorativ', 'academia' ), 2, __( 'Citatul scris mare, cu ghilimele, între poveștile membrilor și CTA-ul final. Poate conține <br> pentru a rupe manual rândul exact unde vrei.', 'academia' ) ),

				// --- Tab: CTA final ----------------------------------------------
				...academia_field_section( 'comunitate', 'cta', __( 'CTA final', 'academia' ) ),
				academia_field_text( 'comunitate', 'final_title', __( 'Titlu secțiune finală', 'academia' ), __( 'Ultima propoziție de pe pagină, chiar deasupra butonului către contact.', 'academia' ) ),
				academia_field_text( 'comunitate', 'final_cta_label', __( 'Text buton CTA final', 'academia' ), __( 'Butonul final, care duce la pagina de contact.', 'academia' ) ),
				academia_field_text( 'comunitate', 'final_plans_link', __( 'Link secundar spre planuri - text', 'academia' ), __( 'Linkul duce automat spre pagina „Planuri de antrenament". Gol = fără link secundar.', 'academia' ) ),
			),
		)
	);
}
add_action( 'acf/init', 'academia_register_fields_comunitate' );
