<?php
/**
 * Section: Reviews
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div style="height:100px;"></div>

		<div class="uk-child-width-1-3@m uk-text-center" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="uk-card reviews-card">
					<div class="uk-card-body">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-border-circle reviews-card-img"><?php endif; ?>
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh3"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					</div>
					<div class="uk-card-footer"><span class="reviews-card-footer">&#9733; &#9733; &#9733;</span></div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>

		<div class="uk-margin-large-top uk-text-center">
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary" title="Plan Your Visit"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>

	</div>
</div>
