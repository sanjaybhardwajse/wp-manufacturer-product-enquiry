<?php

// Save process
if(isset($_POST['sb_ge_gs_save_btn'])){

	$err_message_gs = "";
	//Check all page related validation here

	$sb_enquiry_email_address = isset($_POST['sb_enquiry_email_address']) ? $_POST['sb_enquiry_email_address'] : get_option('admin_email');
	if(empty($sb_enquiry_email_address)){
		$err_message_gs = "Please add email template email address.";
	}

	
	$sb_enquiry_email_color = isset($_POST['sb_enquiry_email_color']) ? $_POST['sb_enquiry_email_color'] : "";
	if(empty($sb_enquiry_email_color)){
		$err_message_gs = "Please select email template color.";
	}
	
	$sb_enquiry_email_font_color = isset($_POST['sb_enquiry_email_font_color']) ? $_POST['sb_enquiry_email_font_color'] : "";
	if(empty($sb_enquiry_email_font_color)){
		$err_message_gs = "Please select email template font color.";
	}

	$sb_enquiry_place_holder_image_id = isset($_POST['sb_enquiry_place_holder_image_id']) ? $_POST['sb_enquiry_place_holder_image_id'] : "";
	if(empty($sb_enquiry_place_holder_image_id)){
		$err_message_gs = "Please select place holder image.";
	}

	$sb_enquiry_email_template_banner_id = isset($_POST['sb_enquiry_email_template_banner_id']) ? $_POST['sb_enquiry_email_template_banner_id'] : "";
	if(empty($sb_enquiry_email_template_banner_id)){
		$err_message_gs = "Please select email template logo image.";
	}
	
	
	//Check any error message exist or not
	if(empty($err_message_gs)){

		update_option('sb_enquiry_email_address',$sb_enquiry_email_address);
		update_option('sb_enquiry_email_color',$sb_enquiry_email_color);
		update_option('sb_enquiry_email_font_color',$sb_enquiry_email_font_color);
		update_option('sb_enquiry_place_holder_image_id',$sb_enquiry_place_holder_image_id);
		update_option('sb_enquiry_email_template_banner_id',$sb_enquiry_email_template_banner_id);
		//Set success message
		$success_message_gs = "Updated successfully.";
	}

}


// Getting initial parameters
$sb_enquiry_email_color = get_option('sb_enquiry_email_color');
$sb_enquiry_email_font_color = get_option('sb_enquiry_email_font_color');
$sb_enquiry_email_address = !empty(get_option('sb_enquiry_email_address')) ? get_option('sb_enquiry_email_address') :  get_option('admin_email');
$sb_enquiry_place_holder_image_id = get_option('sb_enquiry_place_holder_image_id');
$sb_enquiry_email_template_banner_id = get_option('sb_enquiry_email_template_banner_id');

$text_domain = SB_ENQUIRY_TEXT_DOMAIN;
?><div class="display_msg"><?php
	if(isset($success_message_gs) && !empty($success_message_gs)){
		?><div id="message" class="updated notice notice-success is-dismissible">
			<p><?php echo $success_message_gs; ?></p>
			<button class="notice-dismiss" type="button">
				<span class="screen-reader-text"><?php _e('Dismiss this notice.',$text_domain);?></span>
			</button>
		</div><?php
	}
	if(isset($err_message_gs) && !empty($err_message_gs)){
		?><div id="message" class="error notice notice-error is-dismissible">
			<p><?php echo $err_message_gs; ?></p>
			<button class="notice-dismiss" type="button">
				<span class="screen-reader-text"><?php _e('Dismiss this notice.',$text_domain);?></span>
			</button>
		</div><?php
	}
