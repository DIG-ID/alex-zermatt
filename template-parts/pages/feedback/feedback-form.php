<section id="section-feedback-form" class="section-feedback-form az-container pt-[150px] md:pt-[260px] xl:pt-[424px] pb-24 md:pb-40 xl:pb-36">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-8 xl:col-start-3">
			<div class="text-center xl:text-left mb-24 md:mb-32 xl:mb-0">
				<h1 class="title-xl mb-12 md:mb-[72px] xl:mb-8 xl:max-w-[612px]"><?php the_field( 'feedback_form_title' ); ?></h1>
				<div class="text-body max-w-[300px] md:max-w-[363px] xl:max-w-[448px] mx-auto xl:mx-0 xl:mb-24"><?php the_field( 'feedback_form_description' ); ?></div>
			</div>
			<?php
			// Back link: the page using the "Feedback Template" (smiley choice), in the current language.
			$feedback_pages = get_posts(
				array(
					'post_type'        => 'page',
					'posts_per_page'   => 1,
					'fields'           => 'ids',
					'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'       => 'page-templates/page-feedback.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'suppress_filters' => false,
				)
			);
			if ( $feedback_pages ) :
				?>
				<div class="hidden xl:block xl:mb-16">
					<a class="btn btn--arrow-left" href="<?php echo esc_url( get_permalink( $feedback_pages[0] ) ); ?>"><?php esc_html_e( 'ZURÜCK', 'az' ); ?></a>
				</div>
			<?php endif; ?>
			<div class="feedback-rating">
				<p class="feedback-form__label"><?php the_field( 'feedback_form_rating_label' ); ?></p>
				<div class="feedback-rating__value">
					<?php
					$rating_icon = get_field( 'feedback_form_rating_icon' );
					$rating_icon = is_array( $rating_icon ) ? $rating_icon['ID'] : $rating_icon;
					if ( $rating_icon ) :
						echo wp_get_attachment_image( $rating_icon, 'full', false, array( 'class' => 'feedback-rating__icon' ) );
					endif;
					?>
					<span class="feedback-rating__text"><?php the_field( 'feedback_form_rating_text' ); ?></span>
				</div>
			</div>
			<div class="feedback-form">
				<?php
				// Pass the page's rating to the shared CF7 form ([hidden rating default:shortcode_attr]).
				$form_shortcode = trim( (string) get_field( 'feedback_form_form_shortcode' ) );
				$rating_text    = wp_strip_all_tags( (string) get_field( 'feedback_form_rating_text' ) );
				if ( $form_shortcode && $rating_text && '[contact-form-7' === substr( $form_shortcode, 0, 15 ) ) :
					$form_shortcode = substr( $form_shortcode, 0, -1 ) . ' rating="' . esc_attr( str_replace( array( '"', '[', ']' ), '', $rating_text ) ) . '"]';
				endif;
				echo do_shortcode( $form_shortcode );
				?>
			</div>
		</div>
	</div>
</section>
