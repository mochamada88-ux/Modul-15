<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('default', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white mb-4">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>

        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Kelompok Umur</h5>
            <canvas id="ageChart"></canvas>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script type="module">
        new Chart(document.getElementById('employeeChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels, 15, 512) ?>,
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: <?php echo json_encode($counts, 15, 512) ?>,
                }],
            },
        });

        new Chart(document.getElementById('ageChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($ageLabels, 15, 512) ?>,
                datasets: [{
                    label: 'Jumlah Karyawan',
                    data: <?php echo json_encode($ageCounts, 15, 512) ?>,
                }],
            },
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kuliah\Semester 3\PAW\modul15\resources\views/home.blade.php ENDPATH**/ ?>