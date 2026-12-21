<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="uk-container-expand">
	<div class="uk-grid-collapse uk-child-width-1-6" uk-grid>
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
			<div class="uk-cover-container">
				<canvas width="300" height="300"></canvas>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			</div>
		</div>
		<?php endwhile; ?>
	</div>
</div>

<div class="footer uk-section uk-section-primary uk-section-small">
	<div class="uk-container">

		<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>" uk-grid>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="footer-logo" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>

			<div class="uk-width-expand@m">
				<div class="uk-child-width-auto@m uk-child-width-1-1" uk-grid>
					<div>
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="Dine With Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
						</ul>
					</div>

					<div>
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="Stay With Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
							<?php while ( have_rows( 'sub_items_3' ) ) : the_row(); ?><li><a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener" title="Best Western"><?php dd_text( 'text' ); ?></a></li><?php endwhile; ?>
							<?php while ( have_rows( 'sub_items_4' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
							<?php endwhile; ?>
						</ul>
					</div>

					<div>
						<?php if ( get_sub_field( 'heading_3' ) ) : ?><h3><?php dd_text( 'heading_3' ); ?></h3><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items_5' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
						</ul>
					</div>

					<div>
						<?php if ( get_sub_field( 'heading_4' ) ) : ?><h3><?php dd_text( 'heading_4' ); ?></h3><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items_6' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
							<?php while ( have_rows( 'sub_items_7' ) ) : the_row(); ?><li><?php dd_text( 'item' ); ?></li><?php endwhile; ?>
						</ul>
					</div>

					<div>
						<?php if ( get_sub_field( 'heading_5' ) ) : ?><h3><?php dd_text( 'heading_5' ); ?></h3><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items_8' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="Skate With Us"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
							<?php while ( have_rows( 'sub_items_9' ) ) : the_row(); ?><li><?php dd_text( 'item' ); ?></li><?php endwhile; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<?php endwhile; ?>

		<div class="uk-flex uk-flex-middle uk-flex-center uk-text-small uk-margin-top">
			<div class="uk-flex uk-flex-middle uk-flex-center uk-flex-wrap" style="gap: 12px;">
				<?php while ( have_rows( 'links' ) ) : the_row(); ?>
<a href="<?php dd_url( 'link_url' ); ?>" class="social-icon-footer" uk-icon="<?php dd_attr( 'uk_icon' ); ?>" target="_blank" rel="noopener noreferrer" title="<?php dd_attr( 'title' ); ?>"></a>
				<?php endwhile; ?>
				<span>|</span>
				<?php if ( get_sub_field( 'link' ) ) : ?><a class="uk-link-reset" href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener" title="200 Franciscan Square, Steubenville, OH 43952 USA"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			</div>
		</div>
	</div>
</div>

<div class="uk-background-primary uk-text-contrast uk-text-center font8">
	<div style="background:rgba(0,0,0,0.3); padding:5px 10px;">
		<?php dd_text( 'text' ); ?> <span data-year><?php dd_text( 'text_2' ); ?></span> <?php dd_text( 'text_3' ); ?> <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-link-reset" title="Privacy Policy"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?> | <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" class="uk-link-reset" target="_blank" rel="noopener" title="Frankel:"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
