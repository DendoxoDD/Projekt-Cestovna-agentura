
<?php
if (!isset($pageTitle)) {
    $pageTitle = "A World";
}

if (!isset($activePage)) {
    $activePage = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="initial-scale=1, maximum-scale=1">
   <title><?php echo htmlspecialchars($pageTitle); ?></title>

   <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
   <link rel="stylesheet" type="text/css" href="css/style.css">
   <link rel="stylesheet" href="css/responsive.css">
   <link rel="icon" href="images/fevicon.png" type="image/gif" />
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   <link href="https://fonts.googleapis.com/css?family=Poppins:400,700|Righteous&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="css/owl.carousel.min.css">
   <link rel="stylesheet" href="css/owl.theme.default.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
</head>
<body>
   <div class="header_section">
      <div class="header_main">
         <div class="mobile_menu">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
               <div class="logo_mobile">
                  <a href="index.php"><img src="images/logo.png" alt="Logo"></a>
               </div>
               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                  aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarNav">
                  <ul class="navbar-nav">
                     <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                     <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                     <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                     <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                     <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                  </ul>
               </div>
            </nav>
         </div>

         <div class="container-fluid">
            <div class="logo">
               <a href="index.php"><img src="images/logo.png" alt="Logo"></a>
            </div>
            <div class="menu_main">
               <ul>
                  <li class="<?php echo $activePage === 'home' ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                  <li class="<?php echo $activePage === 'about' ? 'active' : ''; ?>"><a href="about.php">About</a></li>
                  <li class="<?php echo $activePage === 'services' ? 'active' : ''; ?>"><a href="services.php">Services</a></li>
                  <li class="<?php echo $activePage === 'blog' ? 'active' : ''; ?>"><a href="blog.php">Blog</a></li>
                  <li class="<?php echo $activePage === 'contact' ? 'active' : ''; ?>"><a href="contact.php">Contact us</a></li>
               </ul>
            </div>
         </div>
      </div>

