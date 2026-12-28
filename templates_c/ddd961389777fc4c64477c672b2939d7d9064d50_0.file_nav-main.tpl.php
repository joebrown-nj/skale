<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:34
  from 'file:inc/layout/nav-main.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9e0d2cf6_86798007',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ddd961389777fc4c64477c672b2939d7d9064d50' => 
    array (
      0 => 'inc/layout/nav-main.tpl',
      1 => 1790122343,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:inc/layout/main-logo.tpl' => 1,
  ),
))) {
function content_6b329a9e0d2cf6_86798007 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
?><header class="main-header fixed-top clearfix menu-bar <?php if ($_smarty_tpl->getValue('p1') != '' && $_smarty_tpl->getValue('viewName') != 'landing') {?>menu-bar-bg<?php }?>">
    <nav class="navbar navbar-expand-lg sticky-top" aria-label="Main navigation">
        <div class="container">
            <?php $_smarty_tpl->renderSubTemplate("file:inc/layout/main-logo.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('nav'), 'item', false, 'key', 'name', array (
));
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('key')->value => $_smarty_tpl->getVariable('item')->value) {
$foreach0DoElse = false;
?>
                        <li class="<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('replace')($_smarty_tpl->getValue('item')['url'],'/','-');?>
 nav-item <?php if ($_smarty_tpl->getValue('p1') == $_smarty_tpl->getValue('item')['url']) {?>active<?php }?> <?php if ($_smarty_tpl->getValue('item')['children']) {?>dropdown<?php }?>">
                            <a <?php if ($_smarty_tpl->getValue('item')['children']) {?>aria-expanded="false" data-bs-toggle="dropdown" role="button"<?php }?> class="<?php if (!$_smarty_tpl->getValue('item')['children']) {?>mbtn<?php }?> <?php echo $_smarty_tpl->getValue('item')['class'];?>
 <?php if ($_smarty_tpl->getValue('p1') == $_smarty_tpl->getValue('item')['url']) {?>active<?php }?>" href="<?php echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('item')['url'];?>
" aria-label="main nav <?php echo $_smarty_tpl->getValue('item')['title'];?>
" href="<?php echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('item')['url'];?>
">
                                <?php echo $_smarty_tpl->getValue('item')['title'];?>

                            </a>

                            <?php if ($_smarty_tpl->getValue('item')['children']) {?>
                                <ul class="dropdown-menu">
                                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('item')['children'], 'child', false, NULL, 'name1', array (
));
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('child')->value) {
$foreach1DoElse = false;
?>
                                        <li><a aria-label="sub nav <?php echo $_smarty_tpl->getValue('child')['title'];?>
" class="mbtn dropdown-item" href="<?php echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('child')['url'];?>
"><i class="bi bi-<?php echo $_smarty_tpl->getValue('child')['icon'];?>
 me-2"></i><?php echo $_smarty_tpl->getValue('child')['title'];?>
</a></li>
                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

                                    <li><hr class="dropdown-divider" /></li>
                                    <li><a class="dropdown-item mbtn" aria-label="sub nav View All Solutions" href="/solutions"><i class="bi bi-grid me-2"></i>View All Solutions</a></li>
                                </ul>
                            <?php }?>
                        </li>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<?php }
}
