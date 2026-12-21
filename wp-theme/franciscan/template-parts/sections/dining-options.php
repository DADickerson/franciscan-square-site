<?php
/**
 * Section: Dining Options
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-primary uk-preserve-color uk-text-contrast uk-text-center" id="dine">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-width-3-4@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-large uk-margin-large-top" uk-grid uk-height-match="target: > div > .content" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1500;">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="uk-cover-container rounded-image">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
				<div class="content uk-margin">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-small"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
				<?php the_sub_field( 'text_2' ); ?>
			</div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
