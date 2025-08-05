<?php
// Start session
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set page title
$page_title = 'User Management';

// Auth check - only super_admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../pages/login.php');
    exit();
}

// Include required files
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../config/database.php';

// CSS and JS includes moved to the HTML section below
?>

<div class="flex-1 overflow-y-auto">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- User Management Content -->
            <div class="md:flex md:items-center md:justify-between mb-6">
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        User Management
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">Manage all user accounts and permissions</p>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
                    <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="add-user-btn">
                        <i class="fas fa-plus -ml-1 mr-2 h-5 w-5"></i>
                        Add User
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200" id="users-table">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr id="loading-row">
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        <div class="animate-pulse">
                                            <div class="h-4 bg-gray-200 rounded w-1/4 mx-auto"></div>
                                            <p class="mt-2 text-sm text-gray-500">Loading users...</p>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Users will be loaded here via JavaScript -->
                            </tbody>
                            <tfoot id="no-users" style="display: none;">
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                        No users found
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Required Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- JavaScript for Users Page -->
<script>
    // Debug: Check if jQuery and required elements are loaded
    $(document).ready(function() {
        console.log('jQuery version:', $.fn.jquery);
        console.log('Document ready');
    });
</script>

<!-- Include custom users scripts -->
<script src="users_custom.js"></script>
<script src="users_modal.js"></script>

<!-- Initialize Toastr -->
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "5000"
    };
</script>

<!-- Include footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>
