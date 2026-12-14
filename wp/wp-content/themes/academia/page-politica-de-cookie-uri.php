<?php
/**
 * Adresa veche a politicii de cookie-uri.
 *
 * Conținutul stă în politica de confidențialitate, la #cookie-uri.
 * Pagina rămâne doar ca să nu lase un 404 pe URL-ul deja publicat.
 *
 * @package academia
 */

wp_safe_redirect( academia_page_url( 'politica-de-confidentialitate' ) . '#cookie-uri', 301 );
exit;
