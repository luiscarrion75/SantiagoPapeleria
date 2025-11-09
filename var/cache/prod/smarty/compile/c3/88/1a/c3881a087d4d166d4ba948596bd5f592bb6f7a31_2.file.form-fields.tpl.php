<?php
/* Smarty version 4.5.5, created on 2025-11-09 10:51:51
  from 'C:\xampp\htdocs\prestashop\themes\hummingbird\templates\_partials\form-fields.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910b89744b071_04178265',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c3881a087d4d166d4ba948596bd5f592bb6f7a31' => 
    array (
      0 => 'C:\\xampp\\htdocs\\prestashop\\themes\\hummingbird\\templates\\_partials\\form-fields.tpl',
      1 => 1762624258,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/form-errors.tpl' => 1,
  ),
),false)) {
function content_6910b89744b071_04178265 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
if ($_smarty_tpl->tpl_vars['field']->value['type'] == 'hidden') {?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15407163676910b8973db949_23686957', 'form_field_item_hidden');
?>


<?php } else { ?>

  <div class="mb-3<?php if (!empty($_smarty_tpl->tpl_vars['field']->value['errors'])) {?> has-error<?php }?>">
    <?php if (($_smarty_tpl->tpl_vars['field']->value['type'] !== 'checkbox')) {?>
      <label class="form-label<?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?> required<?php }?>" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
">
        <?php if ($_smarty_tpl->tpl_vars['field']->value['type'] !== 'checkbox') {?>
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['label']), ENT_QUOTES, 'UTF-8');?>

        <?php }?>
      </label>
    <?php }?>

    <?php if ($_smarty_tpl->tpl_vars['field']->value['type'] === 'select') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16781750266910b8973e7333_36757401', 'form_field_item_select');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'countrySelect') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15466393406910b8973ef523_13576661', 'form_field_item_country');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'radio-buttons') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2534036616910b8973f6216_83926729', 'form_field_item_radio');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'checkbox') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3714124426910b8973fe053_85566654', 'form_field_item_checkbox');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'date') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11938499096910b897403aa0_19383993', 'form_field_item_date');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'birthday') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_21325610846910b89740aea3_85732142', 'form_field_item_birthday');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'password') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2808385626910b8974207c4_68248101', 'form_field_item_password');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'textarea') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14525818066910b89742b1e2_62895305', 'form_field_item_textarea');
?>


    <?php } else { ?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_81163146910b89743a335_57534231', 'form_field_item_other');
?>


    <?php }?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10326071906910b897446952_91279589', 'form_field_errors');
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15574486906910b8974479c3_15273939', 'form_field_comment');
?>

  </div>
<?php }
}
/* {block 'form_field_item_hidden'} */
class Block_15407163676910b8973db949_23686957 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_hidden' => 
  array (
    0 => 'Block_15407163676910b8973db949_23686957',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <input type="hidden" name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
">
  <?php
}
}
/* {/block 'form_field_item_hidden'} */
/* {block 'form_field_item_select'} */
class Block_16781750266910b8973e7333_36757401 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_select' => 
  array (
    0 => 'Block_16781750266910b8973e7333_36757401',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <select class="form-select" name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>>
          <option value disabled selected><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- please choose --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> selected <?php }?>><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>
</option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
      <?php
}
}
/* {/block 'form_field_item_select'} */
/* {block 'form_field_item_country'} */
class Block_15466393406910b8973ef523_13576661 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_country' => 
  array (
    0 => 'Block_15466393406910b8973ef523_13576661',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <select
        class="form-select js-country"
        name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
        <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
        >
          <option value disabled selected><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- please choose --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> selected <?php }?>><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>
</option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
      <?php
}
}
/* {/block 'form_field_item_country'} */
/* {block 'form_field_item_radio'} */
class Block_2534036616910b8973f6216_83926729 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_radio' => 
  array (
    0 => 'Block_2534036616910b8973f6216_83926729',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <div class="form-check form-check-inline">
              <input
                class="form-check-input"
                type="radio"
                name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
                id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
"
                value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
"
                <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
                <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> checked <?php }?>
              >
              <label class="form-check-label" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
