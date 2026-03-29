<?php

if(!is_admin()){
	return;
}
if(empty($_POST)){
	return;
}

if(!isset($_POST['inquiry_status'])) return;

$cpt_name 	= 'enquiry_products';
// Check the user's permissions.
if ( isset( $_POST['post_type'] ) && $cpt_name == $_POST['post_type'] ) {

	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

} else {

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

}

/******************************************* Mail Template End ******************************/
if(isset($_POST['inquiry_status'])){
	
	if($_POST['inquiry_status'] == 'reject'){
		
		update_post_meta( $post_id, 'inquiry_status',$_POST['inquiry_status'] );
		update_post_meta( $post_id, 'rejectnote',$_POST['rejectnote'] );
	}
	else{
		
		update_post_meta( $post_id, 'inquiry_status',$_POST['inquiry_status'] );
		update_post_meta( $post_id, 'rejectnote','' );
	}
}

/*************************************** Mail Template Start *****************************************/
if(isset($_POST['exhibitorTitle']) && !empty($_POST['exhibitorTitle'][0])){
	
	// Mail goes to exhibitor when status is approved
	if(isset($_POST['inquiry_status']) && $_POST['inquiry_status'] == 'approve'){
		
		/* Send enquiry mail to exhibitor from here */
		if(class_exists('vsz_contact_exhibitor_email_class')){
			$objClass = new vsz_contact_exhibitor_email_class();
			$arrParam = $objClass->prepare_email_template_fields_exhibitor($post_id);
			$res = $objClass->send_approval_enquiry_to_exhibitor($arrParam);
		}
	}
	// Mail goes to inquiry person when status is reject
	else if(isset($_POST['inquiry_status']) &&  $_POST['inquiry_status'] == 'reject'){

		/************************************** Mail  Template for inquiry person *******************************/
		/* Send enquiry mail to exhibitor from here */
		if(class_exists('vsz_contact_exhibitor_email_class')){
			$objClass = new vsz_contact_exhibitor_email_class();
			$arrParam = $objClass->prepare_email_template_fields_exhibitor($post_id);
			$res = $objClass->send_cancel_enquiry_to_user($arrParam);
		}
	}
}
	

