<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="home.css">
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
    
    <!--<title>Dashboard Sidebar Menu</title>--> 
</head>
<body>
    <nav class="sidebar close">
        <header>
            <div class="image-text">
                <span class="image">
                <img src="logo2.png" alt="">
                </span>

                <div class="text logo-text">
                    <span class="name">UrInvoice</span>
                </div>
            </div>

            <i class='bx bx-chevron-right toggle'></i>
        </header>

        <div class="menu-bar">
            <div class="menu">

                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="home.php">
                            <i class='bx bxs-home icon' ></i>
                            <span class="text nav-text">Home</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="">
                            <i class='bx bxs-file-blank icon'></i>
                            <span class="text nav-text">Generate invoice</span>
                        </a>
                    </li>
                    <li class="nav-link">
                        <a href="">
                            <i class='bx bxs-user icon'></i>
                            <span class="text nav-text">Profile</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="">
                            <i class='bx bxs-envelope icon'></i>
                            <span class="text nav-text">Contact</span>
                        </a>
                    </li>

                    <li class="nav-link">
                        <a href="">
                            <i class='bx bxs-info-circle icon' ></i>
                            <span class="text nav-text">About</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="bottom-content">

                     <li class="">
                        <a href="">
                        <i class='bx bxs-key icon'></i>
                        <span class="text nav-text">Login</span>
                        </a>
                    </li>
                <li class="">
                    <a href="">
                        <i class='bx bx-log-out icon' ></i>
                        <span class="text nav-text">Logout</span>
                    </a>
                </li>

                <li class="mode">
                    <div class="sun-moon">
                        <i class='bx bx-moon icon moon'></i>
                        <i class='bx bx-sun icon sun'></i>
                    </div>
                    <span class="mode-text text">Dark mode</span>

                    <div class="toggle-switch">
                        <span class="switch"></span>
                    </div>
                </li>
                
            </div>
        </div>

    </nav>

    <section class="home">
        <a class="text" href="home.php"><i class='bx bxs-home icon' ></i>  - Home</a>
        <div class="frame">
        <h2>employee</h2>
        </div>
        
    </section>
    <script src="script.js"></script>
</body>
</html>