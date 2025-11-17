<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Account Planning
Module URI: https://codecanyon.net/item/account-planning-module-for-perfex-crm/26406165
Description: Strategic account planning through a customer-centric approach to identifying priority accounts, capturing and analysing critical information, developing a strategy to expand and grow existing customer relationships.
Version: 1.0.0
Requires at least: 2.3.*
Author: Themesic Interactive
Author URI: https://codecanyon.net/user/themesic/portfolio
*/

define('ACCOUNTPLANNING_MODULE', 'accountplanning');
define('ACCOUNT_PLANNING_ATTACHMENTS_FOLDER', module_dir_path(ACCOUNTPLANNING_MODULE, 'uploads/'));
require_once __DIR__.'/vendor/autoload.php';
modules\accountplanning\core\Apiinit::the_da_vinci_code(ACCOUNTPLANNING_MODULE);
modules\accountplanning\core\Apiinit::ease_of_mind(ACCOUNTPLANNING_MODULE);

hooks()->add_action('admin_init', 'accountplanning_module_init_menu_items');
hooks()->add_action('task_related_to_select', 'add_option_task_related_to');
hooks()->add_action('admin_init', 'accountplanning_permissions');
hooks()->add_action('app_admin_head', 'accountplanning_add_head_components');
hooks()->add_action('app_admin_footer', 'accountplanning_add_footer_components');

hooks()->add_filter('get_upload_path_by_type', 'add_upload_path_accountplanning', 10, 2);
hooks()->add_filter('before_add_task', 'before_add_task', 10, 2);
hooks()->add_filter('after_add_task', 'after_add_task', 10, 2);
hooks()->add_filter('task_status_changed', 'task_status_changed', 10, 2);

/**
* Load the module helper
*/
$CI = &get_instance();
$CI->load->helper(ACCOUNTPLANNING_MODULE . '/accountplanning');

/**
* Register activation module hook
*/
register_activation_hook(ACCOUNTPLANNING_MODULE, 'accountplanning_module_activation_hook');

/**
* Functions of the module
*/
function accountplanning_add_head_components(){
    if (get_option('accountplanning_enabled') == '1') {
        $CI = &get_instance();
		
		$loaddepdendencies = $_SERVER['REQUEST_URI'];
		
		if ( strpos($loaddepdendencies,'accountplanning/new_account') !== false && strpos($loaddepdendencies,'?') == false ) {
			echo '<script src="' . base_url('modules/accountplanning/assets/js/handsontable.full.min.js') . '"></script>';
			echo '<link href="' . base_url('modules/accountplanning/assets/css/handsontable.full.min.css') .'"  rel="stylesheet" type="text/css" />';
		}
		
		
		if ( strpos($loaddepdendencies,'accountplanning/view/') !== false && strpos($loaddepdendencies,'?') == false ) {
			echo '<script src="' . base_url('modules/accountplanning/assets/js/handsontable.full.min.js') . '"></script>';
			echo '<link href="' . base_url('modules/accountplanning/assets/css/handsontable.full.min.css') .'"  rel="stylesheet" type="text/css" />';
		}

		
		if (strpos($loaddepdendencies,'?group=due_diligence') !== false) {
			echo '<script src="' . base_url('modules/accountplanning/assets/js/handsontable.full.min.js') . '"></script>';
			echo '<link href="' . base_url('modules/accountplanning/assets/css/handsontable.full.min.css') .'"  rel="stylesheet" type="text/css" />';
		}
		
		
		if (strpos($loaddepdendencies,'?group=service_ability_offering') !== false) {
			echo '<script src="' . base_url('modules/accountplanning/assets/js/handsontable.full.min.js') . '"></script>';
			echo '<link href="' . base_url('modules/accountplanning/assets/css/handsontable.full.min.css') .'"  rel="stylesheet" type="text/css" />';
		}		
		
		
		if (strpos($loaddepdendencies,'?group=planning') !== false) {
			echo '<script src="' . base_url('modules/accountplanning/assets/js/handsontable.full.min.js') . '"></script>';
			echo '<link href="' . base_url('modules/accountplanning/assets/css/handsontable.full.min.css') .'"  rel="stylesheet" type="text/css" />';
		}
		
		
        echo '<link href="' . base_url('modules/accountplanning/assets/css/accountplanning.css') .'"  rel="stylesheet" type="text/css" />';
		echo '
				<style>
				th.sorting_disabled.sorting_asc:after {
					display: none !important;
				}
				</style>
			 ';

    }
}

function accountplanning_add_footer_components(){

		$loaddepdendencies = $_SERVER['REQUEST_URI'];

		
		if ( strpos($loaddepdendencies,'accountplanning/view/') !== false && strpos($loaddepdendencies,'?') == false ) {
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/chosen.jquery.js') . '"></script>';
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/handsontable-chosen-editor.js') . '"></script>';
		}
		
		if ( strpos($loaddepdendencies,'?group=planning') !== false) {
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/chosen.jquery.js') . '"></script>';
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/handsontable-chosen-editor.js') . '"></script>';
		}

		if (strpos($loaddepdendencies,'?group=service_ability_offering') !== false) {
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/chosen.jquery.js') . '"></script>';
			echo '<script src="' . base_url('modules/accountplanning/assets/plugins/handsontable/handsontable-chosen-editor.js') . '"></script>';
		}		
			
}


function accountplanning_module_activation_hook()
{
    $CI = &get_instance();
    require_once(__DIR__ . '/install.php');
}

