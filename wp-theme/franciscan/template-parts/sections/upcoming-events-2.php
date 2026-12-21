<?php
/**
 * Section: Upcoming Events 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section" id="events">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-text-primary"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>

		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-align-center uk-margin-bottom uk-width-3-5@m"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-large uk-margin-large-top uk-flex-center" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-text-primary"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<div class="uk-text-center uk-margin-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Learn More"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
