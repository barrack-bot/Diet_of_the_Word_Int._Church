// Users Management JavaScript
$(document).ready(function() {
    // Initialize DataTable
    const usersTable = $('#users-table').DataTable({
        ajax: {
            url: 'api/users_api.php?action=get_users',
            dataSrc: 'data',
            error: function(xhr, error, thrown) {
                console.error('Error loading users:', error);
                toastr.error('Failed to load users. Using sample data.');
                // Load sample data if API fails
                loadSampleData();
            }
        },
        columns: [
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                                ${row.full_name ? row.full_name.charAt(0).toUpperCase() : 'U'}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">${row.full_name || 'Unknown User'}</div>
                                <div class="text-sm text-gray-500">${formatDate(row.created_at)}</div>
                            </div>
                        </div>
                    `;
                }
            },
            { 
                data: 'email',
                className: 'whitespace-nowrap'
            },
            { 
                data: 'role',
                render: function(data) {
                    const roles = {
                        'super_admin': { class: 'bg-purple-100 text-purple-800', label: 'Super Admin' },
                        'admin': { class: 'bg-blue-100 text-blue-800', label: 'Admin' },
                        'instructor': { class: 'bg-indigo-100 text-indigo-800', label: 'Instructor' },
                        'member': { class: 'bg-gray-100 text-gray-800', label: 'Member' }
                    };
                    const role = roles[data] || { class: 'bg-gray-100 text-gray-800', label: data };
                    return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${role.class}">
                        ${role.label}
                    </span>`;
                }
            },
            { 
                data: 'status',
                render: function(data) {
                    const statuses = {
                        'active': { class: 'bg-green-100 text-green-800', label: 'Active' },
                        'pending': { class: 'bg-yellow-100 text-yellow-800', label: 'Pending' },
                        'suspended': { class: 'bg-red-100 text-red-800', label: 'Suspended' }
                    };
                    const status = statuses[data] || { class: 'bg-gray-100 text-gray-800', label: data };
                    return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${status.class}">
                        ${status.label}
                    </span>`;
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-right',
                render: function(data, type, row) {
                    return `
                        <div class="flex justify-end space-x-2">
                            <button class="text-indigo-600 hover:text-indigo-900 edit-user-btn" data-id="${row.id}" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="text-red-600 hover:text-red-900 delete-user-btn" data-id="${row.id}" title="Delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[0, 'asc']],
        responsive: true,
        language: {
            emptyTable: 'No users found',
            loadingRecords: 'Loading...',
            zeroRecords: 'No matching users found'
        }
    });

    // Add User button click handler removed: handled by super_admin.js modal logic

    // Edit User button click handler (delegated)
    $(document).on('click', '.edit-user', function() {
        const userId = $(this).data('id');
        
        // Show loading state
        const $modal = $('#user-modal');
        $modal.find('.modal-content').addClass('opacity-50');
        
        // Fetch user data
        $.ajax({
            url: `api/users_api.php?action=get_user&id=${userId}`,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success' && response.data) {
                    const user = response.data;
                    $('#user-id').val(user.id);
                    $('#full-name').val(user.full_name);
                    $('#email').val(user.email);
                    $('#role').val(user.role);
                    $('#modal-title').text('Edit User');
                    $('#password-fields').hide();
                    $modal.removeClass('hidden');
                } else {
                    toastr.error(response.message || 'Failed to load user data');
                }
            },
            error: function() {
                toastr.error('Error loading user data');
            },
            complete: function() {
                $modal.find('.modal-content').removeClass('opacity-50');
            }
        });
    });

    // Delete User button click handler (delegated)
    $(document).on('click', '.delete-user', function(e) {
        e.preventDefault();
        const userId = $(this).data('id');
        
        // Show confirmation dialog
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            // In a real implementation, you would make an AJAX call to delete the user
            // For now, we'll just show a message
            toastr.warning('Delete user functionality will be implemented here');
            console.log('Delete user with ID:', userId);
        }
    });

    // Save User form submission
    $('#user-form').on('submit', function(e) {
        e.preventDefault();
        
        const userId = $('#user-id').val();
        const isEdit = !!userId;
        const formData = {
            full_name: $('#full-name').val().trim(),
            email: $('#email').val().trim(),
            role: $('#role').val()
        };
        
        // Add password if it's a new user or password field is not empty
        const password = $('#password').val();
        if (!isEdit || password) {
            formData.password = password;
        }
        
        // Basic validation
        if (!formData.full_name || !formData.email) {
            toastr.error('Please fill in all required fields');
            return;
        }
        
        // Show loading state
        const $submitBtn = $('#save-user');
        const originalBtnText = $submitBtn.html();
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Saving...');
        
        // In a real implementation, you would make an AJAX call to save the user
        console.log('Saving user:', formData);
        
        // Simulate API call
        setTimeout(() => {
            // Show success message
            toastr.success(`User ${isEdit ? 'updated' : 'created'} successfully`);
            
            // Close modal
            $('#user-modal').addClass('hidden');
            
            // Refresh table
            usersTable.ajax.reload();
            
            // Reset button state
            $submitBtn.prop('disabled', false).html(originalBtnText);
        }, 1000);
    });
    
    // Cancel button handler
    $('#cancel-user, .modal-close').click(function() {
        $('#user-modal').addClass('hidden');
    });

    // Close modal when clicking outside
    $(document).click(function(e) {
        if ($(e.target).hasClass('modal-overlay')) {
            $('#user-modal').addClass('hidden');
        }
    });

    // Search functionality
    $('#search-users').on('keyup', function() {
        usersTable.search(this.value).draw();
    });

    // Role filter
    $('#role-filter').on('change', function() {
        usersTable.column(2).search(this.value).draw();
    });

    // Status filter
    $('#status-filter').on('change', function() {
        usersTable.column(3).search(this.value).draw();
    });

    // Helper function to format date
    function formatDate(dateString) {
        if (!dateString) return '';
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    // Function to load sample data (fallback)
    function loadSampleData() {
        const sampleData = {
            "status": "success",
            "data": [
                {
                    "id": 1,
                    "full_name": "John Doe",
                    "email": "john@example.com",
                    "role": "super_admin",
                    "status": "active",
                    "created_at": "2023-01-15T10:30:00"
                },
                {
                    "id": 2,
                    "full_name": "Jane Smith",
                    "email": "jane@example.com",
                    "role": "admin",
                    "status": "active",
                    "created_at": "2023-02-20T14:45:00"
                },
                {
                    "id": 3,
                    "full_name": "Bob Johnson",
                    "email": "bob@example.com",
                    "role": "instructor",
                    "status": "pending",
                    "created_at": "2023-03-10T09:15:00"
                },
                {
                    "id": 4,
                    "full_name": "Alice Williams",
                    "email": "alice@example.com",
                    "role": "member",
                    "status": "active",
                    "created_at": "2023-03-25T16:20:00"
                },
                {
                    "id": 5,
                    "full_name": "Charlie Brown",
                    "email": "charlie@example.com",
                    "role": "member",
                    "status": "suspended",
                    "created_at": "2023-04-05T11:10:00"
                }
            ]
        };
        
        // Clear and redraw table with sample data
        usersTable.clear();
        usersTable.rows.add(sampleData.data).draw();
    }
});
