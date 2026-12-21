<?php
/**
 * Section: Maps
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-grid-collapse uk-child-width-1-2@m" uk-grid>
	<div>
		<iframe src="<?php dd_url( 'embed_url' ); ?>" width="100%" height="550" style="border:0; display:block;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map of Franciscan Square"></iframe>
	</div>

	<div class="uk-background-primary uk-flex uk-flex-middle uk-light" style="min-height: 550px;">
		<div class="uk-container">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
			<ul class="uk-list uk-column-1-2@m uk-list-square font8">
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
				<?php endwhile; ?>
			</ul>
		</div>
	</div>
</div>
