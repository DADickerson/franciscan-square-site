<?php /* Template Name: Visit */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Visit">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-1-1@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_field('title'); ?></h1>
			
			<?php if(get_sub_field('text')): ?>
			<div class="uk-width-2-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_field('text'); ?>
			</div>
			<?php endif; ?>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-grid>
					<?php 
					$delay = 1500; // initial delay
					foreach(get_sub_field('buttons') as $item): 
						$button_target = $item['button']['target'] ? $item['button']['target'] : '_self'; 
						$button_url = esc_url($item['button']['url']);
						$button_title = esc_html($item['button']['title']);
					?>
						<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
							<a href="<?php echo $button_url; ?>" 
							   target="<?php echo esc_attr($button_target); ?>" 
							   class="uk-button uk-button-contrast"
							   title="<?php echo esc_attr($button_title); ?>">
								<?php echo $button_title; ?>
							</a>
						</div>
					<?php 
						$delay += 350;
					endforeach; 
					?>
				</div>
			<?php endif; ?>
		</div>
		
	</div>
</div>
<?php endwhile; endif; ?>


<!-- Intro
================================================== -->
<div class="uk-section uk-section-default uk-text-center uk-position-relative">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/visit-ribbon01.png" alt="ribbon 1" style="width:90%; top:150%;" class="uk-position-top-left uk-visible@l" />
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/visit-ribbon02.png" alt="ribbon 2" style="width:20%; top:-100px;" class="uk-position-top-right uk-visible@l" />
	
	<div class="uk-container uk-container-small uk-position-relative" >
		
		<h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2>
		
		<?php if(get_field('intro')['items']): ?>
		<div class="uk-child-width-1-2 uk-child-width-1-4@m uk-margin-large" uk-grid>
			<?php foreach(get_field('intro')['items'] as $item): ?>
			<div>
				<img src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['icon']['alt']; ?>" style="height:90px;" uk-scrollspy="cls: uk-animation-fade; delay: 1000;" />
				<p class="uk-text-uppercase" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php echo $item['text']; ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

	</div>
</div>


<!-- Dining
================================================== -->
<div class="uk-section uk-section-primary uk-preserve-color uk-text-contrast uk-text-center" id="dine">
	<div class="uk-container uk-position-relative">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('dining')['title']; ?></h2>
		
		<div class="uk-margin uk-width-1-2@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('dining')['text']; ?>
		</div>
		
		<?php if(get_field('dining')['gallery']): ?>
			<div class="uk-child-width-1-3 uk-grid-large uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('dining')['gallery'] as $image): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<div class="uk-cover-container rounded-image">
						<canvas width="350" height="225"></canvas>
						<img src="<?php echo $image['sizes']['medium']; ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
					</div>
				</div>
				<?php 
					$delay += 350; // Increment delay for each image
				endforeach; 
				?>
			</div>
		<?php endif; ?>
		
		<?php if(get_field('dining')['button']): 
			$button = get_field('dining')['button'];
			$button_url = esc_url($button['url']);
			$button_title = esc_html($button['title']);
		?>
			<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<a href="<?php echo $button_url; ?>" 
				   class="uk-button uk-button-contrast" 
				   title="<?php echo esc_attr($button_title); ?>">
				   <?php echo $button_title; ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</div>


<!-- Skate
================================================== -->
<div class="uk-section uk-section-pink uk-text-center" id="skate">
	<div class="uk-container uk-position-relative">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('skate')['title']; ?></h2>

		<div class="uk-margin uk-width-3-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('skate')['text']; ?>
		</div>
		
		<?php if(get_field('skate')['gallery']): ?>
			<div class="uk-child-width-1-3 uk-grid-large uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('skate')['gallery'] as $image): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<div class="uk-cover-container rounded-image">
						<canvas width="350" height="225"></canvas>
						<img src="<?php echo $image['sizes']['medium']; ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
					</div>
				</div>
				<?php 
					$delay += 350; // Increment delay for each image
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php if(get_field('skate')['button']): 
			$button = get_field('skate')['button'];
			$button_url = esc_url($button['url']);
			$button_title = esc_html($button['title']);
		?>
			<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<a href="<?php echo $button_url; ?>" 
				   class="uk-button uk-button-contrast pink" 
				   title="<?php echo esc_attr($button_title); ?>">
				   <?php echo $button_title; ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</div>


