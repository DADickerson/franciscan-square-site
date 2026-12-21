<?php 

/*ACF*/
 

// 3. Hide ACF field group menu item
//add_filter('acf/settings/show_admin', 'my_acf_show_admin');
function my_acf_show_admin($show) {
	// provide a list of usernames who can edit custom field definitions here
	$admins = array( 
		'master'
	);

	// get the current user
	$current_user = wp_get_current_user();

	return (in_array($current_user->user_login, $admins));
}

// 5. Create options page
if( function_exists('acf_add_options_page') ) {
	$page = acf_add_options_page(array(
		'page_title' 	=> 'Global Elements',
		'menu_title' 	=> 'Global',
		'menu_slug' 	=> 'global-elements',
		'capability' 	=> 'edit_posts',
		'position' 		=> 40,
		'redirect' 		=> false
	));
}


// 6. Making dashboard icons
function add_menu_icons_styles2(){
?>

<style>
#adminmenu #menu-posts-gallery div.wp-menu-image:before { content: "\f306"; }
#adminmenu .toplevel_page_global-elements div.wp-menu-image:before { content: "\f319"; }
</style>

<?php
}
add_action( 'admin_head', 'add_menu_icons_styles2' );

?>