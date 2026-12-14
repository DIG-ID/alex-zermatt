<section class="section-decoration az-container pb-[100px] xl:pb-[300px]">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-8 xl:col-start-3 text-center">
			<h2 class="title-overline"><?php the_field( 'decoration_subtitle' ); ?></h2>
			<?php
			$image = get_field( 'decoration_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'w-full h-[200px] md:h-[400px] xl:h-[436px] mb-12 md:mb-[34px] xl:mb-[62px] object-cover' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-span-3 xl:col-start-3 order-2 xl:order-1">
			<div class="text-body"><?php the_field( 'decoration_description' ); ?></div>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-start-8 xl:col-span-3 order-1 xl:order-2">
			<p class="title-xl mb-8 md:mb-0 max-w-[270px] md:max-w-[252px] xl:max-w-none"><?php the_field( 'decoration_title' ); ?></p>
		</div>
	</div>
</section>
