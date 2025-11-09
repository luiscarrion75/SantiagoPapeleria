<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:46:28
  from 'module:productcommentsviewstemplateshookproductcommentitemprototype.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910d374b8fa79_69235574',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '86a3fbdbbaf4c17b3f3d70f925fe6312d03f2c1c' => 
    array (
      0 => 'module:productcommentsviewstemplateshookproductcommentitemprototype.tpl',
      1 => 1762624260,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910d374b8fa79_69235574 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/productcomments/views/templates/hook/product-comment-item-prototype.tpl -->
<div class="product-comment-list-item comment" data-product-comment-id="@COMMENT_ID@" data-product-id="@PRODUCT_ID@">
  <div class="comment-top">
    <div class="comment-author">
      @CUSTOMER_NAME@
    </div>

    <div class="comment-date">
      @COMMENT_DATE@
    </div>
  </div>

  <div class="comment-infos">
    <div class="grade-stars" data-grade="@COMMENT_GRADE@"></div>
    <p class="comment-title">@COMMENT_TITLE@</p>
  </div>

  <div class="comment-content">
    <p class="comment-text">@COMMENT_COMMENT@</p>
  </div>

  <div class="comment-buttons">
    <?php if ($_smarty_tpl->tpl_vars['usefulness_enabled']->value) {?>
      <a class="useful-review">
        <i class="material-icons thumb_up" data-icon="thumb_up"></i>
        <span class="useful-review-value">@COMMENT_USEFUL_ADVICES@</span>
      </a>
      <a class="not-useful-review">
        <i class="material-icons thumb_down" data-icon="thumb_down"></i>
        <span class="not-useful-review-value">@COMMENT_NOT_USEFUL_ADVICES@</span>
      </a>
    <?php }?>
    <a class="report-abuse" title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Report abuse','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>
">
      <i class="material-icons flag" data-icon="flag"></i> <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Report abuse','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>

    </a>
  </div>
</div>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/productcomments/views/templates/hook/product-comment-item-prototype.tpl --><?php }
}
