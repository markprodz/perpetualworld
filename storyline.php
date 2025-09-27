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
    <title>Storyline | Perpetual World<</title>

    <!-- swiper css link -->
    <link  rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <!-- custom css file link -->
    <link rel="stylesheet" href="css/style.css?v=<?=$version?>">
    <link rel="stylesheet" type="text/css" href="css/navigation.css?v=<?=$version?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>

    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
<!-- header section starts -->

<section class="header">
    <i class='bx bx-menu' style="color: darkviolet"></i>
    <a href="home.php" class="logo"> Perpetual World</a> 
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

<div id="menu-btn" class="fas fa-bars"></div>

<!-- login trial ends --> 

</section>

<!-- header section end -->
<!-- Use an i element with the "fa-arrow-up" class to add an arrow icon to the button -->
<button id="scrollTopButton"><i class="fa fa-arrow-up"></i></button>



<!-- start of navigation -->

  <div id='sidebar' class="sidebar close">
    <div class="logo-details">
      <i class='bx bxl-c-plus-plus'></i>
      <span class="logo_name">perpetual world</span>
    </div>

    <ul class="nav-links">
      <li>
        <a href="#">
          <i class='bx bx-grid-alt' style="color: darkviolet"></i>
          <span class="link_name"> Storyline</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Storyline</a></li>
        </ul>
      </li>

      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-book-alt' style="color: darkviolet">: I</i>
            <span class="link_name"> Chapter I:</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="storyline.php#chapter1"> Chapter I: Desserted</a></li>
          <li><a href="storyline.php#storytitle1">The Mechanic Girl.</a></li>
          <li><a href="storyline.php#storytitle2">Dark World Discovery.</a></li>
          <li><a href="storyline.php#storytitle3">Save the World!</a></li>
        </ul>
      </li>

      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-book-alt' style="color: darkviolet" >: II</i>
            <span class="link_name"> Chapter II:</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#"> Chapter II: Frosted</a></li>
          <li><a href="#">Story Title</a></li>
          <li><a href="#">Story Title</a></li>
          <li><a href="#">Story Title</a></li>
        </ul>
      </li>

      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-collection' style="color: darkviolet"> </i>
            <span class="link_name"> Upcoming!</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#"> Upcoming...</a></li>
          <li><a href="#">Stay Tuned!</a></li>
          <li><a href="#">Comming Soon!</a></li>
          <li><a href="#">Comming Soon!</a></li>
        </ul>
      </li>

      <!-- <li>
        <a href="#">
          <i class='bx bx-pie-chart-alt-2' ></i>
          <span class="link_name">Analytics</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Analytics</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-line-chart' ></i>
          <span class="link_name">Chart</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Chart</a></li>
        </ul>
      </li>
      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-plug' ></i>
            <span class="link_name">Plugins</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Plugins</a></li>
          <li><a href="#">UI Face</a></li>
          <li><a href="#">Pigments</a></li>
          <li><a href="#">Box Icons</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-compass' ></i>
          <span class="link_name">Explore</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Explore</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-history'></i>
          <span class="link_name">History</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">History</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-cog' ></i>
          <span class="link_name">Setting</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Setting</a></li>
        </ul>
      </li> -->
<!-- </ul> -->
  </div>

<!--  -->

<h1 id="chapter1" style="color:white;">.</h1>
<section  class="aboutUs">  
<div class="content">
    <h3>Chapter I.</h3>
    <p>Derserted!</p>
    <p>In a desolate and polluted world, where the remnants of technology and industry lay scattered across the barren landscape, our unnamed mechanic emerges as a symbol of resilience and hope. With her short black hair blowing in the toxic wind, she navigates the harsh terrain, driven by a singular purpose—to bring life back to the desecrated world she calls home.</p>
</div>
</section>

<!--  -->

<h1 id="storytitle1" style="color:white;">.</h1>
<section class="aboutUs">   
<div class="content">
    <h3>The Mechanic Girl.</h3>
    <p>As the mechanic worker, she possesses a unique connection to the broken machinery that dots the landscape. Her skilled hands deftly repair and salvage what others consider useless relics. Through her work, she seeks to restore the balance between technology and nature, believing that harmony can still be found in the midst of chaos.</p>
    <p>Driven by her conviction, our mechanic embarks on a journey of exploration and discovery. Along the way, she encounters various factions and individuals struggling to survive in the unforgiving wasteland. With her unwavering determination and resourcefulness, she forges alliances, offering her expertise to those in need.</p>
</div>
<div class="image">
    <img src="images/theMechanicGirl.jpg" alt="">
</div>
</section>


<!--  -->

<h1 id="storytitle2" style="color:white;">.</h1>
<section  class="aboutUs">  
<div class="content">
    <h3>Dark World Discovery.</h3>
    <p>Through her encounters, she begins to uncover the dark secrets that led to the world's downfall. She learns of the unchecked pursuit of progress and the devastating consequences it wrought upon the environment. Fuelled by a growing sense of responsibility, she vows to rectify the mistakes of the past and pave the way for a brighter future. </p>
    <p>As she delves deeper into the heart of the pollution-ridden world, she uncovers fragments of forgotten technology that hold the key to restoring balance. Alongside her newfound allies, she embarks on perilous missions to retrieve these ancient artifacts, each step bringing her closer to her ultimate goal.</p>
    <p>Facing daunting challenges and powerful adversaries, our mechanic's resolve is tested. She confronts her own doubts and fears, questioning whether her efforts can truly make a difference. Yet, she persists, drawing strength from the resilience she sees in the people she meets and the natural beauty she yearns to restore.</p>
    <p>In a climactic showdown, our mechanic confronts the source of the pollution, a malevolent force that seeks to perpetuate the world's destruction. Armed with her skills, ingenuity, and the support of her companions, she engages in a fierce battle to save the planet from its own demise.</p>
  </div>
</section>

<!--  -->

<h1 id="storytitle3" style="color:white;">.</h1>
<section class="aboutUs">  
<div class="image">
    <img src="images/about-img-globe.jpg" alt="">
</div> 
<div class="content">
    <h3>Save the World!</h3>
    <p>Through her unwavering determination, the mechanic emerges triumphant, dismantling the malevolent force and purging the world of its pollution. As the skies clear and life begins to flourish anew, the mechanic stands as a beacon of hope and renewal. Her journey, a testament to the power of individual action, inspires others to join her cause, ensuring that the perpetual world will never again suffer the same fate.</p>
    <p>In the end, our unnamed mechanic's legacy is etched into the very fabric of the revitalized world. Her tireless efforts to repair, restore, and reconcile have not only brought healing to the land but have rekindled the belief that even in the face of overwhelming adversity, one person's actions can create a lasting impact.</p>
</div>
</section>
<!--  -->







<!-- end of navigation -->














<!-- footer section starts -->

<section id='footer' class="footer">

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

<!-- jquery link for side nav bar -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- swiper js link -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link -->
<script src="js/script.js?v=<?=$version?>"></script>

</body>
</html>
<script>
  let arrow = document.querySelectorAll(".arrow");
  for (var i = 0; i < arrow.length; i++) {
    arrow[i].addEventListener("click", (e)=>{
   let arrowParent = e.target.parentElement.parentElement;//selecting main parent of arrow
   arrowParent.classList.toggle("showMenu");
    });
  }
  let sidebar = document.querySelector(".sidebar");
  let sidebarBtn = document.querySelector(".bx-menu");
  console.log(sidebarBtn);
  sidebarBtn.addEventListener("click", ()=>{
    sidebar.classList.toggle("close");
  });
  </script>


