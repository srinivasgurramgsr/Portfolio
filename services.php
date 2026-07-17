<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Header with Active Link Underline</title>
<style>
  /* CSS styling */
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
  }
  header {
    background-color: #333;
    color: #fff;
    padding: 10px 20px;
  }
  nav a {
    color: #fff;
    text-decoration: none;
    padding: 8px 12px;
    border-bottom: 2px solid transparent; /* Initially, no border */
    transition: border-bottom 0.3s ease;
  }
  nav a:hover {
    border-bottom: 2px solid #fff; /* Add border on hover */
  }
  /* Active link styling */
  .active {
    border-bottom: 2px solid #fff; /* Add border to active link */
  }
</style>
</head>
<body>

<header>
  <nav>
    <a href="index.php" class="<?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>">Home</a>
    <a href="about.php" class="<?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>">About</a>
    <a href="services.php" class="<?php if(basename($_SERVER['PHP_SELF']) == 'services.php') echo 'active'; ?>">Services</a>
    <a href="contact.php" class="<?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'active'; ?>">Contact</a>
  </nav>
</header>

</body>
</html>
