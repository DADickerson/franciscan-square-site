<?php
/**
 * Section: Numbers
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative uk-background-cover" style="background-image: url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-container uk-container-small">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-child-width-1-3@m uk-text-center uk-margin-large-top uk-text-primary" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="high-z-index">
				<div class="uk-h1 uk-margin-remove"><?php dd_text( 'text' ); ?></div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-small"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="font8 uk-margin-small"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
		</div>

		<div class="uk-margin-large-top uk-text-center">
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Plan Your Visit"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
	</div>
	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<?php endwhile; ?>
</div>
