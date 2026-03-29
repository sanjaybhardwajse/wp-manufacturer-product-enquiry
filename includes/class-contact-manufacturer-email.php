<?php
///////// class for email sending for every action
if(!class_exists('sb_contact_manufacturer_email_class')){
	class sb_contact_manufacturer_email_class
	{
		
		/* manufacturer Enquiry mail template define from here */
		/////// sending email to user and admin when enquiry is registered and under confirmation
		function send_manufacturer_enquiry_to_user_and_admin($parameters){

			$ret = '';
			////////////// sending mail to user
			$type= "sb_manufacturer_enquiry_nmu_";
			$inactive = get_option($type.'inactive',true);
			if($inactive === true || $inactive != "Y"){									// If set to "Y" than email is inactive so no need to send email
				$fromName = stripslashes(get_option($type.'fromName',true));
				$fromEmail = get_option($type.'fromEmail',true);
				$contentTypeCheckbox = get_option($type.'contentTypeCheckbox',true);
				$subjectEmail = stripslashes(get_option($type.'subjectEmail',true));
				$toEmail = get_option($type.'toEmail',true);
				$messageBody = stripslashes(get_option($type.'messageBody',true));

				/// Return if from email or to email is empty
				if(empty($fromEmail)){
					return;
				}
				if(empty($toEmail)){
					return;
				}

				$fromName = $this->replaceForManufacturer($fromName,$parameters);
				$fromEmail = $this->replaceForManufacturer($fromEmail,$parameters);
				$subjectEmail = $this->replaceForManufacturer($subjectEmail,$parameters);
				$toEmail = $this->replaceForManufacturer($toEmail,$parameters);
				$messageBody = $this->replaceForManufacturer($messageBody,$parameters);

				$mainPara = array(  'fromName' => $fromName,
									'fromEmail' => $fromEmail,
									'toEmail' => $toEmail,
									'subjectEmail' => $subjectEmail,
									'contentTypeCheckbox' => $contentTypeCheckbox,
									'messageBody' => $messageBody  );
				$res =  $this->sendManufacturerMail($mainPara);
			}

			/////////////// sending mail to admin
			$type = "sb_manufacturer_enquiry_nma_";
			$inactive = get_option($type.'inactive',true);
			if($inactive === true || $inactive != "Y"){									// If set to "Y" than email is inactive so no need to send email
				$fromName = stripslashes(get_option($type.'fromName',true));
				$fromEmail = get_option($type.'fromEmail',true);
				$contentTypeCheckbox = get_option($type.'contentTypeCheckbox',true);
				$subjectEmail = stripslashes(get_option($type.'subjectEmail',true));
				$toEmail = get_option($type.'toEmail',true);
				$messageBody = stripslashes(get_option($type.'messageBody',true));

				/// Return if from email or to email is empty
				if(empty($fromEmail)){
					return;
				}
				if(empty($toEmail)){
					return;
				}

				$fromName = $this->replaceForManufacturer($fromName,$parameters);
				$fromEmail = $this->replaceForManufacturer($fromEmail,$parameters);
				$subjectEmail = $this->replaceForManufacturer($subjectEmail,$parameters);
				$toEmail = $this->replaceForManufacturer($toEmail,$parameters);
				$messageBody = $this->replaceForManufacturer($messageBody,$parameters);

				$mainPara = array(  'fromName' => $fromName,
									'fromEmail' => $fromEmail,
									'toEmail' => $toEmail,
									'subjectEmail' => $subjectEmail,
									'contentTypeCheckbox' => $contentTypeCheckbox,
									'messageBody' => $messageBody  );
				return $this->sendManufacturerMail($mainPara);

			}
			else{
				return true;
			}
		}
		
		
		/////// sending email to manufacturer, for approval enquiry by admin
		function send_approval_enquiry_to_manufacturer($parameters){

			$ret = '';
			////////////// sending mail to manufacturer
			$type= "sb_manufacturer_enquiry_ama_";
			$inactive = get_option($type.'inactive',true);
			if($inactive === true || $inactive != "Y"){									// If set to "Y" than email is inactive so no need to send email
				$fromName = stripslashes(get_option($type.'fromName',true));
				$fromEmail = get_option($type.'fromEmail',true);
				$contentTypeCheckbox = get_option($type.'contentTypeCheckbox',true);
				$subjectEmail = stripslashes(get_option($type.'subjectEmail',true));
				$toEmail = get_option($type.'toEmail',true);
				$messageBody = stripslashes(get_option($type.'messageBody',true));

				/// Return if from email or to email is empty
				if(empty($fromEmail)){
					return;
				}
				if(empty($toEmail)){
					return;
				}

				$fromName = $this->replaceForManufacturer($fromName,$parameters);
				$fromEmail = $this->replaceForManufacturer($fromEmail,$parameters);
				$subjectEmail = $this->replaceForManufacturer($subjectEmail,$parameters);
				$toEmail = $this->replaceForManufacturer($toEmail,$parameters);
				$messageBody = $this->replaceForManufacturer($messageBody,$parameters);
				$mainPara = array(  'fromName' => $fromName,
									'fromEmail' => $fromEmail,
									'toEmail' => $toEmail,
									'subjectEmail' => $subjectEmail,
									'contentTypeCheckbox' => $contentTypeCheckbox,
									'messageBody' => $messageBody  );

				$res =  $this->sendManufacturerMail($mainPara);
				return $res;
			}
			else{
				return true;
			}
		}
		
		
		/////// sending email to user, for cancel enquiry by admin
		function send_cancel_enquiry_to_user($parameters){

			$ret = '';
			////////////// sending mail to user
			$type= "sb_manufacturer_enquiry_cmu_";
			$inactive = get_option($type.'inactive',true);
			if($inactive === true || $inactive != "Y"){									// If set to "Y" than email is inactive so no need to send email
				$fromName = stripslashes(get_option($type.'fromName',true));
				$fromEmail = get_option($type.'fromEmail',true);
				$contentTypeCheckbox = get_option($type.'contentTypeCheckbox',true);
				$subjectEmail = stripslashes(get_option($type.'subjectEmail',true));
				$toEmail = get_option($type.'toEmail',true);
				$messageBody = stripslashes(get_option($type.'messageBody',true));

				/// Return if from email or to email is empty
				if(empty($fromEmail)){
					return;
				}
				if(empty($toEmail)){
					return;
				}

				$fromName = $this->replaceForManufacturer($fromName,$parameters);
				$fromEmail = $this->replaceForManufacturer($fromEmail,$parameters);
				$subjectEmail = $this->replaceForManufacturer($subjectEmail,$parameters);
				$toEmail = $this->replaceForManufacturer($toEmail,$parameters);
				$messageBody = $this->replaceForManufacturer($messageBody,$parameters);
				$mainPara = array(  'fromName' => $fromName,
									'fromEmail' => $fromEmail,
									'toEmail' => $toEmail,
									'subjectEmail' => $subjectEmail,
									'contentTypeCheckbox' => $contentTypeCheckbox,
									'messageBody' => $messageBody  );

				$res =  $this->sendManufacturerMail($mainPara);
				return $res;
			}
			else{
				return true;
			}
		}
		
		//////// sending mail function
		function sendManufacturerMail($mainPara){

			$fromName = $mainPara['fromName'];
			$fromEmail = $mainPara['fromEmail'];
			$toEmail = $mainPara['toEmail'];
			$subjectEmail = $mainPara['subjectEmail'];
			$contentTypeCheckbox = $mainPara['contentTypeCheckbox'];
			$messageBody = ($mainPara['messageBody']);

			// set content-type for send proper HTML template

			if($contentTypeCheckbox == "html"){
				add_filter( 'wp_mail_content_type', function( $content_type ) {
					return 'text/html';
				});
			}

			if($subjectEmail == ""){
				$subjectEmail = "Manufacturer Information";
			}
			if($messageBody == ""){
				$messageBody = "";
			}

			if(empty($fromName)){
				$fromName = get_bloginfo();
			}
			if(empty($fromEmail)){
				$fromEmail = get_option('admin_email');
			}

			$headers = 'From:'.$fromName.' <'.$fromEmail.'>'."\r\n";

			$return = wp_mail( $toEmail, $subjectEmail, $messageBody, $headers );

			// Reset content-type to avoid conflicts
			if($contentTypeCheckbox == "html"){
				remove_filter( 'wp_mail_content_type', function( $content_type ) {
					return 'text/html';
				});
			}
			remove_filter( 'wp_mail_content_type', function( $content_type ) {
				return 'text/html';
			});
			return $return;
		}
		
		
		

		//////////// This function is to replace constants for user regarding emails
		function replaceForManufacturer($data,$parameters){

			$data = str_replace("[M-NAME]",$parameters['m_first_name'],$data);
			$data = str_replace("[M-EMAIL]",$parameters['m_email'],$data);
			$data = str_replace("[C-NAME]",$parameters['companyname'],$data);
			$data = str_replace("[PERSON-NAME]",$parameters['person_name'],$data);
			$data = str_replace("[PERSON-E-MAIL]",$parameters['email'],$data);
			$data = str_replace("[REJECT-NOTE]",$parameters['reject_note'],$data);
			$data = str_replace("[DISPLAY-E-MAIL]",get_option('sb_enquiry_email_address'),$data);
			$data = str_replace("[TEMPLATE-SECTION-COLOR]",'#'.get_option('sb_enquiry_email_color'),$data);
			$data = str_replace("[ROW-HEADING-COLOR]",'#'.get_option('sb_enquiry_email_font_color'),$data);
			$data = str_replace("[STATUS]",$parameters['status'],$data);
			$data = str_replace("[SITENAME]",get_bloginfo( 'name' ),$data);
			$data = str_replace("[ADMIN-EMAIL]",get_option('admin_email'),$data);
			$data = str_replace("[SITE-LINK]",site_url(),$data);
			
			//Set customer information
			if(strpos($data,'[ENQUIRY-DETAILS]') !== false){
				$data = str_replace("[ENQUIRY-DETAILS]",$this->get_manufacturer_enquiry_info($parameters),$data);
			}
			
			//Set customer information
			if(strpos($data,'[APPROVAL-LINK]') !== false){
				$html = '<a href="'.esc_url($parameters['edit_url']).'" title="Click Here">Click Here</a>';
				$data = str_replace("[APPROVAL-LINK]",$html,$data);
			}
			
			
			//Set website logo link information
			if(strpos($data,'[SITE-LOGO-URL]') !== false){
				//get request logo URL from option table
				$logo_img_url = wp_get_attachment_image_src(get_option('sb_enquiry_email_template_banner_id'));
				if(!empty($logo_img_url)){
					$data = str_replace("[SITE-LOGO-URL]",$logo_img_url[0] ,$data);	
				}
			}
			
			return $data;
		}
	
		//Set enquiry related user information in mail templates
		function get_manufacturer_enquiry_info($parameters){
			$html = '';
			$sectionColor = '#'.get_option('sb_enquiry_email_color');
			$rowColor = '#'.get_option('sb_enquiry_email_font_color');
			$arr_customer = array('title','first_name','last_name','email','tel','fax','companyname','message','inquiry_status');
			if(isset($parameters['enquiry_details']) && !empty($parameters['enquiry_details'])){
				$enquiry_details = $parameters['enquiry_details'];
				$html .= '<table cellpadding="10" cellspacing="0" width="100%" border="0">
							<tr style="background-color:'.$sectionColor.';">
								<td colspan="2" style="color: #fff; font-size: 16px; padding:13px 10px; text-transform: uppercase; font-weight:bold;">Enquiry Details</td>
							</tr>';
				foreach($enquiry_details as $key => $val){
					if(!empty($arr_customer) && in_array($key,$arr_customer)){
						if(!empty($val)){
							if($key == "title"){
								$keyText = "Title";
							}
							else if($key == "first_name"){
								$keyText = "First Name";
							}
							else if($key == "last_name"){
								$keyText = "Last Name";
							}
							else if($key == "email"){
								$keyText = "Email";
							}
							else if($key == "tel"){
								$keyText = "Phone Number";
							}
							else if($key == "fax"){
								$keyText = "Fax Number";
							}
							else if($key == "companyname"){
								$keyText = "Company Name";
							}
							else if($key == "message"){
								$keyText = "Message";
							}
							else if($key == "inquiry_status"){
								$keyText = "Status";
							}
							
							$html .= '<tr>
								<td width="33%" style="border-left:1px #444 solid; border-bottom:1px #444 solid; font-size:14px;font-weight:bold;color:'.$rowColor.';">'.$keyText.':</td>
								<td style="border-left:1px #444 solid; border-bottom:1px #444 solid; border-right:1px #444 solid; font-size:14px; color:#000;">'.$val.'</td>
							</tr>';
						}
					}
				}
				$html .= '</table>';
			}
			return $html;
		}
		
		//Get exhibitor details from here 
		/**** This function is prepare field for email
			@@ PARAMS:
				- id => enquiry Id
		*/
		function prepare_email_template_fields_manufacturer($enquiry_id){

			if(empty($enquiry_id)){
				return false;
			}

			// Initialize params array
			$params = array();

			global $wpdb;
			//Get room booking related information here
			$arrMeta = get_post_meta($enquiry_id);

			//Get exhibitor details

			// For user detail parameters
			$arrExhibitor = ( isset($arrMeta['exhibitortitle']) && !empty($arrMeta['exhibitortitle'][0]) ) ? maybe_unserialize($arrMeta['exhibitortitle'][0]) : '';
			$exhibitorId = '';
			$arrExMeta = array();
			if(!empty($arrExhibitor) && isset($arrExhibitor[$enquiry_id][0])){
				$exhibitorId = $arrExhibitor[$enquiry_id][0];
				$arrExMeta = get_post_meta($exhibitorId);
			}
			
			$showName = '';
			$arrVenueCategory = get_the_terms($enquiry_id,'venue_category');
			if(!empty($arrVenueCategory)){
				foreach($arrVenueCategory as $objTerms){
					$showName = $objTerms->name;
					break;
				}
			}
			
			$title = ( isset($arrMeta['title']) && !empty($arrMeta['title'][0]) ) ? $arrMeta['title'][0] : '';
			$first_name = ( isset($arrMeta['first_name']) && !empty($arrMeta['first_name'][0]) ) ? $arrMeta['first_name'][0] : '';
			$last_name = ( isset($arrMeta['last_name']) && !empty($arrMeta['last_name'][0]) ) ? $arrMeta['last_name'][0] : '';
			$email = ( isset($arrMeta['email']) && !empty($arrMeta['email'][0]) ) ? $arrMeta['email'][0] : '';
			$tel = ( isset($arrMeta['tel']) && !empty($arrMeta['tel'][0]) ) ? $arrMeta['tel'][0] : '';
			$fax = ( isset($arrMeta['fax']) && !empty($arrMeta['fax'][0]) ) ? $arrMeta['fax'][0] : '';
			$message = ( isset($arrMeta['message']) && !empty($arrMeta['message'][0]) ) ? $arrMeta['message'][0] : '';
			$inquiry_status = ( isset($arrMeta['inquiry_status']) && !empty($arrMeta['inquiry_status'][0]) ) ? $arrMeta['inquiry_status'][0] : '';
			$rejectnote = ( isset($arrMeta['rejectnote']) && !empty($arrMeta['rejectnote'][0]) ) ? $arrMeta['rejectnote'][0] : '';
			//exhibitor company name
			$companyname = (!empty($arrExMeta) && isset($arrExMeta['companyname']) && !empty($arrExMeta['companyname'][0]) ) ? $arrExMeta['companyname'][0] : '';
			$firstname = (!empty($arrExMeta) && isset($arrExMeta['firstname']) && !empty($arrExMeta['firstname'][0]) ) ? $arrExMeta['firstname'][0] : '';
			$ex_email = (!empty($arrExMeta) && isset($arrExMeta['email']) && !empty($arrExMeta['email'][0]) ) ? $arrExMeta['email'][0] : '';
			
			
			/*For exhibitor detail section*/
			$params["enquiry_details"]["title"] = ucfirst($title);
			$params["enquiry_details"]["first_name"] = ucfirst($first_name);
			$params["enquiry_details"]["last_name"] = $last_name;
			$params["enquiry_details"]["email"] = $email;
			$params["enquiry_details"]["tel"] = $tel;
			$params["enquiry_details"]["fax"] = $fax;
			$params["enquiry_details"]["companyname"] = ucfirst($companyname);
			$params["enquiry_details"]["message"] = ucfirst(nl2br($message));
			$params["enquiry_details"]["inquiry_status"] = ucfirst($inquiry_status);
			
			

			$params ["m_first_name"] = ucfirst($firstname);
			$params ["m_email"] = $ex_email;
			$params ["companyname"] = ucfirst($companyname);
			$params ["person_name"] = trim(ucfirst($firstname.' '.$last_name));
			$params ["email"] = $email;
			$params ["reject_note"] = nl2br(ucfirst($rejectnote));
			$params ["status"] = ucfirst($inquiry_status);
			$params ["show_name"] = ucfirst($showName);
			//$params ["edit_url"] = get_edit_post_link($enquiry_id);
			$params ["edit_url"] = esc_url(admin_url().'post.php?post='.$enquiry_id.'&action=edit');
			
			return $params;
		}
	}//close class
}//close check class if