<?php
/**
 * Section: Intro 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative uk-text-center">

	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-position-top-left uk-visible@m" style="width:25%;"><?php endif; ?>

	<div class="uk-container uk-container-small uk-position-relative">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-align-center uk-margin-small-top uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>
		
		<div class="uk-child-width-1-2 uk-child-width-1-4@m uk-margin-large" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class=""><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class=""><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
