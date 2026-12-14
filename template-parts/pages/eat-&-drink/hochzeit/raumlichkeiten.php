<section class="section-raumlichkeiten px-0 md:px-16 xl:px-0 pb-[100px] xl:pb-[196px] overflow-hidden">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-3 xl:col-start-2 order-2 xl:order-1 px-7 md:px-0">
			<div class="grid grid-cols-2 xl:grid-cols-1 order-2 xl:order-1 md:gap-4 xl:gap-9">
				<div class="col-span-2 md:col-span-1">
					<h2 class="title-overline__horizontal title-overline--xl !hidden !invisible xl:!block xl:!visible"><?php the_field( 'raumlichkeiten_subtitle' ); ?></h2>
					<h3 class="title-xl mb-6 md:mb-0 xl:mb-7"><?php the_field( 'raumlichkeiten_title' ); ?></h3>
				</div>
				<div class="col-span-2 md:col-span-1">
					<p class="text-body max-w-[264px] md:max-w-none xl:max-w-[363px]"><?php the_field( 'raumlichkeiten_description' ); ?></p>
				</div>
			</div>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-8 order-1 xl:order-2 text-center">
			<h2 class="title-overline title-overline--sm xl:hidden xl:invisible"><?php the_field( 'raumlichkeiten_subtitle' ); ?></h2>
			<?php
			$image = get_field( 'raumlichkeiten_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'w-full h-[200px] md:h-[500px] xl:h-[682px] object-cover mb-12 md:mb-[34px] xl:mb-0' ) );
			endif;
			?>
		</div>
	</div>
</section>
<section class="section-lounge-bar px-0 md:px-16 xl:px-0 pb-[100px] md:pb-48 xl:pb-[300px] overflow-hidden">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-8 text-center">
			<h2 class="title-overline title-overline--sm xl:hidden xl:invisible"><?php the_field( 'raumlichkeiten_subtitle_2' ); ?></h2>
			<?php
			$image = get_field( 'raumlichkeiten_image_2' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'w-full h-[200px] md:h-[500px] xl:h-[682px] object-cover mb-12 md:mb-[34px] xl:mb-0' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-3 px-7 md:px-0">
			<div class="grid grid-cols-2 xl:grid-cols-1 md:gap-4 xl:gap-9">
				<div class="col-span-2 md:col-span-1 md:order-2 xl:order-none">
					<h2 class="title-overline__horizontal--right title-overline--xl text-end !hidden !invisible xl:!block xl:!visible"><?php the_field( 'raumlichkeiten_subtitle_2' ); ?></h2>
					<h3 class="title-xl mb-6 md:mb-0 xl:mb-7"><?php the_field( 'raumlichkeiten_title_2' ); ?></h3>
				</div>
				<div class="col-span-2 md:col-span-1 md:order-1 xl:order-none">
					<p class="text-body max-w-[264px] md:max-w-none xl:max-w-[363px]"><?php the_field( 'raumlichkeiten_description_2' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>
