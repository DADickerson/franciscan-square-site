<?php
/**
 * Section: Featured Events
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-text-center">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php the_sub_field( 'text' ); ?>
	</div>

	<div class="uk-position-relative uk-visible-toggle uk-margin" tabindex="-1" uk-slider="center: true; finite: false;">
		<ul class="uk-slider-items uk-grid slider-container">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li class="uk-width-3-5@m uk-width-4-5">
				<a href="<?php dd_url( 'link_url' ); ?>" class="uk-link-reset">
					<div class="uk-cover-container">
						<canvas width="1200" height="600"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
					</div>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-small uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<div><?php dd_text( 'text' ); ?></div>
				</a>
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
