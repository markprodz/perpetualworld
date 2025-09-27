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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Perpetual World</title>

    <!-- swiper css link -->
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <!-- <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" href="css/all.min.css"> -->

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
<!-- header section ends -->

<!-- home section starts -->
<!-- Use an i element with the "fa-arrow-up" class to add an arrow icon to the button -->
<button id="scrollTopButton"><i class="fa fa-arrow-up"></i></button>
<section class="home">

    <div class="swiper home-slider">

        <div class="swiper-wrapper">

            <div class="swiper-slide slide" style="background:url(images/home-slider-1.jpg) no-repeat">
                <div class="content">
                    <span></span>
                    <h3>Perpetual World</h3>
                    <span>Pollution Awareness Role-Playing Game</span>
                    <a href="download_update.php" class="btn">
                        <span> play game </span>
                        <div class="top"></div>
                        <div class="left"></div>
                        <div class="bottom"></div>
                        <div class="right"></div> 
                    </a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(images/home-slider-2.jpg) no-repeat">
            <div class="content">
                    <span></span>
                    <h3>Perpetual World</h3>
                    <span>Pollution Awareness Role-Playing Game</span>
                    <a href="download_update.php" class="btn">                        
                        <span> play game </span>
                        <div class="top"></div>
                        <div class="left"></div>
                        <div class="bottom"></div>
                        <div class="right"></div> 
                    </a></a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(images/home-slider-3.jpg) no-repeat">
            <div class="content">
                    <span></span>
                    <h3>Perpetual World</h3>
                    <span>Pollution Awareness Role-Playing Game</span>
                    <a href="download_update.php" class="btn">                        
                        <span> play game </span>
                        <div class="top"></div>
                        <div class="left"></div>
                        <div class="bottom"></div>
                        <div class="right"></div> 
                    </a></a>
                </div>
            </div>

        </div>
        <br>
        <br>
        <br>
        <div class="swiper-pagination"></div>
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->

    </div>

</section>

<!-- home section ends -->
<!-- services section starts -->
<!-- id is for page navigation shees -->
<h1 id="gamecontent" style="color:white;">.</h1>


<section class="gamecontent">
    
    <h1 class="heading-title"> game content </h1>

    <div class="box-container">
    
        <div class="box">
            <img src="images/icon-1.png" alt="">
            <h3>adventure</h3>
        </div>
    
        <div class="box">
            <img src="images/icon-2.png" alt="">
            <h3>map exploration</h3>
        </div>

        <div class="box">
            <img src="images/icon-3.png" alt="">
            <h3>learnings</h3>
        </div>

        <div class="box">
            <img src="images/icon-4.png" alt="">
            <h3>fight camps</h3>
        </div>

        <div class="box">
            <img src="images/icon-5.png" alt="">
            <h3>check points</h3>
        </div>

        <div class="box">
            <img src="images/icon-6.png" alt="">
            <h3>cool structures</h3>
        </div>

    </div>

</section>

<!-- services section ends -->

<!-- home about section starts -->

<section class="home-about">

    <div class="image">
        <img src="images/about-img-globe.jpg" alt="">
    </div>
    
    <div class="content">
        <h3>about us</h3>
        <p>     A Role-playing game that gives an awareness impact 
            to its player of what could be our world if problems in pollution will not be addressed the issue, 
            possible world outcomes will be shown in different maps or settings where the story of our RPG or 
            Role-Playing Game takes place. The storyline of the game will give the player simulation of the 
            possible outcome of our world, in this way player will have awareness and the game will have an 
            impact to change their way of neglecting proper waste disposal or doing things that cause pollution 
            to the environment.
        </p>
        <a href="aboutUs_Instructions.php" class="btn">read more</a>
    </div>

</section>


<!-- home about section ends -->

<!-- home Storyline section starts -->

<section class="home-storyline">

    <h1 class="heading-title"> storyline </h1>

    <div class="box-container">

        <div class="box">
            <div class="image">
                <img src="images/home-slider-2.jpg" alt="">
            </div>
            <div class="content">
                <h3>Chapter I</h3>
                <p>In to the intoxicated forest of mystery...</p>
                <a href="storyline.php" class="btn"> Read Story </a>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="images/home-slider-1.jpg" alt="">
            </div>
            <div class="content">
                <h3>Chapter II</h3>
                <p>Journey to the lost polluted city...</p>
                <a href="storyline.php" class="btn"> Read Story </a>
            </div>
        </div>

        <div class="box">
            <div class="image">
                <img src="images/home-slider-4.jpg" alt="">
            </div>
            <div class="content">
                <h3>Chapter III</h3>
                <p>Set sail to the toxic ocean of monsters...</p>
                <a href="storyline.php" class="btn" id="comingsoon"> Coming Soon! </a>
            </div>
        </div>

    </div>

    <div class="load-more"> <a href="storyline.php" class="btn">load more</a> </div>

</section>

<!-- home Storyline section ends -->

<!-- home offer section starts -->

<section class="home-offer">
    <div class="content">
        <h3>Free to play RPG!</h3>
        <p>Free-to-play video games are games that give players access to a significant portion of their content
            without paying or do not require paying to continue playing.</p>
        <a href="download_update.php" class="btn">Play Now</a>
    </div>
</section>

<!-- home offer section ends -->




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
            <a href="https://twitter.com/"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="https://www.instagram.com/"> <i class="fab fa-instagram"></i> instagram </a>
            <a href="https://github.com/"> <i class="fab fa-github"></i> github </a>
        </div>

    </div>

    <div class="credit"> created by <span> ACC BSIS IV</span> | <span> 2023 </span>  | all rights reserved! </div>

</section>











<!-- footer section ends -->


<!-- swiper js link -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
<!-- <script src="js/swiper-bundle.min.js"></script> -->


<!-- custom js file link -->
<script src="js/script.js?v=<?=$version?>"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


</body>
</html>