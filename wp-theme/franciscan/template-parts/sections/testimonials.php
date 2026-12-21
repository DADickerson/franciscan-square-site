<?php
/**
 * Section: Testimonials
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-text-center uk-background-cover" style="background-image: url('<?php dd_image( 'background_image' ); ?>');">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-child-width-1-3@m uk-margin-large uk-flex-center" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php the_sub_field( 'text' ); ?></div>
			<?php endwhile; ?>
		</div>
		<?php the_sub_field( 'text' ); ?>
	</div>
</div>
