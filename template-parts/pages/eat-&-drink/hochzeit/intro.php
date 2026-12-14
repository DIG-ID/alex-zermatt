<section class="section-intro az-container mt-16 xl:mt-64 pb-[100px] xl:pb-[300px]">
	<div class="az-container-grid items-center">
		<div class="col-span-1 md:col-span-8 xl:col-span-4 xl:col-start-3 order-2 xl:order-1 text-center xl:text-left">
			<h1 class="title-xl mb-12 xl:mb-20 max-w-[260px] md:max-w-[526px] xl:max-w-none mx-auto xl:mx-0"><?php the_field( 'intro_title' ); ?></h1>
			<p class="text-body max-w-[260px] md:max-w-[340px] xl:max-w-[411px] mx-auto xl:mx-0"><?php the_field( 'intro_description' ); ?></p>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-4 xl:col-start-7 order-1 xl:order-2">
			<?php
			$image = get_field( 'intro_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'w-full h-[377px] md:h-[800px] xl:h-[780px] mb-20 md:mb-[34px] xl:mb-0 object-cover' ) );
			endif;
			?>
		</div>
	</div>
</section>
