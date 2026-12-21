<?php
/**
 * Section: Hero 9
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php dd_image( 'background_image' ); ?>');" role="img" aria-label="Aerial view of Franciscan Square">
	<div class="uk-container uk-position-relative">

		<div class="uk-width-1-2@m uk-text-contrast">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<div class="uk-width-4-5@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php the_sub_field( 'text' ); ?>
			</div>
			<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
				<div><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" title="Connect With Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
			</div>
		</div>

	</div>
</div>
