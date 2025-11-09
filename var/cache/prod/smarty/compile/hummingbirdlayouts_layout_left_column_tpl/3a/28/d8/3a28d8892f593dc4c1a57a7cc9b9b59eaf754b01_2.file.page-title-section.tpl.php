<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:03:08
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\components\page-title-section.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910bb3c276470_32340982',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a28d8892f593dc4c1a57a7cc9b9b59eaf754b01' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\components\\page-title-section.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910bb3c276470_32340982 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->_assignInScope('componentName', 'page-title-section');?>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13049385456910bb3c275b68_52361446', 'page_title_section');
?>

<?php }
/* {block 'page_title_section'} */
class Block_13049385456910bb3c275b68_52361446 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_title_section' => 
  array (
    0 => 'Block_13049385456910bb3c275b68_52361446',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <h1 class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
 h2 mb-4"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['title']->value), ENT_QUOTES, 'UTF-8');?>
</h1>
<?php
}
}
/* {/block 'page_title_section'} */
}
