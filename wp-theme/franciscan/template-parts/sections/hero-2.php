<?php
/**
 * Section: Hero 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php dd_image( 'background_image' ); ?>');" role="img" aria-label="Franciscan University of Steubenville">
	<div class="uk-container uk-position-relative">

		<div class="uk-width-2-3@m uk-text-contrast">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-display-inline-block headline" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<div class="uk-width-4-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php the_sub_field( 'text' ); ?>
			</div>
		</div>

	</div>
</div>
