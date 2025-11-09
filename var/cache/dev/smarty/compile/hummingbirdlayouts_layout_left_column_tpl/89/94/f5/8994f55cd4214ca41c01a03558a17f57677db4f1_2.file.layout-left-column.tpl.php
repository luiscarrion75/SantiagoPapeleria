<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:46
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\layouts\layout-left-column.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c31e3f0718_73651706',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8994f55cd4214ca41c01a03558a17f57677db4f1' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\layouts\\layout-left-column.tpl',
      1 => 1762624259,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c31e3f0718_73651706 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15820154296910c31e3e0b81_47534756', "content_columns");
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'layouts/layout-both-columns.tpl');
}
/* {block "container_class"} */
class Block_6605058246910c31e3e1734_46685549 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
container<?php
}
}
/* {/block "container_class"} */
/* {block "left_column"} */
class Block_1299018816910c31e3e2875_41080009 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div id="left-column" class="wrapper__left-column col-md-4 col-lg-3">
          <?php if ($_smarty_tpl->tpl_vars['page']->value['page_name'] == 'product') {?>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayLeftColumnProduct'),$_smarty_tpl ) );?>

          <?php } else { ?>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayLeftColumn'),$_smarty_tpl ) );?>

          <?php }?>
        </div>
      <?php
}
}
/* {/block "left_column"} */
/* {block "content"} */
class Block_1899770886910c31e3e7ec5_64514211 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <p>Hello world! This is HTML5 Boilerplate.</p>
          <?php
}
}
/* {/block "content"} */
/* {block "content_wrapper"} */
class Block_2657678986910c31e3e6952_50515173 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div id="content-wrapper" class="wrapper__content col-md-8 col-lg-9">
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayContentWrapperTop'),$_smarty_tpl ) );?>

          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1899770886910c31e3e7ec5_64514211', "content", $this->tplIndex);
?>

          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['hook'][0], array( array('h'=>'displayContentWrapperBottom'),$_smarty_tpl ) );?>

        </div>
      <?php
}
}
/* {/block "content_wrapper"} */
/* {block 'right_column'} */
class Block_16303338806910c31e3ec968_58170768 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'right_column'} */
/* {block "content_columns"} */
class Block_15820154296910c31e3e0b81_47534756 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content_columns' => 
  array (
    0 => 'Block_15820154296910c31e3e0b81_47534756',
  ),
  'container_class' => 
  array (
    0 => 'Block_6605058246910c31e3e1734_46685549',
  ),
  'left_column' => 
  array (
    0 => 'Block_1299018816910c31e3e2875_41080009',
  ),
  'content_wrapper' => 
  array (
    0 => 'Block_2657678986910c31e3e6952_50515173',
  ),
  'content' => 
  array (
    0 => 'Block_1899770886910c31e3e7ec5_64514211',
  ),
  'right_column' => 
  array (
    0 => 'Block_16303338806910c31e3ec968_58170768',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <div class="<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6605058246910c31e3e1734_46685549', "container_class", $this->tplIndex);
?>
">
    <div class="row">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1299018816910c31e3e2875_41080009', "left_column", $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2657678986910c31e3e6952_50515173', "content_wrapper", $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16303338806910c31e3ec968_58170768', 'right_column', $this->tplIndex);
?>

    </div>
  </div>
<?php
}
}
/* {/block "content_columns"} */
}
