<?php
/* Smarty version 4.5.5, created on 2025-11-09 12:30:58
  from 'module:ps_contactinfops_contactinforich.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910cfd2d69e95_16411892',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '628089b29e2c5fb69de1c5694b088f988b830ba7' => 
    array (
      0 => 'module:ps_contactinfops_contactinforich.tpl',
      1 => 1762624261,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910cfd2d69e95_16411892 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\function.mailto.php','function'=>'smarty_function_mailto',),));
?>
<!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_contactinfo/ps_contactinfo-rich.tpl --><div class="contact__details">
  <p class="h2 contact__title"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Store information','d'=>'Shop.Theme.Global'),$_smarty_tpl ) );?>
</p>
  <div class="contact__item">
    <i class="material-icons" aria-hidden="true">&#xE55F;</i>
    <div class="contact__info"><?php echo $_smarty_tpl->tpl_vars['contact_infos']->value['address']['formatted'];?>
</div>
  </div>
  <?php if ($_smarty_tpl->tpl_vars['contact_infos']->value['phone']) {?>
    <hr/>
    <div class="contact__item">
      <i class="material-icons" aria-hidden="true">&#xE0CD;</i>
      <div class="contact__info"><a href="tel:<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['contact_infos']->value['phone']), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['contact_infos']->value['phone']), ENT_QUOTES, 'UTF-8');?>
</a></div>
    </div>
  <?php }?>
  <?php if ($_smarty_tpl->tpl_vars['contact_infos']->value['fax']) {?>
    <hr/>
    <div class="contact__item">
      <i class="material-icons" aria-hidden="true">&#xE0DF;</i>
      <div class="contact__info"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['contact_infos']->value['fax']), ENT_QUOTES, 'UTF-8');?>
</div>
    </div>
  <?php }?>
  <?php if ($_smarty_tpl->tpl_vars['contact_infos']->value['email'] && $_smarty_tpl->tpl_vars['display_email']->value) {?>
    <hr/>
    <div class="contact__item">
      <i class="material-icons" aria-hidden="true">&#xE158;</i>
      <div class="contact__info contact__info--email"><?php echo smarty_function_mailto(array('address'=>$_smarty_tpl->tpl_vars['contact_infos']->value['email'],'encode'=>"javascript"),$_smarty_tpl);?>
</div>
    </div>
  <?php }?>
  <?php if (!empty($_smarty_tpl->tpl_vars['contact_infos']->value['details'])) {?>
    <hr/>
    <div class="contact__item">
      <i class="material-icons" aria-hidden="true">&#xE88E;</i>
      <div class="contact__info"><?php echo call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'nl2br' ][ 0 ], array( $_smarty_tpl->tpl_vars['contact_infos']->value['details'] ));?>
</div>
    </div>
  <?php }?>
</div>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_contactinfo/ps_contactinfo-rich.tpl --><?php }
}
