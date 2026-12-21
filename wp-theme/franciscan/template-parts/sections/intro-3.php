<?php
/**
 * Section: Intro 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container uk-container-small">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-align-center uk-width-3-4@m">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<div class="uk-child-width-1-2 uk-child-width-1-4@m" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="height:90px;"><?php endif; ?><?php the_sub_field( 'text' ); ?></div>
			<?php endwhile; ?>
		</div>

		<hr>

		<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-primary" id="live"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
		<div class="uk-align-center uk-width-2-3@m">
			<?php the_sub_field( 'text_2' ); ?>
		</div>
	</div>

	<div class="uk-margin">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-1-1"><?php endif; ?>
	</div>

	<div class="uk-container uk-container-small">
		<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Connect With Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
	</div>
</div>
