<?php /* Template Name: Tenants */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Tenants">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-1-2@m uk-text-contrast">
			<h1 class="uk-display-inline-block"><?php echo get_sub_fielD('title'); ?></h1>
			
			<div class="uk-width-4-5@m">
				<?php echo get_sub_fielD('text'); ?>
			</div>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-grid>
					<?php 
					foreach(get_sub_field('buttons') as $item): 
						$button_target = $item['button']['target'] ? $item['button']['target'] : '_self'; 
						$button_url = esc_url($item['button']['url']);
						$button_title = esc_html($item['button']['title']);
						$button_title_attr = esc_attr($item['button']['title']);
					?>
						<div>
							<a href="<?php echo $button_url; ?>" 
							   target="<?php echo esc_attr($button_target); ?>" 
							   class="uk-button uk-button-contrast" 
							   title="<?php echo $button_title_attr; ?>">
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


<?php if(have_rows('stats')): ?>
<!-- Stats
================================================== -->
<div class="uk-section uk-section-primary uk-section-small uk-preserve-color uk-text-contrast">
	<div class="uk-container">
		
		<div class="uk-child-width-expand@m uk-child-width-1-2 uk-text-center" uk-grid>
			<?php while(have_rows('stats')): the_row(); ?>
			<div>
				<div class="font20 font-secondary"><?php echo get_sub_field('text'); ?></div>
				<hr class="uk-width-1-2 uk-margin-auto" />
				<div class="font20 font-secondary"><?php echo get_sub_field('stat'); ?></div>
			</div>
			<?php endwhile; ?>
		</div>
		
	</div>
</div>
<?php endif; ?>


<?php if(get_field('block_1')['title'] OR get_field('block_1')['text'] OR get_field('block_1')['image']): ?>
<!-- Block 1
================================================== -->
<div class="uk-section uk-section-default" id="intro">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('block_1')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('block_1')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('block_1')['text']; ?>
				
				<?php if(get_field('block_1')['button']): 
					$button = get_field('block_1')['button'];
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
		
		<?php if(get_field('block_1')['image']): ?>
		<div>
			<div class="uk-cover-container">
				<canvas width="500" height="600"></canvas>
				<img src="<?php echo get_field('block_1')['image']['sizes']['large']; ?>" alt="<?php echo get_field('block_1')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>


<?php if(get_field('block_2')['title'] OR get_field('block_2')['text'] OR get_field('block_2')['image']): ?>
<!-- Block 2
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('block_2')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('block_2')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('block_2')['text']; ?>
				
				<?php if(get_field('block_2')['button']): 
					$button = get_field('block_2')['button'];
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
		
		<?php if(get_field('block_2')['image']): ?>
		<div class="uk-flex-first@m">
			<div class="uk-cover-container">
				<canvas width="500" height="600"></canvas>
				<img src="<?php echo get_field('block_2')['image']['sizes']['large']; ?>" alt="<?php echo get_field('block_2')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>


<?php if(get_field('future_plan')): ?>
<!-- Future Plans
================================================== -->
<div class="uk-section uk-section-xsmall">
	<div class="uk-container uk-container-large">
			
		<img src="<?php echo get_field('future_plan')['url']; ?>" alt="<?php echo get_field('future_plan')['url']; ?>" class="uk-width-1-1" />
			
	</div>
</div>
<?php endif; ?>


<?php if(get_field('block_3')['title'] OR get_field('block_3')['text'] OR get_field('block_3')['image']): ?>
<!-- Block 3
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('block_3')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('block_3')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('block_3')['text']; ?>
				
				<?php if ($button = get_field('block_3')['button'] ?? null): ?>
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
		
		<?php if(get_field('block_3')['image']): ?>
		<div>
			<div class="uk-cover-container">
				<canvas width="500" height="600"></canvas>
				<img src="<?php echo get_field('block_3')['image']['sizes']['large']; ?>" alt="<?php echo get_field('block_3')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>


<?php if(get_field('block_4')['title'] OR get_field('block_4')['text'] OR get_field('block_4')['image']): ?>
<!-- Block 4
================================================== -->
<div class="uk-section uk-section-default">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('block_4')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('block_4')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('block_4')['text']; ?>
				
				<?php if ($button = get_field('block_4')['button'] ?? null): ?>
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
		
		<?php if(get_field('block_4')['image']): ?>
		<div class="uk-flex-first@m">
			<div class="uk-cover-container">
				<canvas width="500" height="600"></canvas>
				<img src="<?php echo get_field('block_4')['image']['sizes']['large']; ?>" alt="<?php echo get_field('block_4')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>


<?php if(get_field('testimonials')['testimonials']): ?>
<!-- Testimonials
================================================== -->
<div class="uk-section uk-text-center uk-background-cover" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/background-home-img.jpg');">
	<div class="uk-container">
		<h2 class="uk-text-primary"><?php echo get_field('testimonials')['title']; ?></h2>
		
		<?php if(get_field('testimonials')['testimonials']): ?>
		<div class="uk-child-width-1-3@m uk-margin-large uk-flex-center" uk-grid>
			<?php foreach(get_field('testimonials')['testimonials'] as $item): ?>
			<div>
				<p><b><?php echo $item['quote']; ?></b><?php if($item['cite']): ?><br />- <?php echo $item['cite']; endif; ?></p> 
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<?php if ($button = get_field('testimonials')['button'] ?? null): ?>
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
<?php endif; ?>


<?php if(get_field('bottom')['title'] OR get_field('bottom')['text'] OR get_field('bottom')['image']): ?>
<!-- Bottom
================================================== -->
<div class="uk-section uk-section-default uk-padding-remove-vertical">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('bottom')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('bottom')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('bottom')['text']; ?>
				
				<?php if ($button = get_field('bottom')['button'] ?? null): ?>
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
		
		<?php if(get_field('bottom')['image']): ?>
		<div>
			<div class="uk-cover-container">
				<canvas width="500" height="650"></canvas>
				<img src="<?php echo get_field('bottom')['image']['sizes']['large']; ?>" alt="<?php echo get_field('bottom')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>

<?php get_footer(); ?>