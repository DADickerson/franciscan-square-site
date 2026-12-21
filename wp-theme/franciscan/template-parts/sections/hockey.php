<?php
/**
 * Section: Hockey
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container uk-container-small">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="w600 font12" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<div class="uk-width-4-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php the_sub_field( 'text_2' ); ?></div>
		<p class="uk-margin-large"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Contact Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</div>