">
                <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>

              </label>
            </div>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>
      <?php
}
}
/* {/block 'form_field_item_radio'} */
/* {block 'form_field_item_checkbox'} */
class Block_3714124426910b8973fe053_85566654 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_checkbox' => 
  array (
    0 => 'Block_3714124426910b8973fe053_85566654',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div class="form-check">
          <input
            class="form-check-input"
            name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            type="checkbox"
            value="1"
            id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            value="1" <?php if ($_smarty_tpl->tpl_vars['field']->value['value']) {?>checked="checked"<?php }?>
            <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
          >
          <label class="form-check-label" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
">
            <?php echo $_smarty_tpl->tpl_vars['field']->value['label'];?>

          </label>
        </div>
      <?php
}
}
/* {/block 'form_field_item_checkbox'} */
/* {block 'form_field_item_date'} */
class Block_11938499096910b897403aa0_19383993 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_date' => 
  array (
    0 => 'Block_11938499096910b897403aa0_19383993',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <input name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" class="form-control" type="date" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
"<?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?> placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
" aria-label="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>>
        <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
          <span class="form-text">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

          </span>
        <?php }?>
      <?php
}
}
/* {/block 'form_field_item_date'} */
/* {block 'form_field_item_birthday'} */
class Block_21325610846910b89740aea3_85732142 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_birthday' => 
  array (
    0 => 'Block_21325610846910b89740aea3_85732142',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\function.html_select_date.php','function'=>'smarty_function_html_select_date',),));
?>

        <div class="js-parent-focus">
          <?php ob_start();
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');
$_prefixVariable1 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');
$_prefixVariable2 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- day --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable3 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- month --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable4 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- year --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable5 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'date' ][ 0 ], array( 'Y' ))), ENT_QUOTES, 'UTF-8');
$_prefixVariable6 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'date' ][ 0 ], array( 'Y' ))), ENT_QUOTES, 'UTF-8');
$_prefixVariable7 = ob_get_clean();
echo smarty_function_html_select_date(array('field_order'=>'DMY','time'=>$_prefixVariable1,'field_array'=>$_prefixVariable2,'prefix'=>false,'reverse_years'=>true,'field_separator'=>'<br>','day_extra'=>'class="form-select"','month_extra'=>'class="form-select"','year_extra'=>'class="form-select"','day_empty'=>$_prefixVariable3,'month_empty'=>$_prefixVariable4,'year_empty'=>$_prefixVariable5,'start_year'=>$_prefixVariable6-100,'end_year'=>$_prefixVariable7),$_smarty_tpl);?>

        </div>
      <?php
}
}
/* {/block 'form_field_item_birthday'} */
/* {block 'form_field_item_password'} */
class Block_2808385626910b8974207c4_68248101 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_password' => 
  array (
    0 => 'Block_2808385626910b8974207c4_68248101',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


        <div class="input-group password-field js-parent-focus">
          <input
            class="form-control js-child-focus js-visible-password"
            name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            type="password"
            <?php if ($_smarty_tpl->tpl_vars['field']->value['autocomplete']) {?>autocomplete="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['autocomplete']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            value=""
            pattern=".{5,}"
            <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
            <?php if ((isset($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_length']))) {?>data-minlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_length']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            <?php if ((isset($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['maximum_length']))) {?>data-maxlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['maximum_length']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            <?php if ((isset($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_score']))) {?>data-minscore="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_score']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            data-bs-placement="top"
            data-bs-trigger="manual"
          >

          <button
            class="btn btn-primary"
            type="button"
            data-action="show-password"
            data-text-show="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Show Password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            data-text-hide="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Hide Password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Show Password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            aria-expanded="false"
          >
            <i class="material-icons">visibility</i>
          </button>
        </div>
      <?php
}
}
/* {/block 'form_field_item_password'} */
/* {block 'form_field_item_textarea'} */
class Block_14525818066910b89742b1e2_62895305 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_textarea' => 
  array (
    0 => 'Block_14525818066910b89742b1e2_62895305',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <textarea
            id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            class="form-control"
            name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?>placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            <?php if ($_smarty_tpl->tpl_vars['field']->value['maxLength']) {?>maxlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['maxLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
            <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['rows']))) {?>rows="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['rows']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['cols']))) {?>cols="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['cols']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          ><?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->tpl_vars['field']->value['value'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
</textarea>
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
            <span class="form-text">
              <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

            </span>
          <?php }?>
      <?php
}
}
/* {/block 'form_field_item_textarea'} */
/* {block 'form_field_item_other'} */
class Block_81163146910b89743a335_57534231 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_other' => 
  array (
    0 => 'Block_81163146910b89743a335_57534231',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <input
          class="form-control"
          name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          type="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['type']), ENT_QUOTES, 'UTF-8');?>
"
          value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
"
          <?php if ($_smarty_tpl->tpl_vars['field']->value['autocomplete']) {?>autocomplete="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['autocomplete']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?>placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ($_smarty_tpl->tpl_vars['field']->value['maxLength']) {?>maxlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['maxLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if (!empty($_smarty_tpl->tpl_vars['field']->value['minLength'])) {?>minlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['minLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          aria-label="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
        >
        <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
          <span class="form-text">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

          </span>
        <?php }?>
      <?php
}
}
/* {/block 'form_field_item_other'} */
/* {block 'form_field_errors'} */
class Block_10326071906910b897446952_91279589 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_errors' => 
  array (
    0 => 'Block_10326071906910b897446952_91279589',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php $_smarty_tpl->_subTemplateRender('file:_partials/form-errors.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errors'=>$_smarty_tpl->tpl_vars['field']->value['errors']), 0, false);
?>
    <?php
}
}
/* {/block 'form_field_errors'} */
/* {block 'form_field_comment'} */
class Block_15574486906910b8974479c3_15273939 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_comment' => 
  array (
    0 => 'Block_15574486906910b8974479c3_15273939',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php if ((!$_smarty_tpl->tpl_vars['field']->value['required'] && !in_array($_smarty_tpl->tpl_vars['field']->value['type'],array('radio-buttons','checkbox')))) {?>
        <div class="form-text"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Optional','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</div>
      <?php }?>
    <?php
}
}
/* {/block 'form_field_comment'} */
}
