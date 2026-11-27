<?php

get_header();
do_action( 'before_main_content' );
	get_template_part( 'template-parts/archives/zimmer/intro' );
    get_template_part( 'template-parts/archives/zimmer/zimmer', 'sliders' );
    // Hidden together with the Angebote archive, via Theme Options -> "Hide Angebot archive".
    if ( ! az_angebot_archive_is_hidden() ) :
        get_template_part( 'template-parts/archives/zimmer/angebote', 'slider' );
    endif;
do_action( 'after_main_content' );
get_footer();
