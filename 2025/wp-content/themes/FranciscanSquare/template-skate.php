<?php /* Template Name: Skate */ get_header(); ?>


<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Skate" >	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-3-4@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_field('title'); ?></h1>
			
			<?php if(get_sub_field('text')): ?>
			<div class="uk-width-4-5@m uk-margin-top" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_field('text'); ?>
			</div>
			<?php endif; ?>
			
			<?php if (get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
					<?php foreach (get_sub_field('buttons') as $item): 
						$button = $item['button'];
						$button_target = $button['target'] ? $button['target'] : '_self';
					?>
						<div>
							<a href="<?php echo esc_url($button['url']); ?>" 
							   target="<?php echo esc_attr($button_target); ?>" 
							   title="<?php echo esc_attr($button['title']); ?>" 
							   class="uk-button uk-button-contrast">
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


<!-- Intro
================================================== -->
<div class="uk-section uk-position-relative uk-text-center">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/skate01.png" alt="Skateboard 01" class="uk-position-top-left uk-visible@l" style="width:200px;" />
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/skate02.png" alt="Skateboard 02" class="uk-position-top-right uk-visible@l" style="width:200px; z-index:1;" />
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/skate-ribbon01.png" alt="Skate ribbon" class="uk-position-top-left uk-visible@l" style="width:40%; top:100px;" />
	
	<div class="uk-container uk-position-relative">
		<?php if(get_field('intro')['title']): ?><h2 class="uk-text-primary uk-margin-remove" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2><?php endif; ?>
		<?php if(get_field('intro')['sub_title']): ?><p class="uk-margin-remove-top w600" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php echo get_field('intro')['sub_title']; ?></p><?php endif; ?>
		
		<?php if(get_field('intro')['text']): ?>
		<div class="uk-align-center uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
			<?php echo get_field('intro')['text']; ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_field('intro')['items']): ?>
			<div class="uk-child-width-1-2@s uk-child-width-1-3@m" uk-grid>
				<?php 
				$delay = 1550; // Initial delay
				foreach(get_field('intro')['items'] as $item): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<img src="<?php echo $item['icon']['url']; ?>" 
						 alt="<?php echo esc_attr($item['icon']['alt']); ?>" 
						 style="height:75px;" />
					<h3 class="uk-text-primary"><?php echo esc_html($item['title']); ?></h3>
					<p><?php echo esc_html($item['text']); ?></p>
				</div>
				<?php 
					$delay += 300; // Increment delay for each item
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
		<?php if (get_field('intro')['buttons']): ?>
			<div class="uk-child-width-auto uk-flex-center uk-margin-large" uk-grid>
				<?php 
				$delay = 1550; // Initial delay
				foreach (get_field('intro')['buttons'] as $item): 
					$button = $item['button'];
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo esc_attr($delay); ?>;">
					<a href="<?php echo esc_url($button['url']); ?>" 
					   class="uk-button uk-button-primary" 
					   title="<?php echo esc_attr($button['title']); ?>">
					   <?php echo esc_html($button['title']); ?>
					</a>
				</div>
				<?php 
					$delay += 300; // Increment delay for each button
				endforeach; 
				?>
			</div>
		<?php endif; ?>		
		
		<h2 class="uk-text-primary uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;">Family Night</h2>
		<p class="uk-margin-remove-top w600" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">Hot chocolate, firepits, birthday parties</p>
		<div class="video-container uk-text-center uk-margin-large-bottom">
			<!-- Video Section -->
			<video width="720" controls autoplay muted preload="auto" class="uk-box-shadow-large" uk-scrollspy="cls: uk-animation-fade; delay: 500;">
				<source src="<?php echo get_template_directory_uri(); ?>/images/the_rink_-_family_night_-_draft_2 (720p).mp4" type="video/mp4">
				Your browser does not support the video tag.
			</video>
		</div>

	</div>
</div>

<div class="uk-container"><hr /></div>

