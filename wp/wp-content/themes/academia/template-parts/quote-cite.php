<?php
/**
 * Semnătura unui citat de membru: avatar, nume, rol. Câmpurile `story_*`
 * ale paginii curente; `slug` e fotografia din temă folosită când câmpul de
 * înlocuire e gol.
 *
 * @package academia
 */

?>
<figcaption class="quote-card__cite"><?php
	academia_picture(
		array(
			'slug'      => $args['slug'],
			'alt'       => academia_field( 'story_avatar_alt' ),
			'sizes'     => '72px',
			'width'     => 128,
			'height'    => 128,
			'class'     => 'quote-card__avatar',
			'widths'    => array( 96, 128 ),
			'src_width' => 128,
			'override'  => academia_field( 'story_avatar_img' ),
		)
	);
?><span class="quote-card__who"><span class="quote-card__name"><?php academia_text( 'story_name' ); ?></span><span class="quote-card__caption"><?php academia_text( 'story_caption' ); ?></span></span></figcaption>
