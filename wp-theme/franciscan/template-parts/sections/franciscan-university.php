<?php
/**
 * Section: Franciscan University
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section  uk-text-center" id="campus" style="background-color:#52195d; color:#FFF;">
	<div class="uk-container uk-position-relative">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-margin uk-width-3-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>
		
		<div class="uk-child-width-1-3@s uk-grid-large uk-margin-large" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div uk-scrollspy="<?php dd_attr( 'animation' ); ?>">
				<div class="uk-cover-container rounded-image">
					<canvas width="350" height="225"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
			</div>
			<?php endwhile; ?>
			<div uk-scrollspy="cls: uk-animation-fade; delay: 2200;">
				<div class="uk-cover-container rounded-image">
					<canvas width="350" height="225"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
			</div>
		</div>

		<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" title="University Connection"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
