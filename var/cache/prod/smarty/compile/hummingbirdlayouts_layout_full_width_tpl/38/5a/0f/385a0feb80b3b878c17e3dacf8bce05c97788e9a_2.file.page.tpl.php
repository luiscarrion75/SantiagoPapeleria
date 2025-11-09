<?php
/* Smarty version 4.5.5, created on 2025-11-09 10:51:51
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\page.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910b897119351_50257698',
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
function content_6910b897119351_50257698 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_8776730136910b89710e463_14047745', 'content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'page_title'} */
class Block_12708616316910b8971100b1_78864238 extends Smarty_Internal_Block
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
class Block_9387396136910b89710f366_93823735 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12708616316910b8971100b1_78864238', 'page_title', $this->tplIndex);
?>

  <?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_top'} */
class Block_2742314166910b8971155e2_75908095 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'page_content'} */
class Block_18839197876910b897116247_35723582 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <!-- Page content -->
      <?php
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_11226366006910b897114d45_20594092 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section id="content" class="page-content page-general">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2742314166910b8971155e2_75908095', 'page_content_top', $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_18839197876910b897116247_35723582', 'page_content', $this->tplIndex);
?>

    </section>
  <?php
}
}
/* {/block 'page_content_container'} */
/* {block 'page_footer'} */
class Block_1078823146910b897117ca8_80717194 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <!-- Footer content -->
      <?php
}
}
/* {/block 'page_footer'} */
/* {block 'page_footer_container'} */
class Block_13873038206910b8971174f6_85328649 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <footer class="page-footer">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1078823146910b897117ca8_80717194', 'page_footer', $this->tplIndex);
?>

    </footer>
  <?php
}
}
/* {/block 'page_footer_container'} */
/* {block 'content'} */
class Block_8776730136910b89710e463_14047745 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_8776730136910b89710e463_14047745',
  ),
  'page_header_container' => 
  array (
    0 => 'Block_9387396136910b89710f366_93823735',
  ),
  'page_title' => 
  array (
    0 => 'Block_12708616316910b8971100b1_78864238',
  ),
  'page_content_container' => 
  array (
    0 => 'Block_11226366006910b897114d45_20594092',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_2742314166910b8971155e2_75908095',
  ),
  'page_content' => 
  array (
    0 => 'Block_18839197876910b897116247_35723582',
  ),
  'page_footer_container' => 
  array (
    0 => 'Block_13873038206910b8971174f6_85328649',
  ),
  'page_footer' => 
  array (
    0 => 'Block_1078823146910b897117ca8_80717194',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_9387396136910b89710f366_93823735', 'page_header_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11226366006910b897114d45_20594092', 'page_content_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13873038206910b8971174f6_85328649', 'page_footer_container', $this->tplIndex);
?>

<?php
}
}
/* {/block 'content'} */
}
