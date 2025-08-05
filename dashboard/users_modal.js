// User Management Modals
console.log('users_modal.js loaded');

// Add modal styles
const modalStyles = document.createElement('style');
modalStyles.textContent = `
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
  }
  .modal-content {
    background: white;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  }
  .modal-header {
    padding: 1rem;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .modal-body {
    padding: 1.5rem;
  }
  .modal-footer {
    padding: 1rem;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
  }
  .btn {
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
  }
  .btn-primary {
    background: #4f46e5;
    color: white;
    border: 1px solid #4f46e5;
  }
  .btn-secondary {
    background: #e5e7eb;
    color: #374151;
    border: 1px solid #d1d5db;
  }
  .btn-danger {
    background: #dc2626;
    color: white;
    border: 1px solid #dc2626;
  }
  .form-group {
    margin-bottom: 1rem;
  }
  .form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
  }
  .form-control {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 4px;
  }
  .invalid-feedback {
    color: #dc2626;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: none;
  }
  .is-invalid {
    border-color: #dc2626;
  }
  .is-invalid + .invalid-feedback {
    display: block;
  }
`;
document.head.appendChild(modalStyles);

// Create modals HTML
const modalHTML = `
<!-- Add User Modal -->
<div id="addUserModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Add New User</h3>
      <button class="close-modal" data-modal="addUserModal">&times;</button>
    </div>
    <form id="addUserForm" class="modal-body">
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" required>
        <div class="invalid-feedback">Please enter a full name</div>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
        <div class="invalid-feedback">Please enter a valid email</div>
      </div>
      <div class="form-group">
        <label class="form-label">Role</label>
        <select name="role" class="form-control" required>
          <option value="member">Member</option>
          <option value="instructor">Instructor</option>
          <option value="bishop">Bishop</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
          <option value="active">Active</option>
          <option value="pending">Pending</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
        <div class="invalid-feedback">Password must be at least 8 characters</div>
      </div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-secondary close-modal" data-modal="addUserModal">Cancel</button>
      <button type="submit" form="addUserForm" class="btn btn-primary">Save User</button>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Edit User</h3>
      <button class="close-modal" data-modal="editUserModal">&times;</button>
    </div>
    <form id="editUserForm" class="modal-body">
      <input type="hidden" id="editUserId" name="id">
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" id="editFullName" name="full_name" class="form-control" required>
        <div class="invalid-feedback">Please enter a full name</div>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" id="editEmail" name="email" class="form-control" required>
        <div class="invalid-feedback">Please enter a valid email</div>
      </div>
      <div class="form-group">
        <label class="form-label">Role</label>
        <select id="editRole" name="role" class="form-control" required>
          <option value="member">Member</option>
          <option value="instructor">Instructor</option>
          <option value="bishop">Bishop</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select id="editStatus" name="status" class="form-control" required>
          <option value="active">Active</option>
          <option value="pending">Pending</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Password (leave blank to keep current)</label>
        <div style="position: relative;">
          <input type="password" id="editPassword" name="password" class="form-control" autocomplete="new-password">
          <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #6b7280;">
            <i class="fas fa-eye"></i>
          </button>
        </div>
        <div class="invalid-feedback">Password must be at least 8 characters</div>
      </div>
    </form>
    <div class="modal-footer">
      <button class="btn btn-secondary close-modal" data-modal="editUserModal">Cancel</button>
      <button type="button" id="saveUserBtn" class="btn btn-primary">Save Changes</button>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteUserModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Delete User</h3>
      <button class="close-modal" data-modal="deleteUserModal">&times;</button>
    </div>
    <div class="modal-body">
      <p>Are you sure you want to delete this user? This action cannot be undone.</p>
      <input type="hidden" id="deleteUserId">
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary close-modal" data-modal="deleteUserModal">Cancel</button>
      <button id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
    </div>
  </div>
</div>
`;

// Add modals to the page
document.body.insertAdjacentHTML('beforeend', modalHTML);

// Modal functions
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
}

