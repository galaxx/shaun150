<?php $options = getTimezoneList()?>
<div class="control-field">
    <select id="<?php echo e($setting->key); ?>" name="<?php echo e($setting->key); ?>" class="input form-select setting_select">
        <?php if(!empty($options)): ?>
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($index); ?>" <?php if($setting->value == $index): ?> selected="selected" <?php endif; ?>><?php echo e(__($option)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </select>
</div><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/admin/partial/setting/name/timezone.blade.php ENDPATH**/ ?>