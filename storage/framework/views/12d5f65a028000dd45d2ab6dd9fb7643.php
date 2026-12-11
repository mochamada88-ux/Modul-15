<?php $__env->startSection('content'); ?>
    <div class="container mt-4">
        <div class="row mb-0">
            <div class="col-lg-6">
                <h4 class="mb-3"><?php echo e($pageTitle); ?></h4>
            </div>
            <div class="col-lg-6">
                <ul class="list-inline mb-0 float-end">
                    <li class="list-inline-item">
                        <a href="<?php echo e(route('employees.exportExcel')); ?>" class="btn btn-outline-success">
                            <i class="bi bi-download me-1"></i> to Excel
                        </a>
                    </li>
                    <li class="list-inline-item">|</li>
                    <li class="list-inline-item">
                        <a href="<?php echo e(route('employees.exportPdf')); ?>" class="btn btn-outline-danger">
                            <i class="bi bi-download me-1"></i> to PDF
                        </a>
                    </li>
                    <li class="list-inline-item">
                        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Create Employee
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="table-responsive border p-3 rounded-3">
            <table class="table table-bordered table-hover table-striped mb-0 bg-white" id="employeeTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>No.</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Position</th>
                    <th></th>
                </tr>
            </thead>
                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($employee->id); ?></td>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($employee->firstname); ?></td>
                        <td><?php echo e($employee->lastname); ?></td>
                        <td><?php echo e($employee->email); ?></td>
                        <td><?php echo e($employee->age); ?></td>
                        <td><?php echo e($employee->position->name); ?></td>
                        <td><?php echo $__env->make('employee.actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </thead>
        </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kuliah\Semester 3\PAW\modul15\resources\views/employee/index.blade.php ENDPATH**/ ?>