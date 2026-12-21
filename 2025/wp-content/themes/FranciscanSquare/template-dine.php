<?php /* Template Name: Dine */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Dine">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-3-4@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_fielD('title'); ?></h1>
			
			<div class="uk-width-3-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_fielD('text'); ?>
			</div>
			
			<?php if (get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
					<?php foreach (get_sub_field('buttons') as $item): 
						$button = $item['button'];
						$target = $button['target'] ? $button['target'] : '_self';
					?>
						<div>
							<a href="<?php echo esc_url($button['url']); ?>"
							   target="<?php echo esc_attr($target); ?>"
							   class="uk-button uk-button-contrast"
							   title="<?php echo esc_attr($button['title']); ?>">
								<?php echo esc_html($button['title']); ?>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		
	</div>
</div>
<?php endwhile; endif; ?>


<!-- Text Content
================================================== -->
<div class="uk-section uk-section-default uk-text-center uk-text-primary">
	<div class="uk-container">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2>
		
		<div class="uk-align-center uk-width-3-5@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('intro')['text']; ?>
		</div>
		
		<?php 
		$button = get_field('intro')['button']; 
		if ($button): 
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
</div>

<!-- Dining Options
================================================== -->
<div class="uk-section uk-section-large uk-section-primary uk-preserve-color uk-text-contrast uk-text-center" id="dine">
	<div class="uk-container">
		
		<h2 class="uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('body')['title']; ?></h2>
		<div class="uk-width-3-4@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('body')['text']; ?>
		</div>
		
		<?php if(get_field('body')['items']): ?>
		<div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-large uk-margin-large-top" uk-grid uk-height-match="target: > div > .content" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1500;">
			<?php foreach(get_field('body')['items'] as $item): ?>
			<div>
				<?php if($item['image']): ?>
				<div class="uk-cover-container rounded-image">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo $item['image']['sizes']['medium']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
				</div>
				<?php endif; ?>
				
				<div class="content uk-margin">
					<h3 class="uk-margin-remove-bottom"><?php echo $item['title']; ?></h3>
					<p class="uk-margin-small"><?php echo $item['text']; ?></p>
				</div>
				<?php if ($item['button']): 
					$button = $item['button'];
				?>
					<p>
						<a href="<?php echo esc_url($button['url']); ?>" 
						   class="uk-button uk-button-contrast" 
						   title="<?php echo esc_attr($button['title']); ?>">
						   <?php echo esc_html($button['title']); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
	</div>
</div>


<?php if(have_rows('faqs')): while(have_rows('faqs')): the_row(); ?>
<!-- FAQ
================================================== -->
<div class="uk-section uk-section-large uk-section-blue">
	<div class="uk-container uk-container-small">
		
		<?php if(get_sub_field('title')): ?><h2 class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_field('title'); ?></h2><?php endif; ?>
		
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