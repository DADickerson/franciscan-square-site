<?php
/**
 * Section: Intro 5
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center uk-position-relative">

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" class="<?php dd_attr( 'css_class' ); ?>"><?php endif; ?>
	<?php endwhile; ?>

	<div class="uk-container uk-container-small uk-position-relative">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		
		<div class="uk-child-width-1-2 uk-child-width-1-4@m uk-margin-large" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-uppercase"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-uppercase"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
