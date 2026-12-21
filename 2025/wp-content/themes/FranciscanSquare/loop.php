<?php if (have_posts()): while (have_posts()) : the_post(); ?>
	
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="uk-grid-large uk-flex-middle uk-margin-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-cover-container">
					<canvas width="600" height="350"></canvas>
					<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(),'medium'); ?>" alt="<?php the_title(); ?>" uk-cover>
					
					<a href="<?php the_permalink(); ?>" class="uk-position-cover"></a>
				</div>
			</div>
			<div class="uk-width-1-2@m">
				<h2 class="uk-text-primary font20"><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="uk-link-reset"><?php the_title(); ?></a></h2>
				<?php alt_wp_excerpt('short_excerpt'); ?>
				<a href="<?php the_permalink(); ?>" class="read-more">READ MORE</a>
			</div>
		</div>
	</article>

<?php endwhile; ?>

<?php else: ?>

	<!-- article -->
	<article>
		<h3 class="uk-text-primary uk-text-center"><?php _e( 'Sorry, no news at this time.', 'html5blank' ); ?></h3>
	</article>
	<!-- /article -->

<?php endif; ?>
