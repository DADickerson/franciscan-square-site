<?php
/**
 * Section: Features
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container">

		<div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div><div class="uk-card uk-card-body uk-text-center"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div></div>
			<?php endwhile; ?>
		</div>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-secondary uk-text-center uk-padding-small"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php the_sub_field( 'text_2' ); ?>

	</div>
</div>
