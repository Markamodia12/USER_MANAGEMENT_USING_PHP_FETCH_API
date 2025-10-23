<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Portal</title>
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
        .welcome-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #dee2e6;
        }
        .welcome-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .user-info {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 0 0 8px 8px;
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
        .btn-admin {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
            text-decoration: none;
        }
        .btn-admin:hover {
            background-color: #5a6268;
            border-color: #545b62;
            color: white;
        }
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }
        .info-item {
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
        }
        .badge-admin {
            background-color: #dc3545;
        }
        .badge-user {
            background-color: #007bff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tachometer-alt"></i> User Portal
            </a>
            <div class="navbar-nav ms-auto">
                <button class="btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
           <div class="navbar-nav ms-auto">
                <a href="all_users.php" class="btn btn-outline-light me-2">
                    <i class="fas fa-home"></i> Dashboard </a>
            </div>
           </div>
    </nav>

    <div class="container main-content">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="welcome-card">
                    <div class="welcome-header">
                        <h3><i class="fas fa-home"></i> Welcome to Dashboard</h3>
                        <p class="mb-0">Your personal user information</p>
                    </div>
                    <div class="user-info">
                        <div id="loading" class="loading-spinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div id="userContent" style="display: none;">
                            <h4 class="mb-3">Hello there, <span id="username"></span>!</h4>
                            <div class="info-item">
                                <span class="info-label">Full Name:</span> <span id="fullname"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Username:</span> <span id="userUsername"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Account Type:</span> 
                                <span id="accountType" class="badge"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Member Since:</span> <span id="memberSince"></span>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="#" id="adminPanel" class="btn btn-admin me-3" style="display: none;">
                                    <i class="fas fa-cog"></i> Admin Panel
                                </a>
                                <button class="btn btn-outline-primary" onclick="refreshUserInfo()">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUser = null;
        
        // Check if user is logged in and load their info
        async function checkAuthAndLoadUser() {
            try {
                console.log('Checking authentication...');
                const response = await fetch('api.php?action=check_auth');
                const data = await response.json();
                console.log('Auth response:', data);
                
                if (data.success) {
                    currentUser = data.user;
                    console.log('User authenticated:', currentUser);
                    loadUserInfo();
                } else {
                    console.log('Not authenticated, redirecting to login');
                    window.location.href = 'login.php';
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                window.location.href = 'login.php';
            }
        }
        
        // Load user information
        async function loadUserInfo() {
            if (!currentUser) {
                window.location.href = 'login.php';
                return;
            }
            
            try {
                console.log('Loading user info...');
                const response = await fetch('api.php?action=get_user_info');
                const data = await response.json();
                console.log('User info response:', data);
                
                if (data.success) {
                    console.log('Displaying user info:', data.user);
                    displayUserInfo(data.user);
                } else {
                    console.error('Failed to load user info:', data.message);
                    // Fallback to session data
                    displayUserInfo({
                        username: currentUser.username,
                        firstname: 'User',
                        lastname: 'Name',
                        is_admin: currentUser.is_admin,
                        date_added: new Date().toISOString()
                    });
                }
            } catch (error) {
                console.error('Error loading user info:', error);
                // Fallback to session data
                displayUserInfo({
                    username: currentUser.username,
                    firstname: 'User',
                    lastname: 'Name',
                    is_admin: currentUser.is_admin,
                    date_added: new Date().toISOString()
                });
            }
        }
        
        // Display user information
        function displayUserInfo(user) {
            document.getElementById('username').textContent = user.username;
            document.getElementById('fullname').textContent = `${user.firstname} ${user.lastname}`;
            document.getElementById('userUsername').textContent = user.username;
            
            const accountType = user.is_admin ? 'Administrator' : 'Regular User';
            const badgeClass = user.is_admin ? 'badge-admin' : 'badge-user';
            document.getElementById('accountType').textContent = accountType;
            document.getElementById('accountType').className = `badge ${badgeClass}`;
            
            const memberSince = new Date(user.date_added).toLocaleDateString();
            document.getElementById('memberSince').textContent = memberSince;
            
            // Show admin panel if user is admin
            if (user.is_admin) {
                document.getElementById('adminPanel').style.display = 'inline-block';
                document.getElementById('adminPanel').href = 'all_users.php';
            }
            
            // Hide loading and show content
            document.getElementById('loading').style.display = 'none';
            document.getElementById('userContent').style.display = 'block';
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
                        confirmButtonColor: '#007bff',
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
        
        // Refresh user info
        function refreshUserInfo() {
            document.getElementById('loading').style.display = 'block';
            document.getElementById('userContent').style.display = 'none';
            checkAuthAndLoadUser();
        }
        
        // Initialize page
        window.addEventListener('load', checkAuthAndLoadUser);
    </script>
</body>
</html>
