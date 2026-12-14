<section class="section-gallery az-container pb-[100px] xl:pb-[300px]">
	<div class="grid grid-cols-2 md:grid-cols-8 xl:grid-cols-12 gap-6 md:gap-4 xl:gap-x-9 xl:gap-y-0">
		<div class="col-span-2 md:col-span-8 xl:col-start-3 xl:col-span-4 order-2 xl:order-1">
			<?php
			$image_xl_1 = get_field( 'gallery_image_xl_1' );
			if ( $image_xl_1 ) :
				echo wp_get_attachment_image( $image_xl_1, 'full', null, array( 'class' => 'w-full h-[377px] md:h-[800px] xl:h-[780px] xl:mb-[143px] object-cover' ) );
			endif;
			?>
		</div>
		<div class="col-span-2 md:col-span-8 xl:col-span-3 xl:col-start-8 text-center xl:text-left order-1 xl:order-2">
			<h2 class="title-xl md:mb-8 xl:mb-0 max-w-[260px] md:max-w-[344px] xl:max-w-none mx-auto xl:mx-0"><?php the_field( 'gallery_title' ); ?></h2>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-start-3 xl:col-span-3 order-3">
			<?php
			$image_sm_1 = get_field( 'gallery_image_sm_1' );
			if ( $image_sm_1 ) :
				echo wp_get_attachment_image( $image_sm_1, 'full', null, array( 'class' => 'w-full h-[153px] md:h-[385px] xl:h-[462px] object-cover' ) );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-start-8 xl:col-span-3 xl:-mt-[263px] order-4">
			<?php
			$image_sm_2 = get_field( 'gallery_image_sm_2' );
			if ( $image_sm_2 ) :
				echo wp_get_attachment_image( $image_sm_2, 'full', null, array( 'class' => 'w-full h-[153px] md:h-[385px] xl:h-[462px] object-cover' ) );
			endif;
			?>
		</div>
		<div class="col-span-2 md:col-span-8 xl:col-start-7 xl:col-span-4 xl:-mt-[115px] order-6 xl:order-7">
			<?php
			$image_xl_2 = get_field( 'gallery_image_xl_2' );
			if ( $image_xl_2 ) :
				echo wp_get_attachment_image( $image_xl_2, 'full', null, array( 'class' => 'w-full h-[367px] md:h-[800px] xl:h-[780px] object-cover' ) );
			endif;
			?>
		</div>
	</div>
</section>
