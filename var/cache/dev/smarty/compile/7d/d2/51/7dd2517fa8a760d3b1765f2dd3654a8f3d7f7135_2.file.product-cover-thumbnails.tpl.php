<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:53
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\product-cover-thumbnails.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c325664919_99360766',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7dd2517fa8a760d3b1765f2dd3654a8f3d7f7135' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\product-cover-thumbnails.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:catalog/_partials/product-flags.tpl' => 1,
    'file:catalog/_partials/product-images-modal.tpl' => 1,
  ),
),false)) {
function content_6910c325664919_99360766 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.count.php','function'=>'smarty_modifier_count',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>

<div class="product__images js-images-container">
  <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['product']->value['images']) > 0) {?>
    <div
      id="product-images"
      class="carousel slide js-product-carousel"
      data-bs-ride="carousel"
      >

      <div class="carousel-inner">
        <?php $_smarty_tpl->_subTemplateRender('file:catalog/_partials/product-flags.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

        <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['product']->value['images']) > 1) {?>
          <button class="carousel-control-prev" type="button" data-bs-target="#product-images" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#product-images" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        <?php }?>

        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_17861606786910c3255250a5_05710632', 'product_cover');
?>

      </div>
    </div>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6613006206910c325599474_88885868', 'product_images');
?>


    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayAfterProductThumbs','product'=>$_smarty_tpl->tpl_vars['product']->value),$_smarty_tpl ) );?>

  <?php } else { ?>
    <picture>
      <?php if ((isset($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['sources']['avif']))) {?>
        <source 
          srcset="
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 320w,
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 720w,
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main_2x']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 1440w"
          sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
          type="image/avif"
        >
      <?php }?>

      <?php if ((isset($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['sources']['webp']))) {?>
        <source 
          srcset="
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 320w,
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 720w,
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main_2x']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 1440w"
          sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
          type="image/webp"
        >
      <?php }?>

      <img
        class="img-fluid"
        srcset="
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['url']), ENT_QUOTES, 'UTF-8');?>
 320w,
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main']['url']), ENT_QUOTES, 'UTF-8');?>
 720w,
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main_2x']['url']), ENT_QUOTES, 'UTF-8');?>
 1440w"
        sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
        width="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main']['width']), ENT_QUOTES, 'UTF-8');?>
"
        height="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['product_main']['height']), ENT_QUOTES, 'UTF-8');?>
"
        src="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['bySize']['default_md']['url']), ENT_QUOTES, 'UTF-8');?>
" 
        loading="lazy"
        alt="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No image available','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
"
        title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No image available','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
"
      >
    </picture>
  <?php }?>
</div>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11854176346910c325662034_79665617', 'product_images_modal');
?>

<?php }
/* {block 'product_cover'} */
class Block_17861606786910c3255250a5_05710632 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_cover' => 
  array (
    0 => 'Block_17861606786910c3255250a5_05710632',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['images'], 'image', false, 'key', 'productImages', array (
  'first' => true,
  'index' => true,
));
$_smarty_tpl->tpl_vars['image']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_productImages']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_productImages']->value['first'] = !$_smarty_tpl->tpl_vars['__smarty_foreach_productImages']->value['index'];
?>
            <div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['image']->value['id_image'] == $_smarty_tpl->tpl_vars['product']->value['default_image']['id_image']) {?> active<?php }?>"
              data-bs-target="#product-images-modal"
              data-bs-slide-to="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['key']->value), ENT_QUOTES, 'UTF-8');?>
"
              >
              <picture>
                <?php if ((isset($_smarty_tpl->tpl_vars['image']->value['bySize']['default_md']['sources']['avif']))) {?>
                  <source 
                    srcset="
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_md']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 320w,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 720w,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main_2x']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 1440w"
                    sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
                    type="image/avif"
                  >
                <?php }?>

                <?php if ((isset($_smarty_tpl->tpl_vars['image']->value['bySize']['default_md']['sources']['webp']))) {?>
                  <source 
                    srcset="
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_md']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 320w,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 720w,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main_2x']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 1440w"
                    sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
                    type="image/webp"
                  >
                <?php }?>

                <img
                  class="img-fluid"
                  srcset="
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_md']['url']), ENT_QUOTES, 'UTF-8');?>
 320w,
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['url']), ENT_QUOTES, 'UTF-8');?>
 720w,
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main_2x']['url']), ENT_QUOTES, 'UTF-8');?>
 1440w"
                  sizes="(min-width: 1300px) 720px, (min-width: 768px) 50vw, 100vw" 
                  src="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['url']), ENT_QUOTES, 'UTF-8');?>
