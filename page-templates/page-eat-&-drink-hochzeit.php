<?php
/**
 * Template Name: Eat & Drink - Hochzeit Template
 */

get_header();
if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		do_action( 'before_main_content' );
			do_action( 'before_post_content' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/intro' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/raumlichkeiten' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/party' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/decoration' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/gallery' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/zimmer' );
				get_template_part( 'template-parts/pages/eat-&-drink/hochzeit/spa' );
			do_action( 'after_post_content' );
		do_action( 'after_main_content' );
	endwhile;
endif;
get_footer();