<?php
/**
 * Section: Bottom
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-container-large uk-position-relative">
		<div class="uk-grid-large uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m uk-text-center">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width:450px; width:100%;"><?php endif; ?>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-width-5-6@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<?php the_sub_field( 'text' ); ?>
				</div>
			</div>
		</div>
	</div>
</div>
