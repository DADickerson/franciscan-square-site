<?php
/**
 * Section: Slider
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-position-relative uk-text-center uk-text-primary">
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-position-top-right uk-visible@l" style="width:30%; top:80%; z-index:1" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

	<div class="uk-container uk-position-relative uk-position-z-index">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
	</div>

	<div class="uk-position-relative uk-visible-toggle uk-margin-large" style="z-index:1" tabindex="-1" uk-slider="center: true; finite: false;">
		<ul class="uk-slider-items uk-grid slider-container">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li class="uk-width-3-5">
				<div class="uk-cover-container">
					<canvas width="1200" height="600"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-small"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<div><?php dd_text( 'text' ); ?></div>
			</li>
			<?php endwhile; ?>
		</ul>

		<div class="uk-position-bottom-center" style="width:60%;">
			<?php while ( have_rows( 'links' ) ) : the_row(); ?>
<a class="<?php dd_attr( 'css_class' ); ?>" href="<?php dd_url( 'link_url' ); ?>" uk-slider-item="<?php dd_attr( 'uk_slider_item' ); ?>" aria-label="<?php dd_attr( 'aria_label' ); ?>"><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span></a>
			<?php endwhile; ?>
		</div>
	</div>
</div>
