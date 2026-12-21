<?php
/**
 * Section: Hero 10
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php dd_image( 'background_image' ); ?>');" role="img" aria-label="Franciscan Square at dusk">
	<div class="uk-container uk-position-relative">

		<div class="uk-width-1-1@m uk-text-contrast">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<div class="uk-width-2-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php the_sub_field( 'text' ); ?>
			</div>
			<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
				<?php endwhile; ?>
				<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
				<?php endwhile; ?>
			</div>
		</div>

	</div>
</div>