" 
                  width="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['width']), ENT_QUOTES, 'UTF-8');?>
"
                  height="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['product_main']['height']), ENT_QUOTES, 'UTF-8');?>
"
                  loading="<?php if ((isset($_smarty_tpl->tpl_vars['__smarty_foreach_productImages']->value['first']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_productImages']->value['first'] : null)) {?>eager<?php } else { ?>lazy<?php }?>"
                  alt="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['legend']), ENT_QUOTES, 'UTF-8');?>
"
                  title="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['legend']), ENT_QUOTES, 'UTF-8');?>
"
                  data-full-size-image-url="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['home_default']['url']), ENT_QUOTES, 'UTF-8');?>
"
                >
              </picture>

              <div class="product__images__modal-opener" data-bs-toggle="modal" data-bs-target="#product-modal">
                <i class="material-icons zoom-in">search</i>
              </div>
            </div>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        <?php
}
}
/* {/block 'product_cover'} */
/* {block 'product_images'} */
class Block_6613006206910c325599474_88885868 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_images' => 
  array (
    0 => 'Block_6613006206910c325599474_88885868',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <div class="thumbnails__container">
        <ul class="thumbnails__list row g-2">
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['product']->value['images'], 'image', false, 'key');
$_smarty_tpl->tpl_vars['image']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->do_else = false;
?>
            <li
              class="thumbnail js-thumb-container<?php if ($_smarty_tpl->tpl_vars['image']->value['id_image'] == $_smarty_tpl->tpl_vars['product']->value['default_image']['id_image']) {?> active<?php }?> col-3 col-md-2"
              data-bs-target="#product-images"
              data-bs-slide-to="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['key']->value), ENT_QUOTES, 'UTF-8');?>
"
              <?php if ($_smarty_tpl->tpl_vars['image']->value['id_image'] == $_smarty_tpl->tpl_vars['product']->value['default_image']['id_image']) {?>
                aria-current="true"
              <?php }?>
              aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Product image %number%','d'=>'Shop.Theme.Catalog','sprintf'=>array('%number%'=>$_smarty_tpl->tpl_vars['key']->value)),$_smarty_tpl ) );?>
"
          >
              <picture>
                <?php if ((isset($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['sources']['avif']))) {?>
                  <source 
                    srcset="
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_m']['sources']['avif']), ENT_QUOTES, 'UTF-8');?>
 2x",
                  type="image/avif"
                  >
                <?php }?>

                <?php if ((isset($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['sources']['webp']))) {?>
                  <source 
                    srcset="
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
,
                      <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_m']['sources']['webp']), ENT_QUOTES, 'UTF-8');?>
 2x"
                    type="image/webp"
                  >
                <?php }?>

                <img
                  class="img-fluid js-thumb<?php if ($_smarty_tpl->tpl_vars['image']->value['id_image'] == $_smarty_tpl->tpl_vars['product']->value['default_image']['id_image']) {?> js-thumb-selected<?php }?>"
                  srcset="
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['url']), ENT_QUOTES, 'UTF-8');?>
,
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_m']['url']), ENT_QUOTES, 'UTF-8');?>
 2x"
                  width="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['width']), ENT_QUOTES, 'UTF-8');?>
"
                  height="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['bySize']['default_xs']['height']), ENT_QUOTES, 'UTF-8');?>
"
                  loading="lazy"
                  alt="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['legend']), ENT_QUOTES, 'UTF-8');?>
"
                  title="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['image']->value['legend']), ENT_QUOTES, 'UTF-8');?>
"
                >
              </picture>
            </li>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </ul>
      </div>
    <?php
}
}
/* {/block 'product_images'} */
/* {block 'product_images_modal'} */
class Block_11854176346910c325662034_79665617 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'product_images_modal' => 
  array (
    0 => 'Block_11854176346910c325662034_79665617',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php $_smarty_tpl->_subTemplateRender('file:catalog/_partials/product-images-modal.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
/* {/block 'product_images_modal'} */
}
