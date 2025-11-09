<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:53
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\product-add-to-cart.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c325824285_92994078',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7cbe63095760ec714281356943651ca3e0b15a98' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\product-add-to-cart.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:components/qty-input.tpl' => 1,
  ),
),false)) {
function content_6910c325824285_92994078 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<div class="product__add-to-cart product-add-to-cart js-product-add-to-cart">
  <?php if (!$_smarty_tpl->tpl_vars['configuration']->value['is_catalog']) {?>
    <div class="mb-3">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1046498846910c3257fc012_23571167', 'product_availability');
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16801170316910c325807524_99859116', 'product_delivery_times');
?>

    </div>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6042351706910c325817c41_60187892', 'product_quantity');
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1126711086910c325820cc1_38639737', 'product_minimal_quantity');
?>

  <?php }?>
</div>
<?php }
/* {block 'product_availability'} */
class Block_1046498846910c3257fc012_23571167 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_availability' => 
  array (
    0 => 'Block_1046498846910c3257fc012_23571167',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div id="product-availability" class="product-availability js-product-availability">
          <?php if ($_smarty_tpl->tpl_vars['product']->value['show_availability'] && $_smarty_tpl->tpl_vars['product']->value['availability_message']) {?>

                        <?php if ($_smarty_tpl->tpl_vars['product']->value['availability'] == 'in_stock') {?>
              <?php $_smarty_tpl->_assignInScope('availability_icon', 'E5CA');?>
              <?php $_smarty_tpl->_assignInScope('availability_color', 'success');?>
            <?php } elseif ($_smarty_tpl->tpl_vars['product']->value['availability'] == 'available') {?>
              <?php $_smarty_tpl->_assignInScope('availability_icon', 'E002');?>
              <?php $_smarty_tpl->_assignInScope('availability_color', 'warning');?>
            <?php } elseif ($_smarty_tpl->tpl_vars['product']->value['availability'] == 'last_remaining_items') {?>
              <?php $_smarty_tpl->_assignInScope('availability_icon', 'E002');?>
              <?php $_smarty_tpl->_assignInScope('availability_color', 'warning');?>
            <?php } else { ?>
              <?php $_smarty_tpl->_assignInScope('availability_icon', 'E14B');?>
              <?php $_smarty_tpl->_assignInScope('availability_color', 'danger');?>
            <?php }?>

                        <div class="alert alert-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['availability_color']->value), ENT_QUOTES, 'UTF-8');?>
" role="alert">
              <div class="d-flex">
                <div class="me-2">
                  <i class="material-icons rtl-no-flip">&#x<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['availability_icon']->value), ENT_QUOTES, 'UTF-8');?>
;</i>
                </div>
                <div>
                  <div><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['availability_message']), ENT_QUOTES, 'UTF-8');?>
</div>
                  <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['availability_submessage'])) {?>
                    <div class="mt-1"><small><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['availability_submessage']), ENT_QUOTES, 'UTF-8');?>
</small></div>
                  <?php }?>
                </div>
              </div>
            </div>
          <?php }?>
        </div>
      <?php
}
}
/* {/block 'product_availability'} */
/* {block 'product_delivery_times'} */
class Block_16801170316910c325807524_99859116 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_delivery_times' => 
  array (
    0 => 'Block_16801170316910c325807524_99859116',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <?php if ($_smarty_tpl->tpl_vars['product']->value['is_virtual'] == 0) {?>
          <?php if ($_smarty_tpl->tpl_vars['product']->value['additional_delivery_times'] == 1) {?>
            <?php if ($_smarty_tpl->tpl_vars['product']->value['delivery_information']) {?>
              <span class="product__delivery__information"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['delivery_information']), ENT_QUOTES, 'UTF-8');?>
</span>
            <?php }?>
          <?php } elseif ($_smarty_tpl->tpl_vars['product']->value['additional_delivery_times'] == 2) {?>
            <?php if ($_smarty_tpl->tpl_vars['product']->value['quantity'] > 0) {?>
              <span class="product__delivery__information"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['delivery_in_stock']), ENT_QUOTES, 'UTF-8');?>
</span>
                        <?php } elseif ($_smarty_tpl->tpl_vars['product']->value['quantity'] <= 0 && $_smarty_tpl->tpl_vars['product']->value['add_to_cart_url']) {?>
              <span class="product__delivery__information"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['delivery_out_stock']), ENT_QUOTES, 'UTF-8');?>
</span>
            <?php }?>
          <?php }?>
        <?php }?>
      <?php
}
}
/* {/block 'product_delivery_times'} */
/* {block 'product_quantity'} */
class Block_6042351706910c325817c41_60187892 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_quantity' => 
  array (
    0 => 'Block_6042351706910c325817c41_60187892',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <div class="row g-2">
        <div class="product-actions__quantity quantity-button js-quantity-button col-md-auto">
          <?php $_smarty_tpl->_subTemplateRender('file:components/qty-input.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('attributes'=>array("id"=>"quantity_wanted","class"=>"form-control js-quantity-wanted","value"=>((string)$_smarty_tpl->tpl_vars['product']->value['minimal_quantity']),"min"=>((string)$_smarty_tpl->tpl_vars['product']->value['minimal_quantity']))), 0, false);
?>
        </div>

        <div class="product-actions__button add col">
          <button
            class="btn btn-primary btn-with-icon add-to-cart"
            data-button-action="add-to-cart"
            type="submit"
            <?php if (!$_smarty_tpl->tpl_vars['product']->value['add_to_cart_url']) {?>
              disabled
            <?php }?>
         >
            <i class="material-icons me-1" aria-hidden="true">&#xE547;</i>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Add to cart','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

          </button>
        </div>

        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayProductActions','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl ) );?>

      </div>
    <?php
}
}
/* {/block 'product_quantity'} */
/* {block 'product_minimal_quantity'} */
class Block_1126711086910c325820cc1_38639737 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_minimal_quantity' => 
  array (
    0 => 'Block_1126711086910c325820cc1_38639737',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <p class="product__minimal-quantity product-minimal-quantity js-product-minimal-quantity d-flex align-items-center mt-3 mt-md-0">
        <?php if ($_smarty_tpl->tpl_vars['product']->value['minimal_quantity'] > 1) {?>
          <i class="material-icons me-2" aria-hidden="true">&#xE88F;</i>
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'The minimum purchase order quantity for the product is %quantity%.','d'=>'Shop.Theme.Checkout','sprintf'=>array('%quantity%'=>$_smarty_tpl->tpl_vars['product']->value['minimal_quantity'])),$_smarty_tpl ) );?>

        <?php }?>
      </p>
    <?php
}
}
/* {/block 'product_minimal_quantity'} */
}
