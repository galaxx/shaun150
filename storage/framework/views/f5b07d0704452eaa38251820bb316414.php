<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <title><?php if(trim($__env->yieldContent('template_title'))): ?><?php echo $__env->yieldContent('template_title'); ?> | <?php endif; ?> <?php echo e(__('Site Install')); ?></title>
        <link href="<?php echo e(asset('install/css/main.css')); ?>" rel="stylesheet"/>
        <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/@mdi/font<?php echo e('@'.config('shaun_core.materialicon.version')); ?>/css/materialdesignicons.min.css">
        <?php echo $__env->yieldContent('style'); ?>
        <script>
            window.Laravel = <?php echo json_encode([
                'csrfToken' => csrf_token(),
            ]); ?>
        </script>
    </head>
    <body>
        <div class="flex justify-center items-center min-h-screen">
            <div class="mx-auto p-10 border max-w-3xl shadow-lg rounded-md bg-white">
                <h1 class="mb-10 text-3xl font-bold text-center"><?php echo e(__('Welcome to the ShaunSocial Installation')); ?></h1>
                <div class="flex space-x-4 flex-row-reverse space-x-reverse m-auto mb-6 text-center">                                                           
                    <div class="flex-1 border-t-4 pt-2 border-gray-200 <?php if (in_array(Route::current()->getName(),explode(',','install.final'))) : ?> border-base-blue active <?php endif; ?>">
                        <p class="font-semibold text-gray-300 <?php if (in_array(Route::current()->getName(),explode(',','install.final'))) : ?> text-base-blue <?php endif; ?>"><?php echo e(__('Installation Finished')); ?></p>
                    </div>
                    <div class="flex-1 border-t-4 pt-2 border-gray-200 <?php if (in_array(Route::current()->getName(),explode(',','install.admin'))) : ?> border-base-blue active <?php endif; ?>">
                        <p class="font-semibold text-gray-300 <?php if (in_array(Route::current()->getName(),explode(',','install.admin'))) : ?> text-base-blue <?php endif; ?>"><?php echo e(__('Create Admin Account')); ?></p>
                    </div>
                    <div class="flex-1 border-t-4 pt-2 border-gray-200 <?php if (in_array(Route::current()->getName(),explode(',','install.setting'))) : ?> border-base-blue active <?php endif; ?>">
                        <p class="font-semibold text-gray-300 <?php if (in_array(Route::current()->getName(),explode(',','install.setting'))) : ?> text-base-blue <?php endif; ?>"><?php echo e(__('Site Info')); ?></p>
                    </div>
                    <div class="flex-1 border-t-4 pt-2 border-gray-200 <?php if (in_array(Route::current()->getName(),explode(',','install.environmentWizard'))) : ?> border-base-blue active <?php endif; ?>">
                        <p class="font-semibold text-gray-300 <?php if (in_array(Route::current()->getName(),explode(',','install.environmentWizard'))) : ?> text-base-blue <?php endif; ?>"><?php echo e(__('Environment Settings')); ?></p>
                    </div>
                    <div class="flex-1 border-t-4 pt-2 border-gray-200 <?php if (in_array(Route::current()->getName(),explode(',','install.requirements'))) : ?> border-base-blue active <?php endif; ?>">
                        <p class="font-semibold text-gray-300 <?php if (in_array(Route::current()->getName(),explode(',','install.requirements'))) : ?> text-base-blue <?php endif; ?>"><?php echo e(__('Server Requirements')); ?></p>
                    </div>           
                </div>
                <div class="text-sm">
                    <?php if(session('message')): ?>
                        <div class="bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded relative mb-5 max-w-lg mx-auto text-center">
                            <strong>
                                <?php if(is_array(session('message'))): ?>
                                    <?php echo e(session('message')['message']); ?>

                                <?php else: ?>
                                    <?php echo e(session('message')); ?>

                                <?php endif; ?>
                            </strong>
                        </div>
                    <?php endif; ?>
                    <?php if(session()->has('errors')): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-5 max-w-lg mx-auto text-center" id="error_alert">
                            <button type="button" class="absolute top-0 right-1" id="close_alert" data-dismiss="alert" aria-hidden="true">
                                 <i class="mdi mdi-close-circle"></i>
                            </button>
                            <ul>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php echo $__env->yieldContent('container'); ?>
                </div>
            </div>
        </div>
        <?php echo $__env->yieldContent('scripts'); ?>
        <script type="text/javascript">
            var x = document.getElementById('error_alert');
            var y = document.getElementById('close_alert');

            if (y != null){
                y.onclick = function() {
                    x.style.display = "none";
                };
            }
        </script>
    </body>
</html>
<?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/layouts/master.blade.php ENDPATH**/ ?>