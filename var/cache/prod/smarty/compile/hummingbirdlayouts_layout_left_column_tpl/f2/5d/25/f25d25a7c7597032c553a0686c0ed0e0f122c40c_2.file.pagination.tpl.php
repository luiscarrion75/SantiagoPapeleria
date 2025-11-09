<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:03:08
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\_partials\pagination.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910bb3cc82f77_11697661',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f25d25a7c7597032c553a0686c0ed0e0f122c40c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\_partials\\pagination.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910bb3cc82f77_11697661 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->_assignInScope('componentName', 'pagination');?>

<nav class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-container row">
  <div class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-number text-center text-lg-start col-lg-4">
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7673889086910bb3cc740f1_01146259', 'pagination_summary');
?>

  </div>

  <div class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-list-container d-flex justify-content-center justify-content-lg-end col-lg-8">
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6355199186910bb3cc76441_64320698', 'pagination_page_list');
?>

  </div>
</nav>
<?php }
/* {block 'pagination_summary'} */
class Block_7673889086910bb3cc740f1_01146259 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'pagination_summary' => 
  array (
    0 => 'Block_7673889086910bb3cc740f1_01146259',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Showing %from%-%to% of %total% item(s)','d'=>'Shop.Theme.Catalog','sprintf'=>array('%from%'=>$_smarty_tpl->tpl_vars['pagination']->value['items_shown_from'],'%to%'=>$_smarty_tpl->tpl_vars['pagination']->value['items_shown_to'],'%total%'=>$_smarty_tpl->tpl_vars['pagination']->value['total_items'])),$_smarty_tpl ) );?>

    <?php
}
}
/* {/block 'pagination_summary'} */
/* {block 'pagination_page_list'} */
class Block_6355199186910bb3cc76441_64320698 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'pagination_page_list' => 
  array (
    0 => 'Block_6355199186910bb3cc76441_64320698',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <nav aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Products pagination','d'=>'Shop.Theme.Catalog'),$_smarty_tpl ) );?>
">
        <?php if ($_smarty_tpl->tpl_vars['pagination']->value['should_be_displayed']) {?>
          <ul class="pagination pagination--custom">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['pagination']->value['pages'], 'page', false, NULL, 'paginationLoop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['page']->iteration = 0;
$_smarty_tpl->tpl_vars['page']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['page']->value) {
$_smarty_tpl->tpl_vars['page']->do_else = false;
$_smarty_tpl->tpl_vars['page']->iteration++;
$_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['total'];
$__foreach_page_30_saved = $_smarty_tpl->tpl_vars['page'];
?>
              <?php if ($_smarty_tpl->tpl_vars['page']->iteration === 1) {?>
                <li class="page-item">
                  <a rel="prev" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['page']->value['url']), ENT_QUOTES, 'UTF-8');?>
"
                    class="page-link btn-with-icon previous <?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'classnames' ][ 0 ], array( array('disabled'=>!$_smarty_tpl->tpl_vars['page']->value['clickable'],'js-pager-link'=>true) ))), ENT_QUOTES, 'UTF-8');?>
">
                    <i class="material-icons rtl-flip" aria-hidden="true">&#xE314;</i>
                    <span class="d-none d-xl-flex"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Previous','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
</span>
                  </a>
                </li>
                
                <?php if ($_smarty_tpl->tpl_vars['page']->value['type'] === 'previous') {?>
                  <?php continue 1;?>
                <?php }?>
              <?php }?>

              <?php if ($_smarty_tpl->tpl_vars['page']->value['type'] === 'spacer') {?>
                <li class="page-item disabled">
                  <span class="page-link">&hellip;</span>
                </li>
              <?php } elseif ($_smarty_tpl->tpl_vars['page']->value['type'] != "prev" && $_smarty_tpl->tpl_vars['page']->value['type'] != "next") {?>
                <li class="page-item<?php if ($_smarty_tpl->tpl_vars['page']->value['current']) {?> active<?php }?>" <?php if ($_smarty_tpl->tpl_vars['page']->value['current']) {?>aria-current="page" <?php }?>>
                  <a rel="nofollow" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['page']->value['url']), ENT_QUOTES, 'UTF-8');?>
"
                    class="page-link btn-with-icon <?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'classnames' ][ 0 ], array( array('disabled'=>!$_smarty_tpl->tpl_vars['page']->value['clickable'],'js-pager-link'=>true) ))), ENT_QUOTES, 'UTF-8');?>
">
                    <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['page']->value['page']), ENT_QUOTES, 'UTF-8');?>

                  </a>
                </li>
              <?php }?>

              <?php if ((isset($_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_paginationLoop']->value['last'] : null)) {?>
                <li class="page-item">
                  <a rel="next" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['page']->value['url']), ENT_QUOTES, 'UTF-8');?>
"
                    class="page-link btn-with-icon next <?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'classnames' ][ 0 ], array( array('disabled'=>!$_smarty_tpl->tpl_vars['page']->value['clickable'],'js-pager-link'=>true) ))), ENT_QUOTES, 'UTF-8');?>
">
                    <span class="d-none d-xl-flex"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Next','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
</span>
                    <i class="material-icons rtl-flip" aria-hidden="true">&#xE315;</i>
                  </a>
                </li>
              <?php }?>
            <?php
$_smarty_tpl->tpl_vars['page'] = $__foreach_page_30_saved;
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </ul>
        <?php }?>
      </nav>
    <?php
}
}
/* {/block 'pagination_page_list'} */
}
