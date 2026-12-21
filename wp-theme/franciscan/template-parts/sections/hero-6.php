<?php
/**
 * Section: Hero 6
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-cover-container">
	<canvas width="1200" height="400"></canvas>
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
</div>
