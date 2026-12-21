<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<header class="header uk-background-default" uk-sticky="top: 200; animation: uk-animation-slide-top">
	<div class="uk-container">
		<div class="uk-grid-small uk-flex-middle" uk-grid>
			<div class="uk-width-auto">
				<a href="<?php dd_url( 'link_url' ); ?>">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</a>
			</div>

			<div class="uk-width-expand">
				<nav class="uk-navbar-container uk-navbar-transparent uk-visible@l">
					<div uk-navbar>
						<div class="uk-navbar-center">
							<ul class="uk-navbar-nav">
								<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
								<?php endwhile; ?>
								<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
								<?php endwhile; ?>
								<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li style="border-left:1px solid #ddd;">
									<a href="<?php dd_url( 'link_url' ); ?>" title="About Us"><?php dd_text( 'text' ); ?> <span uk-icon="chevron-down"></span></a>
									<div class="uk-navbar-dropdown">
										<ul class="uk-nav uk-navbar-dropdown-nav">
											<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
											<?php endwhile; ?>
											<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
											<?php endwhile; ?>
											<?php while ( have_rows( 'sub_items_3' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
											<?php endwhile; ?>
										</ul>
									</div>
								</li><?php endwhile; ?>
							</ul>
						</div>
					</div>
				</nav>

				<a href="<?php dd_url( 'link_url_2' ); ?>" uk-toggle="target: #mobile-menu" class="uk-navbar-toggle uk-hidden@l uk-align-right" aria-label="Open menu">
					<span uk-navbar-toggle-icon></span>
				</a>
			</div>

			<div class="uk-width-auto uk-visible@l">
				<?php while ( have_rows( 'links' ) ) : the_row(); ?>
<a href="<?php dd_url( 'link_url' ); ?>" target="_blank" title="<?php dd_attr( 'title' ); ?>" style="color:var(--text);">
					<span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span>
				</a>
				<?php endwhile; ?>
			</div>
		</div>
	</div>
</header>

<div id="mobile-menu" uk-offcanvas="overlay: true">
	<div class="uk-offcanvas-bar" style="background-color:#467;">
		<button class="uk-offcanvas-close" type="button" uk-close></button>

		<ul class="uk-nav uk-nav-default" uk-nav>
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_6' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="Plan Your Visit"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
			<li class="uk-nav-divider"></li>
			<?php while ( have_rows( 'items_7' ) ) : the_row(); ?><li class="uk-parent">
				<a href="<?php dd_url( 'link_url' ); ?>"><?php dd_text( 'text' ); ?> <span uk-nav-parent-icon></span></a>
				<ul class="uk-nav-sub">
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
					<?php while ( have_rows( 'sub_items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
					<?php while ( have_rows( 'sub_items_3' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" title="<?php dd_attr( 'title' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</li><?php endwhile; ?>
		</ul>

		<div class="uk-margin-top">
			<?php while ( have_rows( 'buttons' ) ) : the_row(); ?>
<a href="<?php dd_url( 'link_url' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" style="color:var(--light);" uk-icon="<?php dd_attr( 'uk_icon' ); ?>" target="_blank" rel="noopener noreferrer" title="<?php dd_attr( 'title' ); ?>"></a>
			<?php endwhile; ?>
		</div>
	</div>
</div>

<div id="top"></div>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
