<?php $__env->startSection('template_title'); ?>
    <?php echo e(__('Step 4 | Create Admin Account')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    <?php echo e(__('Create Admin Account')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <form method="post" action="<?php echo e(route('install.adminSave')); ?>" class="tabs-wrap" id="create_admin_form">
        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
        <div class="form-group field <?php echo e($errors->has('name') ? ' has-error ' : ''); ?>">
            <label for="name" class="label">
                <?php echo e(__('Name')); ?>

            </label>
            <input type="text" name="name" class="input" id="name" value="" />
            <div class="error-block text-red-500" style="<?php echo e($errors->has('app_name') ? '' : 'display: none'); ?>">
                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                <span id="error_name">
                        <?php if($errors->has('name')): ?>
                        <?php echo e($errors->first('name')); ?>

                    <?php endif; ?>
                        </span>
            </div>
        </div>

        <div class="form-group field <?php echo e($errors->has('email') ? ' has-error ' : ''); ?>">
            <label for="email" class="label">
                <?php echo e(__('Email')); ?>

            </label>
            <input type="text" name="email" class="input" id="email" value="" />
            <div class="error-block text-red-500" style="<?php echo e($errors->has('app_name') ? '' : 'display: none'); ?>">
                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                <span id="error_email">
                        <?php if($errors->has('email')): ?>
                        <?php echo e($errors->first('email')); ?>

                    <?php endif; ?>
                        </span>
            </div>
        </div>

        <div class="form-group field <?php echo e($errors->has('password') ? ' has-error ' : ''); ?>">
            <label for="password" class="label">
                <?php echo e(__('Password')); ?>

            </label>
            <input type="password" name="password" class="input" id="password" value="" />
            <div class="error-block text-red-500" style="<?php echo e($errors->has('app_name') ? '' : 'display: none'); ?>">
                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                <span id="error_password">
                        <?php if($errors->has('password')): ?>
                        <?php echo e($errors->first('password')); ?>

                    <?php endif; ?>
                        </span>
            </div>
        </div>

        <div class="form-group field <?php echo e($errors->has('confirm_password') ? ' has-error ' : ''); ?>">
            <label for="confirm_password" class="label">
                <?php echo e(__('Confirm Password')); ?>

            </label>
            <input type="password" name="confirm_password" class="input" id="confirm_password" value="" />
            <div class="error-block text-red-500" style="<?php echo e($errors->has('app_name') ? '' : 'display: none'); ?>">
                <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                <span id="error_confirm_password">
                        <?php if($errors->has('confirm_password')): ?>
                        <?php echo e($errors->first('confirm_password')); ?>

                    <?php endif; ?>
                        </span>
            </div>
        </div>

        <div class="text-center">
            <button class="button blue" onclick="validateAdminForm(); return false">
                <?php echo e(__('Save')); ?>

            </button>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script type="text/javascript">
        var form = document.querySelector('#create_admin_form');
        function validateAdminForm( ) {
            var result = true;
            var data = new FormData(form);

            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "<?php echo route('install.adminValidate'); ?>" );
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

<?php echo $__env->make('shaun_core::install.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/admin.blade.php ENDPATH**/ ?>