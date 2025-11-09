<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:22:46
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\customer\_partials\login-form.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910cde6ccd969_09647435',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9f0752923607a6a32f899e0394f9a5d49fc74b9a' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\customer\\_partials\\login-form.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/form-errors.tpl' => 1,
  ),
),false)) {
function content_6910cde6ccd969_09647435 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_19955829186910cde6cb0198_35426546', 'login_form');
?>

<?php }
/* {block 'login_form_errors'} */
class Block_16846934596910cde6cb0aa2_46132827 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php $_smarty_tpl->_subTemplateRender('file:_partials/form-errors.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errors'=>$_smarty_tpl->tpl_vars['errors']->value['']), 0, false);
?>
  <?php
}
}
/* {/block 'login_form_errors'} */
/* {block 'login_form_actionurl'} */
class Block_5954773086910cde6cb7f08_74808947 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['action']->value), ENT_QUOTES, 'UTF-8');
}
}
/* {/block 'login_form_actionurl'} */
/* {block 'form_field'} */
class Block_14403807186910cde6cc6709_97171302 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['form_field'][0], array( array('field'=>$_smarty_tpl->tpl_vars['field']->value),$_smarty_tpl ) );?>

        <?php
}
}
/* {/block 'form_field'} */
/* {block 'login_form_fields'} */
class Block_3743167806910cde6cb8eb4_80278271 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['formFields']->value, 'field');
$_smarty_tpl->tpl_vars['field']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['field']->value) {
$_smarty_tpl->tpl_vars['field']->do_else = false;
?>
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14403807186910cde6cc6709_97171302', 'form_field', $this->tplIndex);
?>

      <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    <?php
}
}
/* {/block 'login_form_fields'} */
/* {block 'form_buttons'} */
class Block_13487715216910cde6cc9793_21665575 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div class="d-grid mb-2">
          <button id="submit-login" class="btn btn-primary" data-link-action="sign-in" type="submit" class="form-control-submit">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Sign in','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

          </button>
        </div>
      <?php
}
}
/* {/block 'form_buttons'} */
/* {block 'login_form_footer'} */
class Block_5461917126910cde6cc9125_85833970 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <input type="hidden" name="submitLogin" value="1">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13487715216910cde6cc9793_21665575', 'form_buttons', $this->tplIndex);
?>

    <?php
}
}
/* {/block 'login_form_footer'} */
/* {block 'login_form'} */
class Block_19955829186910cde6cb0198_35426546 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'login_form' => 
  array (
    0 => 'Block_19955829186910cde6cb0198_35426546',
  ),
  'login_form_errors' => 
  array (
    0 => 'Block_16846934596910cde6cb0aa2_46132827',
  ),
  'login_form_actionurl' => 
  array (
    0 => 'Block_5954773086910cde6cb7f08_74808947',
  ),
  'login_form_fields' => 
  array (
    0 => 'Block_3743167806910cde6cb8eb4_80278271',
  ),
  'form_field' => 
  array (
    0 => 'Block_14403807186910cde6cc6709_97171302',
  ),
  'login_form_footer' => 
  array (
    0 => 'Block_5461917126910cde6cc9125_85833970',
  ),
  'form_buttons' => 
  array (
    0 => 'Block_13487715216910cde6cc9793_21665575',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16846934596910cde6cb0aa2_46132827', 'login_form_errors', $this->tplIndex);
?>


  <form id="login-form" class="form-validation" action="<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5954773086910cde6cb7f08_74808947', 'login_form_actionurl', $this->tplIndex);
?>
" method="post" novalidate>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3743167806910cde6cb8eb4_80278271', 'login_form_fields', $this->tplIndex);
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5461917126910cde6cc9125_85833970', 'login_form_footer', $this->tplIndex);
?>


    <div class="login__forgot-password text-end mb-4">
      <a href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['pages']['password']), ENT_QUOTES, 'UTF-8');?>
" rel="nofollow">
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Forgot your password?','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>

      </a>
    </div>

  </form>
<?php
}
}
/* {/block 'login_form'} */
}
