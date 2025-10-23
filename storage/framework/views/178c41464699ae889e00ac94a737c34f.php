<?php $__env->startSection('template_title'); ?>
    <?php echo e(__('Step 2 | Environment Settings')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('title'); ?>
    <i class="fa fa-magic fa-fw" aria-hidden="true"></i>
    <?php echo __('Step 2 | Environment Settings'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <div class="tabs tabs-full">

        <input id="tab1" type="radio" name="tabs" class="tab-input" checked />
        <label for="" class="tab-label">
            <i class="mdi mdi-cog mdi-36px" aria-hidden="true"></i>
            <br />
            <?php echo e(__('Environment')); ?>

        </label>

        <input id="tab2" type="radio" name="tabs" class="tab-input" />
        <label for="" class="tab-label">
            <i class="mdi mdi-database mdi-36px" aria-hidden="true"></i>
            <br />
            <?php echo e(__('Database')); ?>

        </label>

        <form method="post" action="<?php echo e(route('install.environmentSaveWizard')); ?>" class="tabs-wrap" id="environment_form">
            <div class="tab" id="tab1content">
                <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">

                <div class="form-group field <?php echo e($errors->has('app_admin_prefix') ? ' has-error ' : ''); ?>">
                    <label for="app_url" class="label">
                        <?php echo e(__('Admin Prefix')); ?>

                    </label>
                    <input type="text" name="app_admin_prefix" class="input" id="app_admin_prefix" value="admin" placeholder="<?php echo e(__('Admin Prefix')); ?>" />
                    <p class="help">
                        <?php echo e(__('Please enter the admin prefix name, it will be the Admin URL of your social website. Ex: your site is at www.domain.com, you enter "myadmin" into the "Admin prefix" -> to access the admin you will enter the url www.domain.com/myadmin')); ?>

                    </p>
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('app_admin_prefix') ? '' : 'display: none'); ?>">
                        <span id="error_app_admin_prefix">
                            <?php if($errors->has('app_admin_prefix')): ?>
                                <?php echo e($errors->first('app_admin_prefix')); ?>

                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="text-center">
                    <button class="button blue" onclick="validateAction('environment', 'tab2');return false">
                        <?php echo e(__('Setup Database')); ?>

                        <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="tab" id="tab2content">

                <div class="form-group field <?php echo e($errors->has('database_connection') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_connection">
                        <?php echo e(__('Database Connection')); ?>

                    </label>
                    <select name="database_connection" id="database_connection" class="input">
                        <option value="mysql" selected><?php echo e(__('mysql')); ?></option>
                        <option value="sqlite"><?php echo e(__('sqlite')); ?></option>
                        <option value="sqlsrv"><?php echo e(__('sqlsrv')); ?></option>
                    </select>
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_connection') ? '' : 'display: none'); ?>">
                        <span id="error_database_connection">
                            <?php if($errors->has('database_connection')): ?>
                                <?php echo e($errors->first('database_connection')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="form-group field <?php echo e($errors->has('database_hostname') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_hostname">
                        <?php echo e(__('Database Host')); ?>

                    </label>
                    <input type="text" name="database_hostname" class="input" id="database_hostname" value="127.0.0.1" placeholder="<?php echo e(__('Database Host')); ?>" />
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_hostname') ? '' : 'display: none'); ?>">
                        <span id="error_database_hostname">
                            <?php if($errors->has('database_hostname')): ?>
                                <?php echo e($errors->first('database_hostname')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="form-group field <?php echo e($errors->has('database_port') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_port">
                        <?php echo e(__('Database Port')); ?>

                    </label>
                    <input type="number" name="database_port" class="input" id="database_port" value="3306" placeholder="<?php echo e(__('Database Port')); ?>" />
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_port') ? '' : 'display: none'); ?>">
                        <span id="error_database_port">
                            <?php if($errors->has('database_port')): ?>
                                <?php echo e($errors->first('database_port')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="form-group field <?php echo e($errors->has('database_name') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_name">
                        <?php echo e(__('Database Name')); ?>

                    </label>
                    <input type="text" name="database_name" class="input" id="database_name" value="" placeholder="<?php echo e(__('Database Name')); ?>" />
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_name') ? '' : 'display: none'); ?>">
                        <span id="error_database_name">
                            <?php if($errors->has('database_name')): ?>
                                <?php echo e($errors->first('database_name')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="form-group field">
                    <label class="label" for="database_prefix">
                        <?php echo e(__('Table Prefix')); ?>

                    </label>
                    <input type="text" name="database_prefix" class="input" id="database_prefix" value="" placeholder="<?php echo e(__('Table Prefix')); ?>" />
                </div>

                <div class="form-group field <?php echo e($errors->has('database_username') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_username">
                        <?php echo e(__('Database Username')); ?>

                    </label>
                    <input type="text" name="database_username" class="input" id="database_username" value="" placeholder="<?php echo e(__('Database Username')); ?>" />
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_username') ? '' : 'display: none'); ?>">
                        <span id="error_database_username">
                            <?php if($errors->has('database_username')): ?>
                                <?php echo e($errors->first('database_username')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="form-group field <?php echo e($errors->has('database_password') ? ' has-error ' : ''); ?>">
                    <label class="label" for="database_password">
                        <?php echo e(__('Database Password')); ?>

                    </label>
                    <input type="password" name="database_password" class="input" id="database_password" value="" placeholder="<?php echo e(__('Database Password')); ?>" />
                    <div class="error-block text-red-500" style="<?php echo e($errors->has('database_password') ? '' : 'display: none'); ?>">
                        <span id="error_database_password">
                            <?php if($errors->has('database_password')): ?>
                                <?php echo e($errors->first('database_password')); ?>

                            <?php endif; ?>
                            </span>
                    </div>
                </div>

                <div class="text-center">
                    <button class="button blue" onclick="validateAction('database', '');return false">
                        <?php echo e(__('Install')); ?>

                        <i class="fa fa-angle-right fa-fw" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="form-group margin-top-2">
                <div class="error-block text-red-500" style="display: none">
                    <i class="fa fa-fw fa-exclamation-triangle" aria-hidden="true"></i>
                    <span id="fatal_error"></span>
                </div>
            </div>
        </form>

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script type="text/javascript">
        var form = document.querySelector('#environment_form');

        function checkEnvironment(val) {
            var element=document.getElementById('environment_text_input');
            if(val=='other') {
                element.style.display='block';
            } else {
                element.style.display='none';
            }
        }
        function showDatabaseSettings() {
            validate("environment", "tab2");
        }
        function showApplicationSettings() {
            validate("database", 'tab3');
            document.getElementById('tab3').checked = true;
        }
        function validateAction( action, nextTab ) {
            var result = true;
            var data = new FormData(form);
            data.append("action", action);

            const xhttp = new XMLHttpRequest();
            xhttp.open("POST", "<?php echo route('install.environmentValidate'); ?>" );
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
                            if (nextTab !== ''){
                                document.getElementById(nextTab).checked = true;
                            } else {
                                form.submit();
                            }

                        }
                    }
                }
                return result;
            }

            xhttp.send(data);
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('shaun_core::install.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\shaun-project\shaun-150\packages\shaunsocial\core\src/../resources/views/install/environment-wizard.blade.php ENDPATH**/ ?>