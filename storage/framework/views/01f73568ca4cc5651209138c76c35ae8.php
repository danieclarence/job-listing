<!DOCTYPE html>
<html>
<head>
    <title>Available Jobs</title>

</head>
<body>
    <nav>
        <a href="<?php echo e(route('home')); ?>">Home</a> | <a href="<?php echo e(route('jobs.index')); ?>">Jobs</a>
    </nav>
    <h1>Available Jobs</h1>
    <ul>
        <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a href="<?php echo e(route('jobs.show', $job->id)); ?>">
                <?php echo e($job->title); ?> - <?php echo e($job->salary); ?>

            </a>
        </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</body>
</html><?php /**PATH C:\xampp\htdocs\job-list\resources\views/jobs/index.blade.php ENDPATH**/ ?>