?></div>
<form method="POST" id="sb_enquiry_gs_form" class="form-horizontal general-screen">
	<div class="vsz-content setting-content currency-content form-table">
		
		
		<div class="section-wrap">
			<div class="form-group">
				<div class="col-sm-2">
					<label for="sb_enquiry_email_address"><?php _e('For Display Email In  Email Template*',$text_domain);?></label>
				</div>
				<div class="col-sm-5">
					<input type="text" class="form-control" name="sb_enquiry_email_address" id="sb_enquiry_email_address" value="<?php print $sb_enquiry_email_address;?>">
				</div>
			</div>
			<div class="form-group">
				<div class="col-sm-2">
					<label for="sb_enquiry_email_color"><?php _e('Email Template Section Color*',$text_domain);?></label>
				</div>
				<div class="col-sm-5">
					<input type="text" name="sb_enquiry_email_color" class="jscolor form-control" id="sb_enquiry_email_color" value="<?php echo $sb_enquiry_email_color;?>" />
				</div>
			</div>
			<div class="form-group">
				<div class="col-sm-2">
					<label for="sb_enquiry_email_font_color"><?php _e('Email Template Table Heading Color*',$text_domain);?></label>
				</div>
				<div class="col-sm-5">
					<input type="text" name="sb_enquiry_email_font_color" class="jscolor form-control" id="sb_enquiry_email_font_color" value="<?php echo $sb_enquiry_email_font_color;?>" />
				</div>
			</div>
		</div>
		<div class="section-wrap">
			<div class="section-title">
				<h3>Image</h3>
				<hr>
			</div>
			<div class="form-group">
				<div class="col-sm-2">
					<label for="sb_enquiry_place_holder_image_id"><?php _e('Place Holder Image*',$text_domain);?></label>
				</div>
				<div class="col-sm-5">
					<div class="image_input" id="image_inputs">
						<div class="image-div mrg10-B"><span class="image_url" ></span></div>
						<input type="button"  value="Add Image" id="sbimageuploadbutton" class="media add button button-primary">
						<input type="button" value="Remove" class="media button remove hidden button-primary">
						<input type="hidden" id="sb_enquiry_place_holder_image_id" value="" class="image_value" name="sb_enquiry_place_holder_image_id">
					</div>
				</div>
			</div>
			<div class="form-group">
				<div class="col-sm-2">
					<label for="sb_enquiry_email_template_banner_id"><?php _e('Email Template Logo Image*',$text_domain);?></label>
				</div>
				<div class="col-sm-5">
					<div class="banner_image_input" id="image_inputs">
						<div class="image-div mrg10-B"><span class="image_url" ></span></div>
						<input type="button"  value="Add Image" id="banner_immage_upload_button" class="media add button button-primary">
						<input type="button" value="Remove" class="media button remove hidden button-primary">
						<input type="hidden" id="sb_enquiry_email_template_banner_id" value="" class="image_value" name="sb_enquiry_email_template_banner_id">
					</div>
				</div>
			</div>
		</div>
		<div class="form-group">
			<div class="col-sm-2"></div>
			<div class="col-sm-10">
				<div class="submit">
					<input type="submit" class="button-primary sb_ge_gs_save_btn" value="Save changes" name="sb_ge_gs_save_btn" id="sb_ge_gs_save_btn" />
				</div>
			</div>
		</div>
	</div>
</form><?php
if(!empty($sb_enquiry_place_holder_image_id)){

	?><script>
		file_url = '<?php echo wp_get_attachment_image($sb_enquiry_place_holder_image_id,'thumbnail');?>';
		id = '<?php echo $sb_enquiry_place_holder_image_id;?>';
		jQuery(".image_input").find('.add').hide();
		jQuery(".image_input").find('.remove').show();
		jQuery(".image_input").find('.remove').removeClass('hidden');
		jQuery(".image_input").find('.image_value').val(id);
		jQuery(".image_input").find('.image_url').html(file_url);
	</script><?php
}

if(!empty($sb_enquiry_email_template_banner_id)){

	?><script>
		file_url = '<?php echo wp_get_attachment_image($sb_enquiry_email_template_banner_id,'thumbnail');?>';
		id = '<?php echo $sb_enquiry_email_template_banner_id;?>';
		jQuery(".banner_image_input").find('.add').hide();
		jQuery(".banner_image_input").find('.remove').show();
		jQuery(".banner_image_input").find('.remove').removeClass('hidden');
		jQuery(".banner_image_input").find('.image_value').val(id);
		jQuery(".banner_image_input").find('.image_url').html(file_url);
	</script><?php
}
