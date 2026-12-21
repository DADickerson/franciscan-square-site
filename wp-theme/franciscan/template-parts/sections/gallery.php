<?php
/**
 * Section: Gallery
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-small">
	<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1" uk-slider="autoplay: true; autoplay-interval: 3000">

		<ul class="uk-slider-items uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-small">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
			</li>
			<?php endwhile; ?>
		</ul>

		<?php while ( have_rows( 'links' ) ) : the_row(); ?>
<a class="<?php dd_attr( 'css_class' ); ?>" href="<?php dd_url( 'link_url' ); ?>" uk-slider-item="<?php dd_attr( 'uk_slider_item' ); ?>" style="background: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 50%;" aria-label="<?php dd_attr( 'aria_label' ); ?>">
			<span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span>
		</a>
		<?php endwhile; ?>
	</div>
</div>
