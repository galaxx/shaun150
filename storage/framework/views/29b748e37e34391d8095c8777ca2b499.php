<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
        <?php
            $titlePage = '';
            $titlePage .= setting('site.title');
            if (isset($title)) {
                $titlePage .=  ' | ' .$title;
            }

            $descriptionPage = setting('site.description');
            if (! empty($description)) {
                $descriptionPage = $description;
            }
        ?>

        <title><?php echo makeTextForHeader($titlePage, false); ?></title>
        <meta name="description" content="<?php echo makeTextForHeader($descriptionPage); ?>" />
        <meta name="keywords" content="<?php if(! empty($keywords)): ?> <?php echo makeTextForHeader($keywords); ?> <?php else: ?> <?php echo makeTextForHeader(setting('site.keywords')); ?> <?php endif; ?>"/>

        <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        
        <meta property="og:site_name" content="<?php echo makeTextForHeader(setting('site.title')); ?>" />
        <meta property="og:title" content="<?php echo makeTextForHeader($titlePage); ?>" />
        <meta property="og:description" content="<?php echo makeTextForHeader($descriptionPage); ?>" />
        <meta property="og:url" content="<?php echo e(url()->full()); ?>" />
        <meta property="og:image" content="<?php if(isset($ogImage)): ?><?php echo e($ogImage); ?><?php else: ?><?php echo e(setting('site.og_image')); ?><?php endif; ?>" />

        <!-- Styles -->
        <?php echo app('Illuminate\Foundation\Vite')('resources/css/main.css'); ?>
        <?php if($theme): ?>
            <link rel="stylesheet" href="<?php echo e($theme->getAssetCss()); ?>?<?php echo e(setting('site.cache_number')); ?>" />
        <?php endif; ?>

        <!-- Script -->
        <script>
            window.siteConfig = {
                siteUrl: '<?php echo e(setting('site.url')); ?>',
                siteLogo: '<?php echo e(setting('site.logo')); ?>',
                siteLogoDarkMode: '<?php echo e(setting('site.logo_darkmode')); ?>',
                headerMobileLogo: '<?php echo e(setting('site.header_mobile_logo_mobile')); ?>',
                headerMobileLogoDarkMode: '<?php echo e(setting('site.header_mobile_logo_mobile_darkmode')); ?>',
                languageDefault : '<?php echo e(Config::get('app.locale')); ?>',
                languages : <?php echo e(Js::from($languages)); ?>,
                siteName: '<?php echo makeTextForHeader(setting('site.title')); ?>',
                mustLogin: <?php if(isset($mustLogin)): ?><?php echo e($mustLogin); ?> <?php else: ?> false <?php endif; ?>,
                cdn: '<?php if(config('disks.public.url')): ?><?php echo e(config('disks.public.url')); ?><?php else: ?><?php echo e(setting('site.url')); ?><?php endif; ?>',                
                profilePrefix: '<?php echo e(config('shaun_core.core.prefix_profile')); ?>',
                offline: <?php if(setting('site.offline')): ?> true <?php else: ?> false <?php endif; ?>,
                recaptchaType: '<?php echo e(setting('spam.capcha_type')); ?>',
                recapchaPublicKey : '<?php echo e(setting('spam.recapcha_public_key')); ?>',
                turnstileSiteKey : '<?php echo e(setting('spam.turnstile_site_key')); ?>',
                cacheNumber: '<?php echo e(setting('site.cache_number')); ?>',
                rtl: <?php if($rtl): ?> true <?php else: ?> false <?php endif; ?>,
                forceLogin: <?php if(setting('feature.force_login')): ?> true <?php else: ?> false <?php endif; ?>,
                dataExtra: '<?php if(isset($dataExtra)): ?><?php echo e(json_encode($dataExtra)); ?><?php endif; ?>',
            }
        </script>

        <?php echo setting('site.head_script'); ?>

    </head>
    <body class="bg-body text-main-color dark:bg-dark-body dark:text-white">
        <div id="app"></div>
        <?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
        <?php echo setting('site.body_script'); ?>

    </body>
</html>
<?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/app.blade.php ENDPATH**/ ?>