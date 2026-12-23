<section class="section-spa az-container pb-[292px] md:pb-[200px] xl:pb-[355px]">
	<div class="az-container-grid items-start">
		<div class="col-span-1 md:col-span-8 xl:col-span-4 xl:col-start-3">
			<h2 class="title-overline !block mx-auto"><?php the_field( 'spa_subtitle' ); ?></h2>
			<?php
			$stay_img_lg = get_field( 'spa_image' );
			if ( $stay_img_lg ) :
				echo wp_get_attachment_image( $stay_img_lg, 'full', false, array( 'class' => 'w-full h-[377px] md:h-[800px] xl:h-[780px] object-cover mb-12 md:mb-[34px] xl:mb-0' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-3 xl:col-start-8 xl:pt-[198px]">
			<div class="grid grid-cols-1 md:grid-cols-8 xl:grid-cols-3 md:gap-4 xl:gap-9">
				<div class="col-span-1 md:col-span-4 xl:col-span-3">
					<h3 class="title-xl mb-6 md:mb-0 xl:mb-16"><?php the_field( 'spa_title' ); ?></h3>
				</div>
				<div class="col-span-1 md:col-span-4 xl:col-span-3">
					<div class="text-body mb-12 md:mb-8 xl:mb-16"><?php the_field( 'spa_description' ); ?></div>
				</div>
				<?php
				$stay_link = get_field( 'spa_link' );
				if ( $stay_link ) :
					$link_url    = $stay_link['url'];
					$link_title  = $stay_link['title'];
					$link_target = $stay_link['target'] ? $stay_link['target'] : '_self';
					?>
					<div class="btn-wrapper col-span-1 md:col-span-8 xl:col-span-3 flex justify-end xl:justify-start mr-16 xl:mr-0">
						<a class="btn btn--arrow-right" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
					</div>
					<?php
				endif;
				?>
			</div>
		</div>
	</div>
</section>
