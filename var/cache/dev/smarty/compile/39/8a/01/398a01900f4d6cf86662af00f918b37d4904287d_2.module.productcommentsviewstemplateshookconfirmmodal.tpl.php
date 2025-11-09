<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:46:28
  from 'module:productcommentsviewstemplateshookconfirmmodal.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910d374bfdcf6_57695186',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '398a01900f4d6cf86662af00f918b37d4904287d' => 
    array (
      0 => 'module:productcommentsviewstemplateshookconfirmmodal.tpl',
      1 => 1762624260,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910d374bfdcf6_57695186 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/productcomments/views/templates/hook/confirm-modal.tpl -->
<?php $_smarty_tpl->_assignInScope('icon', (($tmp = $_smarty_tpl->tpl_vars['icon']->value ?? null)===null||$tmp==='' ? 'check' ?? null : $tmp));
$_smarty_tpl->_assignInScope('modal_message', (($tmp = $_smarty_tpl->tpl_vars['modal_message']->value ?? null)===null||$tmp==='' ? '' ?? null : $tmp));?>

<?php echo '<script'; ?>
 type="text/javascript">
  document.addEventListener("DOMContentLoaded", function() {
    const confirmModal = $('#<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['modal_id']->value), ENT_QUOTES, 'UTF-8');?>
');
    confirmModal.on('hidden.bs.modal', function () {
      confirmModal.modal('hide');
      confirmModal.trigger('modal:confirm', false);
    });

    $('.confirm-button', confirmModal).click(function() {
      confirmModal.trigger('modal:confirm', true);
    });
    $('.refuse-button', confirmModal).click(function() {
      confirmModal.trigger('modal:confirm', false);
    });
  });
<?php echo '</script'; ?>
>

<div id="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['modal_id']->value), ENT_QUOTES, 'UTF-8');?>
" class="modal fade product-comment-modal" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <p class="h2">
          <i class="material-icons <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['icon']->value), ENT_QUOTES, 'UTF-8');?>
" data-icon="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['icon']->value), ENT_QUOTES, 'UTF-8');?>
"></i>
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['modal_title']->value), ENT_QUOTES, 'UTF-8');?>

        </p>
      </div>

      <div class="modal-body">
        <div id="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['modal_id']->value), ENT_QUOTES, 'UTF-8');?>
-message">
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['modal_message']->value), ENT_QUOTES, 'UTF-8');?>

        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary me-2 refuse-button" data-bs-dismiss="modal" aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>
">
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'No','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>

        </button>
        <button type="button" class="btn btn-primary confirm-button" data-bs-dismiss="modal" aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Yes','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>
">
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Yes','d'=>'Modules.Productcomments.Shop'),$_smarty_tpl ) );?>

        </button>
      </div>
    </div>
  </div>
</div>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/productcomments/views/templates/hook/confirm-modal.tpl --><?php }
}
