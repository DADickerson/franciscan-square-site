<?php /* Template Name: Contact */ get_header(); ?>

<!-- Hero
================================================== -->
<div class="uk-grid-collapse" uk-grid>
	<div class="hero uk-width-3-5@m uk-flex uk-flex-middle uk-flex-center" style="background: url('<?php echo get_template_directory_uri(); ?>/images/contact-hero.jpg') center/cover no-repeat;" alt="Hero Contact">
		<div class="uk-text-contrast uk-padding-large uk-position-relative">
			<h1 uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 500;">Your Inquiries are Invited</h1>
			<p class="uk-width-1-2@m" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 1000;">Questions about hosting your next event? Inquiries on renting out The Rink? Looking to build your business at The Square? There’s so much possibility at Franciscan Square. Please reach out to learn more.</p>
		</div>
	</div>

	<!-- Right 40% -->
	<div class="uk-width-1-1 uk-width-2-5@m">
		<div class="uk-padding-large">
			<h2 style="color:var(--pink);" uk-scrollspy="cls: uk-animation-fade; delay: 1500;">We'd Love To Connect</h2>

			<?php echo do_shortcode('[gravityform id="1" title="false" ajax="true"]'); ?>
		</div>
	</div>
</div>

<style>

</style>


<!-- Filter News
================================================== -->
<div class="uk-grid-collapse" uk-grid>
	<!-- Left 60% -->
	<div class="uk-width-expand@m">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3039.402952401323!2d-80.627648624269!3d40.37776107144582!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8834302d107cf74d%3A0xd9d3422c29fd2d25!2sFranciscan%20University%20of%20Steubenville!5e0!3m2!1sen!2sus!4v1741121968397!5m2!1sen!2sus" width="100%" height="650" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
	</div>

	<!-- Right 40% -->
	<div class="uk-width-2-5@m uk-background-primary uk-flex uk-flex-middle uk-flex-center">
		<div class="uk-padding-large">
				<h2 uk-scrollspy="cls: uk-animation-fade;"">Franciscan Square</h2>
				<p uk-scrollspy="cls: uk-animation-fade; delay: 500;">
					200 Franciscan Square<br />
					Steubenville, OH 43952<br />
				</p>
				
				<p uk-scrollspy="cls: uk-animation-fade; delay: 1000;" hidden>
					Direct: <a href="tel:7407928050" class="uk-link-reset">740.792.8050</a><br />
					Reservations: <a href="tel:18007807234" class="uk-link-reset">1.800.780.7234</a>
				</p>
				
				<p uk-scrollspy="cls: uk-animation-fade; delay: 1500;">
				  <strong>Retail/Office/Housing Development/Events</strong><br />
				  Phil Rook, Director of Real Estate Development<br />
				  <a href="mailto:name@example.com" class="uk-link-reset" title="Email Phil Rook">name@example.com</a>
				</p>
		</div>
	</div>
</div>

<style>
	html, body {
		overflow-x: hidden; 
		overflow-y: auto;    
		height: 100%;        
	}
</style>

<?php get_footer(); ?>