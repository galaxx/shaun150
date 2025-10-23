<?php $__env->startSection('template_title'); ?>
    <?php echo e(__('Step 3 | Site Settings')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    <?php echo e(__('Site Setting')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <form method="post" action="<?php echo e(route('install.settingSave')); ?>" class="tabs-wrap" id="setting_form">
        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
        <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $key =  str_replace('.', '_', $setting->key);
            if($setting->key == 'site.url' && empty($setting->value)){
                $setting->value = url('/');
            }
            ?>
            <div style="<?php if($setting->key == 'site.url'): ?> display:none; <?php endif; ?>" class="form-group field <?php echo e($errors->has($key) ? ' has-error ' : ''); ?>">
                <label for="name" class="label">
                    <?php echo e(__($setting->name)); ?>

                </label>
                <?php echo $__env->make('shaun_core::admin.partial.setting.field', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="error-block text-red-500" style="<?php echo e($errors->has('app_name') ? '' : 'display: none'); ?>">
                    <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                    <span id="error_<?php echo e($key); ?>">
                        <?php if($errors->has($key)): ?>
                            <?php echo e($errors->first($key)); ?>

                        <?php endif; ?>
                        </span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="text-center">
            <button class="button blue" onclick="validateSettingForm(); return false">
                <?php echo e(__('Next')); ?>

            </button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script type="text/javascript">
        var form = document.querySelector('#setting_form');
        function validateSettingForm( ) {
            var result = true;
            var data = new FormData(form);

            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "<?php echo route('install.settingValidate'); ?>" );
            xhttp.responseType = 'json';
            xhttp.onload = function () {
                if (xhttp.readyState === xhttp.DONE) {
                    if (xhttp.status === 200) {
                        var jsonResult = xhttp.response;
                        var elems = document.querySelectorAll('.form-group');
                        var elems1 = document.querySelectorAll('.error-block');

                        [].forEach.call(elems, function(el) {
                            el.classList.remove("has-error");
                        });

                        [].forEach.call(elems1, function(el) {
                            el.style.display = "none";
                        });

                        if (jsonResult != null){
                            for (let name in jsonResult) {
                                let element = document.querySelector('#error_' + name);
                                if (element){

                                    if ( Array.isArray( jsonResult[name] ) ){
                                        element.innerHTML = jsonResult[name][0];
                                    } else {
                                        element.innerHTML = jsonResult[name];
                                    }

                                    element.closest('.error-block').style.display = "block";
                                    element.closest('.form-group').classList.add("has-error");
                                } else {
                                    let errorElement = document.querySelector('#fatal_error');
                                    errorElement.innerHTML = jsonResult[name];

                                    errorElement.closest('.error-block').style.display = "block";
                                    errorElement.closest('.form-group').classList.add("has-error");
                                }
                            }
                            result = false;
                        } else {
                            form.submit();
                        }
                    }
                }
                return result;
            }

            xhttp.send(data);
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('shaun_core::install.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/setting.blade.php ENDPATH**/ ?>