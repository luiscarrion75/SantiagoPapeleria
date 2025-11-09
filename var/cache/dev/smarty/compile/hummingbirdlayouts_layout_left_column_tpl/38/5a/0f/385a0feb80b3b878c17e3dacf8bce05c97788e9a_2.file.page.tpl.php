<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:30:58
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\page.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910cfd28c68b5_58621216',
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
function content_6910cfd28c68b5_58621216 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19471092326910cfd28b6d51_11101306', 'content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'page_title'} */
class Block_4070893176910cfd28b8cc7_37993113 extends Smarty_Internal_Block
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
class Block_19084270296910cfd28b7c58_71043857 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4070893176910cfd28b8cc7_37993113', 'page_title', $this->tplIndex);
?>

  <?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_top'} */
class Block_3671620746910cfd28c04b4_28029560 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'page_content'} */
class Block_7887019146910cfd28c18a8_29222323 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <!-- Page content -->
      <?php
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_10534191656910cfd28bf458_29591125 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section id="content" class="page-content page-general">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3671620746910cfd28c04b4_28029560', 'page_content_top', $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7887019146910cfd28c18a8_29222323', 'page_content', $this->tplIndex);
?>

    </section>
  <?php
}
}
/* {/block 'page_content_container'} */
/* {block 'page_footer'} */
class Block_3951477296910cfd28c4349_83869510 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <!-- Footer content -->
      <?php
}
}
/* {/block 'page_footer'} */
/* {block 'page_footer_container'} */
class Block_15802805396910cfd28c36d6_98082342 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <footer class="page-footer">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3951477296910cfd28c4349_83869510', 'page_footer', $this->tplIndex);
?>

    </footer>
  <?php
}
}
/* {/block 'page_footer_container'} */
/* {block 'content'} */
class Block_19471092326910cfd28b6d51_11101306 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_19471092326910cfd28b6d51_11101306',
  ),
  'page_header_container' => 
  array (
    0 => 'Block_19084270296910cfd28b7c58_71043857',
  ),
  'page_title' => 
  array (
    0 => 'Block_4070893176910cfd28b8cc7_37993113',
  ),
  'page_content_container' => 
  array (
    0 => 'Block_10534191656910cfd28bf458_29591125',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_3671620746910cfd28c04b4_28029560',
  ),
  'page_content' => 
  array (
    0 => 'Block_7887019146910cfd28c18a8_29222323',
  ),
  'page_footer_container' => 
  array (
    0 => 'Block_15802805396910cfd28c36d6_98082342',
  ),
  'page_footer' => 
  array (
    0 => 'Block_3951477296910cfd28c4349_83869510',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19084270296910cfd28b7c58_71043857', 'page_header_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10534191656910cfd28bf458_29591125', 'page_content_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15802805396910cfd28c36d6_98082342', 'page_footer_container', $this->tplIndex);
?>

<?php
}
}
/* {/block 'content'} */
}
