<?php
// Bottom spacing is padding, not margin, on purpose: the section clips its
// overflow and the .btn--arrow-right arrow is drawn at the very bottom edge of
// the button, so a margin would leave it sitting on the clipping boundary and
// shave the line off.
?>
<section id="section-unplugged" class="section-unplugged az-container overflow-hidden pb-20 md:pb-28 xl:pb-36">
	<div class="az-container-grid">
		<?php
			$unplugged_image = get_field( 'unplugged_image' );
			$size            = 'full';
			$size_md         = 'angebote-slider-image';
		?>
		<div class="col-span-1 md:col-span-8 xl:col-span-8 col-start-1 xl:col-start-3 mb-10 md:mb-12 xl:mb-14 hidden md:block">
			<?php
			if ( $unplugged_image ) :
				$image_args = array(
					'class' => 'w-full',
				);
				echo wp_get_attachment_image( $unplugged_image, $size, false, $image_args );
			endif;
			?>
		</div>
		<div class="col-span-1 md:col-span-8 xl:col-span-8 col-start-1 xl:col-start-3 mb-10 md:mb-12 xl:mb-14 block md:hidden">
			<?php
			if ( $unplugged_image ) :
				$image_args = array(
					'class' => 'w-full',
				);
				echo wp_get_attachment_image( $unplugged_image, $size_md, false, $image_args );
			endif;
			?>
		</div>

		<div class="col-span-1 md:col-span-4 xl:col-span-4 col-start-1 xl:col-start-3">
			<p class="unplugged-date font-serif font-light text-sm md:text-base xl:text-xl text-blue tracking-[1.54px] uppercase mb-4 xl:mb-6"><?php the_field( 'unplugged_date' ); ?></p>
			<h2 class="title-xl"><?php the_field( 'unplugged_title' ); ?></h2>
		</div>
		<div class="col-span-1 md:col-span-4 xl:col-span-3 col-start-1 md:col-start-5 xl:col-start-8">
			<p class="text-body mb-10 md:mb-20 xl:mb-16"><?php the_field( 'unplugged_description' ); ?></p>
			<?php
			$unplugged_link = get_field( 'unplugged_link' );
			if ( $unplugged_link ) :
				$link_url    = $unplugged_link['url'];
				$link_title  = $unplugged_link['title'];
				$link_target = $unplugged_link['target'] ? $unplugged_link['target'] : '_self';
				?>
				<span class="btn-wrapper block text-right xl:text-left mr-16 xl:mr-0"><a class="btn btn--arrow-right" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a></span>
				<?php
			endif;
			?>
		</div>
	</div>
</section>
