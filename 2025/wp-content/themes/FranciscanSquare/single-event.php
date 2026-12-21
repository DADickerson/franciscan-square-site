<?php get_header(); ?>


<!-- Body
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-small">

		<?php if (have_posts()): while (have_posts()) : the_post(); ?>
	
		<!-- article -->
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
			<div class="uk-text-center">
				
				<div class="uk-cover-container">
					<canvas width="1200" height="600"></canvas>
					<img src="<?php echo get_field('image')['sizes']['large']; ?>" alt="<?php echo get_field('image')['alt']; ?>" uk-cover />
				</div>
	
				<!-- post title -->
				<h2 class="uk-text-primary uk-article-title"><?php the_title(); ?></h2>
				<!-- /post title -->
	
				<!-- post details -->
				<?php
				$start_date = get_field('start_date'); 
				$formatted_start_date = date('F d, Y', strtotime($start_date)); 
				?>
				<p class="uk-article-meta">
					<span class="date"><?php echo $formatted_start_date; ?></span>
				</p>
				<!-- /post details -->
			</div>
	
			<?php the_content(); // Dynamic Content ?>
	
			<?php the_tags( __( 'Tags: ', 'html5blank' ), ', ', '<br>'); ?>
	
			<p class="uk-article-meta"><?php _e( 'This post was written by ', 'html5blank' ); the_author(); ?>.</p>
	
			<?php edit_post_link(); ?>
	
		</article>
		<!-- /article -->
	
		<?php endwhile; ?>
	
		<?php else: ?>
	
			<!-- article -->
			<article>
	
				<h1><?php _e( 'Sorry, nothing to display.', 'html5blank' ); ?></h1>
	
			</article>
			<!-- /article -->
	
		<?php endif; ?>


	</div><!-- container -->
</div>


<?php get_footer(); ?>