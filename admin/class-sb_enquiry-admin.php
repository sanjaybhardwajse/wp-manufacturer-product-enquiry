<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       sanjaybhardwaj490@gmail.com
 * @since      1.0.0
 *
 * @package    Sb_enquiry
 * @subpackage Sb_enquiry/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Sb_enquiry
 * @subpackage Sb_enquiry/admin
 * @author     Machniery <sanjaybhardwaj490@gmail.com>
 */
class Sb_enquiry_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Sb_enquiry_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Sb_enquiry_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

			
		wp_register_style( 'sb_enquiry_admin_css', plugin_dir_url( __FILE__ ) . 'css/sb_enquiry-admin.css', array(), $this->version, 'all' );
		wp_register_style( 'vsz_bootstrapmin_admin_css', plugin_dir_url( __FILE__ ) . 'css/bootstrap.min.css', array(), $this->version, 'all' );
	
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Sb_enquiry_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Sb_enquiry_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_register_script( 'sb_enquiry_admin_js', plugin_dir_url( __FILE__ ) . 'js/sb_enquiry-admin.js', array( 'jquery' ), $this->version, false );
		
		wp_register_script( 'sb_enquiry_jscolor_admin_js', plugin_dir_url( __FILE__ ) . 'js/jscolor.js', array( 'jquery' ), $this->version, false );
	
	}
	
	
	
	/************************************** Register custom post type Here**********************************/

	public function sb_manufacturer_enquiry_cpt(){

		/////////////// Register  CPT ////////////
		$arr_post_type = array('enquiry_products');
		$cap_type 	= 'post';
		$text_domain = SB_ENQUIRY_TEXT_DOMAIN;

		foreach($arr_post_type as $post_name){

			if($post_name == 'enquiry_products' ){
				$plural 	= 'Enquiry';
				$single 	= 'Enquiry';
				$cpt_name 	= 'enquiry_products';
			}
			

			// define labels for show in admin side
			$post_labels = array(
								'name'                  => __( $plural, $text_domain ),
								'singular_name'         => __( $single, $text_domain ),
								'add_new'               => __( "Add {$single}", $text_domain ),
								'add_new_item'          => __( "Add {$single}", $text_domain ),
								'edit_item'             =>  __( "Edit {$single}" , $text_domain ),
								'new_item'              => __( "New {$single}", $text_domain ),
								'all_items' 			=> __( $plural, $text_domain ),
								'view_item'             => __( "View {$single}", $text_domain ),
								'search_items'          => __( "Search {$plural}", $text_domain ),
								'not_found'             => __( "No {$plural} Found", $text_domain ),
								'not_found_in_trash'    => __( "No {$plural} Found in Trash", $text_domain ),
							);



			// define which arguments are passed in custom posts type and used.
			$post_args = array(
							'labels'                => $post_labels,
							'public'                => true,
							'show_ui'               => true,
							'show_in_nav_menus'		=> false,
							'publicly_queryable' 	=> false,
							'capability_type'       => 'post',
							'menu_icon'				=> 'dashicons-groups',
							'menu_position'			=> 26,
							'exclude_from_search' 	=> true,
							'hierarchical' 			=> false,
							'has_archive' 			=> false,
							'supports'              => array( 'title'),
							'query_var'				=> true,
							'show_in_menu'			=> true,
							'show_in_rest' 			=> true,
							'rewrite' 				=> array('slug' => 'exhibitor-list'),

						);
			//customize specific parameter from here
			if($post_name == 'enquiry_products'){
				$post_args['public']  = false;
				$post_args['publicly_queryable']  = false;
				$post_args['exclude_from_search']  = false;
				$post_args['map_meta_cap']  = true;
				$post_args['rewrite']  = false;
				//$post_args['show_in_menu']  = 'edit.php?post_type=exhibitor';
				$post_args['capabilities']  = array(
													'create_posts' => false, // Removes support for the "Add New" function ( use 'do_not_allow' instead of false for multisite set ups )
												);
			}
			

			// register custom post type
			register_post_type(strtolower( $cpt_name ),$post_args);

		}//close for each

		

	}//close register post type here

	//Add custom class in body tag with related plugin screen
	function sb_manufacturer_add_css_classes( $classes ){

		global $post_type;
		if( is_admin() && 'enquiry_products' == $post_type ){
			// Right: Add a leading space and a trailing space.
			$classes  .= apply_filters('sb_enquiry_add_plugin_class','sb-enquiry-products');
		}
		
		return $classes;
	}



	//display menu in admin menu for call
	public function sb_manufacturer_register_custom_menu_callback(){

		$cpt_name 	= 'enquiry_products';
		$text_domain = SB_ENQUIRY_TEXT_DOMAIN;

		//register sub menu for send mail from back office screen
		add_submenu_page(menu_page_url( 'mail-module' ), __('Mail Module',$text_domain), __('Send Mail',$text_domain), 'manage_options', 'mail-module',array($this,'sb_enquiry_admin_send_mail_callback') );

		//Add sub menu for Uzone settings
		add_submenu_page( 'edit.php?post_type=enquiry_products', __('Settings', $text_domain), __('Settings',$text_domain), 'manage_options', 'enquiry_settings',array($this,'sb_enquiry_settings') );

	}
	
	//manufactor to send password mail page
	public function sb_enquiry_admin_send_mail_callback(){
		
		
	}
	
	//define settings here 
	public function sb_enquiry_settings(){
		require_once(dirname(__FILE__) . '/partials/sb_enquiry_settings.php');
	}
	
	
	/****************************** Contact Manufacturers relatd functionality *********************/

	public function sb_enquiry_products_register_metabox_callback(){

		$cpt_name 	= 'enquiry_products';
		$text_domain = SB_ENQUIRY_TEXT_DOMAIN;
		
		
		//add other module related meta box
		add_meta_box(
		'contact_manufacturer_detail_display',__( 'Details', $text_domain),
		array($this,'sb_contact_manufacturer_detail_display_callback'),
		$cpt_name,'normal','high');
	}

	//which are display in exhibitor meta box define in this function
	public function sb_contact_manufacturer_detail_display_callback($post){
		require_once(dirname(__FILE__) . '/partials/ct_manufacturer/display_contact_manufacturer_meta.php');
	}


	// selected meta box value save with specific post in this function.
	public function sb_enquiry_products_save_meta_box_data_callback( $post_id, $post, $update){
		$cpt_name 	= 'enquiry_products';
		if(is_admin() && !empty($_POST) && $_POST['post_type'] == $cpt_name){
			require_once(dirname(__FILE__) . '/partials/ct_manufacturer/contact_manufacturer_save_meta_box_data.php');
		}
	}

	// Add custom columns in  listing table
	public function sb_enquiry_products_register_custom_column_callback($columns){


		if(isset($columns['date'])){
			unset($columns['date']);
		}

		$columns['email'] = __( 'Email' );
		$columns['exhibitor_name'] = __( 'Exhibitor' );
		$columns['current_status'] = __( 'Current Status' );
		$columns['date'] = __( 'Date');

		return $columns;
	}

	// Display custom table header value in table
	public function sb_enquiry_products_display_custom_columns_details_callback($column , $post_id){

		/* Get the post meta. */
		$arrMeta = get_post_meta($post_id);

		switch( $column ) {

			case 'email':


				print (!empty($arrMeta['email'][0]) ? $arrMeta['email'][0] :'' );
				break;

			case 'exhibitor_name':

				if(!empty($arrMeta['exhibitortitle'][0])){

					$arrExhibitor = maybe_unserialize( $arrMeta['exhibitortitle'][0]);
					if(!empty($arrExhibitor[$post_id][0])){
						$arrPost = get_post($arrExhibitor[$post_id][0]);
						print $arrPost->post_title;
					}
					else{
						print "-";
					}

				}

			break;
			case 'current_status':
				$status = (!empty($arrMeta['inquiry_status'][0]) ? $arrMeta['inquiry_status'][0] :'' );
				print '<a href="'.admin_url('post.php?post='.$post_id.'&action=edit').'">'.ucfirst($status).'</a>';
			break;

			/* Just break out of the switch statement for everything else. */
			default :
				break;
		}
	}

	// Give sorting link on list blocks listing table
	public function sb_enquiry_products_register_sortable_columns_callback($sortable_columns){

		$sortable_columns[ 'email' ] = 'Email';
		$sortable_columns[ 'title' ] = 'Title';
		$sortable_columns[ 'date' ] = 'Date';

		return $sortable_columns;

	}

	// Define for sorting  value when custom column sorting request
	public function sb_enquiry_products_sortable_columns_view_callback($vars){
		
		$cpt_name 	= 'enquiry_products';
	
		// For set when sorting request for Sortorder column
		if ( isset( $vars['orderby'] ) && 'Email' == $vars['orderby'] && $vars['post_type'] == $cpt_name ) {
			$sort = $vars['order'] == 'asc' ? 'asc' : 'desc';
			$vars = array_merge( $vars, array(
				'meta_key' => 'email',
				'orderby' => 'meta_value',
				'order'     => $sort,

			) );

		}

		if ( isset( $vars['orderby'] ) && 'Current Status' == $vars['orderby'] && $vars['post_type'] == $cpt_name ) {
			$sort = $vars['order'] == 'asc' ? 'asc' : 'desc';
			$vars = array_merge( $vars, array(
				'meta_key' => 'inquiry_status',
				'orderby' => 'meta_value',
				'order'     => $sort,

			) );

		}
		return $vars;
	}


	

}//close class 
