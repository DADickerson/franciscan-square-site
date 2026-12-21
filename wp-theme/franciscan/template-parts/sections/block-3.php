<?php
/**
 * Section: Block 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="<?php dd_attr( 'css_class' ); ?>">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div>
		</div>

		<div>
			<div class="uk-cover-container">
				<canvas width="500" height="<?php dd_attr( 'height' ); ?>"></canvas>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			</div>
		</div>
	</div>
</div>
