<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-navy-950 !text-[15px] text-white">
    <div class="relative isolate flex min-h-[100svh] items-center justify-center overflow-hidden px-5 py-12">
        <img src="<?php echo e(asset('assets/img/kochi-metro-city-skyline-1600.webp')); ?>" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-30" aria-hidden="true">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-navy-950/80 via-navy-950/90 to-navy-950" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-gold/20 blur-3xl" aria-hidden="true"></div>
        <?php echo e($slot); ?>

    </div>
</body>
</html>
<?php /**PATH /Users/gouthamlal/Desktop/global-capability-center-LP/resources/views/layouts/auth.blade.php ENDPATH**/ ?>