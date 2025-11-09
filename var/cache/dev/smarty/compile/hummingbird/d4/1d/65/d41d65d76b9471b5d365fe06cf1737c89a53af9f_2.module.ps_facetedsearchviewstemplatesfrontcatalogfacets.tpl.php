<?php
/* Smarty version 4.5.5, created on 2025-11-09 11:36:46
  from 'module:ps_facetedsearchviewstemplatesfrontcatalogfacets.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6910c31e2f1810_55585467',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd41d65d76b9471b5d365fe06cf1737c89a53af9f' => 
    array (
      0 => 'module:ps_facetedsearchviewstemplatesfrontcatalogfacets.tpl',
      1 => 1762624260,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6910c31e2f1810_55585467 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.count.php','function'=>'smarty_modifier_count',),));
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<!-- begin C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_facetedsearch/views/templates/front/catalog/facets.tpl --><?php $_smarty_tpl->_assignInScope('componentName', 'search-filters');?>
 
<?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['displayedFacets']->value)) {?>
  <div id="search-filters" class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
 d-flex flex-direction-column flex-wrap w-100">
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10506473096910c31e294020_51335082', 'facets_title');
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10203506696910c31e299185_43236970', 'facets_clearall_button');
?>


    <div class="accordion w-100 order-1 order-md-2">
      <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['displayedFacets']->value, 'facet', false, NULL, 'facets', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['facet']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['facet']->value) {
$_smarty_tpl->tpl_vars['facet']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['total'];
?>
        <section class="facet accordion-item">
          <?php $_smarty_tpl->_assignInScope('_expand_id', call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'mt_rand' ][ 0 ], array( 10,100000 )));?>
          <?php $_smarty_tpl->_assignInScope('_collapse', true);?>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['facet']->value['filters'], 'filter');
$_smarty_tpl->tpl_vars['filter']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['filter']->value) {
$_smarty_tpl->tpl_vars['filter']->do_else = false;
?>
            <?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {
$_smarty_tpl->_assignInScope('_collapse', false);
}?>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

          <span class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-subtitle facet-title">
            <button class="accordion-button fw-bold px-0<?php if ($_smarty_tpl->tpl_vars['_collapse']->value) {?> collapsed<?php }?>" type="button" data-bs-target="#facet_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
" data-bs-toggle="collapse"<?php if (!$_smarty_tpl->tpl_vars['_collapse']->value) {?> aria-expanded="true"<?php }?>>
              <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['label']), ENT_QUOTES, 'UTF-8');?>

            </button>
          </span>
          <div id="facet_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
" class="accordion-collapse collapse<?php if (!$_smarty_tpl->tpl_vars['_collapse']->value) {?> show<?php }?>">
            <?php if (in_array($_smarty_tpl->tpl_vars['facet']->value['widgetType'],array('radio','checkbox'))) {?>
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3520957746910c31e2b6a73_97734109', 'facet_item_other');
?>


            <?php } elseif ($_smarty_tpl->tpl_vars['facet']->value['widgetType'] == 'dropdown') {?>
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15753730566910c31e2d7ef7_46445181', 'facet_item_dropdown');
?>


            <?php } elseif ($_smarty_tpl->tpl_vars['facet']->value['widgetType'] == 'slider') {?>
              <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_7823585726910c31e2e41e2_27637391', 'facet_item_slider');
?>

            <?php }?>
          </div>
          <?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_facets']->value['last'] : null)) {?><hr class="my-0"><?php }?>
        </section>
      <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    </div>
  </div>
<?php }?>
<!-- end C:\xampp\htdocs\prestashop/themes/hummingbird/modules/ps_facetedsearch/views/templates/front/catalog/facets.tpl --><?php }
/* {block 'facets_title'} */
class Block_10506473096910c31e294020_51335082 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'facets_title' => 
  array (
    0 => 'Block_10506473096910c31e294020_51335082',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <p class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-title left-block__title d-none d-md-block"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Filter By','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
</p>
    <?php
}
}
/* {/block 'facets_title'} */
/* {block 'facets_clearall_button'} */
class Block_10203506696910c31e299185_43236970 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'facets_clearall_button' => 
  array (
    0 => 'Block_10203506696910c31e299185_43236970',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\prestashop\\vendor\\smarty\\smarty\\libs\\plugins\\modifier.count.php','function'=>'smarty_modifier_count',),));
?>

      <?php if (smarty_modifier_count($_smarty_tpl->tpl_vars['activeFilters']->value)) {?>
        <div class="clear-all-wrapper w-100 order-2 order-md-1">
          <button data-search-url="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['clear_all_link']->value), ENT_QUOTES, 'UTF-8');?>
" class="btn border rounded-pill text-gray py-1 my-2 js-search-filters-clear-all">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Clear all','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

          </button>
        </div>
      <?php }?>
    <?php
}
}
/* {/block 'facets_clearall_button'} */
/* {block 'facet_item_other'} */
class Block_3520957746910c31e2b6a73_97734109 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'facet_item_other' => 
  array (
    0 => 'Block_3520957746910c31e2b6a73_97734109',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <ul  class="accordion-body px-0 mb-0 pb-1 pt-0">
                  <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['facet']->value['filters'], 'filter', false, 'filter_key');
