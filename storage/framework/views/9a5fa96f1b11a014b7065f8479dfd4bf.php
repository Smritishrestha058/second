<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
</head>

<body class="p-4">
    <?php if(Route::has('login')): ?>
    <div class="text-right">
        <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(url('/dashboard')); ?>" class="">Dashboard</a>
        <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="">Log in</a>
        <?php if(Route::has('register')): ?>
        <a href="<?php echo e(route('register')); ?>" class="ml-4">
            Register</a>
        <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <h1 class="pb-2 mb-3 font-bold border-b border-b-gray-300">
        Dogs
    </h1>
    <ul>
        <?php $__empty_1 = true; $__currentLoopData = $dogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li class="flex mb-1">
            <span class="flex-1"><?php echo e($dog->name); ?></span>
            <?php if(auth()->guard()->check()): ?>
            <form action="<?php echo e(route('dog.delete', $dog->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="p-1 bg-gray-200 border border-black">
                    Delete</button>
            </form>
            <?php endif; ?>
        </li>
        
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No dogs yet</p>
        <?php endif; ?>
    </ul>
    <?php if(auth()->guard()->check()): ?>
    <form method="post" action="<?php echo e(route('dog.create')); ?>">
        <?php echo csrf_field(); ?>
        <h3 class="pb-2 mt-4 mb-3 font-bold border-b
 border-b-gray-300">Add a new dog</h3>
        <div class="flex">
            <div class="flex-1">
                <label>Name</label>
                <input type="text" name="name" id="name" class="p-1 border border-gray-200 ">
            </div>
            <input type="submit" name="send" value="Submit" class="p-1 bg-gray-200 border border-black
 cursor-pointer">
        </div>
    </form>
    <?php endif; ?>
</body>

</html><?php /**PATH D:\laravel\second\resources\views/welcome.blade.php ENDPATH**/ ?>