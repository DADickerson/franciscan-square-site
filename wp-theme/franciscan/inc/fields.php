<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'attr', 'aria_label', 'Aria Label', 'Friends gathering at Franciscan Square' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-1-2@m uk-text-contrast' ),
			dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-display-inline-block headline' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Gather around.Franciscan Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Plan Your Visit' ),
				dd_f( 'attr', 'title', 'Title', 'Plan Your Visit' ),
			) ),
		) ),
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Where Will You Start?' ),
			dd_f( 'text', 'text', 'Text', 'Dine · Skate · Stay · Celebrate' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1000;' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Dine With Us' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade uk-animation-slide-bottom-small; delay: 1700;' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Stay With Us' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Plan Your Visit' ),
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-top-left uk-visible@l home-photo01' ),
			) ),
		) ),
		'upcoming_events' => array( 'label' => 'Upcoming Events', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Happenings at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'See Upcoming Events' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'slider' => array( 'label' => 'Slider', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Your Next Great Memory Awaits' ),
			dd_f( 'text', 'text', 'Text', 'Good food, good friends and good times—right in t…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Dine' ),
				dd_f( 'text', 'text', 'Text', 'Grab a bite and gather around the table.' ),
			) ),
			dd_f( 'repeater', 'links', 'Links', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-bottom-left uk-text-primary' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_slider_item', 'Uk Slider Item', 'previous' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'Previous' ),
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: arrow-left; ratio: 1.5' ),
			) ),
		) ),
		'numbers' => array( 'label' => 'Numbers', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Plan Your Perfect Day' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '1' ),
				dd_f( 'text', 'heading', 'Heading', 'Dine' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Start with a meal at one of our restaurants.' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Plan Your Visit' ),
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-center-left uk-visible@l home-photo03' ),
			) ),
		) ),
		'reviews' => array( 'label' => 'Reviews', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Good Times at The Square' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet.' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Plan Your Visit' ),
		) ),
		'faq' => array( 'label' => 'Faq', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Frequently Asked Questions' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Where is Franciscan Square?' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'page_title' => array( 'label' => 'Page Title', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Page Not Found' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Sorry!' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'The page you were trying to reach does not exist.' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_2' => array( 'label' => 'Hero 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Rooted in CommunitySteps from Campus' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'block_1' => array( 'label' => 'Block 1', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Our Story' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'features' => array( 'label' => 'Features', 'fields' => array(
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'text', 'text', 'Text', 'For more about the University’s programs, mission…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'hero_3' => array( 'label' => 'Hero 3', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Your Inquiries are Invited' ),
			dd_f( 'textarea', 'text', 'Text', 'Questions about hosting your next event? Inquirie…' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'We\'d Love To Connect' ),
		) ),
		'map' => array( 'label' => 'Map', 'fields' => array(
			dd_f( 'text', 'embed_url', 'Embed Url' ),
			dd_f( 'text', 'heading', 'Heading', 'Franciscan Square' ),
			dd_f( 'textarea', 'text', 'Text', '200 Franciscan Square Steubenville, OH 43952' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Retail/Office/Housing Development/Events Phil Roo…' ),
		) ),
		'hero_4' => array( 'label' => 'Hero 4', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Gather around.Dine With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'See Dining Options' ),
		) ),
		'text_content' => array( 'label' => 'Text Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Good Food, Good Company' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'dining_options' => array( 'label' => 'Dining Options', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Dining at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Restaurant Name' ),
				dd_f( 'text', 'text', 'Text', 'Short description of the restaurant, cuisine and …' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'body' => array( 'label' => 'Body', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Family Night at The Rink' ),
			dd_f( 'textarea', 'text', 'Text', 'Month 00, 2026' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'hero_5' => array( 'label' => 'Hero 5', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'CelebrateHappenings at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Upcoming Events' ),
				dd_f( 'attr', 'title', 'Title', 'Upcoming Events' ),
			) ),
		) ),
		'intro_2' => array( 'label' => 'Intro 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Your Next Great Memory Awaits' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1000;' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Food & Drink' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1700;' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Seasonal Fun' ),
			) ),
		) ),
		'featured_events' => array( 'label' => 'Featured Events', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Featured Events' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Family Night at The Rink' ),
				dd_f( 'text', 'text', 'Text', 'Month 00, 2026' ),
			) ),
			dd_f( 'repeater', 'links', 'Links', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-bottom-left uk-text-primary' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_slider_item', 'Uk Slider Item', 'previous' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'Previous' ),
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: arrow-left; ratio: 1.5' ),
			) ),
		) ),
		'upcoming_events_2' => array( 'label' => 'Upcoming Events 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Upcoming Events' ),
			dd_f( 'textarea', 'text', 'Text', 'There’s so many upcoming events. Come check it ou…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'textarea', 'text', 'Text', 'Family Night at The RinkMonth 00, 2026' ),
				dd_f( 'link', 'link', 'Link', 'Learn More' ),
			) ),
		) ),
		'bottom' => array( 'label' => 'Bottom', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Host Your Event at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_6' => array( 'label' => 'Hero 6', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'news' => array( 'label' => 'News', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Your Next Great Memory Awaits' ),
			dd_f( 'text', 'text', 'Text', 'The place for families, friends, and yet-to-be fr…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'There’s always something fun going on at Francisc…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'All' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Events' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'The Rink Opens for the Season' ),
				dd_f( 'link', 'link', 'Link', 'The Rink Opens for the Season' ),
				dd_f( 'attr', 'title', 'Title', 'The Rink Opens for the Season' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'link', 'link_2', 'Link 2', 'READ MORE' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'link', 'link', 'Link', 'Planning a Campus Visit? Start Here' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'link', 'link_2', 'Link 2', 'READ MORE' ),
		) ),
		'intro_3' => array( 'label' => 'Intro 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Life at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Homes at Franciscan Square' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Connect With Us' ),
		) ),
		'features_2' => array( 'label' => 'Features 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'A Neighborhood to Call Home' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Patio dining with neighbors' ),
			) ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_7' => array( 'label' => 'Hero 7', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Good Dayfor a Skate' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Book Now' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Birthday Parties' ),
		) ),
		'intro_4' => array( 'label' => 'Intro 4', 'fields' => array(
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-top-left uk-visible@l' ),
				dd_f( 'attr', 'style', 'Style', 'width:200px;' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'heading', 'Heading', 'Skate With Us' ),
			dd_f( 'text', 'text', 'Text', 'Open seasonally while weather allows' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1550;' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Open Skate' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Skate Rentals' ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'link', 'link', 'Link', 'Book Now' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Birthday Parties' ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Family Night' ),
			dd_f( 'text', 'text_4', 'Text 4', 'Hot chocolate, firepits, birthday parties' ),
			dd_f( 'text', 'video_url', 'Video Url' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Your browser does not support the video tag.' ),
		) ),
		'content_2' => array( 'label' => 'Content 2', 'fields' => array(
		) ),
		'text_content_2' => array( 'label' => 'Text Content 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Admission & Rentals' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Admission' ),
			dd_f( 'text', 'heading_3', 'Heading 3', '$00' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Skate Rental' ),
			dd_f( 'text', 'heading_5', 'Heading 5', '$00' ),
			dd_f( 'text', 'heading_6', 'Heading 6', 'Private Rink Rental' ),
			dd_f( 'text', 'heading_7', 'Heading 7', '$00' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'The Rink is open seasonally while weather allows.…' ),
		) ),
		'groups' => array( 'label' => 'Groups', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Bring Your Group' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Private Rentals' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
		) ),
		'banner' => array( 'label' => 'Banner', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'hockey' => array( 'label' => 'Hockey', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Hockey at The Rink' ),
			dd_f( 'text', 'text', 'Text', 'Pick-up games, leagues and practice ice' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'link', 'link', 'Link', 'Contact Us' ),
		) ),
		'hero_8' => array( 'label' => 'Hero 8', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'The InnStay With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Book Now' ),
		) ),
		'content_3' => array( 'label' => 'Content 3', 'fields' => array(
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'width:20%;' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-center-left uk-visible@l' ),
			) ),
			dd_f( 'text', 'heading', 'Heading', 'Best Western Plus The Inn and Suites at Francisca…' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Amenities' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 250;' ),
				dd_f( 'text', 'item', 'Item', 'Indoor heated pool' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 750;' ),
				dd_f( 'text', 'item', 'Item', 'Meeting and event space' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1250;' ),
				dd_f( 'text', 'item', 'Item', 'Steps from Franciscan University' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1750;' ),
				dd_f( 'text', 'item', 'Item', 'Amenity' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Everything Within Walking Distance' ),
			dd_f( 'repeater', 'items_5', 'Items 5', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Dining' ),
			) ),
			dd_f( 'repeater', 'items_6', 'Items 6', array(
				dd_f( 'text', 'heading', 'Heading', 'Queen Rooms' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'gallery' => array( 'label' => 'Gallery', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'repeater', 'links', 'Links', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-center-left uk-position-small uk-hidden-hover' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_slider_item', 'Uk Slider Item', 'previous' ),
				dd_f( 'attr', 'aria_label', 'Aria Label', 'Previous' ),
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: chevron-left; ratio: 2' ),
			) ),
		) ),
		'maps' => array( 'label' => 'Maps', 'fields' => array(
			dd_f( 'text', 'embed_url', 'Embed Url' ),
			dd_f( 'text', 'heading', 'Heading', 'Nearby' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Franciscan University of Steubenville' ),
			) ),
		) ),
		'hero_9' => array( 'label' => 'Hero 9', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Grow With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Connect With Us' ),
		) ),
		'stats' => array( 'label' => 'Stats', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Square Feet Available' ),
				dd_f( 'text', 'text_2', 'Text 2', '[00,000]' ),
			) ),
		) ),
		'block_2' => array( 'label' => 'Block 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'A Built-In Audience' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'future_plans' => array( 'label' => 'Future Plans', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'block_3' => array( 'label' => 'Block 3', 'fields' => array(
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-section uk-section-default' ),
			dd_f( 'text', 'heading', 'Heading', 'Room to Grow' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'attr', 'height', 'Height', '600' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'testimonials' => array( 'label' => 'Testimonials', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'What Our Tenants Say' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
		'hero_10' => array( 'label' => 'Hero 10', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'textarea', 'heading', 'Heading', 'where will you start?Plan Your Visit' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'link', 'link', 'Link', 'Dine' ),
				dd_f( 'attr', 'title', 'Title', 'Dine' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Stay' ),
				dd_f( 'attr', 'title', 'Title', 'Stay' ),
			) ),
		) ),
		'intro_5' => array( 'label' => 'Intro 5', 'fields' => array(
			dd_f( 'repeater', 'images', 'Images', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'width:90%; top:150%;' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-top-left uk-visible@l' ),
			) ),
			dd_f( 'text', 'heading', 'Heading', 'Something for Everyone' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1000;' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Dine' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1700;' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Stay' ),
			) ),
		) ),
		'dine_with_us' => array( 'label' => 'Dine With Us', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Dine With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1500;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Dining Options' ),
		) ),
		'skate_with_us' => array( 'label' => 'Skate With Us', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Skate With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1500;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Skate With Us' ),
		) ),
		'stay_with_us' => array( 'label' => 'Stay With Us', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Stay With Us' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1500;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Stay With Us' ),
		) ),
		'happenings_at_the_square' => array( 'label' => 'Happenings At The Square', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Happenings at The Square' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1500;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Upcoming Events' ),
		) ),
		'franciscan_university' => array( 'label' => 'Franciscan University', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Franciscan University' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'animation', 'Animation', 'cls: uk-animation-fade; delay: 1500;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'University Connection' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Dine With Us' ),
			dd_f( 'attr', 'title', 'Title', 'Dine With Us' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Stay With Us' ),
			dd_f( 'attr', 'title', 'Title', 'Stay With Us' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text', 'Text', 'About Us' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Happenings at The Square' ),
				dd_f( 'attr', 'title', 'Title', 'Happenings at The Square' ),
			) ),
			dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Grow With Us' ),
				dd_f( 'attr', 'title', 'Title', 'Grow With Us' ),
			) ),
			dd_f( 'repeater', 'sub_items_3', 'Sub Items 3', array(
				dd_f( 'link', 'link', 'Link', 'News' ),
				dd_f( 'attr', 'title', 'Title', 'News' ),
			) ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'repeater', 'links', 'Links', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'title', 'Title', 'Facebook' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: facebook; ratio: 1.5' ),
		) ),
		dd_f( 'repeater', 'items_4', 'Items 4', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
			dd_f( 'attr', 'title', 'Title', 'Home' ),
		) ),
		dd_f( 'repeater', 'items_5', 'Items 5', array(
			dd_f( 'link', 'link', 'Link', 'Skate With Us' ),
			dd_f( 'attr', 'title', 'Title', 'Skate With Us' ),
		) ),
		dd_f( 'repeater', 'items_6', 'Items 6', array(
			dd_f( 'link', 'link', 'Link', 'Plan Your Visit' ),
		) ),
		dd_f( 'repeater', 'items_7', 'Items 7', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'text', 'Text', 'About Us' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Happenings at The Square' ),
				dd_f( 'attr', 'title', 'Title', 'Happenings at The Square' ),
			) ),
			dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Grow With Us' ),
				dd_f( 'attr', 'title', 'Title', 'Grow With Us' ),
			) ),
			dd_f( 'repeater', 'sub_items_3', 'Sub Items 3', array(
				dd_f( 'link', 'link', 'Link', 'News' ),
				dd_f( 'attr', 'title', 'Title', 'News' ),
			) ),
		) ),
		dd_f( 'repeater', 'buttons', 'Buttons', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-icon-button uk-margin-small-right' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'facebook' ),
			dd_f( 'attr', 'title', 'Title', 'Facebook' ),
		) ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'image', 'image', 'Image' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-visible@m' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Dining' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Dine With Us' ),
			) ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'The Inn' ),
			dd_f( 'repeater', 'sub_items_2', 'Sub Items 2', array(
				dd_f( 'link', 'link', 'Link', 'Stay With Us' ),
			) ),
			dd_f( 'repeater', 'sub_items_3', 'Sub Items 3', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'textarea', 'text', 'Text', 'Best Western Plus The Inn and Suites at Francisca…' ),
			) ),
			dd_f( 'repeater', 'sub_items_4', 'Sub Items 4', array(
				dd_f( 'textarea', 'item', 'Item', 'Direct: 740.792.8050' ),
			) ),
			dd_f( 'text', 'heading_3', 'Heading 3', 'Events' ),
			dd_f( 'repeater', 'sub_items_5', 'Sub Items 5', array(
				dd_f( 'link', 'link', 'Link', 'Plan Your Stay' ),
				dd_f( 'attr', 'title', 'Title', 'Plan Your Stay' ),
			) ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'Expansion' ),
			dd_f( 'repeater', 'sub_items_6', 'Sub Items 6', array(
				dd_f( 'link', 'link', 'Link', 'Tenant Spaces' ),
				dd_f( 'attr', 'title', 'Title', 'Tenant Spaces' ),
			) ),
			dd_f( 'repeater', 'sub_items_7', 'Sub Items 7', array(
				dd_f( 'textarea', 'item', 'Item', 'Direct: 740.284.5853' ),
			) ),
			dd_f( 'text', 'heading_5', 'Heading 5', 'The Rink' ),
			dd_f( 'repeater', 'sub_items_8', 'Sub Items 8', array(
				dd_f( 'link', 'link', 'Link', 'Skate With Us' ),
			) ),
			dd_f( 'repeater', 'sub_items_9', 'Sub Items 9', array(
				dd_f( 'textarea', 'item', 'Item', 'Direct: 740.284.5853' ),
			) ),
		) ),
		dd_f( 'repeater', 'links', 'Links', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: facebook; ratio: 1.2' ),
			dd_f( 'attr', 'title', 'Title', 'Facebook' ),
		) ),
		dd_f( 'link', 'link', 'Link', '200 Franciscan Square, Steubenville, OH 43952 USA' ),
		dd_f( 'text', 'text', 'Text', 'Copyright' ),
		dd_f( 'text', 'text_2', 'Text 2', '2026' ),
		dd_f( 'text', 'text_3', 'Text 3', 'Franciscan Square |' ),
		dd_f( 'link', 'link_2', 'Link 2', 'Privacy Policy' ),
		dd_f( 'link', 'link_3', 'Link 3', 'Site by Frankel:' ),
	);
}
