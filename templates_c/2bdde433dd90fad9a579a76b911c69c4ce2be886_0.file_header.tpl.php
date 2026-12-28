<?php
/* Smarty version 5.7.0, created on 2026-12-28 17:21:33
  from 'file:inc/layout/header.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6b329a9d164768_62895763',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2bdde433dd90fad9a579a76b911c69c4ce2be886' => 
    array (
      0 => 'inc/layout/header.tpl',
      1 => 1798478421,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:inc/layout/nav.tpl' => 1,
    'file:inc/layout/subnavigation.tpl' => 1,
  ),
))) {
function content_6b329a9d164768_62895763 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\wamp64\\www\\skaleup\\src\\Views\\templates\\inc\\layout';
if ((true && ($_smarty_tpl->hasVariable('header') && null !== ($_smarty_tpl->getValue('header') ?? null))) && $_smarty_tpl->getValue('header') === 'false') {?>

<?php } else { ?>
    <!doctype html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['title'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['title'];?>
 | <?php echo $_ENV['SITE_NAME'];
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null))) && (true && (true && null !== ($_smarty_tpl->getValue('page')['content']->metaTitle ?? null))) && $_smarty_tpl->getValue('page')['content']->metaTitle != '') {
echo $_smarty_tpl->getValue('page')['content']->metaTitle;?>
 | <?php echo $_ENV['SITE_NAME'];
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('data')['blogDetail']->metaTitle ?? null))) && $_smarty_tpl->getValue('data')['blogDetail']->metaTitle != '') {
echo $_smarty_tpl->getValue('data')['blogDetail']->metaTitle;?>
 | blog | <?php echo $_ENV['SITE_NAME'];
} else {
echo $_ENV['SITE_NAME'];
}?></title>
            <meta name="description" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['description'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['description'];
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null))) && (true && (true && null !== ($_smarty_tpl->getValue('page')['content']->metaDescription ?? null)))) {
echo $_smarty_tpl->getValue('page')['content']->metaDescription;
}
if ((true && (true && null !== ($_smarty_tpl->getValue('data')['blogDetail']->metaDescription ?? null)))) {
echo $_smarty_tpl->getValue('data')['blogDetail']->metaDescription;
}?>">
            <meta name="keywords" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null))) && (true && (true && null !== ($_smarty_tpl->getValue('page')['content']->metaKeywords ?? null)))) {
echo $_smarty_tpl->getValue('page')['content']->metaKeywords;
}
if ((true && (true && null !== ($_smarty_tpl->getValue('data')['blogDetail']->metaKeywords ?? null)))) {
echo $_smarty_tpl->getValue('data')['blogDetail']->metaKeywords;
}?>">
            <meta name="author" content="<?php echo $_ENV['SITE_NAME'];?>
">
            <meta name="robots" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['robots'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['robots'];
} else { ?>index,follow<?php }?>">

                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

            <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
            <link href="<?php echo $_ENV['WEB_ROOT'];?>
css/style.min.css" rel="stylesheet">
            <link href="<?php echo $_ENV['WEB_ROOT'];?>
css/templates.min.css" rel="stylesheet">
            <link rel="canonical" href="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['canonical'] ?? null)))) {
echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('data')['seo']['canonical'];
} else {
echo $_ENV['SITE_URL'];
if ($_smarty_tpl->getValue('p1')) {?>/<?php echo $_smarty_tpl->getValue('p1');
}
if ($_smarty_tpl->getValue('p2')) {?>/<?php echo $_smarty_tpl->getValue('p2');
}
if ($_smarty_tpl->getValue('p3')) {?>/<?php echo $_smarty_tpl->getValue('p3');
}
}?>" />
            <link rel="preconnect" href="https://challenges.cloudflare.com" />

            <!-- Open Graph -->
            <meta property="og:title" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['title'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['title'];
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null))) && (true && (true && null !== ($_smarty_tpl->getValue('page')['content']->metaTitle ?? null))) && $_smarty_tpl->getValue('page')['content']->metaTitle != '') {
echo $_smarty_tpl->getValue('page')['content']->metaTitle;
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('data')['blogDetail']->metaTitle ?? null)))) {
echo $_smarty_tpl->getValue('data')['blogDetail']->metaTitle;
} else {
echo $_ENV['SITE_NAME'];
}?>">
            <meta property="og:description" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['description'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['description'];
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null))) && (true && (true && null !== ($_smarty_tpl->getValue('page')['content']->metaDescription ?? null)))) {
echo $_smarty_tpl->getValue('page')['content']->metaDescription;
} elseif ((true && (true && null !== ($_smarty_tpl->getValue('data')['blogDetail']->metaDescription ?? null)))) {
echo $_smarty_tpl->getValue('data')['blogDetail']->metaDescription;
}?>">
            <meta property="og:type" content="<?php if ((true && ($_smarty_tpl->hasVariable('p1') && null !== ($_smarty_tpl->getValue('p1') ?? null))) && $_smarty_tpl->getValue('p1') == 'blog' && $_smarty_tpl->getValue('p3')) {?>article<?php } else { ?>website<?php }?>">
            <meta property="og:url" content="<?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['canonical'] ?? null)))) {
echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('data')['seo']['canonical'];
} else {
echo $_ENV['SITE_URL'];
if ($_smarty_tpl->getValue('p1')) {?>/<?php echo $_smarty_tpl->getValue('p1');
}
if ($_smarty_tpl->getValue('p2')) {?>/<?php echo $_smarty_tpl->getValue('p2');
}
if ($_smarty_tpl->getValue('p3')) {?>/<?php echo $_smarty_tpl->getValue('p3');
}
}?>">
            <meta property="og:image" content="<?php echo $_ENV['SITE_URL'];
if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['image'] ?? null)))) {
echo $_smarty_tpl->getValue('data')['seo']['image'];
} else { ?>/images/social-banner-logo.png<?php }?>">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:site_name" content="<?php echo $_ENV['SITE_NAME'];?>
">

            <?php if ((true && (true && null !== ($_smarty_tpl->getValue('data')['seo']['canonical'] ?? null)))) {?>
                <?php echo '<script'; ?>
 type="application/ld+json">
                    {
                    "@context": "https://schema.org",
                    "@type": "WebApplication",
                    "name": "<?php echo strtr((string)$_smarty_tpl->getValue('data')['seo']['title'], array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
",
                    "description": "<?php echo strtr((string)$_smarty_tpl->getValue('data')['seo']['description'], array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
",
                    "url": "<?php echo $_ENV['SITE_URL'];
echo $_smarty_tpl->getValue('data')['seo']['canonical'];?>
",
                    "applicationCategory": "BusinessApplication",
                    "operatingSystem": "Web",
                    "offers": {
                    "@type": "Offer",
                    "price": "0",
                    "priceCurrency": "USD"
                    },
                    "provider": {
                    "@type": "Organization",
                    "name": "Skale",
                    "url": "<?php echo $_ENV['SITE_URL'];?>
"
                    }
                    }
                <?php echo '</script'; ?>
>
            <?php }?>

            
            <!-- Meta Pixel Code -->
            <?php echo '<script'; ?>
>
                
                    !function(f,b,e,v,n,t,s)
                    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
                    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
                    n.queue=[];t=b.createElement(e);t.async=!0;
                    t.src=v;s=b.getElementsByTagName(e)[0];
                    s.parentNode.insertBefore(t,s)}(window, document,'script',
                    'https://connect.facebook.net/en_US/fbevents.js');
                    fbq('init', '341250316314045');
                
            <?php echo '</script'; ?>
>

            <noscript>
                <img height="1" width="1" class="hidden-tracking-pixel" src="https://www.facebook.com/tr?id=341250316314045&ev=PageView&noscript=1"/>
            </noscript>
            <!-- End Meta Pixel Code -->

            <?php echo '<script'; ?>
 async src="https://www.googletagmanager.com/gtag/js?id=G-5HMT5HBM1Y"><?php echo '</script'; ?>
>
            <?php echo '<script'; ?>
 src="<?php echo $_ENV['WEB_ROOT'];?>
js/google.min.js"><?php echo '</script'; ?>
>
        </head>

        <body
        data-route-path="<?php if ($_smarty_tpl->getValue('uri')) {?>/<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('uri'), ENT_QUOTES, 'UTF-8', true);
} else { ?>/<?php }?>"
        data-page-type="<?php if ($_smarty_tpl->getValue('viewName') == 'landing') {?>landing<?php } elseif ($_smarty_tpl->getValue('viewName') == 'home') {?>home<?php } elseif ($_smarty_tpl->getValue('viewName') == 'contact') {?>contact<?php } elseif ($_smarty_tpl->getValue('viewName') == 'portfolio') {?>portfolio<?php } elseif ($_smarty_tpl->getValue('viewName') == 'thank-you') {?>thank-you<?php } elseif ($_smarty_tpl->getValue('p1') == 'blog' && $_smarty_tpl->getValue('p2') && $_smarty_tpl->getValue('p3')) {?>blog-article<?php } elseif ($_smarty_tpl->getValue('p1') == 'blog') {?>blog<?php } elseif ($_smarty_tpl->getValue('p1') == $_ENV['URL_SERVICES_SOLUTIONS'] && $_smarty_tpl->getValue('p2')) {?>service-detail<?php } elseif ($_smarty_tpl->getValue('p1') == $_ENV['URL_SERVICES_SOLUTIONS']) {?>service-list<?php } elseif ((true && (true && null !== ($_smarty_tpl->getValue('page')['content'] ?? null)))) {?>content<?php } else { ?>page<?php }?>"
        data-view-name="<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('viewName'), ENT_QUOTES, 'UTF-8', true);?>
"
        >

        <div id="overlay">
            <div class="loader"></div>
        </div>

        <?php $_smarty_tpl->renderSubTemplate("file:inc/layout/nav.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

        <div class="page-content">
        <?php }?>
        <?php $_smarty_tpl->renderSubTemplate("file:inc/layout/subnavigation.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
