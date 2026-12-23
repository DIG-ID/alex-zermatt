<!-- Apéro auf der Terrasse: title, then two text columns (no overline, no image) -->
<section class="section-raumlichkeiten az-container pb-[100px] xl:pb-[228px] overflow-hidden">
	<div class="az-container-grid gap-y-4 md:gap-y-10 xl:gap-y-0">
		<div class="col-span-1 md:col-span-4 xl:col-span-4 xl:col-start-3">
			<h2 class="title-xl xl:mb-[58px]"><?php the_field( 'raumlichkeiten_title' ); ?></h2>
		</div>
		<div class="col-span-1 md:col-span-4 md:col-start-1 xl:col-span-3 xl:col-start-5">
			<div class="text-body"><?php the_field( 'raumlichkeiten_description' ); ?></div>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-span-3 xl:col-start-8">
			<div class="text-body"><?php the_field( 'raumlichkeiten_description_right' ); ?></div>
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
					<!-- Desktop copy of the overline above: a div, so the page has one "Räumlichkeiten" heading -->
					<div class="title-overline__horizontal--right title-overline--xl text-end !hidden !invisible xl:!block xl:!visible"><?php the_field( 'raumlichkeiten_subtitle_2' ); ?></div>
					<h3 class="title-xl mb-6 md:mb-0 xl:mb-7"><?php the_field( 'raumlichkeiten_title_2' ); ?></h3>
				</div>
				<div class="col-span-2 md:col-span-1 md:order-1 xl:order-none">
					<p class="text-body max-w-[264px] md:max-w-none xl:max-w-[363px]"><?php the_field( 'raumlichkeiten_description_2' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>
