<?php
/**
 * Section: Intro 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative uk-text-center">

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" style="<?php dd_attr( 'style' ); ?>"><?php endif; ?>
	<?php endwhile; ?>
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-position-top-left uk-visible@l" style="width:40%; top:100px;"><?php endif; ?>

	<div class="uk-container uk-position-relative">
		<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" style="max-width:320px;" class="uk-margin-bottom"><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-remove-top w600" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<div class="uk-align-center uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
			<?php the_sub_field( 'text_2' ); ?>
		</div>

		<div class="uk-child-width-1-2@s uk-child-width-1-3@m" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:75px;"><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div>
			<?php endwhile; ?>
			<div uk-scrollspy="cls: uk-animation-fade; delay: 2150;">
				<?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" alt="<?php dd_alt( 'image_3' ); ?>" style="height:75px;"><?php endif; ?>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-primary"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text_3' ); ?>
			</div>
		</div>

		<div class="uk-child-width-auto uk-flex-center uk-margin-large" uk-grid>
			<div><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Book Now"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
			<div><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" target="_blank" rel="noopener" class="uk-button uk-button-primary" title="Birthday Parties"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></div>
		</div>

		<?php if ( get_sub_field( 'heading_3' ) ) : ?><h2 class="uk-text-primary uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading_3' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="uk-margin-remove-top w600" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
		<div class="video-container uk-text-center uk-margin-large-bottom">
			<video width="720" controls autoplay muted playsinline preload="auto" class="uk-box-shadow-large" style="max-width:100%; height:auto;">
				<source src="<?php dd_url( 'video_url' ); ?>" type="video/mp4">
				<?php dd_text( 'text_5' ); ?>
			</video>
		</div>

	</div>
</div>
