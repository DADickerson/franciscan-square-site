<?php
/**
 * Section: Content 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center uk-position-relative">

	<?php while ( have_rows( 'images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="<?php dd_attr( 'style' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
	<?php endwhile; ?>

	<div class="uk-container uk-container-small uk-position-relative">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-align-center uk-width-2-3@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<hr class="uk-margin-large">

		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
		<ul class="uk-list uk-column-1-2@m">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li uk-scrollspy="<?php dd_attr( 'animation' ); ?>"><?php dd_text( 'item' ); ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li uk-scrollspy="<?php dd_attr( 'animation' ); ?>"><?php dd_text( 'item' ); ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li uk-scrollspy="<?php dd_attr( 'animation' ); ?>"><?php dd_text( 'item' ); ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li uk-scrollspy="<?php dd_attr( 'animation' ); ?>"><?php dd_text( 'item' ); ?></li>
			<?php endwhile; ?>
		</ul>

		<hr class="uk-margin-large">

		<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
		<div class="uk-child-width-1-2 uk-child-width-1-4@m" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;" uk-grid>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?><?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-uppercase"><?php dd_text( 'text' ); ?></p><?php endif; ?></div>
			<?php endwhile; ?>
		</div>

		<hr class="uk-margin-large">

		<div class="uk-margin">
			<?php while ( have_rows( 'items_6' ) ) : the_row(); ?>
<div class="uk-margin-large">
				<div class="uk-grid-large uk-flex-middle" uk-grid>
					<div class="uk-width-1-2@s uk-text-left@s" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 500;">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>
					<div class="uk-width-1-2@s" uk-scrollspy="cls: uk-animation-fade; delay: 500;">
						<div class="uk-cover-container">
							<canvas width="600" height="400"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
