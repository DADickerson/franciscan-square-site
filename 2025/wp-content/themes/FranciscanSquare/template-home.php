<?php /* Template Name: Homepage */ get_header(); ?>

<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Image">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-1-2@m uk-text-contrast" uk-scrollspy="cls: uk-animation-fade; delay: 500;">
			<h1 class="uk-display-inline-block headline"><?php echo get_sub_field('title'); ?></h1>
			
			<?php if(get_sub_field('text')): ?>
			<div class="uk-width-4-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_field('text'); ?>
			</div>
			<?php endif; ?>
			
			<?php if(get_sub_field('buttons')): ?>
			<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
				<?php foreach(get_sub_field('buttons') as $item): $button_target = $item['button']['target'] ? $item['button']['target'] : '_self'; ?>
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


<!-- Intro
================================================== -->
<div class="uk-section uk-position-relative">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/home-ribbon01.png" class="uk-position-top-left uk-visible@l" style="width:100%; top:80%; z-index:1;" alt="Home Ribbon" />
	
	<div class="uk-container uk-container-small uk-position-relative uk-position-z-index">
	
		<h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2>
		<p class="uk-text-center uk-text-uppercase uk-text-primary w600 font8" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php echo get_field('intro')['sup_title']; ?></p>
		
		<br />
		
		<?php if(get_field('intro')['items']): ?>
			<div class="uk-child-width-1-4@m uk-child-width-1-2 uk-text-center" uk-grid>
				<?php 
				$delay = 1000; // Initial delay
				foreach(get_field('intro')['items'] as $item): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: <?php echo $delay; ?>;">
					<img src="<?php echo $item['icon']['url']; ?>" style="height:90px;" alt="<?php echo esc_attr($item['icon']['alt']); ?>" />
					<p class="uk-text-center uk-text-uppercase uk-text-primary w600 font8"><?php echo esc_html($item['text']); ?></p>
				</div>
				<?php 
					$delay += 350; // Increment delay for each item
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php $button = get_field('intro')['button']; ?>
		
		<?php if ($button): ?>
			<div class="uk-text-center uk-margin-large-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<a href="<?php echo esc_url($button['url']); ?>" 
				   class="uk-button uk-button-primary" 
				   title="<?php echo esc_attr($button['title']); ?>">
				   <?php echo esc_html($button['title']); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/home01.png?v=2.0" class="uk-position-top-left uk-visible@l home-photo01" alt="Home01" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/home02.png?v=2.0" class="uk-position-bottom-right uk-visible@l home-photo02" alt="Home02" />
</div>


<!-- Upcoming Events
================================================== -->
<div class="uk-section uk-section-primary uk-padding-remove">
	<div class="uk-container uk-position-relative uk-position-z-index">
		
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-3-5@s uk-width-1-2@l">
				<div class="uk-text-contrast uk-padding">
					<h2 class="" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('body')['title']; ?></h2>
					<div class="font8" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;">
						<?php echo get_field('body')['text']; ?>
					</div>
					<?php $button = get_field('body')['button']; ?>
					
					<?php if ($button): ?>
						<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
							<a href="<?php echo esc_url($button['url']); ?>" 
							   class="uk-button uk-button-contrast" 
							   title="<?php echo esc_attr($button['title']); ?>">
							   <?php echo esc_html($button['title']); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>
			</div>
			<div class="uk-width-expand@s uk-flex-first@s">
				<img src="<?php echo get_template_directory_uri(); ?>/images/img-events.png" alt="Img Events" class="uk-width-4-5@m" style="position: relative; top: 0; margin-bottom: -50px;" alt="Img Events" />
			</div>
		</div>
		
	</div>
</div>