<!-- Text Content
================================================== -->
<div class="uk-section uk-text-center uk-position-relative">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/skate-ribbon02.png" class="uk-position-bottom-right uk-visible@l" style="width:20%; top:85%;" />
	
	<div class="uk-container uk-container-small uk-position-relative">
		
		<?php if(get_field('services')['title']): ?><h3 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('services')['title']; ?></h3><?php endif; ?>
		
		<?php if(get_field('services')['text']): ?>
		<div class="uk-align-center uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('services')['text']; ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_field('services')['services']): ?>
		<div class="uk-margin uk-text-left uk-text-primary" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1500;">
			<?php foreach(get_field('services')['services'] as $service): ?>
			<div class="price-line">
				<h3 class="price-label"><?php echo $service['title']; ?></h3>
				<span class="dots"></span>
				<h3 class="price"><?php echo $service['price']; ?></h3>
			</div>
			<br  />
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
		<?php if(get_field('services')['button']): ?>
		<p ><a href="<?php echo get_field('services')['button']['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('services')['button']['title']; ?></a></p>
		<?php endif; ?>
	</div>
	
	<div class="uk-container uk-margin-large uk-position-relative">
		<?php if(get_field('online_booking_widget')): ?>
		<script src="https://fareharbor.com/embeds/api/v1/?autolightframe=yes"></script>
		<script src="https://fareharbor.com/embeds/script/items/therinkfranciscansquare/?full-items=yes&fallback=simple&flow=1282627"></script>
		<script src="https://fareharbor.com/embeds/script/calendar/therinkfranciscansquare/?fallback=simple&full-items=yes"></script>
		<?php else: ?>
		<div class="uk-width-3-4@m uk-align-center"  uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
			The Rink is open seasonally while weather allows. Check back in as the temperature drops this fall for our anticipated Opening Day! Make sure you check out one of our fun seasonal events happening at The Square.
		</div>
		<?php endif; ?>
	</div>
</div>


<!-- Groups
================================================== -->
<div class="uk-section uk-section-primary uk-text-center uk-preserve-color uk-text-contrast">
	<div class="uk-container uk-container-small uk-position-relative">
	
		<?php if(get_field('groups')['title']): ?><h2 uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('groups')['title']; ?></h2><?php endif; ?>
		
		<?php if(get_field('groups')['items']): ?>
		<div class="uk-child-width-1-2@s uk-grid-large uk-margin-large-top" uk-grid uk-height-match="target: > div > .content">
			<?php foreach(get_field('groups')['items'] as $item): ?>
			<div>
				<div class="uk-cover-container rounded-image">
					<canvas width="350" height="250"></canvas>
					<img src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>" uk-cover />
				</div>
				
				<h3 class="uk-margin-remove-bottom"><?php echo $item['title']; ?></h3>
				<div class="content uk-margin-small">
					<p><?php echo $item['text']; ?></p>
				</div>
				<?php if($item['button']): ?>
					<p>
						<a href="<?php echo esc_url($item['button']['url']); ?>" 
						   class="uk-button uk-button-contrast" 
						   title="<?php echo esc_attr($item['button']['title']); ?>">
						   <?php echo esc_html($item['button']['title']); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</div>

<?php if(get_field('hockey')['banner']): ?>
<!-- Banner
================================================== -->
<div class="uk-cover-container" style="z-index:-1;">
	<canvas width="1920" height="650"></canvas>
	<img src="<?php echo get_field('hockey')['banner']['url']; ?>" alt="<?php echo get_field('hockey')['banner']['alt']; ?>" uk-cover />
</div>
<?php endif; ?>


<!-- Hockey
================================================== -->
<div class="uk-section uk-section-default uk-text-center">
	<div class="uk-container uk-container-small">
		
		<?php if(get_field('hockey')['title']): ?><h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;" ><?php echo get_field('hockey')['title']; ?></h2><?php endif; ?>
		<?php if(get_field('hockey')['sub_title']): ?><p class="w600 font12" uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><?php echo get_field('hockey')['sub_title']; ?></p><?php endif; ?>
		
		<?php if(get_field('hockey')['text']): ?><div class="uk-width-4-5@m uk-align-center" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php echo get_field('hockey')['text']; ?></div><?php endif; ?>
		
		<?php if(get_field('hockey')['button']): ?>
		<p class="uk-margin-large"><a href="<?php echo get_field('hockey')['button']['url']; ?>" class="uk-button uk-button-primary"><?php echo get_field('hockey')['button']['title']; ?></a></p>
		<?php endif; ?>

	</div>
</div>

<?php get_footer(); ?>