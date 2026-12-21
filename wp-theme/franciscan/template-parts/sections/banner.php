<?php
/**
 * Section: Banner
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-cover-container" style="z-index:-1;">
	<canvas width="1920" height="650"></canvas>
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
</div>
