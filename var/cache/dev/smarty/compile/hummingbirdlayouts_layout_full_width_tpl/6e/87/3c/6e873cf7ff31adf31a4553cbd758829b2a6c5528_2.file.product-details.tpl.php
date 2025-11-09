<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:46:28
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\product-details.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910d374adfdf5_91114988',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6e873cf7ff31adf31a4553cbd758829b2a6c5528' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\product-details.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910d374adfdf5_91114988 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>

<div
  class="info js-product-details accordion-item"
  id="product-details"
  data-product="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'json_encode' ][ 0 ], array( $_smarty_tpl->tpl_vars['product']->value['embedded_attributes'] ))), ENT_QUOTES, 'UTF-8');?>
"
>
  <h2 class="info__title accordion-header" id="product-details-heading">
    <button class="accordion-button <?php if ($_smarty_tpl->tpl_vars['product']->value['description']) {?>collapsed<?php }?>" type="button" data-bs-toggle="collapse" data-bs-target="#product-details-collapse" aria-expanded="<?php if ($_smarty_tpl->tpl_vars['product']->value['description']) {?>false<?php } else { ?>true<?php }?>"
      aria-controls="product-details-collapse">
      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Product Details','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>

    </button>
  </h2>
  <div id="product-details-collapse" class="info__content accordion-collapse collapse <?php if (!$_smarty_tpl->tpl_vars['product']->value['description']) {?>show<?php }?>" data-bs-parent="#product-details-heading" aria-labelledby="product-details-heading">
    <div class="accordion-body">
      <ul class="product__details">
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5853213456910d374abc1e5_65249847', 'product_manufacturer');
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15901973566910d374ac5259_16856310', 'product_reference');
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4993753886910d374ac7f41_12828568', 'product_quantities');
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_574655856910d374acf0d1_44007675', 'product_availability_date');
?>


                <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3135897666910d374ad1ff1_56488714', 'product_condition');
?>


        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19151875326910d374ad5136_84598288', 'product_specific_references');
?>

      </ul>
    </div>
  </div>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10289030996910d374ad9b14_25226140', 'product_features');
?>

</div>
<?php }
/* {block 'product_manufacturer'} */
class Block_5853213456910d374abc1e5_65249847 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_manufacturer' => 
  array (
    0 => 'Block_5853213456910d374abc1e5_65249847',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if ((isset($_smarty_tpl->tpl_vars['product_manufacturer']->value->id))) {?>
            <li class="detail">
              <div class="detail__left">
                <span class="detail__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Brand','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</span>
              </div>

              <div class="detail__right">
                <?php if ((isset($_smarty_tpl->tpl_vars['manufacturer_image_url']->value))) {?>
                  <a href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product_brand_url']->value), ENT_QUOTES, 'UTF-8');?>
">
                    <img src="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['manufacturer_image_url']->value), ENT_QUOTES, 'UTF-8');?>
" class="img-fluid detail__manufacturer-logo" alt="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product_manufacturer']->value->name), ENT_QUOTES, 'UTF-8');?>
" loading="lazy" width="98" height="50">
                  </a>
                <?php } else { ?>
                  <a href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product_brand_url']->value), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product_manufacturer']->value->name), ENT_QUOTES, 'UTF-8');?>
</a>
                <?php }?>
              </div>
            </li>
          <?php }?>
        <?php
}
}
/* {/block 'product_manufacturer'} */
/* {block 'product_reference'} */
class Block_15901973566910d374ac5259_16856310 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_reference' => 
  array (
    0 => 'Block_15901973566910d374ac5259_16856310',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['reference_to_display'])) {?>
            <li class="detail">
              <div class="detail__left">
                <span class="detail__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Reference','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</span>
              </div>

              <div class="detail__right">
                <span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['reference_to_display']), ENT_QUOTES, 'UTF-8');?>
