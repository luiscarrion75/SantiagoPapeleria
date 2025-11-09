<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:03:08
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\category-footer.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910bb3cd7b044_77284976',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '31e6ea0dd4563d22d2ce5f5c764f80568af6e791' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\category-footer.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910bb3cd7b044_77284976 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="js-product-list-footer">
    <?php if (!empty($_smarty_tpl->tpl_vars['category']->value['additional_description']) && $_smarty_tpl->tpl_vars['listing']->value['pagination']['items_shown_from'] == 1) {?>
      <?php echo $_smarty_tpl->tpl_vars['category']->value['additional_description'];?>

    <?php }?>
</div>
<?php }
}
