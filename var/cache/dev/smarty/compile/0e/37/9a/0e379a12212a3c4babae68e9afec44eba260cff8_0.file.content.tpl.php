<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:33:03
  from 'C:\xampp\htdocs\prestashop\admin-dev\themes\default\template\content.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c23fdf58d0_29001129',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0e379a12212a3c4babae68e9afec44eba260cff8' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\admin-dev\\themes\\default\\template\\content.tpl',
      1 => 1762624182,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c23fdf58d0_29001129 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="ajax_confirmation" class="alert alert-success hide"></div>
<div id="ajaxBox" style="display:none"></div>
<div id="content-message-box"></div>

<?php if ((isset($_smarty_tpl->tpl_vars['content']->value))) {?>
	<?php echo $_smarty_tpl->tpl_vars['content']->value;?>

<?php }
}
}
