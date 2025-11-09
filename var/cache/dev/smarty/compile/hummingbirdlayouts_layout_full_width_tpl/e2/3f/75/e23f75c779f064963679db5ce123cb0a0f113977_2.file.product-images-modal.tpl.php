<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:46:28
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\product-images-modal.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910d374721735_34790660',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e23f75c779f064963679db5ce123cb0a0f113977' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\product-images-modal.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910d374721735_34790660 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.count.php','function'=>'smarty_modifier_count',),));
?>
<div class="modal fade js-product-images-modal" id="product-modal">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div
          id="product-images-modal"
          class="carousel slide js-product-images-modal-carousel"
          data-bs-ride="carousel"
        >
          <div class="carousel-inner">
            <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['product']->value['images']) > 1) {?>
              <button class="carousel-control-prev" type="button" data-bs-target="#product-images-modal" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>

              <button class="carousel-control-next" type="button" data-bs-target="#product-images-modal" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            <?php }?>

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
              <div class="carousel-item<?php if ($_smarty_tpl->tpl_vars['image']->value['id_image'] == $_smarty_tpl->tpl_vars['product']->value['default_image']['id_image']) {?> active<?php }?>">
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
              </div>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </div>
        </div>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php }
}
