// Super Admin Dashboard JavaScript
$(document).ready(function() {
    // Edit User button click handler
    $(document).on('click', '.edit-user-btn', function(e) {
        e.preventDefault();
        const userId = $(this).data('id');
        // TODO: Fetch user data and open edit modal (implement modal as needed)
        // Example: openEditUserModal(userId);
        toastr.info('Edit user functionality coming soon. User ID: ' + userId);
    });

    // Delete User button click handler
    $(document).on('click', '.delete-user-btn', function(e) {
        e.preventDefault();
        const userId = $(this).data('id');
        if (confirm('Are you sure you want to delete this user?')) {
            $.ajax({
                url: 'api/users_api.php?action=delete_user',
                method: 'POST',
                data: { id: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        toastr.success('User deleted successfully');
                        if (typeof loadUsers === 'function') loadUsers();
                        if (typeof fetchDashboardData === 'function') fetchDashboardData();
                    } else {
                        showError(response.message || 'Failed to delete user');
                    }
                },
                error: function(xhr) {
                    let msg = 'Server error';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    showError(msg);
                }
            });
        }
    });
    // Tooltips disabled: Bootstrap JS not loaded
    // No tooltip initialization to prevent jQuery error

    // Load initial data
    fetchDashboardData();
    fetchRecentActivities();

    // Set up auto-refresh every 10 seconds
    setInterval(fetchDashboardData, 10000);
    setInterval(fetchRecentActivities, 15000);

    // Initialize charts
    initDonationChart();
    
    // User Add Modal HTML (clean, no debug alert, no forced styles)
    const addUserModalHtml = `
    <div id="addUserModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button id="closeAddUserModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h2 class="text-xl font-semibold mb-4">Add New User</h2>
        <form id="addUserForm" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-1">Full Name</label>
            <input type="text" name="full_name" class="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Role</label>
            <select name="role" class="w-full border rounded px-3 py-2" required>
              <option value="subscriber">Subscriber</option>
              <option value="admin">Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2" required>
              <option value="active">Active</option>
              <option value="pending">Pending</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add User</button>
          </div>
        </form>
      </div>
    </div>
    `;

    // Inject Add User Modal HTML if not present
    if ($('#addUserModal').length === 0) {
        $('body').append(addUserModalHtml);
    }

    // Add User button click handler (delegated for dynamic content)
    $(document).off('click', '#add-user-btn');
    $(document).on('click', '#add-user-btn', function(e) {
        e.preventDefault();
        $('#addUserModal').removeClass('hidden').show();
    });

    // Close modal handler
    $(document).on('click', '#closeAddUserModal', function() {
        $('#addUserModal').addClass('hidden').hide();
    });

    // Hide modal on outside click
    $(document).on('mousedown', function(e) {
        const $modal = $('#addUserModal .bg-white');a
        if ($('#addUserModal').is(':visible') && !$modal.is(e.target) && $modal.has(e.target).length === 0) {
            $('#addUserModal').addClass('hidden').hide();
        }
    });

    // Handle Add User form submit (AJAX to backend)
    $(document).on('submit', '#addUserForm', function(e) {
        e.preventDefault();
        var $form = $(this);
        var formData = $form.serialize();
        $.ajax({
            url: 'api/users_api.php?action=create_user',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success('User added successfully');
                    $('#addUserModal').addClass('hidden').hide();
                    // Optionally reload users table if on users.php
                    if (typeof loadUsers === 'function') loadUsers();
                    if (typeof fetchDashboardData === 'function') fetchDashboardData();
                } else {
                    showError(response.message || 'Failed to add user');
                }
            },
            error: function(xhr) {
                let msg = 'Server error';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showError(msg);
            }
        });
    });
});

// Fetch dashboard data
function fetchDashboardData() {
    $.ajax({
        url: '/dashboard/api/users_api.php?action=get_users',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // Calculate stats from user data
                const users = response.data;
                // Count all users as total, including all roles
                const adminUsers = users.filter(u => u.role === 'admin' || u.role === 'super_admin').length;
                const subscriberUsers = users.filter(u => u.role === 'subscriber').length;
                const otherUsers = users.length - adminUsers - subscriberUsers;
                const stats = {
                    total_users: users.length,
                    active_users: users.filter(u => u.status === 'active').length,
                    pending_users: users.filter(u => u.status === 'pending').length,
                    admin_users: adminUsers,
                    subscriber_users: subscriberUsers,
                    other_users: otherUsers
                };
                updateDashboardStats(stats);
            } else {
                showError('Failed to load user data');
            }
        },
        error: function() {
            showError('Connection error. Using sample data.');
            useSampleData();
        }
    });
}

