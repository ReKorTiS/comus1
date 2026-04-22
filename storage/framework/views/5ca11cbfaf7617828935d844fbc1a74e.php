<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="<?php echo e(asset('public/tailwindcss.js')); ?>"></script>
</head>
<body class="flex flex-col h-screen">
    <header class="bg-gray-900 text-gray-50 py-2">
        <div class="container mx-auto flex justify-between items-center">
            <a href="<?php echo e(route('home')); ?>" class="flex font-bold">
                <span class="text-orange-400">Comus</span>
                <span class="text-yellow-400">Blog</span>
            </a>
            <nav>
                <a href="<?php echo e(route('register')); ?>">Register</a>
                <a href="<?php echo e(route('login')); ?>">Login</a>
            </nav>
        </div>
    </header>
    <main class="flex-grow">
        <?php echo e($slot); ?>

    </main>
    <footer class="bg-gray-900 text-gray-50 py-2 text-center">
        <div class="container mx-auto text-orange-400">
            &copy 
        <?php
            echo date('Y')
        ?>
        </div>
    </footer>
</body>
</html>
<?php /**PATH /srv/users/tgeuveyh/etskcrf-m2/resources/views/components/layout.blade.php ENDPATH**/ ?>