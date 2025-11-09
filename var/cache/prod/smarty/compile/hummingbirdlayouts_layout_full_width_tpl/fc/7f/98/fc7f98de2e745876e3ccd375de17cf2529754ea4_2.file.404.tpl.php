<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:06:19
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\errors\404.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910bbfb0e8c24_43645096',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fc7f98de2e745876e3ccd375de17cf2529754ea4' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\errors\\404.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:errors/not-found.tpl' => 1,
  ),
),false)) {
function content_6910bbfb0e8c24_43645096 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4760053466910bbfb0d0425_69783223', 'breadcrumb');
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19921613596910bbfb0d1aa5_70169552', 'container_class');
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9744970816910bbfb0d2733_81321091', 'page_header_container');
?>


<?php $_smarty_tpl->smarty->ext->_capture->open($_smarty_tpl, 'default', "errorContent", null);?>
  <h1 class="h4"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['page']->value['title']), ENT_QUOTES, 'UTF-8');?>
</h1>
  <p>
    <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'If this is a recurring problem, please [1]contact us[/1]','d'=>'Shop.Theme.Catalog','sprintf'=>array('[1]'=>'<a href="{$urls.pages.contact}" class="alert-link">','[/1]'=>'</a>')),$_smarty_tpl ) );?>

  </p>
<?php $_smarty_tpl->smarty->ext->_capture->close($_smarty_tpl);?>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4500756476910bbfb0e3921_95183232', 'page_content_container');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'page.tpl');
}
/* {block 'breadcrumb'} */
class Block_4760053466910bbfb0d0425_69783223 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'breadcrumb' => 
  array (
    0 => 'Block_4760053466910bbfb0d0425_69783223',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'breadcrumb'} */
/* {block 'container_class'} */
class Block_19921613596910bbfb0d1aa5_70169552 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'container_class' => 
  array (
    0 => 'Block_19921613596910bbfb0d1aa5_70169552',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
container container--limited-md text-center<?php
}
}
/* {/block 'container_class'} */
/* {block 'page_title'} */
class Block_14058149876910bbfb0d2ee2_31191137 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="page-header mb-2">
      <p class="display-1"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'404','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
</p>
    </div>
  <?php
}
}
/* {/block 'page_title'} */
/* {block 'page_header_container'} */
class Block_9744970816910bbfb0d2733_81321091 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_header_container' => 
  array (
    0 => 'Block_9744970816910bbfb0d2733_81321091',
  ),
  'page_title' => 
  array (
    0 => 'Block_14058149876910bbfb0d2ee2_31191137',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14058149876910bbfb0d2ee2_31191137', 'page_title', $this->tplIndex);
?>

<?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_container'} */
class Block_4500756476910bbfb0e3921_95183232 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_content_container' => 
  array (
    0 => 'Block_4500756476910bbfb0e3921_95183232',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php $_smarty_tpl->_subTemplateRender('file:errors/not-found.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errorContent'=>$_smarty_tpl->tpl_vars['errorContent']->value), 0, false);
}
}
/* {/block 'page_content_container'} */
}
