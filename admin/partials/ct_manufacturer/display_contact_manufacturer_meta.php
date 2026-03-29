<?php

$arrMeta = array();
$arrMeta = get_post_meta($post->ID);
$text_domain = SB_ENQUIRY_TEXT_DOMAIN;

?><div class="">
	<table class="form-table">
		
		<tr class="form-field form-required">
			<th scope="row">
				<label for=""><?php _e( 'Enquiry Status :', $text_domain);?></label>
			</th>
			<td>
				<label for="pending">
					<input type="radio" name="inquiry_status" id="pending" onclick="showRejectNote()" title="Pending" value="pending" <?php print($arrMeta['inquiry_status'][0]=='pending' ? 'checked' : '' );?>>
				Pending</label>
				<label for="approve">
					<input type="radio" name="inquiry_status" id="approve" onclick="showRejectNote()" title="Approve" value="approve" <?php print($arrMeta['inquiry_status'][0]=='approve' ? 'checked' : '' );?>>
				Approve</label>
				<label for="reject">
					<input type="radio" name="inquiry_status" id="reject" onclick="showRejectNote()" title="Reject" value="reject" <?php print($arrMeta['inquiry_status'][0]=='reject' ? 'checked' : '' );?>>
				Reject</label>
			</td>
		</tr>
		<tr class=" rejectnote form-field form-required" style="display:<?php  print($arrMeta['inquiry_status'][0]=='reject' ? 'table-row' : 'none' );?>" >
			<th scope="row">
				<label for="rejectnote"><?php _e( 'Reject Note :', $text_domain);?></label>
			
			</th>
			<td>
				<textarea name="rejectnote"  id="rejectnote" rows="5" cols="40"><?php print (!empty($arrMeta['rejectnote'][0]) ? esc_html($arrMeta['rejectnote'][0]) : '');?></textarea>
				
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="en_title"><?php _e( 'Title :', $text_domain);?></label>
			
			</th>
			<td>
				<input type="text" name="title" readonly id="en_title" class="input-text" value="<?php print( !empty($arrMeta['title'][0]) ? esc_html($arrMeta['title'][0]) : '');?>" />
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="first_name"><?php _e( 'First Name :', $text_domain);?></label>
			
			</th>
			<td>
				<input type="text" name="first_name" readonly id="first_name" class="input-text" value="<?php print( !empty($arrMeta['first_name'][0]) ? esc_html($arrMeta['first_name'][0]) : '');?>" />
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="last_name"><?php _e( 'Last Name :', $text_domain);?></label>
			
			</th>
			<td>
				<input type="text" name="last_name" readonly class="input-text" id="last_name" value="<?php print( !empty($arrMeta['last_name'][0]) ? esc_html($arrMeta['last_name'][0]) : '');?>">
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="email"><?php _e( 'Email :', $text_domain);?></label>
			
			</th>
			<td>
				<input type ="text" name="email" readonly class="input-text" id="email" title="Email" value="<?php print (!empty($arrMeta['email'][0]) ? esc_html($arrMeta['email'][0]) : '');?>">
				
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="tel"><?php _e( 'Tel :', $text_domain);?></label>
			
			</th>
			<td>
				<input type ="text" name="tel" readonly class="input-text" id="tel" title="Tel" value="<?php print (!empty($arrMeta['tel'][0]) ? $arrMeta['tel'][0] : '');?>">
				
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="fax"><?php _e( 'Fax :', $text_domain);?></label>
			
			</th>
			<td>
				<input type ="text" name="fax" readonly  class="input-text" id="fax" title="Fax" value="<?php print (!empty($arrMeta['fax'][0]) ? $arrMeta['fax'][0] : '');?>">
				
			</td>
		</tr>
		<tr class="form-field form-required">
			<th scope="row">
				<label for="message"><?php _e( 'Message :', $text_domain);?></label>
			
			</th>
			<td>
				<textarea name="message" class="input-text" id="message" readonly rows="5" cols="40"><?php print (!empty($arrMeta['message'][0]) ? esc_html($arrMeta['message'][0]) : '');?></textarea>
				
			</td>
		</tr>
	</table>
</div>
<script>
// show hide content for related to radio button
	function showRejectNote(){
	
		var viewType = jQuery('input[name="inquiry_status"]:checked').val();
		
		if(viewType == 'reject' ){
			
			jQuery('.rejectnote').css("display",'table-row');    
		}
		else{
			
			jQuery('.rejectnote').css("display",'none');
		}
	}
	
jQuery('#title').attr("readonly","true");
//jQuery('#publish').css("display","none");
jQuery('.input-text').css('background-color' , '#fff'); // change the background color
</script>
