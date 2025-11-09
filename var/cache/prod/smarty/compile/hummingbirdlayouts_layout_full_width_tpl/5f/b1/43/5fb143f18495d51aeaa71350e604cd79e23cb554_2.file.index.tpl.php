<?php
/* Smarty version 4.5.5, created on 2025-11-09 10:51:38
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910b88a211951_16615903',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5fb143f18495d51aeaa71350e604cd79e23cb554' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\index.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910b88a211951_16615903 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13915649126910b88a1ffc94_36891801', 'breadcrumb');
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2398251346910b88a200ed4_17868023', 'content_columns');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'breadcrumb'} */
class Block_13915649126910b88a1ffc94_36891801 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'breadcrumb' => 
  array (
    0 => 'Block_13915649126910b88a1ffc94_36891801',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'breadcrumb'} */
/* {block 'left_column'} */
class Block_20443190656910b88a2017c3_41706558 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'left_column'} */
/* {block 'page_title'} */
class Block_10101420926910b88a204f30_49743210 extends Smarty_Internal_Block
{
public $callsChild = 'true';
public $hide = 'true';
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

              <header class="page-header">
                <h1 class="h1"><?php 
$_smarty_tpl->inheritance->callChild($_smarty_tpl, $this);
?>
</h1>
              </header>
            <?php
}
}
/* {/block 'page_title'} */
/* {block 'page_header_container'} */
class Block_13557075836910b88a204320_53575534 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10101420926910b88a204f30_49743210', 'page_title', $this->tplIndex);
?>

          <?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_top'} */
class Block_2568888546910b88a20ab26_48961211 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'hook_home'} */
class Block_7716333946910b88a20be46_04330302 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                  <?php echo $_smarty_tpl->tpl_vars['HOOK_HOME']->value;?>

                <?php
}
}
/* {/block 'hook_home'} */
/* {block 'page_content'} */
class Block_12235104706910b88a20b6a8_66979359 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7716333946910b88a20be46_04330302', 'hook_home', $this->tplIndex);
?>

              <?php
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_347029636910b88a20a293_19805897 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <section id="content" class="page-content page-home">
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2568888546910b88a20ab26_48961211', 'page_content_top', $this->tplIndex);
?>


              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12235104706910b88a20b6a8_66979359', 'page_content', $this->tplIndex);
?>

            </section>
          <?php
}
}
/* {/block 'page_content_container'} */
/* {block 'page_footer'} */
class Block_6932428846910b88a20e7d7_48226624 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <!-- Footer content -->
              <?php
}
}
/* {/block 'page_footer'} */
/* {block 'page_footer_container'} */
class Block_11017670526910b88a20de64_55375651 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <footer class="page-footer">
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6932428846910b88a20e7d7_48226624', 'page_footer', $this->tplIndex);
?>

            </footer>
          <?php
}
}
/* {/block 'page_footer_container'} */
/* {block 'content'} */
class Block_6941777606910b88a203ae2_78536009 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <!-- TODO INSIDE -->
          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13557075836910b88a204320_53575534', 'page_header_container', $this->tplIndex);
?>


          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_347029636910b88a20a293_19805897', 'page_content_container', $this->tplIndex);
?>


          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11017670526910b88a20de64_55375651', 'page_footer_container', $this->tplIndex);
?>

        <!-- TODO INSIDE -->
      <?php
}
}
/* {/block 'content'} */
/* {block 'content_wrapper'} */
class Block_16406683706910b88a2024d6_74089184 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <div id="content-wrapper" class="wrapper__content">
      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayContentWrapperTop"),$_smarty_tpl ) );?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6941777606910b88a203ae2_78536009', 'content', $this->tplIndex);
?>


      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>"displayContentWrapperBottom"),$_smarty_tpl ) );?>

    </div>
  <?php
}
}
/* {/block 'content_wrapper'} */
/* {block 'right_column'} */
class Block_11679443556910b88a210c44_88896584 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'right_column'} */
/* {block 'content_columns'} */
class Block_2398251346910b88a200ed4_17868023 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content_columns' => 
  array (
    0 => 'Block_2398251346910b88a200ed4_17868023',
  ),
  'left_column' => 
  array (
    0 => 'Block_20443190656910b88a2017c3_41706558',
  ),
  'content_wrapper' => 
  array (
    0 => 'Block_16406683706910b88a2024d6_74089184',
  ),
  'content' => 
  array (
    0 => 'Block_6941777606910b88a203ae2_78536009',
  ),
  'page_header_container' => 
  array (
    0 => 'Block_13557075836910b88a204320_53575534',
  ),
  'page_title' => 
  array (
    0 => 'Block_10101420926910b88a204f30_49743210',
  ),
  'page_content_container' => 
  array (
    0 => 'Block_347029636910b88a20a293_19805897',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_2568888546910b88a20ab26_48961211',
  ),
  'page_content' => 
  array (
    0 => 'Block_12235104706910b88a20b6a8_66979359',
  ),
  'hook_home' => 
  array (
    0 => 'Block_7716333946910b88a20be46_04330302',
  ),
  'page_footer_container' => 
  array (
    0 => 'Block_11017670526910b88a20de64_55375651',
  ),
  'page_footer' => 
  array (
    0 => 'Block_6932428846910b88a20e7d7_48226624',
  ),
  'right_column' => 
  array (
    0 => 'Block_11679443556910b88a210c44_88896584',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20443190656910b88a2017c3_41706558', 'left_column', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16406683706910b88a2024d6_74089184', 'content_wrapper', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11679443556910b88a210c44_88896584', 'right_column', $this->tplIndex);
?>

<?php
}
}
/* {/block 'content_columns'} */
}
