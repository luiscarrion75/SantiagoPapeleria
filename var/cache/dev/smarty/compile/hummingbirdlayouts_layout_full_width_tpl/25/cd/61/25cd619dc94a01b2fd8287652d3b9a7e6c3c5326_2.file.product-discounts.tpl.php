<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:46:28
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\product-discounts.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910d37487d361_28726156',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '25cd619dc94a01b2fd8287652d3b9a7e6c3c5326' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\product-discounts.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910d37487d361_28726156 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<section class="product__discounts js-product-discounts">
  <?php if ($_smarty_tpl->tpl_vars['product']->value['quantity_discounts']) {?>
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19393222786910d37484b921_44039250', 'product_discount_table');
?>

  <?php }?>
</section>
<?php }
/* {block 'product_discount_table'} */
class Block_19393222786910d37484b921_44039250 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_discount_table' => 
  array (
    0 => 'Block_19393222786910d37484b921_44039250',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <table class="table product__discounts__table w-100 mb-3 text-center">
        <thead>
          <tr>
            <th><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Quantity','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</th>
            <th><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['configuration']->value['quantity_discount']['label']), ENT_QUOTES, 'UTF-8');?>
</th>
            <th><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'You Save','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</th>
          </tr>
        </thead>

        <tbody>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['quantity_discounts'], 'quantity_discount', false, NULL, 'quantity_discounts', array (
));
$_smarty_tpl->tpl_vars['quantity_discount']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['quantity_discount']->value) {
$_smarty_tpl->tpl_vars['quantity_discount']->do_else = false;
?>
            <tr data-discount-type="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['reduction_type']), ENT_QUOTES, 'UTF-8');?>
" data-discount="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['real_value']), ENT_QUOTES, 'UTF-8');?>
" data-discount-quantity="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['quantity']), ENT_QUOTES, 'UTF-8');?>
">
              <td><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['quantity']), ENT_QUOTES, 'UTF-8');?>
</td>
              <td><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['discount']), ENT_QUOTES, 'UTF-8');?>
</td>
              <td><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['quantity_discount']->value['save']), ENT_QUOTES, 'UTF-8');?>
</td>
            </tr>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
      </table>
    <?php
}
}
/* {/block 'product_discount_table'} */
}
