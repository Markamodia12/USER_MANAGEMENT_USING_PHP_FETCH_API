<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .navbar {
            background-color: #343a40 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }
        .main-content {
            margin-top: 30px;
        }
        .admin-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #dee2e6;
        }
        .admin-header {
            background-color: #dc3545;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
        }
        .btn-logout {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }
        .btn-logout:hover {
            background-color: #c82333;
            border-color: #bd2130;
            color: white;
        }
        .btn-add-user {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }
        .btn-add-user:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: white;
        }
        .search-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #dee2e6;
        }
        .table th {
            background-color: #343a40;
            color: white;
            border: none;
            font-weight: 600;
        }
        .table td {
            vertical-align: middle;
            border-color: #e9ecef;
        }
        .badge-admin {
            background-color: #dc3545;
        }
        .badge-user {
            background-color: #007bff;
        }
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }
        .no-users {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        .form-label {
            color: #495057;
            font-weight: 500;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .password-wrapper {
            position: relative;
        }
        .password-toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-users-cog"></i> Admin Panel
            </a>
            <div class="navbar-nav ms-auto">
                <a href="index.php" class="btn btn-outline-light me-2">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <button class="btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        <div class="admin-card">
            <div class="admin-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-0">
                            <i class="fas fa-users"></i> User Management
                        </h3>
                        <p class="mb-0">Manage all system users</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-add-user" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="fas fa-user-plus"></i> Add User
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="p-4">
                <!-- Search Section -->
                <div class="search-section">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" id="searchInput" placeholder="Search users by name or username...">
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-primary" onclick="refreshUsers()">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="table-container">
                    <div id="loading" class="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="usersTable" style="display: none;">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Account Type</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                            </tbody>
                        </table>
                    </div>
                    <div id="noUsers" class="no-users" style="display: none;">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h5>No users found</h5>
                        <p>Try adjusting your search criteria or add a new user.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #dc3545; color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus"></i> Add New User
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="addFirstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="addFirstname" name="firstname" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addLastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="addLastname" name="lastname" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="addUsername" class="form-label">Username</label>
                            <input type="text" class="form-control" id="addUsername" name="username" required>
                            <small class="form-text text-muted">Username must be unique</small>
                        </div>
                        <div class="mb-3">
                            <label for="addPassword" class="form-label">Password</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="addPassword" name="password" required>
                                <button type="button" class="password-toggle-btn" onclick="showPassword('addPassword')">
                                    <i class="fas fa-eye" id="togglePassword1"></i>
                                </button>
                            </div>
                            <small class="form-text text-muted">Password must be at least 8 characters long</small>
                        </div>
                        <div class="mb-3">
                            <label for="addConfirmPassword" class="form-label">Confirm Password</label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="addConfirmPassword" name="confirm_password" required>
                                <button type="button" class="password-toggle-btn" onclick="showPassword('addConfirmPassword')">
                                    <i class="fas fa-eye" id="togglePassword2"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="addIsAdmin" name="is_admin">
                                <label class="form-check-label" for="addIsAdmin">
                                    Administrator Account
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="addUser()">
                        <i class="fas fa-user-plus"></i> Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUser = null;
        let allUsers = [];
        
        // Check authentication and admin status
        async function checkAuthAndLoadUsers() {
            try {
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                
                if (data.success && data.user.is_admin) {
                    currentUser = data.user;
                    loadUsers();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Access Denied',
                        text: 'You must be an administrator to access this page.',
                        confirmButtonColor: '#dc3545'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Load all users
        async function loadUsers(searchTerm = '') {
            try {
                const url = searchTerm ? `api.php?action=get_users&search=${encodeURIComponent(searchTerm)}` : 'api.php?action=get_users';
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    allUsers = data.users;
                    displayUsers(allUsers);
                } else {
                    console.error('Failed to load users:', data.message);
                }
            } catch (error) {
                console.error('Error loading users:', error);
            }
        }
        
        // Display users in table
        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            const usersTable = document.getElementById('usersTable');
            const noUsers = document.getElementById('noUsers');
            const loading = document.getElementById('loading');
            
            loading.style.display = 'none';
            
            if (users.length === 0) {
                usersTable.style.display = 'none';
                noUsers.style.display = 'block';
                return;
            }
            
            noUsers.style.display = 'none';
            usersTable.style.display = 'block';
            
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td>${user.id}</td>
                    <td><strong>${user.username}</strong></td>
                    <td>${user.firstname}</td>
                    <td>${user.lastname}</td>
                    <td>
                        <span class="badge ${user.is_admin ? 'badge-admin' : 'badge-user'}">
                            ${user.is_admin ? 'Administrator' : 'Regular User'}
                        </span>
                    </td>
                    <td>${new Date(user.date_added).toLocaleDateString()}</td>
                </tr>
            `).join('');
        }
        
        // Search functionality
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadUsers(searchTerm);
            }, 300);
        });
        
        // Add user functionality
        async function addUser() {
            const firstname = document.getElementById('addFirstname').value.trim();
            const lastname = document.getElementById('addLastname').value.trim();
            const username = document.getElementById('addUsername').value.trim();
            const password = document.getElementById('addPassword').value;
            const confirm_password = document.getElementById('addConfirmPassword').value;
            const is_admin = document.getElementById('addIsAdmin').checked;
            
            // Validation
            if (!firstname || !lastname || !username || !password || !confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please fill in all required fields',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }
            
            if (password.length < 8) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Too Short',
                    text: 'Password must be at least 8 characters long',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }
            
            if (password !== confirm_password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match. Please try again.',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }
            
            try {
                const response = await fetch('api.php?action=add_user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        firstname: firstname,
                        lastname: lastname,
                        username: username,
                        password: password,
                        is_admin: is_admin
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        confirmButtonColor: '#dc3545'
                    }).then(() => {
                        // Close modal and reset form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                        modal.hide();
                        document.getElementById('addUserForm').reset();
                        
                        // Refresh users list
                        loadUsers();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#dc3545'
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong. Please try again.',
                    confirmButtonColor: '#dc3545'
                });
            }
        }
        
        // Password toggle functionality
        function showPassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(fieldId === 'addPassword' ? 'togglePassword1' : 'togglePassword2');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordField.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
        
        // Username availability check
        let addUsernameTimeout;
        document.getElementById('addUsername').addEventListener('input', function() {
            const username = this.value.trim();
            
            clearTimeout(addUsernameTimeout);
            addUsernameTimeout = setTimeout(async () => {
                if (username.length > 0) {
                    try {
                        const response = await fetch('api.php?action=check_username', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ username: username })
                        });
                        
                        const data = await response.json();
                        
                        if (data.exists) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Username Taken',
                                text: 'This username is already in use. Please choose another one.',
                                confirmButtonColor: '#dc3545'
                            });
                            document.getElementById('addUsername').value = '';
                        }
                    } catch (error) {
                        console.log('Username check failed');
                    }
                }
            }, 500);
        });
        
        // Refresh users
        function refreshUsers() {
            document.getElementById('loading').style.display = 'block';
            document.getElementById('usersTable').style.display = 'none';
            document.getElementById('noUsers').style.display = 'none';
            loadUsers();
        }
        
        // Logout function
        async function logout() {
            try {
                const response = await fetch('api.php?action=logout');
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Logged Out',
                        text: 'You have been successfully logged out.',
                        confirmButtonColor: '#dc3545',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                }
            } catch (error) {
                console.error('Logout failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Initialize page
        window.addEventListener('load', checkAuthAndLoadUsers);
    </script>
</body>
</html>
