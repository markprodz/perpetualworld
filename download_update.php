<?php
session_start();
$_SESSION['url'] = $_SERVER['REQUEST_URI'];
?>



<!-- session end -->

<?php include 'config.php' ; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download | Perpetual World<</title>

    <!-- user-registration link -->
    <link href="assets/css/phppot-style.css" type="text/css"
	rel="stylesheet" />
    <link href="assets/css/user-registration.css" type="text/css"
	rel="stylesheet" />

    <!-- swiper css link -->
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css"/>

    <!-- custom css file link -->
    <link rel="stylesheet" href="css/style.css?v=<?=$version?>>">

    <!--  -->

<!-- for css download starts-->
    <link rel="stylesheet" href="css/style_download.css?v=<?=$version?>">

    <!-- google fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:wght@100;200;300;400;500;700;900&display=swap" 
    rel="stylesheet">

    <!-- cdnjs -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" 
    integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="http://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

<!-- for css download ends -->

</head>

<body>
<!-- header section starts -->


<section class="header">
    <a href="home.php" class="logo">Perpetual World</a> 
    <nav class="navbar">
        <a href="home.php">home</a>
        <a href="aboutUs_instructions.php">about us</a>
        <a href="aboutUs_instructions.php#instructionscontent">instructions</a>
        <a href="storyline.php">storyline</a>
        <a href="download_update.php">download</a>
        <a href="events_feedback.php">events</a> 
        <a href="events_feedback.php#feedbackcontent">feedback</a>
    </nav>
    <!-- for login trial -->

    <?php
    if(isset($_SESSION['username'])){
        $username = $_SESSION["username"];
        session_write_close();
    ?>  
        <nav class="name">
            <a href="#"><i class="fas fa-user-astronaut"> </i><?php echo $_SESSION['username']; ?> </a>
        </nav>
            <nav class="login">
                <a href="logout.php">Logout</a> 
            </nav>
    <?php
    }
    else {
    ?>
        <nav class="login">
        <a href="login.php">Login</a> 
        </nav>
    <?php
    }
    ?>

<!-- login trial ends -->
    
    <div id="menu-btn" class="fas fa-bars"></div>

</section>
<!-- header section end -->
<div id="particles-js"></div>
<!-- section hero starts -->
    <section class="hero">
    <div class="main-width">
        <div class="content">
            <div class="main-text">
                <h6>#1 Recommended Game</h6>
                <h3>Pollution Awareness Role-playing Game</h3>
                <h1>Perpetual World </h1>
                <p> The Game Will Give The Player Simulation Of The Possible Outcome Of Our World, 
                    In This Way Player Will Have Awareness And The Game Will Have An Impact To Change Their Way Of Neglecting Proper Waste 
                    Disposal Or Doing Things That Cause Pollution To The Environment. 
                </p>
                        <!-- require login to download game -->
                        <?php
                            if(isset($_SESSION['username'])){
                            $username = $_SESSION["username"];
                            session_write_close();
                        ?> 
                            <a href="gamefile/PerpetualWorldX.exe" download ><i class="fa-solid fa-download"> </i>  Download Game</a>
                        <?php
                        }
                        else {
                        ?> 
                            <a href="login.php"><i class="fa-solid fa-download"> </i>  Download Game</a>
                        <?php
                        }
                        ?>

                        <!-- require login to download update -->
                        <?php
                            if(isset($_SESSION['username'])){
                            $username = $_SESSION["username"];
                            session_write_close();
                        ?> 
                            <a href="gamefile/PerpetualWorldX.exe" class="cta" download ><i class="fa-sharp fa-solid fa-wrench"> </i> Update Game</a>
                        <?php
                        }
                        else {
                        ?> 
                            <a href="login.php" class="cta"><i class="fa-sharp fa-solid fa-wrench"></i> Update Game</a>
                        <?php
                        }
                        ?>            
                <!-- file size -->
                <div class="filesize">
                    <p>file size: 20gb</p> 
                    <p>file size : 1.2gb</p>
                </div>
            </div>
            
            <div class="social">
                <a href="" class="available"><i class="fa-brands fa-windows"></i></a>
                <a href=""><i class="fa-brands fa-apple"></i></a>
                <a href=""><i class="fa-solid fa-n"></i></a>
                <a href=""><i class="fa-brands fa-android"></i></a>
                <a href=""><i class="fa-brands fa-playstation"></i></a>
                <a href=""><i class="fa-brands fa-xbox"></i></a>
            </div>
            
                <div class="image">
                    <img src="images/anime.png">
                    <!-- <img src="images/prodz1.png"> -->
                </div>
        </div> 
    </div>  
    </section>
<!-- section hero ends -->    
            









<!-- footer section starts -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>quick links</h3>
            <a href="home.php"> <i class="fas fa-angle-right"></i>home</a>
            <a href="aboutUs_instructions.php"> <i class="fas fa-angle-right"></i>about us</a>
            <a href="aboutU s_instructions.php#instructionscontent"> <i class="fas fa-angle-right"></i>instructions</a>
            <a href="storyline.php"> <i class="fas fa-angle-right"></i>storyline</a>
            <a href="download_update.php"> <i class="fas fa-angle-right"></i>download</a>
            <a href="events_feedback.php"> <i class="fas fa-angle-right"></i>events</a>
            <a href="events_feedback.php#feedbackcontent"> <i class="fas fa-angle-right"></i>feedback</a> 
        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href="#"> <i class="fas fa-angle-right"></i> ask questions</a>
            <a href="aboutUs_instructions.php"> <i class="fas fa-angle-right"></i> about us</a>
            <a href="#"> <i class="fas fa-angle-right"></i> privacy policy</a>
            <a href="#"> <i class="fas fa-angle-right"></i> terms of use</a>
        </div>

        <div class="box">
            <h3>contact info</h3>
            <a href="#"> <i class="fas fa-phone"></i> +63-9202-396-035</a>
            <a href="#"> <i class="fas fa-phone"></i> +63-9101-396-036</a>
            <a href="#"> <i class="fas fa-envelope"></i> perpetualworld@gmail.com</a>
            <a href="#"> <i class="fas fa-map"></i> san angel, san jose, antique</a>
        </div>

        <div class="box">
            <h3>follow us</h3>
            <a href="https://www.facebook.com/junmark01"> <i class="fab fa-facebook-f"></i> facebook </a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
            <a href="#"> <i class="fab fa-github"></i> github </a>
        </div>

    </div>

    <div class="credit"> created by <span> ACC BSIS IV</span> | <span> 2023 </span>  | all rights reserved! </div>
    
</section>

<!-- footer section ends -->













<!-- swiper js link -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link -->
<script src="js/script.js?v=<?=$version?>"></script>

<!-- particles file link -->
<script src="js/particles.js"></script>
<script src="js/app.js"></script>

</body>
</html>