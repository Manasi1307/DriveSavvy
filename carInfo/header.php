<html>
 <head>
 <style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
}
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #12143c;
    padding: 10px 10px;
    margin-bottom:20px;
    color: white;
   /* position: sticky; */
    top: 0;
    width: 100%;
    z-index: 1000;
}   

.logo {
    font-size: 24px;
    font-weight: bold;
}

.nav-links {
    list-style: none;
    display: flex;
}

.nav-links li {
    margin: 0 15px;
}

.nav-links a {
    text-decoration: none;
    color: white;
    font-size: 16px;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #ffcc00;
}

.search-box {
    display: flex;
    align-items: center;
}

.search-box input {
    padding: 5px;
    border: none;
    border-radius: 3px;
    outline: none;
}

.search-box button {
    padding: 5px 10px;
    border: none;
    background: #ffcc00;
    cursor: pointer;
    border-radius: 3px;
    margin-left: 5px;
}

/* Mobile View */
.menu-toggle {
    display: none;
    font-size: 28px;
    cursor: pointer;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .nav-links {
        display: none;
        flex-direction: column;
        background: #12143c;
        width: 100%;
      /*  position: absolute; */
        top: 60px;
        left: 0;
        text-align: center;
    }

/*
    .nav-links.active {
        display: flex;
    }
*/

    .nav-links li {
        margin: 15px 0;
    }

    .menu-toggle {
        display: block;
    }
}

        </style>

    </head>
    <body>
        <nav class="navbar">
            <div class="logo">DriveSavvy</div>
            <div class="menu-toggle" id="mobile-menu">☰</div>
            <ul class="nav-links">
              <li><a href="../homePage.php">Home</a></li>
              <li><a href="../newCar.php">New Cars</a></li>
              <li><a href="../usedCar.php">Used Cars</a></li>
              <li><a href="../sellCar.php">Sell Car</a></li>
              <li><a href="../aboutUs.php">About Us</a></li>
              <li><a href="../feedback.php">Feedback</a></li>
              <li><a href="../review.php">Reviews</a></li>
              <li><a href="../login.php">Login</a></li>
              <li><a href="../signUP.php">SignUp</a></li>
            </ul>
            <div class="search-box">
              <input type="text" placeholder="Search Here...." />
              <button>🔍</button>
            </div>
          </nav>
    </body>
</html>