<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    /* Reset default margin and padding */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    /* Basic styling */
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f5f5f5;
    }
    /* Wrapper styles */
    .wrapper {
      display: flex;
    }
    /* Sidebar styles */
    .sidebar {
      width: 250px;
      background-color: #333;
      color: #fff;
      padding: 20px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    
    .logo img {
      max-width: 80px;
      height: auto;
    }
    
    .menu {
      list-style-type: none;
      margin-top: 20px;
    }
    
    .menu-item {
      margin-bottom: 10px;
    }
    
    .menu-link {
      color: #fff;
      text-decoration: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
      padding: 10px;
    }
    
    .menu-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }
    
    .menu-link i {
      margin-right: 10px;
    }
    
    .submenu {
      margin-left: 20px;
      list-style-type: none;
      display: none;
      padding-left: 10px;
    }
    
    .submenu li {
      margin-bottom: 5px;
    }
    
    /* Show submenu when parent menu item is hovered */
    .menu-item:hover .submenu {
      display: block;
    }
    
    /* Style the sub-menu */
    .submenu a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 5px 0;
      transition: all 0.3s ease;
    }
    
    .submenu a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }
    
    /* Style the active menu */
    .menu-link.active {
      font-weight: bold;
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }
    
    /* Footer styles */
    .footer {
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid #555;
    }
    
    .footer-menu {
      list-style-type: none;
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
    }
    
    .footer-menu-item a {
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .footer-menu-item a:hover {
      text-decoration: underline;
    }
    
    .main-content {
      flex-grow: 1;
      padding: 20px;
    }
    
    /* Dashboard header styles */
    .dashboard-header {
      background-color: #eee;
      padding: 20px;
      margin-bottom: 20px;
    }
    .dashboard-location {
      background-color: #fdfdfd;
      padding: 20px;
      margin-bottom: 20px;
      color: #1c9700;
    }
  </style>
</head>

<body>
  <div class="wrapper">
  <div class="sidebar">
    <div class="logo">
      <img src="OCP_Group.svg.png" alt="Logo">
    </div>
    <ul class="menu">
      <li class="menu-item">
        <a href="#" class="menu-link active">
          <i class="fas fa-tachometer-alt"></i>
          Dashboard
        </a>
      </li>
      <li class="menu-item">
        <a href="#" class="menu-link">
          <i class="fas fa-users"></i>
          Employee
        </a>
        <ul class="submenu">
          <li><a href="#"><i class="fas fa-user-plus"></i> Add Employee</a></li>
          <li><a href="#"><i class="fas fa-users-cog"></i> Employee Management</a></li>
        </ul>
      </li>
      <li class="menu-item">
        <a href="#" class="menu-link">
          <i class="fas fa-user"></i>
          Client Management
        </a>
      </li>
      <li class="menu-item">
        <a href="#" class="menu-link">
          <i class="fas fa-cubes"></i>
          Product
        </a>
        <ul class="submenu">
          <li><a href="#"><i class="fas fa-plus"></i> Add Product</a></li>
          <li><a href="#"><i class="fas fa-cog"></i> Product Management</a></li>
          <li><a href="#"><i class="fas fa-book"></i> Product Catalogue</a></li>
        </ul>
      </li>
      <li class="menu-item">
        <a href="#" class="menu-link">
          <i class="fas fa-cogs"></i>
          Operation Management
        </a>
      </li>
    </ul>
  
    <div class="footer">
      <ul class="footer-menu">
        <li class="footer-menu-item">
          <a href="#">
            <i class="fas fa-user-plus"></i>
            Login / Signup
          </a>
        </li>
      </ul>
      <ul class="footer-menu">
        <li class="footer-menu-item">
          <a href="#">
            <i class="fas fa-sign-out-alt"></i>
            Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
  
  <div class="main-content">
    <div class="dashboard-location">
      <h2><i class="fas fa-cubes"></i>product-- add product</h2>
    </div>
    <div class="dashboard-header">
      <h2>Welcome!</h2>
    </div>
    <div class="dashboard-content">
      <!-- Your main content goes here -->
    </div>
  </div>
</div>
</body>

</html>
