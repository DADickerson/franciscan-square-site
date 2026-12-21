<?php
/**
 * Section: Groups
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-text-center uk-preserve-color uk-text-contrast">
	<div class="uk-container uk-container-small uk-position-relative">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-child-width-1-2@s uk-grid-large uk-margin-large-top" uk-grid uk-height-match="target: > div > .content">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="uk-cover-container rounded-image">
					<canvas width="350" height="250"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<div class="content uk-margin-small"><?php the_sub_field( 'text' ); ?></div>
				<?php the_sub_field( 'text_2' ); ?>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
