<section class="section-raumlichkeiten px-0 md:px-16 xl:px-0 pb-28 xl:py-28 overflow-hidden">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-3 xl:col-start-2 order-2 xl:order-1 px-7 md:px-0">
			<div class="grid grid-cols-2 xl:grid-cols-1 order-2 xl:order-1 md:gap-4 xl:gap-9">
				<div class="col-span-2 md:col-span-1">
					<h2 class="title-overline__horizontal title-overline--xl !hidden !invisible xl:!block xl:!visible"><?php the_field( 'raumlichkeiten_subtitle' ); ?></h2>
					<h3 class="title-xl mb-4 xl:mb-8"><?php the_field( 'raumlichkeiten_title' ); ?></h3>
				</div>
				<div class="col-span-2 md:col-span-1">
					<p class="text-body mb-12 xl:mb-8 xl:max-w-[363px]"><?php the_field( 'raumlichkeiten_description' ); ?></p>
				</div>
			</div>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-8 order-1 xl:order-2 text-center">
			<h2 class="title-overline title-overline--sm xl:hidden xl:invisible"><?php the_field( 'raumlichkeiten_subtitle' ); ?></h2>
			<?php
			$image = get_field( 'raumlichkeiten_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'mb-12 xl:mb-0' ) );
			endif;
			?>
		</div>
	</div>
</section>
<section class="section-lounge-bar px-0 md:px-16 xl:px-0 pb-28 xl:py-28 overflow-hidden">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-8 text-center">
			<h2 class="title-overline title-overline--sm xl:hidden xl:invisible"><?php the_field( 'raumlichkeiten_subtitle_2' ); ?></h2>
			<?php
			$image = get_field( 'raumlichkeiten_image_2' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'mb-12 xl:mb-0' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-3 px-7 md:px-0">
			<div class="grid grid-cols-2 xl:grid-cols-1 md:gap-4 xl:gap-9">
				<div class="col-span-2 md:col-span-1">
					<h2 class="title-overline__horizontal--right title-overline--xl text-end !hidden !invisible xl:!block xl:!visible"><?php the_field( 'raumlichkeiten_subtitle_2' ); ?></h2>
					<h3 class="title-xl mb-4 xl:mb-8"><?php the_field( 'raumlichkeiten_title_2' ); ?></h3>
				</div>
				<div class="col-span-2 md:col-span-1">
					<p class="text-body mb-12 xl:mb-8 xl:max-w-[363px]"><?php the_field( 'raumlichkeiten_description_2' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>