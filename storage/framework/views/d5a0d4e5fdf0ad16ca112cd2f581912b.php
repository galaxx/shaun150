<?php $__env->startSection('template_title'); ?>
    <?php echo e(__('Step 1 | Server Requirements')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    <i class="fa fa-list-ul fa-fw" aria-hidden="true"></i>
    <?php echo e(__('Server Requirements')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <ul class="list-none m-0 p-0 mb-4 border">
        <li class="bg-base-blue text-white p-3">
            <strong><?php echo e(__('Php')); ?></strong>
        </li>
        <li class="border-t py-2 px-3 relative">
            <?php echo e(__('Php (version :version required)', ['version'=> $phpSupportInfo['minimum']])); ?>

            <span class="flex justify-center items-center p-2 absolute top-0 right-0 bottom-0 font-bold text-md bg-gray-100">
                <i class="mdi mdi-<?php echo e($phpSupportInfo['supported'] ? 'check-circle-outline text-green-500' : 'alert-circle-outline text-red-500'); ?> mr-1"></i>
                <?php echo e($phpSupportInfo['current']); ?>

            </span>
        </li>
    </ul>
    <?php $__currentLoopData = $requirements['requirements']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $requirement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <ul class="list-none m-0 p-0 mb-4 border">
            <li class="bg-base-blue text-white p-3">
                <strong><?php echo e(__('Php extends')); ?></strong>
            </li>
            <?php $__currentLoopData = $requirements['requirements'][$type]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extention => $enabled): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="border-t py-2 px-3 relative">
                    <?php echo e($extention); ?>

                    <i class="mdi mdi-<?php echo e($enabled ? 'check-circle-outline text-green-500' : 'alert-circle-outline text-red-500'); ?> absolute top-2 right-3"></i>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <ul class="list-none m-0 p-0 mb-4 border">
        <li class="bg-base-blue text-white p-3"><strong><?php echo e(__('Permissions')); ?></strong></li>
        <?php $__currentLoopData = $permissions['permissions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="border-t py-2 px-3 relative">
                <?php echo e($permission['folder']); ?>

                <span class="flex justify-center items-center p-2 absolute top-0 right-0 bottom-0 font-bold text-md bg-gray-100">
                <i class="mdi mdi-<?php echo e($permission['isSet'] ? 'check-circle-outline text-green-500' : 'alert-circle-outline text-red-500'); ?> mr-1"></i>
                    <?php echo e($permission['permission']); ?>

                </span>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <ul class="list-none m-0 p-0 mb-4 border">
        <li class="bg-base-blue text-white p-3"><strong><?php echo e(__('Write folders')); ?></strong></li>
        <?php $__currentLoopData = $writeFolders['folders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="border-t py-2 px-3 relative">
                <?php echo e($folder['folder']); ?>

                <span class="flex justify-center items-center p-2 absolute top-0 right-0 bottom-0 font-bold text-md bg-gray-100">
                    <i class="mdi mdi-<?php echo e($folder['isSet'] ? 'check-circle-outline text-green-500' : 'alert-circle-outline text-red-500'); ?> mr-1"></i>
                </span>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <?php if( ! isset($requirements['errors']) && $phpSupportInfo['supported'] && ! isset($permissions['errors']) && ! isset($writeFolders['errors']) ): ?>
        <div class="text-center mt-10">
            <a class="button blue" href="<?php echo e(route('install.environmentWizard')); ?>">
                <?php echo e(__('Set Environment')); ?>

                <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
            </a>
        </div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('shaun_core::install.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/requirements.blade.php ENDPATH**/ ?>