<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	<!-- Basic Page Needs
	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>
	
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-5819863-13"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	
	  gtag('config', 'UA-5819863-13');
	</script>
	
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-P4HN7HHJ');</script>
	<!-- End Google Tag Manager -->
	
	<!-- Meta Pixel Code -->
	<script>
	!function(f,b,e,v,n,t,s)
	{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
	n.callMethod.apply(n,arguments):n.queue.push(arguments)};
	if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
	n.queue=[];t=b.createElement(e);t.async=!0;
	t.src=v;s=b.getElementsByTagName(e)[0];
	s.parentNode.insertBefore(t,s)}(window, document,'script',
	'https://connect.facebook.net/en_US/fbevents.js');
	fbq('init', '1589281245006215');
	fbq('track', 'PageView');
	</script>
	<noscript><img height="1" width="1" style="display:none"
	src="https://www.facebook.com/tr?id=1589281245006215&ev=PageView&noscript=1"
	/></noscript>
	<!-- End Meta Pixel Code -->
		
	<!-- Mobile Specific Metas
	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2">

	<!-- CSS & Scripts
	================================================== -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout.css?v=2.4.19" />
	
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js?v=2.0"></script>


	<link rel="stylesheet" href="https://use.typekit.net/mkx4qib.css">

	
	<?php wp_head(); ?>
	
</head>
<body <?php body_class(); ?>>

<!-- Header
================================================== -->
<header class="header uk-background-default" uk-sticky="top: 200; animation: uk-animation-slide-top">
	<div class="uk-container">
		<div class="uk-grid-small uk-flex-middle" uk-grid>
			<div class="uk-width-auto">  
				<a href="<?php echo home_url(); ?>/homepage/">
					<img src="<?php echo get_template_directory_uri(); ?>/images/FS-logo.png" class="logo" alt="Logo" />
				</a>
			</div>

			<div class="uk-width-expand">
				<nav class="uk-navbar-container uk-navbar-transparent uk-visible@l">
					<div uk-navbar>
						<div class="uk-navbar-center">
							<ul class="uk-navbar-nav">
								<li><a href="<?php echo home_url(); ?>/dine/" title="Dine With Us">Dine With Us</a></li>
								<li><a href="<?php echo home_url(); ?>/skate/" title="Skate With Us">Skate With Us</a></li>
								<li><a href="<?php echo home_url(); ?>/stay/" title="Stay With Us">Stay With Us</a></li>
								<li><a href="<?php echo home_url(); ?>/visit/" title="Plan Your Visit">Plan Your Visit</a></li>
								<li style="border-left:1px solid #ddd;">
									<a href="#" title="About Us">About Us <span uk-icon="chevron-down"></span></a>
									<div class="uk-navbar-dropdown">
										<ul class="uk-nav uk-navbar-dropdown-nav">
											<li><a href="<?php echo home_url(); ?>/event/" title="Happenings at The Square">Happenings at The Square</a></li>
											<li><a href="<?php echo home_url(); ?>/university-connection/" title="University Connection">University Connection</a></li>
											<li><a href="<?php echo home_url(); ?>/tenants/" title="Grow With Us">Grow With Us</a></li>
											<li><a href="<?php echo home_url(); ?>/residential/" title="Live Here">Live Here</a></li>
											<li><a href="<?php echo home_url(); ?>/contact/" title="Connect With Us">Connect With Us</a></li>
										</ul>
									</div>
								</li>
								
							</ul>
							
						</div>
					</div>
				</nav>
				
				<a href="#" uk-toggle="target: #mobile-menu" class="uk-navbar-toggle uk-hidden@l uk-align-right">
					<span uk-navbar-toggle-icon></span>
				</a>
			</div>

			<!-- Social Icons (Desktop) -->
			<div class="uk-width-auto uk-visible@l">
				<a href="https://www.facebook.com/franciscansquare" target="_blank" title="Facebook" style="color:var(--text);">
					<span uk-icon="icon: facebook; ratio: 1.5"></span>
				</a>
				<a href="https://www.instagram.com/franciscansquare/" target="_blank" title="Instagram" style="color:var(--text);">
					<span uk-icon="icon: instagram; ratio: 1.5"></span>
				</a>
			</div>
		</div>
	</div>
</header>

<!-- Offcanvas Mobile Menu -->
<div id="mobile-menu" uk-offcanvas="overlay: true">
	<div class="uk-offcanvas-bar" style="background-color:#467;">
		<button class="uk-offcanvas-close" type="button" uk-close></button>
		
		<!-- Mobile Navigation Links -->
		<ul class="uk-nav uk-nav-default">
			<li><a href="<?php echo home_url(); ?>/dine/" title="Dine With Us">Dine With Us</a></li>
			<li><a href="<?php echo home_url(); ?>/skate/" title="Skate With Us">Skate With Us</a></li>
			<li><a href="<?php echo home_url(); ?>/stay/" title="Stay With Us">Stay With Us</a></li>
			<li><a href="<?php echo home_url(); ?>/visit/" title="Plan Your Visit">Plan Your Visit</a></li>
			<li class="uk-nav-divider"></li>
			<li class="uk-parent">
				<a href="#">About Us</a>
				<ul class="uk-nav-sub">
					<li><a href="<?php echo home_url(); ?>/event/" title="Happenings at The Square">Happenings at The Square</a></li>
					<li><a href="<?php echo home_url(); ?>/university-connection/" title="University Connection">University Connection</a></li>
					<li><a href="<?php echo home_url(); ?>/tenants/" title="Grow With Us">Grow With Us</a></li>
					<li><a href="<?php echo home_url(); ?>/residential/" title="Live Here">Live Here</a></li>
					<li><a href="<?php echo home_url(); ?>/contact/" title="Connect With Us">Connect With Us</a></li>
				</ul>
			</li>
		</ul>
		<style>
			.uk-nav-default li a {
				color: white !important;
			}
			.uk-nav-default li a,
			.uk-nav-default .uk-nav-sub li a {
				color: white !important;
			}
			.uk-nav-default li a:hover,
			.uk-nav-default .uk-nav-sub li a:hover {
				color: white !important;
			}
		</style>
		<!-- Mobile Social Icons -->
		<div class="uk-margin-top">
			<a href="https://www.facebook.com/franciscansquare" class="uk-icon-button uk-margin-small-right" style="color:var(--light);" uk-icon="facebook" target="_blank" rel="noopener noreferrer" title="Facebook"></a>
			<a href="https://www.instagram.com/franciscansquare/" class="uk-icon-button" style="color:var(--light);" uk-icon="instagram" target="_blank" rel="noopener noreferrer" title="Instagram"></a>

		</div>
	</div>
</div>

<div id="top"></div>


<?php wp_head(); ?>


