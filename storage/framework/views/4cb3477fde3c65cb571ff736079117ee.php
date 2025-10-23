<?php if($setting->type == "text"): ?>
    <input type="text" id="<?php echo e($setting->key); ?>" class="input form-control setting_input_text" name="<?php echo e($setting->key); ?>" value="<?php echo e($setting->value); ?>">
<?php elseif($setting->type == "number"): ?>
    <input type="number" id="<?php echo e($setting->key); ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57" step="1" class="input form-control setting_input_text" name="<?php echo e($setting->key); ?>" value="<?php echo e($setting->value); ?>" min="0">
<?php elseif($setting->type == "amount"): ?>
    <input type="number" id="<?php echo e($setting->key); ?>" inputmode="decimal" step="0.01" class="input form-control setting_input_text" name="<?php echo e($setting->key); ?>" value="<?php echo e($setting->value); ?>">
<?php elseif($setting->type == "password"): ?>
    <input type="password" readonly="readonly" onfocus="this.removeAttribute('readonly');" id="<?php echo e($setting->key); ?>" class="input form-control setting_input_text allow_readonly" name="<?php echo e($setting->key); ?>" value="<?php echo e($setting->value); ?>">
<?php elseif($setting->type == "textarea"): ?>
    <textarea id="<?php echo e($setting->key); ?>" class="form-control setting_textarea" name="<?php echo e($setting->key); ?>" rows="4"><?php echo e($setting->value ?? ''); ?></textarea>
<?php elseif($setting->type == "image"): ?>
    <?php 
        $params = $setting->getParams();
        $styleWidth = isset($params['style_width']) ? $params['style_width'] : '';
        $class = isset($params['class']) ? $params['class'] : '';
    ?>
    <?php if($setting->value): ?>
        <div class="img_settings_container mb-3">
            <div class="img_settings_container_wrapper mb-2">
                <img width="<?php echo e($styleWidth); ?>" class="img-fluid <?php echo e($class); ?>" src="<?php echo e($setting->getFile('value')->getUrl()); ?>">
            </div>
            <a class="btn-filled-red admin_modal_confirm_delete" data-url="<?php echo e(route('admin.setting.delete_image',$setting->id)); ?>" href="javascript:void(0);">
                <?php echo e(__('Delete')); ?>

            </a>
        </div>
    <?php elseif(isset($params['default'])): ?>
        <div class="img_settings_container mb-3">            
            <img width="<?php echo e($styleWidth); ?>" class="img-fluid <?php echo e($class); ?>" src="<?php echo e(asset($params['default'])); ?>">
        </div>
    <?php endif; ?>
    <input type="file" id="<?php echo e($setting->key); ?>" name="<?php echo e($setting->key); ?>" class="form-control setting_photo">
<?php elseif($setting->type == "select"): ?>
    <?php $options = $setting->getParams();?>
    <?php $selected_value = (isset($setting->value) && !empty($setting->value)) ? $setting->value : NULL; ?>
    <select id="<?php echo e($setting->key); ?>" name="<?php echo e($setting->key); ?>" class="form-select setting_select">
        <?php if(!empty($options)): ?>
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($index); ?>" <?php if($selected_value == $index): ?> selected="selected" <?php endif; ?>><?php echo e(__($option)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </select>
<?php elseif($setting->type == "radio"): ?>
    <?php $options = $setting->getParams();?>
    <?php $selected_value = (isset($setting->value) && !empty($setting->value)) ? $setting->value : NULL; ?>
    <?php if(!empty($options)): ?>
        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="form-check">
                <input class="form-check-input setting_radio" type="radio" name="<?php echo e($setting->key); ?>" id="option-<?php echo e($index); ?>" value="<?php echo e($index); ?>" <?php if($index == key($options) && $selected_value === NULL): ?> checked <?php endif; ?> <?php if($selected_value == $index): ?> checked <?php endif; ?>>
                <label class="form-check-label" for="option-<?php echo e($index); ?>">
                    <?php echo e(__($option)); ?>

                </label>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php elseif($setting->type == "checkbox"): ?>
    <?php $checked = (isset($setting->value) && $setting->value == 1) ? true : false; ?>
    <div class="form-check form-switch form-switch-lg form-switch-center">
        <input name="<?php echo e($setting->key); ?>" type="checkbox" <?php echo e(($checked) ? 'checked' : ''); ?> value="1" id="<?php echo e($setting->key); ?>" class="form-check-input setting_checkbox">
    </div>
<?php elseif($setting->type == "blade"): ?>
    <?php $params = $setting->getParams();?>
    <?php $path = $params['path']?>
    <?php if ($__env->exists($path,['params'=> $params,'setting' => $setting])) echo $__env->make($path,['params'=> $params,'setting' => $setting], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/admin/partial/setting/field.blade.php ENDPATH**/ ?>