<section class="section-wedding az-container pb-20 xl:py-28 overflow-hidden">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-3 xl:col-start-3 order-2 xl:order-1">
			<div class="grid grid-cols-2 xl:grid-cols-1 order-2 xl:order-1 md:gap-4 xl:gap-9">
				<div class="col-span-1 hidden invisible xl:block xl:visible">
					<h2 class="title-xl"><?php the_field( 'wedding_title' ); ?></h2>
				</div>
				<div class="col-span-2 xl:col-span-1 xl:pr-12 grid grid-cols-1 md:grid-cols-2 xl:block md:gap-4 xl:gap-9">
					<p class="text-body mb-6 xl:mb-8"><?php the_field( 'wedding_description' ); ?></p>
					<p class="text-body"><?php the_field( 'wedding_description_2' ); ?></p>
					<?php
					$link = get_field( 'wedding_link' );
					if ( $link ) :
						$link_url    = $link['url'];
						$link_title  = $link['title'];
						$link_target = $link['target'] ? $link['target'] : '_self';
						?>
						<div class="md:col-start-2">
							<?php // mr-16 leaves room for the arrow, which overhangs 56px to the right of the button. ?>
							<span class="btn-wrapper block text-right xl:text-left mt-6 md:mt-0 xl:mt-8 mr-16 xl:mr-0">
								<a class="btn btn--arrow-right" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
							</span>
						</div>
						<?php
					endif;
					?>
				</div>
			</div>

		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-8 xl:col-start-6 order-1 xl:order-2 text-center">
			<h2 class="title-xl xl:hidden xl:invisible mb-6 md:mb-14"><?php the_field( 'wedding_title' ); ?></h2>
			<?php
			$image = get_field( 'wedding_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'mb-6 md:mb-4 xl:mb-0' ) );
			endif;
			?>
		</div>
	</div>
</section>