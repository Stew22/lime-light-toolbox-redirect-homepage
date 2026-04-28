<?php
/**
 * Plugin Name: Lime Light Role Redirects (One-Time)
 * Description: Redirect users based on role exactly once after login
 * Version: 1.7
 * Author: Domonique Dantu
 */

if (!defined('ABSPATH')) exit;

class LL_Role_Redirects {

private $option_name='ll_role_redirect_settings';

public function __construct(){
    add_action('admin_menu',[$this,'register_menu'],30);
    add_action('admin_init',[$this,'register_settings']);

    add_action('wp_login',[$this,'set_redirect_flag'],10,2);
    add_action('template_redirect',[$this,'maybe_redirect']);
}

public function register_menu(){
    add_submenu_page(
        'lime-light-toolbox',
        'Role Redirects',
        'Role Redirects',
        'manage_options',
        'll-role-redirects',
        [$this,'settings_page']
    );
}

public function register_settings(){
    register_setting('ll_role_redirect_group',$this->option_name);
}

public function settings_page(){
$roles=wp_roles()->roles;
$settings=get_option($this->option_name,[]);
?>
<div class="wrap">
<h1>Role Redirects</h1>
<form method="post" action="options.php">
<?php settings_fields('ll_role_redirect_group'); ?>
<table class="form-table">
<?php foreach($roles as $slug=>$role): ?>
<tr>
<th><?php echo esc_html($role['name']); ?></th>
<td>
<input type="text" name="<?php echo $this->option_name.'['.$slug.']'; ?>" value="<?php echo esc_attr($settings[$slug] ?? ''); ?>" class="regular-text" placeholder="/" >
</td>
</tr>
<?php endforeach; ?>
</table>
<?php submit_button(); ?>
</form>
</div>
<?php
}

public function set_redirect_flag($login,$user){
    update_user_meta($user->ID,'_ll_redirect_pending',1);
}

public function maybe_redirect(){
if(!is_user_logged_in() || is_admin()) return;
$user_id=get_current_user_id();
if(get_user_meta($user_id,'_ll_redirect_pending',true)){
$user=get_userdata($user_id);
$settings=get_option($this->option_name,[]);
$target=false;
foreach((array)$user->roles as $role){
if(!empty($settings[$role])){
$target=home_url('/'.ltrim($settings[$role],'/'));
break;
}
}
delete_user_meta($user_id,'_ll_redirect_pending');
if($target){ wp_safe_redirect($target); exit; }
}
}

}

new LL_Role_Redirects();