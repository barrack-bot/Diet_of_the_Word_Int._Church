<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Diet of the Word International Church' ?></title>
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS removed: /assets/css/style.css not found -->
    <!-- jQuery (required for dashboard/user scripts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-indigo-800 text-white w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out">
            <div class="text-white flex items-center space-x-2 px-4">
                <i class="fas fa-church text-2xl"></i>
                <span class="text-2xl font-extrabold">DOTWIC</span>
            </div>
            <nav>
                <a href="/dashboard/super_admin.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-tachometer-alt w-6"></i>
                    <span class="ml-2">Dashboard</span>
                </a>
                <a href="/dashboard/users.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-users w-6"></i>
                    <span class="ml-2">Users</span>
                </a>
                <a href="/dashboard/events.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-calendar-alt w-6"></i>
                    <span class="ml-2">Events</span>
                </a>
                <a href="/dashboard/donations.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-donate w-6"></i>
                    <span class="ml-2">Donations</span>
                </a>
                <a href="/dashboard/sermons.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-file-audio w-6"></i>
                    <span class="ml-2">Sermons</span>
                </a>
                <a href="/dashboard/settings.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-cog w-6"></i>
                    <span class="ml-2">Settings</span>
                </a>
                <a href="/auth/logout.php" class="flex items-center px-4 py-2 text-white hover:bg-indigo-700 rounded transition duration-200">
                    <i class="fas fa-sign-out-alt w-6"></i>
                    <span class="ml-2">Logout</span>
                </a>
            </nav>
        </div>
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button class="text-gray-500 focus:outline-none lg:hidden" id="menu-toggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="relative mx-4 lg:mx-0">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <i class="text-gray-500 fas fa-search"></i>
                            </span>
                            <input class="form-input w-32 sm:w-64 rounded-md pl-10 pr-4 focus:border-indigo-500" type="text" placeholder="Search">
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="relative">
                            <button class="text-gray-500 focus:outline-none mx-4">
                                <i class="fas fa-bell"></i>
                            </button>
                            <span class="absolute top-0 right-0 h-2 w-2 rounded-full bg-red-500"></span>
                        </div>
                        <div class="relative">
                            <button class="flex items-center focus:outline-none" id="user-menu">
                                <div class="h-8 w-8 rounded-full bg-indigo-500 flex items-center justify-center text-white">
                                    <?= strtoupper(substr($_SESSION['full_name'] ?? 'A', 0, 1)) ?>
                                </div>
                                <span class="ml-2 text-gray-700 text-sm font-medium hidden md:block">
                                    <?= htmlspecialchars($_SESSION['full_name'] ?? 'Admin') ?>
                                </span>
                                <i class="fas fa-chevron-down ml-1 text-gray-500 text-xs"></i>
                            </button>
                            <!-- Dropdown menu -->
                            <div class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-10" id="user-dropdown">
                                <a href="/dashboard/profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                                <a href="/dashboard/settings.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                                <a href="/auth/logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
