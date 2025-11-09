<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:35:39
  from 'module:ps_featuredproductsviewstemplateshookps_featuredproducts.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c2db40a2c5_66583742',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fa6cc378d2942c8857b89d6bca728048c0caeedd' => 
    array (
      0 => 'module:ps_featuredproductsviewstemplateshookps_featuredproducts.tpl',
      1 => 1762624259,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
    'file:components/section-title.tpl' => 1,
    'file:catalog/_partials/productlist.tpl' => 1,
  ),
),false)) {
function content_6910c2db40a2c5_66583742 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->compiled->nocache_hash = '13638220656910c2db405ef5_17614314';
?>
<!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_featuredproducts/views/templates/hook/ps_featuredproducts.tpl --><section class="featured-products">
  <div class="container">
    <?php ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Popular Products','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );
$_prefixVariable1 = ob_get_clean();
$_smarty_tpl->_subTemplateRender('file:components/section-title.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, $_smarty_tpl->cache_lifetime, array('title'=>$_prefixVariable1), 0, false);
?>
    <?php $_smarty_tpl->_subTemplateRender('file:catalog/_partials/productlist.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 9999, $_smarty_tpl->cache_lifetime, array('products'=>$_smarty_tpl->tpl_vars['products']->value,'productClass'=>'col-12 col-xs-6 col-lg-4 col-xl-3'), 0, false);
?>
  </div>

  <div class="featured-products-footer text-center">
    <a class="all-product-link btn btn-outline-primary btn-with-icon" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['allProductsLink']->value), ENT_QUOTES, 'UTF-8');?>
">
      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'All products','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>

      <i class="material-icons rtl-flip" aria-hidden="true">&#xE315;</i>
    </a>
  </div>
</section>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_featuredproducts/views/templates/hook/ps_featuredproducts.tpl --><?php }
}
