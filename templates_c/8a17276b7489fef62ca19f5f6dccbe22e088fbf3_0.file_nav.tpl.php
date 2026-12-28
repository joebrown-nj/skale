<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:33
  from 'file:inc/layout/nav.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9d84ac09_51010357',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8a17276b7489fef62ca19f5f6dccbe22e088fbf3' => 
    array (
      0 => 'inc/layout/nav.tpl',
      1 => 1788626359,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:inc/layout/landing-nav.tpl' => 1,
    'file:inc/layout/nav-main.tpl' => 1,
  ),
))) {
function content_6b329a9d84ac09_51010357 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
$_smarty_tpl->renderSubTemplate("file:inc/layout/landing-nav.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:inc/layout/nav-main.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