// Event delegation for modals
document.addEventListener('click', function(e) {
  // Close modal buttons
  if (e.target.classList.contains('close-modal') || e.target.closest('.close-modal')) {
    const button = e.target.classList.contains('close-modal') ? e.target : e.target.closest('.close-modal');
    const modalId = button.dataset.modal;
    closeModal(modalId);
  }
  
  // Open add user modal
  if (e.target.matches('#add-user-btn, #add-user-btn *')) {
    e.preventDefault();
    document.getElementById('addUserForm')?.reset();
    openModal('addUserModal');
  }
  
  // Handle edit user
  if (e.target.matches('.edit-user, .edit-user *')) {
    e.preventDefault();
    const button = e.target.classList.contains('edit-user') ? e.target : e.target.closest('.edit-user');
    const userId = button.dataset.id;
    
    // Show loading state
    const saveBtn = document.getElementById('saveUserBtn');
    const originalText = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    
    // Fetch user data
    fetch(`api/users_api.php?action=get_user&id=${userId}`)
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success' && data.data) {
          const user = data.data;
          document.getElementById('editUserId').value = user.id;
          document.getElementById('editFullName').value = user.full_name || '';
          document.getElementById('editEmail').value = user.email || '';
          
          // Set role with fallback to 'member' if empty
          const roleSelect = document.getElementById('editRole');
          if (user.role && user.role.trim() !== '') {
            roleSelect.value = user.role;
          } else {
            roleSelect.value = 'member';
          }
          
          // Set status with fallback to 'active' if empty
          const statusSelect = document.getElementById('editStatus');
          if (user.status && user.status.trim() !== '') {
            statusSelect.value = user.status;
          } else {
            statusSelect.value = 'active';
          }
          
          // Clear password field
          document.getElementById('editPassword').value = '';
          
          // Open modal
          openModal('editUserModal');
        } else {
          toastr.error(data.message || 'Failed to load user data');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        toastr.error('An error occurred while loading user data');
      })
      .finally(() => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
      });
  }
  
  // Handle delete user
  if (e.target.matches('.delete-user, .delete-user *')) {
    e.preventDefault();
    const button = e.target.classList.contains('delete-user') ? e.target : e.target.closest('.delete-user');
    const userId = button.dataset.id;
    document.getElementById('deleteUserId').value = userId;
    openModal('deleteUserModal');
  }
});

// Handle add user form submission
document.getElementById('addUserForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  
  // Reset validation
  this.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  
  // Simple validation
  let isValid = true;
  const formData = new FormData(this);
  
  // Check required fields
  this.querySelectorAll('[required]').forEach(input => {
    if (!formData.get(input.name)) {
      input.classList.add('is-invalid');
      isValid = false;
    }
  });
  
  // Check password match
  const password = formData.get('password');
  if (password && password.length < 8) {
    this.querySelector('[name="password"]').classList.add('is-invalid');
    isValid = false;
  }
  
  if (!isValid) return;
  
  // Submit form via AJAX
  fetch('api/users_api.php?action=create_user', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      toastr.success('User added successfully');
      closeModal('addUserModal');
      loadUsers(); // Refresh user list
    } else {
      toastr.error(data.message || 'Failed to add user');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    toastr.error('An error occurred');
  });
});

// Handle save user changes
document.getElementById('saveUserBtn')?.addEventListener('click', function() {
  const form = document.getElementById('editUserForm');
  const formData = new FormData(form);
  const userId = document.getElementById('editUserId').value;
  
  // Reset validation
  form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  
  // Simple validation
  let isValid = true;
  
  // Check required fields
  form.querySelectorAll('[required]').forEach(input => {
    if (!input.value.trim()) {
      input.classList.add('is-invalid');
      isValid = false;
    }
  });
  
  // Check password if provided
  const password = formData.get('password');
  if (password && password.length > 0 && password.length < 8) {
    document.getElementById('editPassword').classList.add('is-invalid');
    isValid = false;
  }
  
  if (!isValid) return;
  
  // Disable button and show loading state
  const saveBtn = document.getElementById('saveUserBtn');
  const originalText = saveBtn.innerHTML;
  saveBtn.disabled = true;
  saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
  
  // Submit form via AJAX
  fetch(`api/users_api.php?action=update_user&id=${userId}`, {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      toastr.success('User updated successfully');
      closeModal('editUserModal');
      loadUsers(); // Refresh user list
    } else {
      toastr.error(data.message || 'Failed to update user');
      // Show server-side validation errors if any
      if (data.errors) {
        Object.entries(data.errors).forEach(([field, message]) => {
          const input = form.querySelector(`[name="${field}"]`);
          if (input) {
            input.classList.add('is-invalid');
            const feedback = input.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
              feedback.textContent = message;
              feedback.style.display = 'block';
            }
          }
        });
      }
    }
  })
  .catch(error => {
    console.error('Error:', error);
    toastr.error('An error occurred while updating user');
  })
  .finally(() => {
    saveBtn.disabled = false;
    saveBtn.innerHTML = originalText;
  });
});

// Handle delete confirmation
document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
  const userId = document.getElementById('deleteUserId').value;
  const formData = new FormData();
  formData.append('id', userId);
  
  fetch('api/users_api.php?action=delete_user', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === 'success') {
      toastr.success('User deleted successfully');
      closeModal('deleteUserModal');
      loadUsers(); // Refresh user list
    } else {
      toastr.error(data.message || 'Failed to delete user');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    toastr.error('An error occurred');
  });
});