$_smarty_tpl->tpl_vars['filter']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['filter_key']->value => $_smarty_tpl->tpl_vars['filter']->value) {
$_smarty_tpl->tpl_vars['filter']->do_else = false;
?>
                    <?php $_smarty_tpl->_assignInScope('isColorOrTexture', (isset($_smarty_tpl->tpl_vars['filter']->value['properties']['color'])) || (isset($_smarty_tpl->tpl_vars['filter']->value['properties']['texture'])));?>
                    <?php if (!$_smarty_tpl->tpl_vars['filter']->value['displayed']) {?>
                      <?php continue 1;?>
                    <?php }?>

                    <li>
                      <div class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-label facet-label<?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?> active <?php }?>">
                        <?php if ($_smarty_tpl->tpl_vars['facet']->value['multipleSelectionAllowed']) {?>
                          <div class="form-check<?php if ($_smarty_tpl->tpl_vars['isColorOrTexture']->value) {?> ps-0<?php }?>">
                            <input 
                              class="form-check-input<?php if ($_smarty_tpl->tpl_vars['isColorOrTexture']->value) {?> d-none<?php }?>" 
                              id="facet_input_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter_key']->value), ENT_QUOTES, 'UTF-8');?>
"
                              data-search-url="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                              type="checkbox"
                              <?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?>checked<?php }?>
                          >
                            <label class="form-check-label align-middle" for="facet_input_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter_key']->value), ENT_QUOTES, 'UTF-8');?>
">
                              <?php if ((isset($_smarty_tpl->tpl_vars['filter']->value['properties']['color']))) {?>
                                <span class="color color-sm me-1 align-middle<?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?> active<?php }?>" style="background-color:<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['properties']['color']), ENT_QUOTES, 'UTF-8');?>
"></span>
                                <span class="align-middle">
                                  <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                                  <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                    (<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)
                                  <?php }?>
                                </span>
                              <?php } elseif ((isset($_smarty_tpl->tpl_vars['filter']->value['properties']['texture']))) {?>
                                <span class="color color-sm me-1 texture align-middle<?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?> active<?php }?>" style="background-image:url(<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['properties']['texture']), ENT_QUOTES, 'UTF-8');?>
)"></span>
                                <span class="align-middle">
                                  <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                                  <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                    (<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)
                                  <?php }?>
                                </span>
                              <?php } else { ?>
                                <a
                                  href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                                  class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-link _gray-darker search-link js-search-link"
                                  rel="nofollow"
                              >
                                  <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                                  <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                    <span class="magnitude">(<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)</span>
                                  <?php }?>
                                </a>
                              <?php }?>
                            </label>
                          </div>
                        <?php } else { ?>
                          <div class="form-check">
                            <input
                              class="form-check-input"
                              id="facet_input_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter_key']->value), ENT_QUOTES, 'UTF-8');?>
"
                              data-search-url="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                              type="radio"
                              name="filter <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['label']), ENT_QUOTES, 'UTF-8');?>
"
                              <?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?>checked<?php }?>
                          >
                            <label class="form-check-label" for="facet_input_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter_key']->value), ENT_QUOTES, 'UTF-8');?>
">
                              <a
                                href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                                class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
