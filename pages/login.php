<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login & Register | Diet of the Word</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 to-indigo-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-lg bg-white shadow-xl rounded-2xl p-8 space-y-6">

    <!-- Header -->
    <div class="text-center">
      <h1 class="text-4xl font-extrabold text-indigo-700">Welcome Back</h1>
      <p class="text-gray-500 mt-2 text-sm">Please login to continue to your dashboard.</p>
    </div>

    <!-- Tabs -->
    <div class="flex justify-center space-x-6 border-b pb-4">
      <button id="login-tab" onclick="showTab('login')" class="text-gray-500 border-b-2 px-4 pb-2 font-medium border-transparent focus:outline-none transition-all">Login</button>
      <button id="register-tab" onclick="showTab('register')" class="text-gray-500 border-b-2 px-4 pb-2 font-medium border-transparent focus:outline-none transition-all">Register</button>
    </div>

    <!-- Login Form -->
    <form id="login-form" action="login_process.php" method="POST" class="space-y-6 hidden">
      <h2 class="text-xl font-semibold text-center text-indigo-700">Sign In</h2>

      <?php if (isset($_SESSION['error']) && !isset($_GET['success']) && !isset($_GET['error'])): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-2 rounded">
          <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
        <input type="email" name="email" id="email" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      </div>

      <div class="flex justify-between items-center">
        <label class="inline-flex items-center text-sm text-gray-600">
          <input type="checkbox" class="form-checkbox rounded text-indigo-600">
          <span class="ml-2">Remember me</span>
        </label>
        <a href="#" class="text-sm text-indigo-600 hover:underline">Forgot Password?</a>
      </div>

      <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-700 transition-all duration-300">
        Sign In
      </button>
    </form>

    <!-- Register Form -->
    <form id="register-form" action="register_process.php" method="POST" class="space-y-6 hidden">
      <h2 class="text-xl font-semibold text-center text-indigo-700">Create Account</h2>

      <?php if (isset($_GET['error'])): ?>
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['success'])): ?>
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            <?= htmlspecialchars($_GET['success']) ?>
        </div>
      <?php endif; ?>

      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
        <input type="text" name="full_name" id="name" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      </div>

      <div>
        <label for="email_register" class="block text-sm font-medium text-gray-700">Email Address</label>
        <input type="email" name="email" id="email_register" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      </div>

      <div>
        <label for="password_register" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" id="password_register" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
      </div>

      <div>
        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
      </div>

      <!-- Hidden role for default users -->
      <input type="hidden" name="role" value="user">

      <button type="submit" class="w-full bg-green-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-green-700 transition-all duration-300">
        Register
      </button>
    </form>

    <!-- Footer -->
    <p class="text-center text-sm text-gray-500 mt-4">
      Don’t have an account?
      <a href="#" onclick="showTab('register')" class="text-indigo-600 hover:underline">Register here</a>
    </p>

  </div>

  <!-- JS for Tabs -->
  <script>
    function showTab(tab) {
      document.getElementById('login-form').classList.add('hidden');
      document.getElementById('register-form').classList.add('hidden');
      document.getElementById(tab + '-form').classList.remove('hidden');

      document.getElementById('login-tab').classList.remove('border-indigo-500', 'text-indigo-600');
      document.getElementById('register-tab').classList.remove('border-indigo-500', 'text-indigo-600');
      document.getElementById(tab + '-tab').classList.add('border-indigo-500', 'text-indigo-600');
    }

    // Auto-detect tab
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error') || urlParams.has('success')) {
      showTab('register');
    } else {
      showTab('login');
    }
  </script>

</body>
</html>
