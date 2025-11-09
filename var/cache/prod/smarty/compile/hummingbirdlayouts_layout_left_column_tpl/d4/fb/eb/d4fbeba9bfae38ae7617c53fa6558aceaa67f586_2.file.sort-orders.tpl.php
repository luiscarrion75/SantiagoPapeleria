<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:03:08
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\sort-orders.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910bb3c6f5ae9_20838773',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd4fbeba9bfae38ae7617c53fa6558aceaa67f586' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\sort-orders.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910bb3c6f5ae9_20838773 (Smarty_Internal_Template $_smarty_tpl) {
?>
<p class="d-none d-md-block sort-by m-0 me-3"><i class="material-icons" aria-hidden="true">sort</i><span class="align-middle"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Sort by:','d'=>'Shop.Theme.Global'),$_smarty_tpl ) );?>
</span></p>

<div class="products-sort-order flex-grow-1 flex-grow-md-0 dropdown me-2 me-md-0">
  <button
    class="btn py-2 pe-3 select-title"
    rel="nofollow"
    data-bs-toggle="dropdown"
    aria-haspopup="true"
    aria-expanded="false">
    <?php if ($_smarty_tpl->tpl_vars['listing']->value['sort_selected']) {
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['listing']->value['sort_selected']), ENT_QUOTES, 'UTF-8');
} else {
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Choose','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );
}?>
    <i class="material-icons ms-2">expand_more</i>
  </button>

  <div class="dropdown-menu dropdown-menu-start">
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['listing']->value['sort_orders'], 'sort_order');
$_smarty_tpl->tpl_vars['sort_order']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['sort_order']->value) {
$_smarty_tpl->tpl_vars['sort_order']->do_else = false;
?>
      <a
        rel="nofollow"
        href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['sort_order']->value['url']), ENT_QUOTES, 'UTF-8');?>
"
        class="dropdown-item select-list <?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'classnames' ][ 0 ], array( array('current'=>$_smarty_tpl->tpl_vars['sort_order']->value['current'],'js-search-link'=>true) ))), ENT_QUOTES, 'UTF-8');?>
"
      >
        <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['sort_order']->value['label']), ENT_QUOTES, 'UTF-8');?>

      </a>
    <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
  </div>
</div>
<?php }
}
