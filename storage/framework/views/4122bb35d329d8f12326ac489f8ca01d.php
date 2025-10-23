<?php $__env->startSection('template_title'); ?>
    <?php echo e(__('Installation Finished')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    <i class="fa fa-flag-checkered fa-fw" aria-hidden="true"></i>
    <?php echo e(__('Installation Finished')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>

    <div class="text-center">
        <a href="<?php echo e(url('/')); ?>" class="button blue"><?php echo e(__('Go to Home Page')); ?></a>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('shaun_core::install.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/finished.blade.php ENDPATH**/ ?>