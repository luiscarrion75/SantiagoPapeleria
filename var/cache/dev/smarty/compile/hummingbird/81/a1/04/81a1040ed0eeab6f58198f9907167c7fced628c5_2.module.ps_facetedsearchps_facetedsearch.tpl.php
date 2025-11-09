<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:46
  from 'module:ps_facetedsearchps_facetedsearch.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c31e95b8e7_62344513',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '81a1040ed0eeab6f58198f9907167c7fced628c5' => 
    array (
      0 => 'module:ps_facetedsearchps_facetedsearch.tpl',
      1 => 1762624260,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c31e95b8e7_62344513 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_facetedsearch/ps_facetedsearch.tpl -->
<?php if ((isset($_smarty_tpl->tpl_vars['listing']->value['rendered_facets'])) && !empty($_smarty_tpl->tpl_vars['listing']->value['rendered_facets'])) {?>
  <div id="search_filters_wrapper" class="d-none d-md-block left-block">
    <div id="_desktop_faceted">
      <?php echo $_smarty_tpl->tpl_vars['listing']->value['rendered_facets'];?>

    </div>
  </div>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvas-faceted" aria-labelledby="faceted-offcanvas-label">
    <div class="offcanvas-header">
      <p class="h5 offcanvas-title" id="faceted-offcanvas-label"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Filter By','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
</p>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div id="_mobile_faceted"></div>
    </div>
  </div>
<?php }?>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_facetedsearch/ps_facetedsearch.tpl --><?php }
}
