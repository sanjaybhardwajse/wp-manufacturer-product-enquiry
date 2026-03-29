<?php

$public_error_message = '';
$public_success_message = '';

//Save Email templates value from here
/*//////////////////////////////////		New Mail Template Submit		/////////////////////////////////////*/
if(isset($_POST['user_submit'])){
	
	//get type field value
	$type = isset($_POST['typeToSave']) ? sanitize_text_field($_POST['typeToSave']) : "";
	$toEmail = isset($_POST[$type.'toEmail']) ? sanitize_text_field($_POST[$type.'toEmail']) : "";
	$errorFlag = true;

	//check all require fields validation
	if(empty($toEmail)){
		$public_error_message	= "You have left to email field empty";
		$errorFlag = false;
	}

	$subjectEmail = isset($_POST[$type.'subjectEmail']) ? sanitize_text_field($_POST[$type.'subjectEmail']) : "";
	if(empty($subjectEmail)){
		$public_error_message = "You have left subject field empty";
		$errorFlag = false;
	}

	//Get all other fields information
	$fromName = isset($_POST[$type.'fromName']) ? sanitize_text_field($_POST[$type.'fromName']) : "";
	$fromEmail = isset($_POST[$type.'fromEmail']) ? sanitize_text_field($_POST[$type.'fromEmail']) : "";
	$contentTypeCheckbox = isset($_POST[$type.'contentTypeCheckbox']) ? sanitize_text_field($_POST[$type.'contentTypeCheckbox']) : "";
	$inactive = isset($_POST[$type.'inactive']) ? sanitize_text_field($_POST[$type.'inactive']) : "";
	$messageBody = isset($_POST[$type.'messageBody']) ? trim($_POST[$type.'messageBody']) : "";

	//Check any field have error or not
	if($errorFlag){

		//Save 	all fields value in option table
		update_option($type."toEmail",$toEmail);
		update_option($type."subjectEmail",$subjectEmail);
		update_option($type."fromName",$fromName);
		update_option($type."fromEmail",$fromEmail);
		update_option($type."contentTypeCheckbox",$contentTypeCheckbox);
		update_option($type."inactive",$inactive);
		update_option($type."messageBody",$messageBody);

		//Set success message
		$public_success_message = "Data saved successfully.";
	}
}//close save if


if(isset($public_error_message) && !empty($public_error_message)){
	echo '<div id="message" class="warning notice notice-warning is-dismissible"><p>'.$public_error_message.'</p></div>';
}
if(isset($public_success_message ) && !empty($public_success_message)){
	echo '<div id="message" class="updated notice notice-update is-dismissible"><p>'.$public_success_message.'</p></div>';
}