<!-- Stay
================================================== -->
<div class="uk-section uk-section-light-green uk-text-center" id="stay">
	<div class="uk-container uk-position-relative">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('stay')['title']; ?></h2>
		
		<div class="uk-margin uk-width-3-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('stay')['text']; ?>
		</div>
		
		<?php if(get_field('stay')['gallery']): ?>
			<div class="uk-child-width-1-3 uk-grid-large uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('stay')['gallery'] as $image): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<div class="uk-cover-container rounded-image">
						<canvas width="350" height="225"></canvas>
						<img src="<?php echo $image['sizes']['medium']; ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
					</div>
				</div>
				<?php 
					$delay += 350; // Increment delay for each image
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php if(get_field('stay')['button']): 
			$button = get_field('stay')['button'];
			$button_url = esc_url($button['url']);
			$button_title = esc_html($button['title']);
		?>
			<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<a href="<?php echo $button_url; ?>" 
				   class="uk-button uk-button-contrast" 
				   title="<?php echo esc_attr($button_title); ?>">
				   <?php echo $button_title; ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</div>


<!-- Events
================================================== -->
<div class="uk-section uk-section-blue uk-text-center" id="events">
	<div class="uk-container uk-position-relative">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('events')['title']; ?></h2>
		
		<div class="uk-margin uk-width-3-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('events')['text']; ?>
		</div>
		
		<?php if(get_field('events')['gallery']): ?>
			<div class="uk-child-width-1-3 uk-grid-large uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('events')['gallery'] as $image): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<div class="uk-cover-container rounded-image">
						<canvas width="350" height="225"></canvas>
						<img src="<?php echo $image['sizes']['medium']; ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
					</div>
				</div>
				<?php 
					$delay += 350; // Increment delay for each image
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php if(get_field('events')['button']): 
			$button = get_field('events')['button'];
			$button_url = esc_url($button['url']);
			$button_title = esc_html($button['title']);
		?>
			<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<a href="<?php echo $button_url; ?>" 
				   class="uk-button uk-button-contrast blue" 
				   title="<?php echo esc_attr($button_title); ?>">
				   <?php echo $button_title; ?>
				</a>
			</p>
		<?php endif; ?>	
	</div>
</div>
<!-- FUS
================================================== -->
<div class="uk-section uk-text-center" id="events" style="background-color:#52195d; color:#FFF;">
	<div class="uk-container uk-position-relative">
		
		<h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('fus')['title']; ?></h2>
		
		<div class="uk-margin uk-width-3-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('fus')['text']; ?>
		</div>
		
		<?php if(get_field('fus')['gallery']): ?>
			<div class="uk-child-width-1-3 uk-grid-large uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('fus')['gallery'] as $image): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<div class="uk-cover-container rounded-image">
						<canvas width="350" height="225"></canvas>
						<img src="<?php echo $image['sizes']['medium']; ?>" alt="<?php echo esc_attr($image['alt']); ?>" uk-cover />
					</div>
				</div>
				<?php 
					$delay += 350; // Increment delay for each image
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php if(get_field('fus')['button']): 
			$button = get_field('fus')['button'];
			$button_url = esc_url($button['url']);
			$button_title = esc_html($button['title']);
		?>
			<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				<a href="<?php echo $button_url; ?>" 
				   class="uk-button uk-button-contrast blue" 
				   title="<?php echo esc_attr($button_title); ?>">
				   <?php echo $button_title; ?>
				</a>
			</p>
		<?php endif; ?>	
	</div>
</div>

<?php get_footer(); ?>