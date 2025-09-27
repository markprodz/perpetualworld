<?php
session_start();
$_SESSION['url'] = $_SERVER['REQUEST_URI'];
?>
<?php include 'config.php' ; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | Perpetual World<</title>
    
    <!-- swiper css link -->
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <!-- custom css file link -->
    <link rel="stylesheet" href="css/style.css?v=<?=$version?>">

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

<div class="heading" style="background:url(images/header-bg-3x.png) no-repeat">
    <h1>about us</h1>
</div>

<!-- aboutUs section starts -->
<section class="aboutUs">

    <div class="image">
        <img src="images/about-img-globe.jpg" alt="">
    </div>

    <div class="content">
        <h3>why play our game?</h3>
        <p>There are lots of studies that games have lots of benefits that can inspire the players to be 
            more persistent to reach their goals. Games allow players to build empathy by taking on various 
            roles and perspectives. </p>
        <p>Games help the players visualize their impact and allow for visioning, for like
            being able to envision oneself in the future and seeing the consequences of actions at 
            different points in time.</p>
        <div class="icons-container">
            <div class="icons">
                <i class="fas fas fa-gamepad"></i>
                <span>high quality game</span>
            </div>
            <div class="icons">
                <i class="fas fas fa-puzzle-piece"></i>
                <span>improvised puzzles</span>
            </div>
            <div class="icons">
                <i class="fas fas fa-dice"></i>
                <span>learning entertainment</span>
            </div>
        </div> 
    </div>

</section>

<!-- aboutUs section ends -->


<!-- id is for page navigation shees -->
<h1 id="instructionscontent" style="color:white;">.</h1>

<!-- instructions section starts -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<section class="instructions" id="instructionscontent">

    <h1 class="heading-title"> Easy steps download </h1>

    <div class="swiper instructions-slider">

        <div class="swiper-wrapper">

            <div class="swiper-slide slide">
                    <span>first step</span>
                <div class="download">
                    <i class="fas fa-play"></i>
                    <i class="fas fa-mouse-pointer"></i>
                </div>
                    <h3>click play game</h3>
                    <p>*1st step, Go to the perpetual world home page and click the play game button that is located in the perpetual world home slider.</p>
                    <img src="images/howtodl-1.jpg" alt="">
            </div>

            <div class="swiper-slide slide">
                    <span>second step</span>
                <div class="download">
                    <i class="fas fa-sticky-note"></i>
                    <i class="fas fa-pencil"></i>
                </div>
                    <h3>Login or signup</h3>
                    <p>*2nd step, you will be directed to Login form, if you already have an account just login if not just signup then login your account.</p>
                    <img src="images/howtodl-2.jpg" alt="">
            </div>

            <div class="swiper-slide slide">
                    <span>third step</span>
                <div class="download">
                    <i class="fas fa-cloud-download-alt"></i>
                    <i class="fas fa-download"></i>
                </div>
                    <h3>donwload & install</h3>
                    <p>*3rd step, after loging in you're able to now to select download or update game, just select download and then install the game file.</p>
                    <img src="images/howtodl-3.jpg" alt="">
            </div>

            <div class="swiper-slide slide">
                    <span>Final Step</span>
                <div class="download">
                    <i class="fas fa-gamepad"></i>
                    <i class="fas fas fa-code-branch"></i>
                </div>
                    <h3>Launch & play</h3>
                    <p>*You're Done! After following all the steps, Just launch the game and enjoy playing perpetual world and lets save the world together!</p>
                    <img src="images/howtodl-4.jpg" alt="">
            </div>
            
        </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <br></br>
            <br></br>
            <div class="swiper-pagination"></div>
    </div>
    
</section>


<!-- instructions section ends -->











<!-- footer section starts -->

<section class="footer">

    <div class="box-container">

        <div class="box">
            <h3>quick links</h3>
            <a href="home.php"> <i class="fas fa-angle-right"></i>home</a>
            <a href="aboutUs_instructions.php"> <i class="fas fa-angle-right"></i>about us</a>
            <a href="aboutUs_instructions.php#instructionscontent"> <i class="fas fa-angle-right"></i>instructions</a>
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
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<!-- custom js file link -->
<script src="js/script.js?v=<?=$version?>"></script>

</body>
</html>