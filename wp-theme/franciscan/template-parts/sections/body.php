<?php
/**
 * Section: Body
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
		<article>
			<div class="uk-text-center">
				<div class="uk-cover-container">
					<canvas width="1200" height="600"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
				</div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-primary uk-article-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-article-meta"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>

			<?php the_sub_field( 'text_2' ); ?>
		</article>
	</div>
</div>