</span>
              </div>
            </li>
          <?php }?>
        <?php
}
}
/* {/block 'product_reference'} */
/* {block 'product_quantities'} */
class Block_4993753886910d374ac7f41_12828568 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_quantities' => 
  array (
    0 => 'Block_4993753886910d374ac7f41_12828568',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if ($_smarty_tpl->tpl_vars['product']->value['show_quantities']) {?>
            <li class="detail">
              <div class="detail__left">
                <span class="detail__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'In stock','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</span>
              </div>

              <div class="detail__right">
                <span data-stock="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['quantity']), ENT_QUOTES, 'UTF-8');?>
" data-allow-oosp="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['allow_oosp']), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['quantity']), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['quantity_label']), ENT_QUOTES, 'UTF-8');?>
</span>
              </div>
            </li>
          <?php }?>
        <?php
}
}
/* {/block 'product_quantities'} */
/* {block 'product_availability_date'} */
class Block_574655856910d374acf0d1_44007675 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_availability_date' => 
  array (
    0 => 'Block_574655856910d374acf0d1_44007675',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if ($_smarty_tpl->tpl_vars['product']->value['availability_date']) {?>
            <li class="detail">
              <div class="detail__left">
                <span class="detail__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Availability date:','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</span>
              </div>

              <div class="detail__right">
                <span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['availability_date']), ENT_QUOTES, 'UTF-8');?>
</span>
              </div>
            </li>
          <?php }?>
        <?php
}
}
/* {/block 'product_availability_date'} */
/* {block 'product_condition'} */
class Block_3135897666910d374ad1ff1_56488714 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_condition' => 
  array (
    0 => 'Block_3135897666910d374ad1ff1_56488714',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if ($_smarty_tpl->tpl_vars['product']->value['condition']) {?>
            <li class="detail">
              <div class="detail__left">
                <span class="detail__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Condition','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</span>
              </div>

              <div class="detail__right">
                <span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['product']->value['condition']['label']), ENT_QUOTES, 'UTF-8');?>
</span>
              </div>
            </li>
          <?php }?>
        <?php
}
}
/* {/block 'product_condition'} */
/* {block 'product_specific_references'} */
class Block_19151875326910d374ad5136_84598288 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_specific_references' => 
  array (
    0 => 'Block_19151875326910d374ad5136_84598288',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if (!empty($_smarty_tpl->tpl_vars['product']->value['specific_references'])) {?>
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['specific_references'], 'reference', false, 'key');
$_smarty_tpl->tpl_vars['reference']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['reference']->value) {
$_smarty_tpl->tpl_vars['reference']->do_else = false;
?>
              <li class="detail">
                <div class="detail__left">
                  <span class="detail__title"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['key']->value), ENT_QUOTES, 'UTF-8');?>
</span>
                </div>

                <div class="detail__right">
                  <span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['reference']->value), ENT_QUOTES, 'UTF-8');?>
</span>
                </div>
              </li>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          <?php }?>
        <?php
}
}
/* {/block 'product_specific_references'} */
/* {block 'product_features'} */
class Block_10289030996910d374ad9b14_25226140 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_features' => 
  array (
    0 => 'Block_10289030996910d374ad9b14_25226140',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php if ($_smarty_tpl->tpl_vars['product']->value['grouped_features']) {?>
      <div class="info accordion-item" id="product-features">
        <h2 class="info__title accordion-header" id="product-features-heading">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#product-features-collapse" aria-expanded="false"
            aria-controls="product-features-collapse">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Data sheet','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>

          </button>
        </h2>
        <div id="product-features-collapse" class="info__content accordion-collapse collapse" data-bs-parent="#product-features-heading" aria-labelledby="product-features-heading">
          <div class="accordion-body">
            <ul class="product__features">
              <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['grouped_features'], 'feature');
$_smarty_tpl->tpl_vars['feature']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['feature']->value) {
$_smarty_tpl->tpl_vars['feature']->do_else = false;
?>
                <li class="detail">
                  <div class="detail__left">
                    <span class="detail__title"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['feature']->value['name']), ENT_QUOTES, 'UTF-8');?>
</span>
                  </div>

                  <div class="detail__right">
                    <span><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'nl2br' ][ 0 ], array( call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['feature']->value['value'],'htmlall' )) ));?>
</span>
                  </div>
                </li>
              <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </ul>
          </div>
        </div>
      </div>
    <?php }?>
  <?php
}
}
/* {/block 'product_features'} */
}
