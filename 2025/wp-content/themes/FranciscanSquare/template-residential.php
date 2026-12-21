<?php /* Template Name: Residential */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Residential">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-2-5@m uk-text-contrast">
			<h1 class="uk-display-inline-block"><?php echo get_sub_fielD('title'); ?></h1>
			
			<div class="uk-width-4-5@m uk-margin-top">
				<?php echo get_sub_fielD('text'); ?>
			</div>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-grid>
					<?php foreach(get_sub_field('buttons') as $item): 
						$button = $item['button'];
						$button_target = $button['target'] ? $button['target'] : '_self';
						$button_url = esc_url($button['url']);
						$button_title = esc_html($button['title']);
					?>
						<div>
							<a href="<?php echo $button_url; ?>" 
							   target="<?php echo esc_attr($button_target); ?>" 
							   class="uk-button uk-button-contrast" 
							   title="<?php echo esc_attr($button_title); ?>">
							   <?php echo $button_title; ?>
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
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container uk-container-small">
		
		<h2 class="uk-text-primary"><?php echo get_field('intro')['title']; ?></h2>
		
		<?php if(get_field('intro')['text']): ?>
		<div class="uk-align-center uk-width-3-4@m">
			<?php echo get_field('intro')['text']; ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_field('intro')['items']): ?>
		<div class="uk-child-width-1-4@m" uk-grid>
			<?php foreach(get_field('intro')['items'] as $item): ?>
			<div>
				<img src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['icon']['alt']; ?>" style="height:90px;" />
				<p><?php echo $item['text']; ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<hr />
		
		<h2 class="uk-text-primary" id="live"><?php echo get_field('homes')['title']; ?></h2>
		<?php if(get_field('homes')['text']): ?>
		<div class="uk-align-center uk-width-2-3@m">
			<?php echo get_field('homes')['text']; ?>
		</div>
		<?php endif; ?>
	</div>
	
	<?php if(get_field('homes')['image']): ?>
	<div class="uk-margin">
		<img src="<?php echo get_field('homes')['image']['url']; ?>" alt="<?php echo get_field('homes')['image']['alt']; ?>" class="uk-width-1-1" />
	</div>
	<?php endif; ?>
	
	<?php if(get_field('homes')['button']): 
		$button = get_field('homes')['button'];
	?>
		<div class="uk-container uk-container-small">
			<a href="<?php echo esc_url($button['url']); ?>" 
			   class="uk-button uk-button-primary" 
			   title="<?php echo esc_attr($button['title']); ?>">
			   <?php echo esc_html($button['title']); ?>
			</a>
		</div>
	<?php endif; ?>
</div>


<!-- Features
================================================== -->
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container">
		
		<h2 class="uk-text-primary"><?php echo get_field('features')['title']; ?></h2>

		<?php if(get_field('features')['items']): ?>
		<div class="uk-child-width-1-3@m uk-grid-small uk-grid-match" uk-grid>
			<?php foreach(get_field('features')['items'] as $item): ?>
			<div>
				<div class="uk-card uk-card-body uk-text-center">
					<img src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>" />
					<p class="uk-text-secondary font8"><?php echo $item['text']; ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_field('features')['button']): 
			$button = get_field('features')['button'];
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

<?php get_footer(); ?>