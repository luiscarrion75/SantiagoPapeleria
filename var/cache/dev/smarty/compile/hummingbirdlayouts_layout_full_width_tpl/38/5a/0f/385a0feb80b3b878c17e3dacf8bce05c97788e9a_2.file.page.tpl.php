<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:48
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\page.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c320bef658_36624469',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '385a0feb80b3b878c17e3dacf8bce05c97788e9a' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\page.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c320bef658_36624469 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11618137536910c320bdef93_96185984', 'content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'page_title'} */
class Block_11208634366910c320be0945_65872065 extends Smarty_Internal_Block
{
public $callsChild = 'true';
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <div class="page-header">
        <h1 class="h4"><?php 
$_smarty_tpl->inheritance->callChild($_smarty_tpl, $this);
?>
</h1>
      </div>
    <?php
}
}
/* {/block 'page_title'} */
/* {block 'page_header_container'} */
class Block_13246896806910c320bdfb72_54676959 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11208634366910c320be0945_65872065', 'page_title', $this->tplIndex);
?>

  <?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_top'} */
class Block_9915718846910c320be83a4_70967105 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'page_content'} */
class Block_9542491086910c320be9a07_90320306 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <!-- Page content -->
      <?php
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_9242107256910c320be73b0_03473083 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section id="content" class="page-content page-general">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9915718846910c320be83a4_70967105', 'page_content_top', $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9542491086910c320be9a07_90320306', 'page_content', $this->tplIndex);
?>

    </section>
  <?php
}
}
/* {/block 'page_content_container'} */
/* {block 'page_footer'} */
class Block_10988799756910c320bec7d4_04291590 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <!-- Footer content -->
      <?php
}
}
/* {/block 'page_footer'} */
/* {block 'page_footer_container'} */
class Block_11003591736910c320bebaa6_38467446 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <footer class="page-footer">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10988799756910c320bec7d4_04291590', 'page_footer', $this->tplIndex);
?>

    </footer>
  <?php
}
}
/* {/block 'page_footer_container'} */
/* {block 'content'} */
class Block_11618137536910c320bdef93_96185984 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_11618137536910c320bdef93_96185984',
  ),
  'page_header_container' => 
  array (
    0 => 'Block_13246896806910c320bdfb72_54676959',
  ),
  'page_title' => 
  array (
    0 => 'Block_11208634366910c320be0945_65872065',
  ),
  'page_content_container' => 
  array (
    0 => 'Block_9242107256910c320be73b0_03473083',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_9915718846910c320be83a4_70967105',
  ),
  'page_content' => 
  array (
    0 => 'Block_9542491086910c320be9a07_90320306',
  ),
  'page_footer_container' => 
  array (
    0 => 'Block_11003591736910c320bebaa6_38467446',
  ),
  'page_footer' => 
  array (
    0 => 'Block_10988799756910c320bec7d4_04291590',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13246896806910c320bdfb72_54676959', 'page_header_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9242107256910c320be73b0_03473083', 'page_content_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11003591736910c320bebaa6_38467446', 'page_footer_container', $this->tplIndex);
?>

<?php
}
}
/* {/block 'content'} */
}
