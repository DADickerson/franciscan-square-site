<?php
/**
 * Section: News
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-center uk-margin-bottom uk-text-primary"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>

		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-align-center uk-margin-bottom uk-width-3-4@m"><?php dd_text( 'text' ); ?></p><?php endif; ?>

		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-center uk-align-center uk-margin-bottom uk-width-3-5@m"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>

		<ul class="uk-flex uk-flex-center uk-flex-middle uk-flex-wrap uk-subnav filter-nav">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?><li class="uk-active"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
		</ul>

		<div class="uk-margin-large-top">
		<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<article>
			<div class="uk-grid-large uk-flex-middle uk-margin-bottom" uk-grid>
				<div class="uk-width-1-2@m">
					<div class="uk-cover-container">
						<canvas width="600" height="350"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="<?php dd_attr( 'aria_label' ); ?>"></a>
					</div>
				</div>
				<div class="uk-width-1-2@m">
					<h2 class="uk-text-primary font20"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h2>
					<?php the_sub_field( 'text' ); ?>
					<?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="read-more"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?>
				</div>
			</div>
		</article>
		<?php endwhile; ?>
		<article>
			<div class="uk-grid-large uk-flex-middle uk-margin-bottom" uk-grid>
				<div class="uk-width-1-2@m">
					<div class="uk-cover-container">
						<canvas width="600" height="350"></canvas>
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
						<a href="<?php dd_url( 'link_url' ); ?>" class="uk-position-cover" aria-label="Planning a Campus Visit? Start Here"></a>
					</div>
				</div>
				<div class="uk-width-1-2@m">
					<h2 class="uk-text-primary font20"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="Planning a Campus Visit? Start Here" class="uk-link-reset"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></h2>
					<?php the_sub_field( 'text_3' ); ?>
					<?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="read-more"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?>
				</div>
			</div>
		</article>
		</div>
	</div>
</div>