<!-- Slider
================================================== -->
<div class="uk-section uk-section-large uk-position-relative uk-text-center uk-text-primary">
	<img src="<?php echo get_template_directory_uri(); ?>/images/home-ribbon02.png" class="uk-position-top-right uk-visible@l" style="width:30%; top:80%; z-index:1" alt="Home Ribbon 2" />
	
	<div class="uk-container uk-position-relative uk-position-z-index">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('slider')['title']; ?></h2>
		<p uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php echo get_field('slider')['text']; ?></p>
		
	</div>
	
	<?php if(get_field('slider')['gallery']): ?>
	<div class="uk-position-relative uk-visible-toggle uk-margin-large" style="z-index:1" tabindex="-1" uk-slider="center: true; finite: false;">
		<ul class="uk-slider-items uk-grid slider-container">
			<?php foreach(get_field('slider')['gallery'] as $item): ?>
			<li class="uk-width-3-5">
				<div class="uk-cover-container">
					<canvas width="1200" height="600"></canvas>
					<img src="<?php echo $item['image']['sizes']['large']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
				</div>
				
				<h2 class="uk-margin-small"><?php echo $item['title']; ?></h2>
				<div><?php echo $item['text']; ?></div>
			</li>
			<?php endforeach; ?>
		</ul>
		
		<div class="uk-position-bottom-center" style="width:60%;">
			<a class="uk-position-bottom-left" href="#" uk-slider-item="previous">
				<i class="fa-solid fa-arrow-left uk-text-primary"></i>
			</a>
			<a class="uk-position-bottom-right" href="#" uk-slider-item="next">
				<i class="fa-solid fa-arrow-right uk-text-primary"></i>
			</a>
		</div>
	</div>
	<?php endif; ?>
</div>


<!-- Numbers
================================================== -->
<div class="uk-section uk-position-relative uk-background-cover" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/background-home-img.jpg');" alt="Home Img">
	<div class="uk-container uk-container-small">
		
		<h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('call_to_action')['title']; ?></h2>
		
		<?php if(get_field('call_to_action')['steps']): ?>
		<div class="uk-child-width-1-3@m uk-text-center uk-margin-large-top uk-text-primary" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;" uk-grid>
			<?php $i=1; foreach(get_field('call_to_action')['steps'] as $item): ?>
			<div class="high-z-index">
				<div class="uk-h1 uk-margin-remove"><?php echo $i; ?></div> 
				<h3 class="uk-margin-small"><?php echo $item['title']; ?></h3> 
				<p class="font8 uk-margin-small"><?php echo $item['text']; ?></p> 
			</div>
			<?php $i++; endforeach; ?>
		</div>
		<?php endif; ?>
		
		<?php $button = get_field('call_to_action')['button']; ?>
		
		<?php if ($button): ?>
			<div class="uk-margin-large-top uk-text-center">
				<a href="<?php echo esc_url($button['url']); ?>" 
				   class="uk-button uk-button-primary" 
				   title="<?php echo esc_attr($button['title']); ?>">
				   <?php echo esc_html($button['title']); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<img src="<?php echo get_template_directory_uri(); ?>/images/home03.png?v=2.0" class="uk-position-center-left uk-visible@l home-photo03" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/home02.png?v=2.0" class="uk-position-bottom-right uk-visible@l home-photo04" />
</div>
<style>
	.high-z-index {
		position: relative;
		z-index: 9999;
	}
</style>
<?php if(get_field('testimonials')['testimonials']): ?>
<!-- Reviews
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-container">
		
		<h2 class="uk-text-center uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('testimonials')['title']; ?></h2>
		
		<div style="height:100px;"></div>
		
		<div class="uk-child-width-1-3@m uk-text-center" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
			<?php foreach(get_field('testimonials')['testimonials'] as $item): ?>
			<div>
				<div class="uk-card reviews-card">
					<div class="uk-card-body">
						<img src="<?php echo $item['photo']['sizes']['medium']; ?>" alt="<?php echo $item['photo']['alt']; ?>" class="uk-border-circle reviews-card-img">
						<p class="font8 lh3"><?php echo $item['text']; ?></p>
					</div>
					<div class="uk-card-footer">
						<span class="reviews-card-footer">★ ★ ★</span>
					</div>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		
		<?php if(get_field('testimonials')['button']): ?>
		<div class="uk-margin-large-top uk-text-center">
			<a href="<?php echo get_field('testimonials')['button']['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('testimonials')['button']['title']; ?></a>
		</div>
		<?php endif; ?>
		
	</div>
</div>
<?php endif; ?>


<?php if(have_rows('faqs')): while(have_rows('faqs')): the_row(); ?>
<!-- FAQ
================================================== -->
<div class="uk-section uk-section-large uk-section-blue">
	<div class="uk-container uk-container-small">
		
		<?php if(get_sub_field('title')): ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 550;"><?php echo get_sub_field('title'); ?></h2><?php endif; ?>
		
		<?php if(get_sub_field('text')): ?>
		<div class="uk-width-4-5@m uk-align-center uk-text-center">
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