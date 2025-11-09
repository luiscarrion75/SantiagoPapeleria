<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:46
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\catalog\_partials\subcategories.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c31ea0d8a3_91751136',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0a41fcb093d1d050dbd24a96ceda147550cb343c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\catalog\\_partials\\subcategories.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c31ea0d8a3_91751136 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_assignInScope('componentName', 'subcategories');?>

<?php if (!empty($_smarty_tpl->tpl_vars['subcategories']->value)) {?>
  <?php if (((isset($_smarty_tpl->tpl_vars['display_subcategories']->value)) && $_smarty_tpl->tpl_vars['display_subcategories']->value == 1) || !(isset($_smarty_tpl->tpl_vars['display_subcategories']->value))) {?>
    <div id="subcategories" class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
 row gx-3">
      <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['subcategories']->value, 'subcategory');
$_smarty_tpl->tpl_vars['subcategory']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['subcategory']->value) {
$_smarty_tpl->tpl_vars['subcategory']->do_else = false;
?>
        <div class="subcategory__wrapper col-6 col-lg-4 col-xl-3">
          <a class="subcategory" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['subcategory']->value['url']), ENT_QUOTES, 'UTF-8');?>
" title="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['subcategory']->value['name'],'html','UTF-8' ))), ENT_QUOTES, 'UTF-8');?>
">
            <div class="subcategory__image">
              <?php if (!empty($_smarty_tpl->tpl_vars['subcategory']->value['thumbnail']['small']['url'])) {?>
                <img
                  class="img-fluid"
                  src="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['subcategory']->value['thumbnail']['small']['url']), ENT_QUOTES, 'UTF-8');?>
"
                  width="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['subcategory']->value['thumbnail']['small']['width']), ENT_QUOTES, 'UTF-8');?>
"
                  height="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['subcategory']->value['thumbnail']['small']['height']), ENT_QUOTES, 'UTF-8');?>
"
                  alt="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['subcategory']->value['name'],'html','UTF-8' ))), ENT_QUOTES, 'UTF-8');?>
"
                  loading="lazy"
                >
              <?php } else { ?>
                <img
                  class="img-fluid"
                  src="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['small']['url']), ENT_QUOTES, 'UTF-8');?>
"
                  width="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['small']['width']), ENT_QUOTES, 'UTF-8');?>
"
                  height="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['no_picture_image']['small']['height']), ENT_QUOTES, 'UTF-8');?>
"
                  alt="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['subcategory']->value['name'],'html','UTF-8' ))), ENT_QUOTES, 'UTF-8');?>
"
                  loading="lazy"
                >
              <?php }?>
            </div>

            <p class="subcategory__name"><?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['subcategory']->value['name'],'html','UTF-8' ))), ENT_QUOTES, 'UTF-8');?>
</p>
          </a>
        </div>
      <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    </div>
  <?php }
}
}
}
