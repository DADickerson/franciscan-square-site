<?php
/**
 * Section: Text Content 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-text-center uk-position-relative" id="book">

	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-position-bottom-right uk-visible@l" style="width:20%; top:85%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

	<div class="uk-container uk-container-small uk-position-relative">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>

		<div class="uk-align-center uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php the_sub_field( 'text' ); ?>
		</div>

		<div class="uk-margin uk-text-left uk-text-primary" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1500;">
			<div class="price-line"><?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="price-label"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?><span class="dots"></span><?php if ( get_sub_field( 'heading_3' ) ) : ?><h3 class="price"><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?></div>
			<br>
			<div class="price-line"><?php if ( get_sub_field( 'heading_4' ) ) : ?><h3 class="price-label"><?php dd_text( 'heading_4' ); ?></h3><?php endif; ?><span class="dots"></span><?php if ( get_sub_field( 'heading_5' ) ) : ?><h3 class="price"><?php dd_text( 'heading_5' ); ?></h3><?php endif; ?></div>
			<br>
			<div class="price-line"><?php if ( get_sub_field( 'heading_6' ) ) : ?><h3 class="price-label"><?php dd_text( 'heading_6' ); ?></h3><?php endif; ?><span class="dots"></span><?php if ( get_sub_field( 'heading_7' ) ) : ?><h3 class="price"><?php dd_text( 'heading_7' ); ?></h3><?php endif; ?></div>
			<br>
		</div>
	</div>

	<div class="uk-container uk-margin-large uk-position-relative">
		<div class="uk-width-3-4@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
			<?php dd_text( 'text_2' ); ?>
		</div>

	</div>
</div>
