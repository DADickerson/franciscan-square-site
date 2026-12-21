<?php get_header(); ?>

<!-- Hero
================================================== -->
<div class="uk-cover-container">
	<canvas width="1200" height="400"></canvas>
	<img src="<?php echo get_template_directory_uri(); ?>/images/news-hero.jpg" uk-cover />
</div>


<!-- News
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		<h1 class="uk-text-center uk-margin-bottom uk-text-primary"><?php _e( 'Categories for ', 'html5blank' ); single_cat_title(); ?></h1>
		
		<!-- Filter List -->
		<ul class="uk-flex uk-flex-center uk-flex-middle uk-flex-wrap uk-subnav filter-nav">
			<li><a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>">All</a></li>
			<?php
			$categories = get_categories();
			foreach ($categories as $category) {
				echo '<li><a href="' . get_category_link($category->term_id) . '">' . esc_html($category->name) . '</a></li>';
			}
			?>
		</ul>
		
		<!-- Content Section -->
		<div class="uk-margin-large-top">
			
			<?php get_template_part('loop'); ?>
			
			<?php get_template_part('pagination'); ?>

		</div>

	</div><!-- container -->
</div>


<?php get_footer(); ?>
