<?php
/**
 * Câmpurile editabile ale paginii „Despre Denisa" (page-despre-denisa.php).
 *
 * @package academia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return;
}

acf_add_local_field_group(
	array(
		'key'        => 'group_academia_despre',
		'title'      => __( 'Pagina: Despre Denisa', 'academia' ),
		'location'   => academia_field_page_location( 'despre-denisa' ),
		'menu_order' => 0,
		'position'   => 'normal',
		'style'      => 'default',
		'fields'     => array(

			// 1. HERO.
			...academia_field_section( 'despre', 'hero', __( '1. Hero', 'academia' ) ),
			academia_field_text( 'despre', 'hero_eyebrow', __( 'Hero - etichetă mică', 'academia' ), __( 'Textul scris de mână, portocaliu, peste titlu.', 'academia' ) ),
			academia_field_text( 'despre', 'hero_title', __( 'Hero - titlu', 'academia' ), __( 'Titlul principal (H1) al paginii.', 'academia' ) ),
			academia_field_textarea( 'despre', 'hero_lead', __( 'Hero - paragraf introductiv', 'academia' ), 3, __( 'Paragraful mare de sub titlu. Poate conține titlul confirmat „campioană mondială" - nu inventa alte titluri.', 'academia' ) ),
			academia_field_text( 'despre', 'hero_cta', __( 'Hero - text buton', 'academia' ), __( 'Textul de pe butonul principal din hero.', 'academia' ) ),
			academia_field_text( 'despre', 'hero_trust', __( 'Hero - rând de încredere', 'academia' ), __( 'Rândul mic de sub buton, lângă CTA.', 'academia' ) ),
			academia_field_text( 'despre', 'hero_alt', __( 'Fotografie de fundal - text alternativ', 'academia' ), __( 'Descrie fotografia de fundal din hero, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'despre', 'hero_photo', __( 'Fotografie de fundal - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din fundalul hero-ului. Las-o goală ca să rămână fotografia aprobată. Orizontală, de cel puțin 1600px lățime, altfel se va decupa.', 'academia' ) ),

			// 2. DE UNDE PORNESC EU.
			...academia_field_section( 'despre', 'origin', __( '2. De unde pornesc eu', 'academia' ) ),
			academia_field_text( 'despre', 'origin_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'origin_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_field_textarea( 'despre', 'origin_text', __( 'Text', 'academia' ), 5, __( 'Paragraful de poveste personală (origine, juniorat, mutarea la Brașov). Nu inventa date sau localități.', 'academia' ) ),
			academia_field_text( 'despre', 'origin_quote', __( 'Citat manuscris', 'academia' ), __( 'Citatul scris de mână, cu ghilimele românești „…”. Un citat între ghilimele trebuie să fie cuvânt cu cuvânt din sursă - nu reformula.', 'academia' ) ),

			// 3. CE SPUN REZULTATELE.
			...academia_field_section( 'despre', 'results', __( '3. Ce spun rezultatele', 'academia' ) ),
			academia_field_text( 'despre', 'results_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'results_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'results_intro', __( 'Intro', 'academia' ) ),
			array(
				'key'          => 'field_academia_despre_results_list',
				'label'        => __( 'Palmares - lista de rezultate', 'academia' ),
				'name'         => 'results_list',
				'type'         => 'repeater',
				'layout'       => 'table',
				'min'          => 6,
				'max'          => 6,
				'button_label' => __( 'Adaugă rezultat', 'academia' ),
				'instructions' => __( 'Sursa unică: tabelul „Realizări” de pe ro.wikipedia.org/wiki/Denisa_Dragomir. Copiază medaliile și locurile exact ca acolo - nu inventa, nu adăuga și nu elimina rezultate (de exemplu, Skyrunner World Series 2021 nu apare în tabelul Wikipedia și nu trebuie adăugat). Sunt exact 6 rânduri, în ordinea din static.', 'academia' ),
				'sub_fields'   => array(
					academia_field_text( 'despre_results_list', 'text', __( 'Rezultat', 'academia' ) ),
				),
			),
			academia_field_text( 'despre', 'results_inima_alt', __( 'Fotografie 1 (gest de inimă) - text alternativ', 'academia' ), __( 'Descrie prima fotografie din palmares, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'despre', 'results_inima_photo', __( 'Fotografie 1 (gest de inimă) - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește prima fotografie implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ) ),
			academia_field_text( 'despre', 'results_sosire_alt', __( 'Fotografie 2 (linia de sosire) - text alternativ', 'academia' ), __( 'Descrie a doua fotografie din palmares, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'despre', 'results_sosire_photo', __( 'Fotografie 2 (linia de sosire) - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește a doua fotografie implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ) ),

			// 4. REVENIREA.
			...academia_field_section( 'despre', 'return', __( '4. Revenirea', 'academia' ) ),
			academia_field_text( 'despre', 'return_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'return_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_field_textarea( 'despre', 'return_text_1', __( 'Paragraf 1', 'academia' ), 4, __( 'Decizia clientului (2026-12-07): secțiunea publică povestea maternității, inclusiv numele fiicei, Ana Maria. Nu scoate numele.', 'academia' ) ),
			academia_field_textarea( 'despre', 'return_quote', __( 'Citat pe fond întunecat', 'academia' ), 3, __( 'Citat verbatim, verificat de orchestrator în sursă (sport.ro, 25 iunie 2025). E între ghilimele în pagină - nu modifica formularea; orice altă variantă despre maternitate rămâne NECONFIRMATĂ și nu se citează.', 'academia' ) ),
			academia_field_textarea( 'despre', 'return_text_2', __( 'Paragraf 2', 'academia' ), 4 ),
			academia_field_text( 'despre', 'return_photo_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'despre', 'return_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, proporția 4:5, altfel se va decupa.', 'academia' ) ),

			// 5. CUM ANTRENEZ.
			...academia_field_section( 'despre', 'practice', __( '5. Cum antrenez', 'academia' ) ),
			academia_field_text( 'despre', 'practice_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'practice_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_field_textarea( 'despre', 'practice_text', __( 'Text', 'academia' ), 3 ),
			academia_field_textarea( 'despre', 'practice_quote', __( 'Citat (chenar)', 'academia' ), 3, __( 'Citat adaptat ușor din verbatim (denisadragomir.ro/despre-mine). Păstrează grafia „dobîndite" exact așa - nu corecta ortografia unui citat.', 'academia' ) ),
			academia_field_text( 'despre', 'practice_note', __( 'Notă manuscrisă', 'academia' ), __( 'Textul scris de mână, portocaliu, de sub citat.', 'academia' ) ),
			academia_field_text( 'despre', 'practice_photo_alt', __( 'Fotografie - text alternativ', 'academia' ), __( 'Descrie fotografia de lângă acest text, pentru cititoarele de ecran. Rescrie-o când schimbi fotografia - descrierea veche nu mai e corectă.', 'academia' ) ),
			academia_field_image( 'despre', 'practice_photo', __( 'Fotografie - înlocuire', 'academia' ), __( 'Opțional. Dacă încarci o fotografie, ea înlocuiește fotografia implicită de temă din această secțiune. Las-o goală ca să rămână fotografia aprobată. Portret, apropiat de proporția 4:5, altfel se va decupa.', 'academia' ) ),

			// 6. CTA FINAL.
			...academia_field_section( 'despre', 'cta', __( '6. CTA final', 'academia' ) ),
			academia_field_text( 'despre', 'cta_label', __( 'Etichetă secțiune', 'academia' ) ),
			academia_field_text( 'despre', 'cta_title', __( 'Titlu secțiune', 'academia' ) ),
			academia_field_textarea( 'despre', 'cta_lead', __( 'Paragraf', 'academia' ), 3, __( 'Nu publica aici durata, formatul sau cine răspunde la prima discuție - decizie client, 2026-12-08.', 'academia' ) ),
			academia_field_text( 'despre', 'cta_button', __( 'Text buton', 'academia' ) ),
		),
	)
);
