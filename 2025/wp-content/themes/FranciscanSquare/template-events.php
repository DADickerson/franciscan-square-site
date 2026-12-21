<?php /* Template Name: Events */ get_header(); ?>

<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero Events">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-3-5@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_fielD('title'); ?></h1>
			
			<div class="uk-width-3-5@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_fielD('text'); ?>
			</div>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
					<?php 
					foreach(get_sub_field('buttons') as $item): 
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


<!-- Intro
================================================== -->
<div class="uk-section uk-position-relative uk-text-center">
	
	<img src="<?php echo get_template_directory_uri(); ?>/images/events-ribbon01.png" alt="ribbon 1" class="uk-position-top-left uk-visible@m" style="width:25%;" />
	<img src="<?php echo get_template_directory_uri(); ?>/images/events-ribbon02.png" alt="ribbon 1" class="uk-position-top-right uk-visible@m" style="width:25%; top:100%;" hidden />
	
	<div class="uk-container uk-container-small">
		<h2 class="uk-text-primary uk-margin-remove-bottom" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('intro')['title']; ?></h2>
		
		<div class="uk-align-center uk-margin-small-top uk-width-3-4@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
			<?php echo get_field('intro')['text']; ?>
		</div>
		
		<?php if(get_field('intro')['items']): ?>
			<div class="uk-child-width-1-4@m uk-margin-large" uk-grid>
				<?php 
				$delay = 1500; // Initial delay
				foreach(get_field('intro')['items'] as $item): 
				?>
				<div uk-scrollspy="cls: uk-animation-fade; delay: <?php echo $delay; ?>;">
					<img src="<?php echo $item['icon']['url']; ?>" 
						 alt="<?php echo esc_attr($item['icon']['alt']); ?>" 
						 style="height:90px;" />
					<p><?php echo esc_html($item['text']); ?></p>
				</div>
				<?php 
					$delay += 350; // Increment delay for each item
				endforeach; 
				?>
			</div>
		<?php endif; ?>

		
	</div>
</div>

<?php
$today = date('Ymd'); // Get today's date in Ymd format

$args = array(
	'post_type'      => 'event',
	'posts_per_page' => -1, // Get all events or limit it as needed
	'meta_query'     => array(
		'relation' => 'AND',
		array(
			'key'     => 'featured',
			'value'   => '1', // True/False field stores "1" for checked
			'compare' => '='
		),
		array(
			'key'     => 'display_date',
			'value'   => $today,
			'compare' => '<=', // Only get events on or after today
			'type'    => 'NUMERIC' // Ensures correct comparison
		)
	),
	'orderby'        => 'meta_value', // Order by display_date
	'meta_key'       => 'display_date',
	'order'          => 'ASC' // Show nearest events first
);

$featured_events = get_posts($args);

if ($featured_events): ?>
<!-- Featured Events
================================================== -->
<div class="uk-section uk-text-center">
	<div class="uk-container">
		<h2 class="uk-text-primary" >Featured Events</h2>
		<p>You’re invited! Check out our most popular events.</p>
	</div>
	
	<div class="uk-position-relative uk-visible-toggle uk-margin" tabindex="-1" uk-slider="center: true; finite: false;">
		<ul class="uk-slider-items uk-grid slider-container">
			<?php 
			foreach ($featured_events as $event): 
				setup_postdata($event); 
				$start_date = get_field('start_date', $event); 
				$formatted_start_date = date('F d, Y', strtotime($start_date)); 
			?>
			<li class="uk-width-3-5">
				<div class="uk-cover-container">
					<canvas width="1200" height="600"></canvas>
					<img src="<?php echo get_field('image', $event)['sizes']['large']; ?>" alt="<?php echo get_field('image', $event)['alt']; ?>" uk-cover />
				</div>
				
				<h2 class="uk-margin-small uk-text-primary" ><?php echo get_the_title($event); ?></h2>
				<div><?php echo $formatted_start_date; ?></div>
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
</div>
<?php endif; ?>

<?php
$today = date('Ymd'); // Get today's date in Ymd format

$args = array(
	'post_type'      => 'event',
	'posts_per_page' => -1, // Get all events or limit it as needed
	'meta_query'     => array(
		array(
			'key'     => 'display_date',
			'value'   => $today,
			'compare' => '<=', // Only get events on or after today
			'type'    => 'NUMERIC' // Ensures correct comparison
		)
	),
	'orderby'        => 'meta_value', // Order by display_date
	'meta_key'       => 'display_date',
	'order'          => 'ASC' // Show nearest events first
);

$upcoming_events = get_posts($args);

if ($upcoming_events): ?>
<!-- Upcoming Events
================================================== -->
<div class="uk-section" id="events">
	<div class="uk-container">
		<h1 class="uk-text-center uk-text-primary">Upcoming Events</h1>

		<p class="uk-text-center uk-align-center uk-margin-bottom uk-width-3-5@m">There’s so many upcoming events. Come check it out, invite the family, your friends - there’s something for everyone.</p>
		
		<div class="uk-child-width-1-2@s uk-child-width-1-3@m uk-grid-large uk-margin-large-top uk-flex-center" uk-grid>
			<?php foreach ($featured_events as $event): setup_postdata($event); 
				$start_date = get_field('start_date', $event); 
				$formatted_start_date = date('F d, Y', strtotime($start_date)); ?>
			<div>
				<div class="uk-cover-container">
					<canvas width="600" height="400"></canvas>
					<img src="<?php echo get_field('image', $event)['sizes']['medium']; ?>" alt="<?php echo get_field('image', $event)['alt']; ?>" uk-cover />
				</div>
				
				<p class="uk-text-center uk-text-primary"><strong><?php echo get_the_title($event); ?></strong><br /><?php echo $formatted_start_date; ?></p>
				
				<div class="uk-text-center uk-margin-top">
					<a href="<?php echo get_permalink($event); ?>" class="uk-button uk-button-primary">Learn More</a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		
	</div>
</div>
<?php endif; ?>


<?php if(have_rows('faqs')): while(have_rows('faqs')): the_row(); ?>
<!-- FAQ
================================================== -->
<div class="uk-section uk-section-large uk-section-blue uk-position-relative" hidden>
	<div class="uk-container uk-container-small">
		
		<?php if(get_sub_field('title')): ?><h2 class="uk-text-center"><?php echo get_sub_field('title'); ?></h2><?php endif; ?>
		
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


<!-- Bottom
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-large uk-position-relative">
	
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-2-5@m">
				<img src="<?php echo get_field('hosting')['image']['url']; ?>" alt="<?php echo get_field('hosting')['image']['alt']; ?>" style="max-width:450px;" />
			</div>
			
			<div class="uk-width-expand@m">
				<div class="uk-width-5-6@m">
					<h2 class="uk-text-primary" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_field('hosting')['title']; ?></h2>
					
					<span uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 1000;"><?php echo get_field('hosting')['text']; ?></span>
					
					<?php if(get_field('hosting')['button']): ?>
					<p uk-scrollspy="cls: uk-animation-fade; delay: 1000;"><a href="<?php echo get_field('hosting')['button']['url']; ?>" class="uk-button uk-button-primary" ><?php echo get_field('hosting')['button']['title']; ?></a></p>
					<?php endif; ?>
				</div>
			</div>
		</div>	
		
	</div>
</div>

<?php get_footer(); ?>