<?php
/**
 * Section: Features 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div><div class="uk-card uk-card-body uk-text-center"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?><?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-secondary font8"><?php dd_text( 'text' ); ?></p><?php endif; ?></div></div>
			<?php endwhile; ?>
		</div>

		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
