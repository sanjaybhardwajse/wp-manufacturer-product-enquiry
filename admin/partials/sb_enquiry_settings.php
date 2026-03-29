<?php
// Exit if accessed directly
if(!defined( 'ABSPATH' ) ) {
	exit;
}

if(isset($_GET['tab'])) {
	$active_tab = sanitize_text_field($_GET['tab']);
}
else{
	$active_tab = 'general_settings';
}
$curr_url = menu_page_url('general_settings',false);

//enqueue CSS and JS file here 
wp_enqueue_style("vsz_bootstrapmin_admin_css");
wp_enqueue_style("vsz_exhibitor_admin_css");
wp_enqueue_script("vsz_exhibitor_admin_js");
wp_enqueue_media();

$arr_menu_tab = array(
					'general_settings' => 'General',
					'product_enq_mail_templates' => 'Manufacturer Product Enquiry',
				);
if(!empty($arr_menu_tab)){
	?><div class="vsz-custom-setting">
		<div class="wrap">
			<h1>Settings</h1>
			<div class="vsz_guest_events_displayMessage"></div>
			<div class="tab clearfix"><?php
				foreach($arr_menu_tab as $tabKey => $tabName){
					$tabUrl = $curr_url.'&tab='.$tabKey;
					$activeClass = '';
					if($active_tab == $tabKey){
						$activeClass = 'active';
					}
					print '<a href="'.$tabUrl.'" class="tablinks '.$activeClass.'">'.ucfirst(esc_html($tabName)).'</a>';	
				}
			?></div><?php
			foreach($arr_menu_tab as $tabKey => $tabName){
				$activeClass = '';
				if($active_tab == $tabKey){
					$activeClass = 'active';
					print '<div id="'. $tabKey.'" class="tabcontent custom-settings-'.$tabKey.' '.$activeClass.'">';
						$fileName = "sb_".$tabKey.".php";
						$file_dir_path =   plugin_dir_path(__FILE__).'settings/'.$fileName;
						if(file_exists($file_dir_path)){
							require_once($file_dir_path);
						}
					print '</div>';
				}
			}
		?></div>
	</div><?php
}

?><script>
jQuery(document).ready(function(){
	jQuery(".vsz-custom-setting .tabcontent").hide();
	var activeTab = '<?php echo $active_tab; ?>';
	jQuery("#"+activeTab).show();

	jQuery(".wrap").on("click",".notice-dismiss",function(){
		jQuery(this).parent("#message").remove();
	});

});
</script>