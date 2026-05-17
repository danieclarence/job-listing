<!DOCTYPE html>
<html>
<head>
    <title>Job Detail</title>
    
</head>
<body>
    <nav>
        <a href="<?php echo e(route('home')); ?>">Home</a> | <a href="<?php echo e(route('jobs.index')); ?>">Jobs</a>
    </nav>
    <h1><?php echo e($job->title); ?></h1>
    <p>Salary: <?php echo e($job->salary); ?></p>
    <p>Description: <?php echo e($job->description); ?></p>
    <br>
    <a href="<?php echo e(route('jobs.index')); ?>">Back to job list</a>
</body>
</html><?php /**PATH C:\xampp\htdocs\job-list\resources\views/jobs/show.blade.php ENDPATH**/ ?>