-link _gray-darker search-link js-search-link"
                                rel="nofollow"
                            >
                                <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                                <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                  <span class="magnitude">(<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)</span>
                                <?php }?>
                              </a>
                            </label>
                          </div>
                        <?php }?>
                      </div>
                    </li>
                  <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                </ul>
              <?php
}
}
/* {/block 'facet_item_other'} */
/* {block 'facet_item_dropdown'} */
class Block_15753730566910c31e2d7ef7_46445181 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'facet_item_dropdown' => 
  array (
    0 => 'Block_15753730566910c31e2d7ef7_46445181',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <ul class="accordion-body">
                  <li>
                    <div class="facet-dropdown dropdown">
                      <a class="select-title" rel="nofollow" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php $_smarty_tpl->_assignInScope('active_found', false);?>
                        <span>
                          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['facet']->value['filters'], 'filter');
$_smarty_tpl->tpl_vars['filter']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['filter']->value) {
$_smarty_tpl->tpl_vars['filter']->do_else = false;
?>
                            <?php if ($_smarty_tpl->tpl_vars['filter']->value['active']) {?>
                              <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                              <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                (<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)
                              <?php }?>
                              <?php $_smarty_tpl->_assignInScope('active_found', true);?>
                            <?php }?>
                          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                          <?php if (!$_smarty_tpl->tpl_vars['active_found']->value) {?>
                            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'(no filter)','d'=>'Shop.Theme.Global'),$_smarty_tpl ) );?>

                          <?php }?>
                        </span>
                        <i class="material-icons float-end">&#xE5C5;</i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-start">
                        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['facet']->value['filters'], 'filter');
$_smarty_tpl->tpl_vars['filter']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['filter']->value) {
$_smarty_tpl->tpl_vars['filter']->do_else = false;
?>
                          <?php if (!$_smarty_tpl->tpl_vars['filter']->value['active']) {?>
                            <a
                              rel="nofollow"
                              href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                              class="dropdown-item select-list js-search-link"
                           >
                              <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['label']), ENT_QUOTES, 'UTF-8');?>

                              <?php if ($_smarty_tpl->tpl_vars['filter']->value['magnitude'] && $_smarty_tpl->tpl_vars['show_quantities']->value) {?>
                                (<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['magnitude']), ENT_QUOTES, 'UTF-8');?>
)
                              <?php }?>
                            </a>
                          <?php }?>
                        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                      </div>
                    </div>
                  </li>
                </ul>
              <?php
}
}
/* {/block 'facet_item_dropdown'} */
/* {block 'facet_item_slider'} */
class Block_7823585726910c31e2e41e2_27637391 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'facet_item_slider' => 
  array (
    0 => 'Block_7823585726910c31e2e41e2_27637391',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['facet']->value['filters'], 'filter');
$_smarty_tpl->tpl_vars['filter']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['filter']->value) {
$_smarty_tpl->tpl_vars['filter']->do_else = false;
?>
                  <div class="accordion-body faceted-filter px-0 js-faceted-filter-slider">
                    <div
                      class="faceted-slider js-faceted-slider-container"
                      data-slider-min="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['properties']['min']), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-max="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['properties']['max']), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-id="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-values="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'json_encode' ][ 0 ], array( $_smarty_tpl->tpl_vars['filter']->value['value'] ))), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-unit="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['properties']['unit']), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-label="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['facet']->value['label']), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-specifications="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'json_encode' ][ 0 ], array( $_smarty_tpl->tpl_vars['facet']->value['properties']['specifications'] ))), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-encoded-url="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['filter']->value['nextEncodedFacetsURL']), ENT_QUOTES, 'UTF-8');?>
"
                      data-slider-direction="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['language']->value['is_rtl']), ENT_QUOTES, 'UTF-8');?>
"
                  >
                    </div>
                    <div class="js-faceted-values"></div>  
                  <input 
                    type="hidden"
                    class="form-range-start js-faceted-slider js-faceted-slider-start"
                    id="slider-range_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
-start"
                  >
                  <input 
                    type="hidden"
                    class="form-range-start js-faceted-slider js-faceted-slider-end"
                    id="slider-range_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['_expand_id']->value), ENT_QUOTES, 'UTF-8');?>
-end"
                  >
                </div>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
              <?php
}
}
/* {/block 'facet_item_slider'} */
}
