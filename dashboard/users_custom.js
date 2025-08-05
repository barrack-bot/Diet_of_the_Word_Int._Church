// User Management JavaScript
console.log('users_custom.js loaded successfully');

// Add CSS for badges and modal
const style = document.createElement('style');
style.textContent = `
  .badge { display: inline-block; padding: 0.3em 0.8em; border-radius: 999px; font-size: 0.95em; font-weight: 500; letter-spacing: 0.01em; }
  .badge-member { background: #e0e7ff; color: #3730a3; }
  .badge-instructor { background: #fef9c3; color: #92400e; }
  .badge-bishop { background: #fbcfe8; color: #be185d; }
  .badge-admin { background: #d1fae5; color: #065f46; }
  .badge-active { background: #bbf7d0; color: #166534; }
  .badge-inactive { background: #fee2e2; color: #991b1b; }
  .badge-pending { background: #fef3c7; color: #92400e; }
  .action-btn { background: none; border: none; color: #6366f1; font-weight: 600; cursor: pointer; margin-right: 0.7em; }
  .action-btn:last-child { color: #ef4444; margin-right: 0; }
  .action-btn:hover { text-decoration: underline; }
`;
document.head.appendChild(style);

// Function to load users from the API
function loadUsers() {
  console.log('Loading users...');
  const tbody = $('#users-table tbody');
  const loadingRow = $('#loading-row');
  const noUsersRow = $('#no-users');
  
  loadingRow.show();
  noUsersRow.hide();
  
  $.ajax({
    url: 'api/users_api.php?action=get_users',
    method: 'GET',
    dataType: 'json',
    success: function(response) {
      console.log('API Response:', response);
      loadingRow.hide();
      tbody.find('tr:not(#loading-row)').remove();
      
      if (response.status === 'success' && response.data && response.data.length > 0) {
        noUsersRow.hide();
        response.data.forEach(function(user) {
          let roleClass = 'badge-member';
          if (user.role === 'admin') roleClass = 'badge-admin';
          else if (user.role === 'bishop') roleClass = 'badge-bishop';
          else if (user.role === 'instructor') roleClass = 'badge-instructor';
          
          let statusClass = 'badge-active';
          if (user.status === 'inactive') statusClass = 'badge-inactive';
          else if (user.status === 'pending') statusClass = 'badge-pending';
          
          const row = `
            <tr>
              <td>${user.full_name || user.username || 'N/A'}</td>
              <td>${user.email || 'N/A'}</td>
              <td><span class="badge ${roleClass}">${user.role ? user.role.charAt(0).toUpperCase() + user.role.slice(1) : 'N/A'}</span></td>
              <td><span class="badge ${statusClass}">${user.status ? user.status.charAt(0).toUpperCase() + user.status.slice(1) : 'N/A'}</span></td>
              <td style="text-align:right;">
                <button class="action-btn edit-user" data-id="${user.id}">Edit</button>
                <button class="action-btn delete-user" data-id="${user.id}">Delete</button>
              </td>
            </tr>
          `;
          tbody.append(row);
        });
      } else {
        console.log('No users found or empty response');
        noUsersRow.show();
      }
    },
    error: function(xhr, status, error) {
      console.error('Error loading users:', { status, error, response: xhr.responseText });
      loadingRow.hide();
      noUsersRow.show();
      toastr.error('Failed to load users. Please check console for details.');
    }
  });
}

// Initialize the page
$(document).ready(function() {
  console.log('User management initialized');
  
  // Check if table exists
  const $table = $('#users-table');
  if ($table.length === 0) {
    console.error('Error: Could not find table with ID "users-table"');
    return;
  }
  
  console.log('Table found, loading users...');
  loadUsers();
});