?>
<!-- Page html structure starts here  -->
<div>
	<div class="wrap vsz-custom-email email-setting">
		<h3>Email Templates</h3>
		<div class="">
			<div id="variable" class="">
				<div class="postbox-info">
					<div class="inside">
						<div class="giveInfo">
							- This is an informative window.<br>
							- Here the templates will be using dynamic values which are listed below.<br>
							- These dynamic values will be replaced with runtime values when action performs.<br>
							- You can use them in the template content.<br>
							- <span style="color:red">Setup one by one email template and save it, otherwise you will lost content.</span><br>
						</div>
						<table class="data-table" width="100%" cellspacing="0" cellpadding="0" border="0">
							<tbody>
								<tr>
									<th colspan="2">Dynamic Values Given As :</th>
								</tr>
								<tr>
									<td width="25%">[M-NAME]</td>
									<td>Manufacturer name</td>
								</tr>
								<tr>
									<td width="25%">[M-EMAIL]</td>
									<td>Manufacturer email address</td>
								</tr>
								<tr>
									<td width="25%">[C-NAME]</td>
									<td>Manufacturer company name</td>
								</tr>
								<tr>
									<td width="25%">[PERSON-NAME]</td>
									<td>Enquiry person name</td>
								</tr>
								<tr>
									<td>[PERSON-E-MAIL]</td>
									<td>Enquiry person email address</td>
								</tr>
								<tr>
									<td>[APPROVAL-LINK]</td>
									<td>Enquiry approval back office link</td>
								</tr>
								<tr>
									<td>[STATUS]</td>
									<td>Enquiry status</td>
								</tr>
								<tr>
									<td>[ENQUIRY-DETAILS]</td>
									<td>Enquiry details</td>
								</tr>
								<tr>
									<td>[REJECT-NOTE]</td>
									<td>Reject note</td>
								</tr>
								<tr>
									<td>[DISPLAY-E-MAIL]</td>
									<td>Display email in mail template, which is set on general setting screen</td>
								</tr>
								<tr>
									<td>[SITE-LOGO-URL]</td>
									<td>Display website logo URL in mail template, which is set on general setting screen</td>
								</tr>
								<tr>
									<td>[SITENAME]</td>
									<td>Your Site Name</td>
								</tr>
								<tr>
									<td>[SHOW-NAME]</td>
									<td>Your enquiry show name</td>
								</tr>
								<tr>
									<td>[SITE-LINK]</td>
									<td>Your Site Link</td>
								</tr>
								<tr>
									<td>[ADMIN-EMAIL]</td>
									<td>Admin email</td>
								</tr>
								<tr>
									<td>[TEMPLATE-SECTION-COLOR]</td>
									<td>Set section color in mail template, which is set on general setting screen</td>
								</tr>
								<tr>
									<td>[ROW-HEADING-COLOR]</td>
									<td>Set table row heading color in mail template, which is set on general setting screen</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div id="register" class="tablist <?php print !empty($current_tab) && strpos($current_tab,'app_users_nur') !== false ? 'tablist-active' : ''; ?>"><?php
			$arr_mail_templates = array('sb_manufacturer_enquiry_nmu_' => 'Enquiry Notification Mail (User)','sb_manufacturer_enquiry_nma_' => 'Enquiry Notification Mail (Admin)','sb_manufacturer_enquiry_ama_' => 'Enquiry Approval Mail (Manufacturer)','sb_manufacturer_enquiry_cmu_' => 'Enquiry Cancel Mail (User)');

			if(!empty($arr_mail_templates)){
				foreach($arr_mail_templates as $mail_slug => $mail_name){
					?><div class="tabTitle">
						<span class="sunHeadingForTemplate"><?php _e($mail_name,SB_ENQUIRY_TEXT_DOMAIN)?></span>
					</div>
					<div class="template-box">
						<div class="templateDiv" >
							<span class="vsz_users_nrbu_message"><?php
								$type = $mail_slug;
								//display java script error message from here
								print '<div id="'.$type.'message"></div>';
								$inactive = stripslashes(get_option($type."inactive"));
								$toEmail = stripslashes(get_option($type."toEmail"));
								$subjectEmail = stripslashes(get_option($type."subjectEmail"));
								$fromName = stripslashes(get_option($type."fromName"));
								$fromEmail = stripslashes(get_option($type."fromEmail"));
								$contentTypeCheckbox = stripslashes(get_option($type."contentTypeCheckbox"));
								$messageBody = stripslashes(get_option($type."messageBody"));
								$messageBody = stripslashes(wp_unslash($messageBody));

								$form_name = $type.'form';
							?></span>
							<form method="POST" name="<?php print $form_name;?>" id="<?php print $form_name;?>" class="form-horizontal">
								<div class="form-group">
									<div class="col-sm-2"></div>
									<div class="col-sm-10">
										<div class="displayCheckboxCell">
											<label>
												<input type="checkbox" name="<?php echo $type; ?>inactive" id="<?php echo $type; ?>inactive" value="Y" <?php if($inactive == 'Y'){ echo 'checked'; } ?> />
												Inactive email
											</label>
										</div>
									</div>
								</div>
								<input type="hidden" value="<?php echo $type; ?>" name="typeToSave" class="typeToSave" />
								<div class="form-group">
									<div class="col-sm-2">From</div>
									<div class="col-sm-5">
										<input type="text" name="<?php echo $type; ?>fromName" id="<?php echo $type; ?>fromName" class="mailTemplate_textboxes form-control" placeholder="Name" value="<?php echo $fromName; ?>" />
									</div>
									<div class="col-sm-5">
										<input type="text" name="<?php echo $type; ?>fromEmail" id="<?php echo $type; ?>fromEmail" class="mailTemplate_textboxes form-control" placeholder="Email" value="<?php echo $fromEmail; ?>" />
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-2">To*</div>
									<div class="col-sm-10">
										<input type="text" name="<?php echo $type; ?>toEmail" id="<?php echo $type; ?>toEmail" class="mailTemplate_textboxes form-control" placeholder="Email" value="<?php echo $toEmail; ?>" />
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-2">Subject*</div>
									<div class="col-sm-10">
										<input type="text" name="<?php echo $type; ?>subjectEmail" id="<?php echo $type; ?>subjectEmail" class="mailTemplate_textboxes form-control" placeholder="Subject" value="<?php echo $subjectEmail; ?>" />
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-2"></div>
									<div class="col-sm-10">
										<label>
											<input type="checkbox" name="<?php echo $type; ?>contentTypeCheckbox" id="<?php echo $type; ?>contentTypeCheckbox" value="html" <?php if($contentTypeCheckbox == 'html'){ echo 'checked'; } ?> />
											Use HTML content type
										</label>
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-2">Message Body</div>
									<div class="col-sm-10">
										<textarea name="<?php echo $type; ?>messageBody" id="<?php echo $type; ?>messageBody form-control" rows="8" class="maiulTemplate_messageBody" placeholder="Message Body"><?php echo $messageBody; ?></textarea>
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-2"></div>
									<div class="col-sm-10">
										<input type="submit" name="user_submit" value="Save" id="<?php print $form_name;?>" class="button button-primary saveButtonToCall" />
									</div>
								</div>
							</form>
						</div>
					</div><?php
				}//close foreach
			}//close if

		?></div>
	</div>
</div>
