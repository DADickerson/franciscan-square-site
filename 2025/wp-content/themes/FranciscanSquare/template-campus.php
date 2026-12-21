<?php /* Template Name: Campus */ get_header(); ?>

<?php if(have_rows('hero')): while(have_rows('hero')): the_row(); ?>
<!-- Hero
================================================== -->
<div class="hero uk-section uk-section-large uk-background-cover" style="background-image: url('<?php echo get_sub_field('image')['url']; ?>');" alt="Hero University">	
	<div class="uk-container uk-position-relative">
		
		<div class="uk-width-3-5@m uk-text-contrast">
			<h1 class="uk-display-inline-block" uk-scrollspy="cls: uk-animation-fade; delay: 500;"><?php echo get_sub_fielD('title'); ?></h1>
			
			<div class="uk-width-3-5@m" uk-scrollspy="cls: uk-animation-fade; delay: 1000;">
				<?php echo get_sub_fielD('text'); ?>
			</div>
			
			<?php if(get_sub_field('buttons')): ?>
				<div class="uk-grid-small uk-child-width-auto uk-margin" uk-scrollspy="cls: uk-animation-fade; delay: 1500;" uk-grid>
					<?php foreach(get_sub_field('buttons') as $item):
						$button_target = $item['button']['target'] ? $item['button']['target'] : '_self'; ?>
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

<?php if(get_field('block')['title'] OR get_field('block')['text'] OR get_field('block')['image']): ?>
<!-- Block 1
================================================== -->
<div class="uk-section uk-section-default" id="intro">
	<div class="uk-child-width-expand@m uk-flex-middle" uk-grid>
		<div>
			<div class="uk-width-5-6 uk-align-center">
				<?php if(get_field('block')['title']): ?><h2 class="uk-text-primary"><?php echo get_field('block')['title']; ?></h2><?php endif; ?>
				
				<?php echo get_field('block')['text']; ?>
				
				<?php if(get_field('block')['button']): ?>
					<p>
						<a href="<?php echo esc_url(get_field('block')['button']['url']); ?>" 
						   class="uk-button uk-button-primary" 
						   title="<?php echo esc_attr(get_field('block')['button']['title']); ?>">
						   <?php echo esc_html(get_field('block')['button']['title']); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		</div>
		
		<?php if(get_field('block')['image']): ?>
		<div>
			<div class="uk-cover-container">
				<canvas width="500" height="600"></canvas>
				<img src="<?php echo get_field('block')['image']['sizes']['large']; ?>" alt="<?php echo get_field('block')['image']['alt']; ?>" uk-cover />
			</div>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>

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
		<p class="uk-text-secondary uk-text-center uk-padding-small"><?php echo get_field('features')['text']; ?></p>
		
		<?php if(get_field('features')['button']): ?>
			<p>
				<a href="<?php echo esc_url(get_field('features')['button']['url']); ?>" 
				   class="uk-button uk-button-primary" 
				   target="_blank" 
				   title="<?php echo esc_attr(get_field('features')['button']['title']); ?>">
				   <?php echo esc_html(get_field('features')['button']['title']); ?>
				</a>
			</p>
		<?php endif; ?>
		
		<?php if(get_field('features')['social_media']): ?>
			<ul class="uk-iconnav uk-flex-center" style="gap:20px;">
				<?php foreach(get_field('features')['social_media'] as $item): ?>
					<li>
						<a href="<?php echo esc_url($item['link']); ?>" 
						   uk-icon="icon: <?php echo esc_attr($item['icon']); ?>; ratio:1.5;" 
						   title="<?php echo esc_attr($item['title'] ?? 'Social Link'); ?>" 
						   target="_blank" 
						   rel="noopener noreferrer">
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

	</div>
</div>

<?php get_footer(); ?>