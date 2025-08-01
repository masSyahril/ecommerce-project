<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #7f5af0, #2cb67d);
    }
    .glass {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center font-sans text-gray-900">

  <div class="glass max-w-md w-full mx-4 rounded-2xl shadow-xl p-10 text-white">
    <h2 class="text-3xl font-bold text-center mb-8">Welcome Back</h2>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
        <?= session()->getFlashdata('error') ?>
      </div>

       <?php session()->getFlashdata('error'); ?>
    <?php endif; ?>

    <form method="post" action="<?= base_url('/login/auth') ?>" class="space-y-6">
      
       
      <div>
        <label class="block mb-2 text-lg">Email Address</label>
        <input type="text" name="username" placeholder="username"
          class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-white border border-white/30 focus:ring-4 focus:ring-white/50 focus:outline-none" required>
      </div>

      <div>
        <label class="block mb-2 text-lg">Password</label>
        <input type="password" name="password" placeholder="••••••••"
          class="w-full px-4 py-3 rounded-lg bg-white bg-opacity-20 text-white placeholder-white border border-white/30 focus:ring-4 focus:ring-white/50 focus:outline-none" required>
      </div>

      <button type="submit"
        class="w-full py-3 bg-white text-purple-700 font-semibold rounded-lg hover:bg-purple-200 transition ease-in-out duration-300">
        Log In
      </button>
    </form>

    <p class="mt-8 text-center text-sm text-white/80">
      Don't have an account?
      <a href="registration" class="underline hover:text-white">Register now</a>
    </p>
  </div>

</body>
</html>
