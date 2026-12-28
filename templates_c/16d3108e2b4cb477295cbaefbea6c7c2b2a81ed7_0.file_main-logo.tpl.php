<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:34
  from 'file:inc/layout/main-logo.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9e4f4773_24545286',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '16d3108e2b4cb477295cbaefbea6c7c2b2a81ed7' => 
    array (
      0 => 'inc/layout/main-logo.tpl',
      1 => 1792700633,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b329a9e4f4773_24545286 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
?><a href="<?php echo $_ENV['SITE_URL'];?>
" class="logo-text fw-bold BricolageGrotesque-ExtraBold main-logo clearfix mbtn" aria-label="logo">
        <?php echo $_ENV['SITE_NAME_LOGO'];?>
<span class="brand-color">.</span>
</a>
<?php }
}
