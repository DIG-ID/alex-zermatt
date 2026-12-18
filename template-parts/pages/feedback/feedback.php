<section id="section-intro" class="section-intro az-container pt-28 md:pt-40 xl:pt-80 pb-0 md:pb-40 xl:pb-48 overflow-hidden">
	<div class="az-container-grid gap-y-3 xl:items-center">
		<div class="col-span-1 md:col-span-8 xl:col-span-3 col-start-1 xl:col-start-3 text-center xl:text-left">
			<h1 class="title-xl mb-9 md:mb-[72px] xl:mb-12"><?php the_field( 'feedback_title' ); ?></h1>
			<div class="text-body mb-[10px] md:mb-[52px] xl:mb-0 max-w-[300px] md:max-w-[363px] mx-auto xl:mx-0"><?php the_field( 'feedback_description' ); ?></div>
		</div>
		<?php if ( have_rows( 'feedback_items' ) ) : ?>
			<div class="col-span-1 md:col-span-8 xl:col-span-5 xl:col-start-6">
				<ul class="feedback-options">
					<?php
					while ( have_rows( 'feedback_items' ) ) :
						the_row();
						$item_image  = get_sub_field( 'image' );
						$item_button = get_sub_field( 'button' );
						if ( $item_button ) :
							$link_url    = $item_button['url'];
							$link_title  = $item_button['title'];
							$link_target = $item_button['target'] ? $item_button['target'] : '_self';
							$icon_url    = is_array( $item_image ) ? $item_image['url'] : wp_get_attachment_image_url( $item_image, 'full' );
							?>
							<li>
								<a class="feedback-option" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
									<?php if ( $icon_url ) : ?>
										<span class="feedback-option__icon" style="<?php echo esc_attr( '--feedback-icon: url(' . esc_url( $icon_url ) . ')' ); ?>" aria-hidden="true"></span>
									<?php endif; ?>
									<span class="feedback-option__label"><?php echo esc_html( $link_title ); ?></span>
								</a>
							</li>
							<?php
						endif;
					endwhile;
					?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
