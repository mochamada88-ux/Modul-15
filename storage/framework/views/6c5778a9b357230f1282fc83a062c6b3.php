<?php
    $currentRouteName = Route::currentRouteName();
?>

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a href="<?php echo e(route('home')); ?>" class="navbar-brand mb-0 h1">
            <i class="bi-hexagon-fill me-2"></i> Data Master
        </a>

        <?php if(auth()->guard()->check()): ?>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <hr class="d-md-none text-white-50">

                <ul class="navbar-nav flex-row flex-wrap">
                    <li class="nav-item col-2 col-md-auto">
                        <a href="<?php echo e(route('home')); ?>" class="nav-link <?php if($currentRouteName == 'home'): ?> active <?php endif; ?>">Home</a>
                    </li>
                    <li class="nav-item col-2 col-md-auto">
                        <a href="<?php echo e(route('employees.index')); ?>" class="nav-link <?php if($currentRouteName == 'employees.index'): ?> active <?php endif; ?>">Employee</a>
                    </li>
                </ul>

                <hr class="d-md-none text-white-50">

                <a href="<?php echo e(route('profile')); ?>" class="btn btn-outline-light my-2 ms-md-auto">
                    <i class="bi-person-circle me-1"></i> <?php echo e(Auth::user()->name); ?>

                </a>

                <form action="<?php echo e(route('logout')); ?>" method="POST" class="ms-md-2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-light my-2">
                        <i class="bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</nav>
<?php /**PATH D:\Kuliah\Semester 3\PAW\modul13\resources\views/layouts/nav.blade.php ENDPATH**/ ?>