<?php
/**
 * Section: Text Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center uk-text-primary">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-align-center uk-width-3-5@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<?php the_sub_field( 'text_2' ); ?>
	</div>
</div>
