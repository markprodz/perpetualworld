<?php
session_start();
$_SESSION['url'] = $_SERVER['REQUEST_URI'];

?>
<!-- http://localhost/perpetualworld/download_update_real.php -->
<!-- session end -->

<?php include 'config.php' ; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Events | Perpetual World<</title>

    <!-- swiper css link -->
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <!-- custom css file link -->
    <link rel="stylesheet" href="css/style.css?v=<?=$version?>">

    <!-- for css download starts-->
    <link rel="stylesheet" href="css/style_download.css?v=<?=$version?>">

    <!-- google fonts  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:wght@100;200;300;400;500;700;900&display=swap" 
    rel="stylesheet">

    <!-- cdnjs -->

    <!-- link for feedback bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">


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
<!-- Use an i element with the "fa-arrow-up" class to add an arrow icon to the button -->
<button id="scrollTopButton"><i class="fa fa-arrow-up"></i></button>

<div class="heading" style="background:url(images/header-bg-3x.png) no-repeat">
    <h1>events</h1>
</div>



<!-- trial for side text -->
<section class="aboutUs">
    
<!-- div for floating hero -->
<div class="container">

    <div class="image-wrapper">
        <img
        class="img1"
        src="images/skillfair.jpg"
        alt=""
        />
        <img
        class="img2"
        src="images/poster.png"
        alt=""
        />
        <img
        class="img3"
        src="images/skillsFairTrio.jpg"
        alt=""
        />
    </div>
</div>
    <div class="content">
        <h3>Perpetual World Beta Test / ACC Skills Fair 2023! @EBJ Binirayan Gym</h3>
        <p>Attention all gamers! Are you ready for the ultimate gaming experience? 
            Then come to the Advance Central College 2023 Skills Fair at EBJ Binirayan Gym and be among the first to try out the highly anticipated beta release of Perpetual World! </p>
        <p>This exciting new 3D RPG combines elements of adventure, puzzle-solving, and boss battles in a world that is being polluted. 
            Follow the back story of the main character from the past to the present as you strive to save the world from destruction.</p>
        <p>And the best part? Perpetual World is free to download on PC! 
            Don't miss this chance to be among the first to play the game at the Advance Central College 2023 Skills Fair at EBJ Binirayan Gym. See you there!</p>
        <div class="icons-container">
            <div class="icons">
                <i class="fas fas fa-gamepad"></i>
                <span>Have Fun playing</span>
            </div>
            <div class="icons">
                <i class="fas fas fa-puzzle-piece"></i>
                <span>Enjoy the puzzles</span>
            </div>
            <div class="icons">
                <i class="fas fas fa-dice"></i>
                <span>learning entertainment</span>
            </div>
    </div> 
</div>
</section>




<!-- id is for page navigation shees! -->
<h1 id="feedbackcontent" style="color:white;"></h1>
<div class="heading" style="background:url(images/header-bg-2.2.jpg) no-repeat">
    <h1>feedback</h1>
</div>

<!-- start of feedback review code -->
<div class="container">
    	<h1 class="mt-5 mb-5"  style="display: flex; justify-content: center;">Perpetual World Game Feedback and Reviews</h1>
    	<div class="card">
    		<div class="card-header">Player Ratings</div>
    		<div class="card-body">
    			<div class="row">
    				<div class="col-sm-4 text-center">
    					<h1 class="text-warning mt-4 mb-4">
    						<b><span id="average_rating">0.0</span> / 5</b>
    					</h1>
    					<div class="mb-3">
    						<i class="fas fa-star star-light mr-1 main_star"></i>
                            <i class="fas fa-star star-light mr-1 main_star"></i>
                            <i class="fas fa-star star-light mr-1 main_star"></i>
                            <i class="fas fa-star star-light mr-1 main_star"></i>
                            <i class="fas fa-star star-light mr-1 main_star"></i>
	    				</div>
    					<h3><span id="total_review">0</span> Review</h3>
    				</div>
    				<div class="col-sm-4">
    					<p>
                            <div class="progress-label-left"><b>5</b> <i class="fas fa-star text-warning"></i></div>

                            <div class="progress-label-right">(<span id="total_five_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="five_star_progress"></div>
                            </div>
                        </p>
    					<p>
                            <div class="progress-label-left"><b>4</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_four_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="four_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>3</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_three_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="three_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>2</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_two_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="two_star_progress"></div>
                            </div>               
                        </p>
    					<p>
                            <div class="progress-label-left"><b>1</b> <i class="fas fa-star text-warning"></i></div>
                            
                            <div class="progress-label-right">(<span id="total_one_star_review">0</span>)</div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" id="one_star_progress"></div>
                            </div>               
                        </p>
    				</div>
    				<div class="col-sm-4 text-center">
    					<h3 class="mt-4 mb-3">Write Review Here</h3>
                        <!-- require login to leave feedback -->
                        <?php
                        if(isset($_SESSION['username'])){
                        $username = $_SESSION["username"];
                        session_write_close();
                        ?>                        
    					<button type="button" name="add_review" id="add_review" class="btn btn-primary">Review</button>
                        <?php
                        }
                        else {
                            
                        ?> 
                            <a href="login.php">
                                <button type="button" name="add_review" class="btn btn-primary">Review</button>
                            </a>
                        <?php
                        }
                        ?>

    				</div>
    			</div>
    		</div>
    	</div>
    	<div class="mt-5" id="review_content"></div>
    </div>

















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
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link -->
<script src="js/script.js?v=<?=$version?>"></script>

</body>
</html>

<!-- start for popup feedback -->
<div id="review_modal" class="modal" tabindex="1" role="dialog">
  	<div class="modal-dialog" role="document">
    	<div class="modal-content">
	      	<div class="modal-header">
	        	<h5 class="modal-title">Submit Review</h5>
	        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          		<span aria-hidden="true">&times;</span>
	        	</button>
	      	</div>
	      	<div class="modal-body">
	      		<h4 class="text-center mt-2 mb-4">
	        		<i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                    <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
	        	</h4>
	        	<div class="form-group">
	        		<input type="text" name="user_name" id="user_name" class="form-control" placeholder="Enter Your Name" value="<?php echo $_SESSION['username']; ?>" disabled />
	        	</div>
	        	<div class="form-group">
	        		<textarea name="user_review" id="user_review" class="form-control" placeholder="Type Review Here"></textarea>
	        	</div>
	        	<div class="form-group text-center mt-4">
	        		<button type="button" class="btn btn-primary" id="save_review">Submit</button>
	        	</div>
	      	</div>
    	</div>
  	</div>
</div>
