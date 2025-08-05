<?php
// Start session
session_start();

// Set page title
$page_title = 'Sermons Management';

// Auth check - only super_admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header('Location: ../pages/login.php');
    exit();
}

// Include required files
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../config/database.php';
?>

<div class="flex-1 overflow-y-auto">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="md:flex md:items-center md:justify-between mb-6">
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Sermons Management
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">Upload and manage sermon recordings and notes</p>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
                    <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="add-sermon-btn">
                        <i class="fas fa-plus -ml-1 mr-2 h-5 w-5"></i>
                        Add Sermon
                    </button>
                </div>
            </div>

            <!-- Sermons Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3" id="sermons-grid">
                <!-- Sermon cards will be loaded here -->
                <div class="col-span-full text-center py-12">
                    <div class="animate-pulse">
                        <div class="h-4 bg-gray-200 rounded w-1/4 mx-auto"></div>
                        <p class="mt-2 text-sm text-gray-500">Loading sermons...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Sermon Modal -->
<div class="fixed z-10 inset-0 overflow-y-auto hidden" id="sermon-modal">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full sm:p-6">
            <div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Add New Sermon
                    </h3>
                    <div class="mt-6">
                        <form id="sermon-form">
                            <input type="hidden" id="sermon-id">
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="sermon-title" class="block text-sm font-medium text-gray-700">Title</label>
                                    <input type="text" name="title" id="sermon-title" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="sermon-speaker" class="block text-sm font-medium text-gray-700">Speaker</label>
                                    <input type="text" name="speaker" id="sermon-speaker" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="sermon-date" class="block text-sm font-medium text-gray-700">Date</label>
                                    <input type="date" name="date" id="sermon-date" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="sermon-description" class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea id="sermon-description" name="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Media</label>
                                    <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="sermon-media" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <span>Upload a file</span>
                                                    <input id="sermon-media" name="media" type="file" class="sr-only">
                                                </label>
                                                <p class="pl-1">or drag and drop</p>
                                            </div>
                                            <p class="text-xs text-gray-500">MP3, MP4, or PDF up to 100MB</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label for="sermon-notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                                    <textarea id="sermon-notes" name="notes" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                </div>
                                <div class="flex items-center">
                                    <input id="sermon-featured" name="featured" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="sermon-featured" class="ml-2 block text-sm text-gray-700">
                                        Feature this sermon on the homepage
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm" id="save-sermon">
                    Save
                </button>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm" id="cancel-sermon">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include footer -->
<?php include __DIR__ . '/includes/footer.php'; ?>

<!-- JavaScript for Sermons Page -->
<script src="js/sermons.js"></script>
