<?php
/**
 * Section: Stats
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-section-small uk-preserve-color uk-text-contrast">
	<div class="uk-container">
		<div class="uk-child-width-expand@m uk-child-width-1-2 uk-text-center" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="font20 font-secondary"><?php dd_text( 'text' ); ?></div>
				<hr class="uk-width-1-2 uk-margin-auto">
				<div class="font20 font-secondary"><?php dd_text( 'text_2' ); ?></div>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
