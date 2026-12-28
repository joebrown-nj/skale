<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:33
  from 'file:inc/layout/landing-nav.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9d91f070_78839301',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3aa2382674c1086c25d364b75067fb6a5c9aa7df' => 
    array (
      0 => 'inc/layout/landing-nav.tpl',
      1 => 1788625681,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6b329a9d91f070_78839301 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
?><header class="landing-header fixed-top clearfix menu-bar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="<?php echo $_ENV['SITE_URL'];?>
" class="brand mbtn" aria-label="landing page logo"> skale<span class="brand-dot">.</span> </a>

            <div class="d-none d-sm-flex align-items-center gap-2">
                <span class="small text-secondary">Prefer to talk?</span>
                <a href="tel:+17329254044" class="header-phone">
                    <i class="bi bi-telephone me-1"></i>
                    732-925-4044
                </a>
            </div>
        </div>
    </div>
</header>
<?php }
}