function accountplanning_relation_values($values, $relation)
{
    if ($values['type'] == 'accountplanning') {
        if (is_array($relation)) {
            $values['id']   = $relation['id'];
            $values['name'] = $relation['subject'];
        } else {
            $values['id']   = $relation->id;
            $values['name'] = $relation->subject;
        }
        $values['link'] = admin_url('accountplanning/view/' . $values['id']);
    }

    return $values;
}

function accountplanning_relation_data($data, $type, $rel_id, $q)
{
    $CI = &get_instance();
    $CI->load->model(ACCOUNTPLANNING_MODULE.'/accountplanning_model');
    if ($type == 'accountplanning') {
        if ($rel_id != '') {
            $data = $CI->accountplanning_model->get($rel_id);
        } else {
            $search = $CI->accountplanning_model->_search_accountplanning($q);
            $data   = $search['result'];
        }
    }
    return $data;
}

function add_option_task_related_to($rel_type)
{
    $selected = '';
    if($rel_type == 'accountplanning'){
        $selected = 'selected';
    }
    echo "<option value='accountplanning' ".$selected.">". _l('accountplanning')."</option>";
}

function add_upload_path_accountplanning($path, $type)
{
    if($type == 'accountplanning'){
        $path = ACCOUNT_PLANNING_ATTACHMENTS_FOLDER;
    }

    return $path;
}

function before_add_task($data) {
    $CI = &get_instance();

    $accountplanning_to_task = false;

    if (isset($data['accountplanning_to_task'])) {
        $accountplanning_to_task = true;
        unset($data['accountplanning_to_task']);
		}

    $account_task_id = false;

    if (isset($data['account_task_id'])) {
        $account_task_id = $data['account_task_id'];

        unset($data['account_task_id']);
    }

    if($accountplanning_to_task){
        $data_new = [];
        $data_new['account_task_id'] = $account_task_id;
        $CI->session->set_userdata($data_new);
    }

    return $data;
}

function after_add_task($insert_id)
{   
    $CI = &get_instance();
    $account_task_id = $CI->session->userdata("account_task_id");
    if((isset($account_task_id)) && $account_task_id != ''){
        $CI->session->unset_userdata("account_task_id");

        $CI->db->where('id', $account_task_id);
        $CI->db->update(db_prefix() . 'accountplanning_task',['convert_to_task' => $insert_id]);
    }
}

function task_form_hidden(){
    $CI = &get_instance();
     if($CI->input->get('accountplanning_to_task')) {
            echo form_hidden('accountplanning_to_task');
      }
      if($CI->input->get('account_task_id')) {
        echo form_hidden('account_task_id', $CI->input->get('account_task_id'));
      };
}

function task_status_changed($data){
    if($data['status'] == 5){
        $CI = &get_instance();

        $CI->db->where('convert_to_task', $data['task_id']);
        $CI->db->update(db_prefix() . 'accountplanning_task', [
            'status' => 'Complete',
        ]);
    }
}


/**
* Register language files
*/
register_language_files(ACCOUNTPLANNING_MODULE, [ACCOUNTPLANNING_MODULE]);

/**
 * Init project_roadmap module menu items in setup in admin_init hook
 * @return null
 */
function accountplanning_module_init_menu_items()
{
    if (has_permission('accountplanning', '', 'view')) {
        $CI = &get_instance();      
        $CI->app_menu->add_sidebar_menu_item('accountplanning', [
                'name'     => _l('als_accountplanning'),
                'href'     => admin_url('accountplanning'),
                'position' => 30,
                'icon'     => 'fa fa-address-book',
        ]);
    }
}

function accountplanning_permissions()
{
    $capabilities = [];

    $capabilities['capabilities'] = [
            'view'   => _l('permission_view') . '(' . _l('permission_global') . ')',
            'create' => _l('permission_create'),
            'edit' => _l('permission_edit'),
            'delete' => _l('permission_delete'),
    ];

    register_staff_capabilities('accountplanning', $capabilities, _l('accountplanning'));
}

hooks()->add_action('app_init', ACCOUNTPLANNING_MODULE.'_actLib');
function accountplanning_actLib()
{
    $CI = &get_instance();
    $CI->load->library(ACCOUNTPLANNING_MODULE.'/Accountplanning_aeiou');
    $envato_res = $CI->accountplanning_aeiou->validatePurchase(ACCOUNTPLANNING_MODULE);
    if (!$envato_res) {
        set_alert('danger', 'One of your modules failed its verification and got deactivated. Please reactivate or contact support.');
    }
}

hooks()->add_action('pre_activate_module', ACCOUNTPLANNING_MODULE.'_sidecheck');
function accountplanning_sidecheck($module_name)
{
    if (ACCOUNTPLANNING_MODULE == $module_name['system_name']) {
        modules\accountplanning\core\Apiinit::activate($module_name);
    }
}

hooks()->add_action('pre_deactivate_module', ACCOUNTPLANNING_MODULE.'_deregister');
function accountplanning_deregister($module_name)
{
    if (ACCOUNTPLANNING_MODULE == $module_name['system_name']) {
        delete_option(ACCOUNTPLANNING_MODULE.'_verification_id');
        delete_option(ACCOUNTPLANNING_MODULE.'_last_verification');
        delete_option(ACCOUNTPLANNING_MODULE.'_product_token');
        delete_option(ACCOUNTPLANNING_MODULE.'_heartbeat');
    }
}
