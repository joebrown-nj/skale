<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:34
  from 'file:inc/layout/subnavigation.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9e75ffd7_69583987',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '305f12caf39aa1ea8bd778eebd8087e5b59d0cf9' => 
    array (
      0 => 'inc/layout/subnavigation.tpl',
      1 => 1798287044,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b329a9e75ffd7_69583987 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
if (!( !$_smarty_tpl->hasVariable('subnavigation') || empty($_smarty_tpl->getValue('subnavigation')))) {?>
    <div class="bg-white border-bottom">
        <nav class="container nav tool-nav gap-2 py-2" aria-label="Section navigation">
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('subnavigation'), 'item');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('item')->value) {
$foreach2DoElse = false;
?>
                <a class="mbtn nav-link<?php if ($_smarty_tpl->getValue('item')['isCurrent']) {?> active<?php }?>"<?php if ($_smarty_tpl->getValue('item')['isCurrent']) {?> aria-current="page"<?php }?> href="<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('item')['url'], ENT_QUOTES, 'UTF-8', true);?>
">
                    <?php if ($_smarty_tpl->getValue('item')['icon']) {?><i class="bi bi-<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('item')['icon'], ENT_QUOTES, 'UTF-8', true);?>
 me-2" aria-hidden="true"></i><?php }?>
                    <?php echo htmlspecialchars((string)$_smarty_tpl->getValue('item')['title'], ENT_QUOTES, 'UTF-8', true);?>

                </a>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </nav>
    </div>
<?php }
}
}
