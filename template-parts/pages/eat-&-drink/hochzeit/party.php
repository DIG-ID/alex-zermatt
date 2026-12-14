<section class="section-party az-container py-36 md:py-52">
	<div class="az-container-grid">
		<div class="col-span-1 md:col-span-8 xl:col-span-8 xl:col-start-3 text-center">
			<h2 class="title-overline"><?php the_field( 'party_subtitle' ); ?></h2>
			<?php
			$image = get_field( 'party_image' );
			if ( $image ) :
				echo wp_get_attachment_image( $image, 'full', null, array( 'class' => 'h-[200px] md:h-[440] xl:h-[514px] mb-6 object-cover' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-span-4 xl:col-start-3">
			<p class="title-xl mb-8 md:mb-0 xl:max-w-[515px]"><?php the_field( 'party_title' ); ?></p>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-start-8 xl:col-span-3">
			<div class="text-body"><?php the_field( 'party_description' ); ?></div>
		</div>
	</div>
</section>