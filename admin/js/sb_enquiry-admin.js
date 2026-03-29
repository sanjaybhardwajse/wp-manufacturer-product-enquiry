(function( $ ) {
	'use strict';

	/**
	 * All of the code for your admin-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */

})( jQuery );

jQuery(document).ready(function($){
	
	jQuery("#sb_enquiry_gs_form").submit(function(){

		var addHtml = "";

		var sb_enquiry_email_address = jQuery("#sb_enquiry_email_address").val();
		var sb_enquiry_email_color = jQuery("#sb_enquiry_email_color").val();
		var sb_enquiry_email_font_color = jQuery("#sb_enquiry_email_font_color").val();
		var sb_enquiry_place_holder_image_id = jQuery("#sb_enquiry_place_holder_image_id").val();
		var sb_enquiry_email_template_banner_id = jQuery("#sb_enquiry_email_template_banner_id").val();
		
		if(sb_enquiry_email_address == ""){

			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please add email address.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_email_address").focus();
			return false;
		}
		else  if(!validateEmail($("#sb_enquiry_email_address").val())){
			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please add valid email address.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_email_address").focus();
			return false;
		}
		
		
		if(sb_enquiry_email_color == ""){

			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please select email template color.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_email_color").focus();
			return false;
		}
		
		if(sb_enquiry_email_font_color == ""){

			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please select email template font color.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_email_font_color").focus();
			return false;
		}
			
		if(sb_enquiry_place_holder_image_id == ""){

			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please select place holder image.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_place_holder_image_id").focus();
			return false;
		}
		
		if(sb_enquiry_email_template_banner_id == ""){

			addHtml = '<div id="message" class="error notice notice-error is-dismissible">'+
						'<p>'+
						'Please select email template banner image.'+
						'</p>'+
						'<button class="notice-dismiss" type="button">'+
							'<span class="screen-reader-text">Dismiss this notice.</span>'+
						'</button>'+
					"</div>";
			jQuery(".vsz_guest_events_displayMessage").html(addHtml);
			jQuery("#sb_enquiry_email_template_banner_id").focus();
			return false;
		}
		

	});
	
	
	//email template screen related validation 
	//when pressing submit button validating input required fields
	jQuery(".saveButtonToCall").click(function(){
		
		var emailRegx = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,10})+$/;  // email checking regex
		
		var buttonId = jQuery(this).attr("id");
		var prefix = jQuery("#"+buttonId).find(".typeToSave").val();
		
		jQuery("#"+prefix+"message").html('');
		
		// validating new user registration email template
		var newReg_fromEmail = jQuery("#"+prefix+"fromEmail").val();
		var newReg_toEmail = jQuery("#"+prefix+"toEmail").val();
		var newReg_subject = jQuery("#"+prefix+"subjectEmail").val();
		newReg_fromEmail = newReg_fromEmail.trim();
		newReg_toEmail = newReg_toEmail.trim();
		newReg_subject = newReg_subject.trim();
		var to_array = ['[M-MAIL]','[ADMIN-EMAIL]','[PERSON-E-MAIL]','[NOTIFICATION-E-MAIL]','[M-EMAIL]'];
		
		if(newReg_fromEmail == "" || newReg_fromEmail == undefined){
			//alert("Please type email from field");			// from email is blank
			jQuery("#"+prefix+"message").html('<div id="message" class="warning notice notice-error"><p>Please fill email field.</p></div>');
			jQuery("#"+prefix+"fromEmail").focus();
			return false;
		}
		else if(!to_array.includes(newReg_fromEmail)){
			if (!emailRegx.test(newReg_fromEmail)) {
				//alert("Please type valid from email");
				jQuery("#"+prefix+"message").html('<div id="message" class="warning notice notice-error"><p>Please fill valid email field.</p></div>');
				jQuery("#"+prefix+"fromEmail").focus();	// from email is invalid
				return false;
			}
		}	
		
		if(newReg_toEmail == "" || newReg_toEmail == undefined){			// to email is blank
			jQuery("#"+prefix+"message").html('<div id="message" class="warning notice notice-error"><p>Please type email to field</p></div>');
			jQuery("#"+prefix+"toEmail").focus();
			
			return false;
		}else if(!to_array.includes(newReg_toEmail)){
			
			var toArray = newReg_toEmail.split(",");			// to email can be multiple  so splitting it
			var i;
			for(i=0;i<toArray.length;i++){
				var email = toArray[i].trim();
				if( !to_array.includes(email) && !emailRegx.test(email)){				// to email is invalid 
					jQuery("#"+prefix+"message").html('<div id="message" class="warning notice notice-error"><p>Please type valid to email</p></div>');
					jQuery("#"+prefix+"toEmail").focus();
					return false;
				}
			}
		}
		if(newReg_subject == "" || newReg_subject == undefined){					// subject is blank
			//alert("Please type email subject");
			jQuery("#"+prefix+"message").html('<div id="message" class="warning notice notice-error"><p>Please fill email subject.</p></div>');
			jQuery("#"+prefix+"subjectEmail").focus();
			return false;
		}
	});
	
});


