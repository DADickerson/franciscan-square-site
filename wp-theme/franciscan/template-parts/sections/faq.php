<?php
/**
 * Section: Faq
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-blue">
	<div class="uk-container uk-container-small">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		
		<ul class="uk-margin-large uk-light" uk-accordion>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
				<?php if ( get_sub_field( 'link' ) ) : ?><a class="uk-accordion-title" href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
				<div class="uk-accordion-content">
					<?php the_sub_field( 'text' ); ?>
				</div>
			</li>
			<?php endwhile; ?>
		</ul>

	</div>
</div>
