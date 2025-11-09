<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:00:34
  from 'C:\xampp\htdocs\prestashop\admin-dev\themes\default\template\helpers\tree\tree_toolbar.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c8b2603a76_18879098',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a6ce22b0db6f424973689543d7037003f4ab95e0' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\admin-dev\\themes\\default\\template\\helpers\\tree\\tree_toolbar.tpl',
      1 => 1762624183,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c8b2603a76_18879098 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="tree-actions pull-right">
	<?php if ((isset($_smarty_tpl->tpl_vars['actions']->value))) {?>
	<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['actions']->value, 'action');
$_smarty_tpl->tpl_vars['action']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['action']->value) {
$_smarty_tpl->tpl_vars['action']->do_else = false;
?>
		<?php echo $_smarty_tpl->tpl_vars['action']->value->render();?>

	<?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
	<?php }?>
</div>
<?php }
}
