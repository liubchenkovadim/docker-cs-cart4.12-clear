<?php /* Smarty version Smarty-3.1.21, created on 2025-09-10 18:11:30
         compiled from "/var/www/html/design/backend/templates/addons/vendor_debt_payout/hooks/index/alert_block.override.tpl" */ ?>
<?php /*%%SmartyHeaderCode:213563661068c19522887fc9-82021183%%*/if(!defined('SMARTY_DIR')) exit('no direct access allowed');
$_valid = $_smarty_tpl->decodeProperties(array (
  'file_dependency' => 
  array (
    '0f0e76f716a6f32337fda4c72c00798eafec009c' => 
    array (
      0 => '/var/www/html/design/backend/templates/addons/vendor_debt_payout/hooks/index/alert_block.override.tpl',
      1 => 1616559142,
      2 => 'tygh',
    ),
  ),
  'nocache_hash' => '213563661068c19522887fc9-82021183',
  'function' => 
  array (
  ),
  'variables' => 
  array (
    'dashboard_alert' => 0,
    'is_block_alert' => 0,
  ),
  'has_nocache_code' => false,
  'version' => 'Smarty-3.1.21',
  'unifunc' => 'content_68c1952288cbe5_29724348',
),false); /*/%%SmartyHeaderCode%%*/?>
<?php if ($_valid && !is_callable('content_68c1952288cbe5_29724348')) {function content_68c1952288cbe5_29724348($_smarty_tpl) {?><?php if ($_smarty_tpl->tpl_vars['dashboard_alert']->value) {?>
    <div class="alert alert-block <?php if ($_smarty_tpl->tpl_vars['is_block_alert']->value) {?>alert-error debt-notification<?php }?>">
        <div class="debt-notification__text">
            <?php echo $_smarty_tpl->tpl_vars['dashboard_alert']->value;?>

        </div>
    </div>
<?php }?><?php }} ?>
