<?php
/**
 * Section: Map
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-grid-collapse" uk-grid>
	<div class="uk-width-expand@m">
		<iframe src="<?php dd_url( 'embed_url' ); ?>" width="100%" height="650" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of Franciscan Square"></iframe>
	</div>

	<div class="uk-width-2-5@m uk-background-primary uk-flex uk-flex-middle uk-flex-center">
		<div class="uk-padding-large">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 uk-scrollspy="cls: uk-animation-fade;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p uk-scrollspy="cls: uk-animation-fade; delay: 500;">
				<?php dd_text( 'text' ); ?>
			</p><?php endif; ?>
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<?php dd_text( 'text_2' ); ?>
			</p><?php endif; ?>
		</div>
	</div>
</div>