// Add wp_media window related script
(function($) {
	$(function() {

						
		var cdt_media_frame
		
					// If the frame already exists, re-open it.
		if (cdt_media_frame) {
			cdt_media_frame.open();
			return;
		}
		//var set_to_doc_id = 5; 
		//Add Image Related script
		$(document).on('click', '#sbimageuploadbutton', function(e) {
			$this = $(this);
			
			cdt_media_frame = wp.media.frames.cdt_media_frame = wp.media({
				className: 'media-frame cdt_media_frame',
				frame: 'post',
				multiple: false,
				library : { type : 'image' }, 
			});
			//pd_media_frame.uploader.options.uploader['params']['allowed_type'] = 'validimage';	
			
			cdt_media_frame.on('insert', function() {
				var attachment = cdt_media_frame.state().get('selection').first().toJSON();
				if ('image' == attachment.type && 'undefined' != typeof attachment.sizes) {
					file_url = attachment.sizes.full.url;
					
					if ('undefined' != typeof attachment.sizes.thumbnail) {
						file_url = attachment.sizes.thumbnail.url;
					}
					file_url = '<img src="' + file_url + '" style="max-width:100px;"/>';
				}
				else {
					alert("Please Select Image only.");
					return;
				}
				$this.hide();
				jQuery(".image_input").find('.remove').show();
				jQuery(".image_input").find('.remove').removeClass('hidden');
				jQuery(".image_input").find('.image_value').val(attachment.id);
				jQuery(".image_input").find('.image_url').html(file_url);
			}); 

			cdt_media_frame.open();
			cdt_media_frame.content.mode('upload');
		});

		$(document).on('click', '.image_input .media.button.remove', function() {
			jQuery(".image_input").find('.image_url').html('');
			jQuery(".image_input").find('.image_value').val('');
			jQuery(".image_input").find('.add').show();
			$(this).hide();
		});

	 });
})(jQuery);

// Add wp_media window related script for email banner template 
(function($) {
	$(function() {

						
		var ex_banner_media_frame
		
					// If the frame already exists, re-open it.
		if (ex_banner_media_frame) {
			ex_banner_media_frame.open();
			return;
		}
		//var set_to_doc_id = 5; 
		//Add Image Related script
		$(document).on('click', '#banner_immage_upload_button', function(e) {
			$this = $(this);
			
			ex_banner_media_frame = wp.media.frames.ex_banner_media_frame = wp.media({
				className: 'media-frame ex_banner_media_frame',
				frame: 'post',
				multiple: false,
				library : { type : 'image' }, 
			});
			//pd_media_frame.uploader.options.uploader['params']['allowed_type'] = 'validimage';	
			
			ex_banner_media_frame.on('insert', function() {
				var attachment = ex_banner_media_frame.state().get('selection').first().toJSON();
				if ('image' == attachment.type && 'undefined' != typeof attachment.sizes) {
					file_url = attachment.sizes.full.url;
					
					if ('undefined' != typeof attachment.sizes.thumbnail) {
						file_url = attachment.sizes.thumbnail.url;
					}
					file_url = '<img src="' + file_url + '" style="max-width:100px;"/>';
				}
				else {
					alert("Please Select Image only.");
					return;
				}
				$this.hide();
				jQuery(".banner_image_input").find('.remove').show();
				jQuery(".banner_image_input").find('.remove').removeClass('hidden');
				jQuery(".banner_image_input").find('.image_value').val(attachment.id);
				jQuery(".banner_image_input").find('.image_url').html(file_url);
			}); 

			ex_banner_media_frame.open();
			ex_banner_media_frame.content.mode('upload');
		});

		$(document).on('click', '.banner_image_input .media.button.remove', function() {
			jQuery(".banner_image_input").find('.image_url').html('');
			jQuery(".banner_image_input").find('.image_value').val('');
			jQuery(".banner_image_input").find('.add').show();
			$(this).hide();
		});

	 });
})(jQuery);



function validateEmail(email){
	var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,10}|[0-9]{1,3})(\]?)$/;
	return expr.test(email);
}
