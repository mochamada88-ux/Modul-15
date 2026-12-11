<?php $__env->startSection('content'); ?>
<div class="container-sm my-5">
    <form action="<?php echo e(route('upload-example')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-5">
                <div class="mb-3 text-center">
                    <i class="bi-cloud-upload fs-1"></i>
                    <h4>Upload Example</h4>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="avatar" class="form-label">Avatar</label>
                    <input class="form-control" type="file" name="avatar" id="avatar">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-dark btn-lg mt-3">
                        <i class="bi-upload me-2"></i> Upload
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kuliah\Semester 3\PAW\modul14\resources\views/upload_example.blade.php ENDPATH**/ ?>