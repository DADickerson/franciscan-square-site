<?php
/**
 * Section: Upcoming Events
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-padding-remove">
	<div class="uk-container uk-position-relative uk-position-z-index">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-3-5@s uk-width-1-2@l">
				<div class="uk-text-contrast uk-padding">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<div class="font8" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;">
						<?php the_sub_field( 'text' ); ?>
					</div>
					<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" title="See Upcoming Events"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					</p>
				</div>
			</div>
			<div class="uk-width-expand@s uk-flex-first@s">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-4-5@m" style="position: relative; top: 0; margin-bottom: -50px;"><?php endif; ?>
			</div>
		</div>

	</div>
</div>
