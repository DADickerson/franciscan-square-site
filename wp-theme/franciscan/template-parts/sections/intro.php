<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative">

	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-position-top-left uk-visible@l" style="width:100%; top:80%; z-index:1;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

	<div class="uk-container uk-container-small uk-position-relative uk-position-z-index">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-text-uppercase uk-text-primary w600 font8" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<br>

		<div class="uk-child-width-1-4@m uk-child-width-1-2 uk-text-center" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<a href="<?php dd_url( 'link_url' ); ?>" class="uk-link-reset"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:90px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-text-uppercase uk-text-primary w600 font8"><?php dd_text( 'text' ); ?></p><?php endif; ?></a>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<a href="<?php dd_url( 'link_url' ); ?>" class="uk-link-reset"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="height:90px;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-text-uppercase uk-text-primary w600 font8"><?php dd_text( 'text' ); ?></p><?php endif; ?></a>
			</div>
			<?php endwhile; ?>
		</div>

		<div class="uk-text-center uk-margin-large-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Plan Your Visit"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
	</div>

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<?php endwhile; ?>
</div>
