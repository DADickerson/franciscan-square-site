<?php
/**
 * Section: Hero 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-grid-collapse" uk-grid>
	<div class="hero uk-width-3-5@m uk-flex uk-flex-middle uk-flex-center" style="background: url('<?php dd_image( 'background_image' ); ?>') center/cover no-repeat; min-height:420px;">
		<div class="uk-text-contrast uk-padding-large uk-position-relative">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 500;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-1-2@m" uk-scrollspy="cls: uk-animation-fade uk-animation-slide-left-small; delay: 1000;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>
	</div>

	<div class="uk-width-1-1 uk-width-2-5@m">
		<div class="uk-padding-large">
			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 style="color:var(--pink);" uk-scrollspy="cls: uk-animation-fade; delay: 1500;"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>

			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="contact-form uk-grid-small" uk-grid>
<?php dd_form_fields(); ?>
				<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-first">First Name</label><input id="c-first" name="first_name" class="uk-input" type="text" required></div>
				<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-last">Last Name</label><input id="c-last" name="last_name" class="uk-input" type="text" required></div>
				<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-email">Email</label><input id="c-email" name="email" class="uk-input" type="email" required></div>
				<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-phone">Phone</label><input id="c-phone" name="phone" class="uk-input" type="tel"></div>
				<div class="uk-width-1-1">
					<label class="uk-form-label" for="c-topic">I&rsquo;m interested in</label>
					<select id="c-topic" name="topic" class="uk-select">
						<option>Hosting an event</option>
						<option>Renting The Rink</option>
						<option>Tenant / retail space</option>
						<option>Residential</option>
						<option>Something else</option>
					</select>
				</div>
				<div class="uk-width-1-1"><label class="uk-form-label" for="c-msg">Message</label><textarea id="c-msg" name="message" class="uk-textarea" rows="5"></textarea></div>
				<div class="uk-width-1-1"><button type="submit" class="gform_button">Submit</button></div>
			</form>
		</div>
	</div>
</div>