// Update dashboard statistics
function updateDashboardStats(data) {
    // Update user stats
    $('.stat-total-users').text(data.total_users || 0);
    $('.stat-active-users').text(data.active_users || 0);
    $('.stat-pending-users').text(data.pending_users || 0);
    $('.stat-admin-users').text(data.admin_users || 0);
    // Optionally update subscriber users if you have a stat box for it
    if ($('.stat-subscriber-users').length) {
        $('.stat-subscriber-users').text(data.subscriber_users || 0);
    }
    // Optionally update other users if you have a stat box for it
    if ($('.stat-other-users').length) {
        $('.stat-other-users').text(data.other_users || 0);
    }

    // Update other stats
    $('.stat-total-donations').text('$' + (data.total_donations || '0.00'));
    $('.stat-events-count').text(data.upcoming_events || 0);
    $('.stat-sermons-count').text(data.total_sermons || 0);

    // Update trends
    if (data.trends) {
        updateTrends(data.trends);
    }
}

// Initialize donation chart
function initDonationChart() {
    const ctx = document.getElementById('donationChart').getContext('2d');
    window.donationChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Donations',
                data: [],
                borderColor: '#4f46e5',
                tension: 0.3,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
                // Chart.js tooltip config is safe and not related to jQuery/Bootstrap tooltips
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Update donation chart data
function updateDonationChart(labels, data) {
    if (window.donationChart) {
        window.donationChart.data.labels = labels;
        window.donationChart.data.datasets[0].data = data;
        window.donationChart.update();
    }
}

// Fetch recent activities
function fetchRecentActivities() {
    $.ajax({
        url: 'api/fetch_activities.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateActivitiesList(response.data);
            }
        },
        error: function() {
            // Silently fail for activities
        }
    });
}

// Update activities list
function updateActivitiesList(activities) {
    const $container = $('#recent-activities');
    $container.empty();
    
    activities.forEach(activity => {
        const timeAgo = moment(activity.created_at).fromNow();
        $container.append(`
            <div class="activity-item py-3 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="h-10 w-10 rounded-full bg-${activity.type === 'login' ? 'green' : 'blue'}-100 flex items-center justify-center">
                            <i class="fas fa-${activity.icon || 'info-circle'} text-${activity.type === 'login' ? 'green' : 'blue'}-500"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900">${activity.title}</p>
                        <p class="text-sm text-gray-500">${activity.description}</p>
                        <p class="text-xs text-gray-400 mt-1">${timeAgo}</p>
                    </div>
                </div>
            </div>
        `);
    });
}

// Show error message
function showError(message) {
    if (typeof toastr !== 'undefined' && toastr.error) {
        toastr.error(message, 'Error', {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 5000
        });
    } else {
        alert(message);
    }
}

// Fallback to sample data
function useSampleData() {
    const sampleData = {
        total_users: 42,
        active_users: 35,
        pending_users: 7,
        admin_users: 3,
        total_donations: 1250.75,
        upcoming_events: 4,
        total_sermons: 12,
        trends: {
            users: 'up',
            donations: 'up',
            events: 'down'
        }
    };
    updateDashboardStats(sampleData);
}

// Update trend indicators
function updateTrends(trends) {
    // Update user trend
    updateTrendIndicator('users', trends.users);
    updateTrendIndicator('donations', trends.donations);
    updateTrendIndicator('events', trends.events);
}

// Update individual trend indicator
function updateTrendIndicator(type, direction) {
    const $indicator = $(`.trend-${type}`);
    $indicator.removeClass('text-green-600 text-red-600');
    
    if (direction === 'up') {
        $indicator.addClass('text-green-600').html('<i class="fas fa-arrow-up"></i>');
    } else {
        $indicator.addClass('text-red-600').html('<i class="fas fa-arrow-down"></i>');
    }
}
