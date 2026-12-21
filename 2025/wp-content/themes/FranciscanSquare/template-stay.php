<?php /* Template Name: Stay */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Stay">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-2-5@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_field('title'); ?></h1>
			
			<?php if(get_sub_field('text')): ?>
			<div class="uk-width-4-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_field('text'); ?>
			</div>
			<?php endif; ?>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
					<?php foreach(get_sub_field('buttons') as $item): 
						$button_target = $item['button']['target'] ? $item['button']['target'] : '_self'; 
					?>
					<div>
						<a href="<?php echo esc_url($item['button']['url']); ?>" 
						   target="<?php echo esc_attr($button_target); ?>" 
						   class="uk-button uk-button-contrast" 
						   title="<?php echo esc_attr($item['button']['title']); ?>">
						   <?php echo esc_html($item['button']['title']); ?>
						</a>
					</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		
	</div>
</div>
<?php endwhile; endif; ?>


<!-- Content
================================================== -->
<div class="uk-section uk-section-default uk-text-center uk-position-relative">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/stay-ribbon01.png" style="width:20%;" class="uk-position-center-left uk-visible@l" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/stay-ribbon02.png" style="width:30%" class="uk-position-top-right uk-visible@l" />
	
	<div class="uk-container uk-container-small uk-position-relative">
		
		<?php if(get_field('intro')): ?>
		<h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2>
		<div class="uk-align-center uk-width-2-3@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('intro')['text']; ?>
		</div>
		
		<hr class="uk-margin-large" />
		<?php endif; ?>
		<!-- Amenities -->
		<?php if(get_field('amenities')): ?>
		<h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('amenities')['title']; ?></h2>
		<?php if(get_field('amenities')['items']): ?>
		<ul class="uk-list uk-column-1-2@m">
			<?php foreach(get_field('amenities')['items'] as $index => $item): ?>
			<li uk-scrollspy="cls: uk-animation-fade; delay: <?php echo (250 * ($index + 1)); ?>;">
				<?php echo $item['text']; ?>
			</li>
			<?php endforeach; ?>
		</ul>

		<?php endif; ?>
		
		<hr class="uk-margin-large" />
		<?php endif; ?>
		<!-- Highlights -->
		<?php if(get_field('highlights')): ?>
		<h3 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('highlights')['title']; ?></h3>
		<?php if(get_field('highlights')['items']): ?>
		<div class="uk-child-width-1-2 uk-child-width-1-4@m" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;" uk-grid>
			<?php foreach(get_field('highlights')['items'] as $item): ?>
			<div>
				<img src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['icon']['alt']; ?>" style="height:90px;" />
				<p class="uk-text-uppercase"><?php echo $item['text']; ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<hr class="uk-margin-large" />
		<?php endif; ?>
		
		<?php if(have_rows('rooms')): ?>
		
		<!-- Rooms -->
		<div class="uk-margin">
			
			<?php while(have_rows('rooms')): the_row(); ?>
			<div class="uk-margin-large">
				<div class="uk-grid-large uk-flex-middle" uk-grid>
					
					<!-- Left Text -->
					<div class="uk-width-1-2@s" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 500;">
						<h3 class="uk-text-primary"><?php echo get_sub_field('title'); ?></h3>
						<p><?php echo get_sub_field('text'); ?></p>
						<?php if(get_sub_field('button')): 
							$button = get_sub_field('button'); 
						?>
							<p>
								<a href="<?php echo esc_url($button['url']); ?>" 
								   class="uk-button uk-button-primary" 
								   title="<?php echo esc_attr($button['title']); ?>">
									<?php echo esc_html($button['title']); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>
			
					<!-- Right Image -->
					<div class="uk-width-1-2@s" uk-scrollspy="cls: uk-animation-fade; delay: 500;">
						<div class="uk-cover-container">
							<canvas width="600" height="400"></canvas>
							<img src="<?php echo get_sub_field('image')['sizes']['large']; ?>" alt="<?php echo get_sub_field('image')['alt']; ?>" uk-cover />
						</div>
					</div>
			
				</div>
			</div>

			<?php endwhile; ?>
		
		</div>
		<?php endif; ?>
		
	</div>
</div>

<?php if (get_field('slider_gallery')) : ?>
<!-- Gallery
================================================== -->
<div class="uk-section uk-section-small">
	<div class="uk-position-relative uk-visible-toggle uk-light" tabindex="-1" uk-slider="autoplay: true; autoplay-interval: 3000">
	
		<ul class="uk-slider-items uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-small">
			<?php foreach (get_field('slider_gallery') as $image) : ?>
			<li>
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo esc_url($image['sizes']['medium']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
				</div>
			</li>
			<?php endforeach; ?>
		</ul>
	
		<a class="uk-position-center-left uk-position-small uk-hidden-hover" href="#" uk-slider-item="previous" style="background: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 50%;">
			<span uk-icon="icon: chevron-left; ratio: 2"></span>
		</a>
		<a class="uk-position-center-right uk-position-small uk-hidden-hover" href="#" uk-slider-item="next" style="background: rgba(0, 0, 0, 0.5); padding: 10px; border-radius: 50%;">
			<span uk-icon="icon: chevron-right; ratio: 2"></span>
		</a>
	</div>
</div>
<?php endif; ?>



<?php if(get_field('location')): ?>
<!-- Maps
================================================== -->
<div class="uk-grid-collapse uk-child-width-1-2@m" uk-grid>
	<div>
		<?php echo get_field('location')['map']; ?>
	</div>

	<div class="uk-background-primary uk-flex uk-flex-middle uk-light" style="min-height: 550px;">
		<div class="uk-container">
			<h3 class="uk-text-center"><?php echo get_field('location')['title']; ?></h3>
			
			<?php if(get_field('location')['items']): ?>
			<ul class="uk-list uk-column-1-2@m uk-list-square font8">
				<?php foreach(get_field('location')['items'] as $index => $item): ?>
					<li
						style="animation-delay: <?php echo $index * 0.5; ?>s;"
						uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; repeat: false;"
					>
						<?php echo $item['text']; ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php endif; ?>
			
		</div>
	</div>

</div>
<?php endif; ?>


<?php if(have_rows('faqs')): while(have_rows('faqs')): the_row(); ?>
<!-- FAQ
================================================== -->
<div class="uk-section uk-section-large uk-section-blue">
	<div class="uk-container uk-container-small">
		
		<?php if(get_sub_field('title')): ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_field('title'); ?></h2><?php endif; ?>
		
		<?php if(get_sub_field('text')): ?>
		<div class="uk-width-4-5@m uk-align-center uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_sub_field('text'); ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_sub_field('faqs')): ?>
		<ul class="uk-margin-large uk-light" uk-accordion>
			<?php foreach(get_sub_field('faqs') as $item): ?>
			<li>
				<a class="uk-accordion-title" href><?php echo $item['question']; ?></a>
				<div class="uk-accordion-content">
					<?php echo $item['answer']; ?>
				</div>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
			
	</div>
</div>
<?php endwhile; endif; ?>

<?php get_footer(); ?>