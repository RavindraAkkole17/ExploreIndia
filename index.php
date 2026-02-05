<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login.php if the user is not logged in
    header("Location: login.php");
    exit();
}
?>
	
	
<!DOCTYPE html>

<html lang="zxx" class="no-js">
<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link rel="shortcut icon" href="img/fav.png">
	<!-- Author Meta -->
	<meta name="author" content="">
	<!-- Meta Description -->
	<meta name="description" content="">
	<!-- Meta Keyword -->
	<meta name="keywords" content="">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>Explore India</title>
	<link rel="icon" href="./img/j.jpg" type="image/jpg">
	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 

	<!--CSS============================================= -->
	<link rel="stylesheet" href="css/linearicons.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/magnific-popup.css">
	<link rel="stylesheet" href="css/nice-select.css">					
	<link rel="stylesheet" href="css/animate.min.css">
	<link rel="stylesheet" href="css/owl.carousel.css">
	<link rel="stylesheet" href="css/main.css">
	<style>
		#welcome{
			padding-top : 100px; 
			color : #fff;
		}
	</style>
	<script src="js/vendor/jquery-2.2.4.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="js/vendor/bootstrap.min.js"></script>			
	<script src="js/easing.min.js"></script>			
	<script src="js/jquery.ajaxchimp.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>	
	<script src="js/owl.carousel.min.js"></script>			
	<script src="js/jquery.sticky.js"></script>			
	<script src="js/jquery.nice-select.min.js"></script>			
	<script src="js/parallax.min.js"></script>	
	<script src="js/mail-script.js"></script>
	<script src="js/isotope.pkgd.min.js"></script>	
	<script src="js/main.js"></script>	
	</head>
	<body>
		<div class="protfolio-wrap">
			<!-- Start Header Area -->
			<header class="default-header">
				<nav class="navbar navbar-expand-lg  navbar-light">
					<div class="container">
						<a class="navbar-brand" href="#"><b>Explore India</b></a>
						<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
						<span class="text-white lnr lnr-menu"></span>
						</button>
						<div class="collapse navbar-collapse justify-content-end align-items-center" id="navbarSupportedContent">
							<ul class="navbar-nav">
								<li><a href="#home">Home</a></li>
								<li><a href="#portfolio">Places</a></li>
								<li><a href="packages.php">Packages</a></li>
								<li><a href="./Pages-inside/blog.html">Blogs</a></li>
								<li><a href="./Pages-inside/About.html">About Us</a></li>
								<li><a href="../ExploreIndia/login.php">Log Out</a></li>
							</ul>
						</div>						
					</div>
				</nav>
			</header>
			<!-- End Header Area -->

			<!-- start banner Area -->
			<section class="banner-area relative" id="home">	
				<div class="container">
					<h2 class="justify-content-start text-white" id="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
					<div class="row fullscreen d-flex align-items-center justify-content-center">
						<div class="banner-content col-lg-10">
							<h3 class="text-white">Every journey tells a story-start yours in India </h3>
							<h1>Feel The Spirit of India</h1>
							<a href="#portfolio" class="primary-btn text-uppercase">Explore Now</a>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	
			
			<!-- Start portfolio-area Area -->	
			<section class="portfolio-area section-gap" id="portfolio">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="menu-content col-lg-10">
							<div class="title text-center">
								<h1 class="mb-10">You'll fall in love with India</h1>
								<p>Explore India from Kashmir to Kaniyakumari</p>
							</div>
						</div>
					</div>
				<div class="filters">
					<ul>
					<li class="active" data-filter="*">All</li>
					<li data-filter=".corporate">North</li>
					<li data-filter=".personal">Central</li>
					<li data-filter=".agency">North-Eastern</li>
					<li data-filter=".portal">South</li>
					</ul>
				</div>	
				<div class="filters-content">
					<div class="row grid">
						<div class="single-portfolio col-sm-4 all corporate">
							<div class="item">
							<img src="img/p1.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/GoldenTemple-Info.html">Golden Temple</a></h4>
								<div class="cat">Punjab</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all personal">
						<div class="item">
							<img src="img/p2.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/GwaliorFort.html">Gwalior Fort</a></h4>
								<div class="cat">Madhya Pradesh</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all agency">
						<div class="item">
							<img src="img/p9.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/twang.html">Twang</a></h4>
								<div class="cat">Arunachal Pradesh</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all portal">
						<div class="item">
							<img src="img/p12.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/alle.html">Alleppey</a></h4>
								<div class="cat">Kerala</div>
							</div>
						</div>
					</div>

					<div class="single-portfolio col-sm-4 all corporate">
						<div class="item">
							<img src="img/p5.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/camel.html">Camel Safari</a></h4>
								<div class="cat">Rajasthan</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all personal">
						<div class="item">
							<img src="img/p6.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/sanchi.html">Sanchi Stupa</a></h4>
								<div class="cat">Madhya Pradesh</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all agency">
						<div class="item">
							<img src="img/p7.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/meg.html">Umngot river</a></h4>
								<div class="cat">Meghalaya</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all portal">
						<div class="item">
							<img src="img/p10.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/tamil.html">Vivekananda Rock Memorial</a></h4>
								<div class="cat">Tamil Nadu</div>
							</div>
						</div>
					</div>		
					<div class="single-portfolio col-sm-4 all corporate">
						<div class="item">
							<img src="img/p4.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/fort.html">Mehrangarh Fort</a></h4>
								<div class="cat">Rajasthan</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all personal">
						<div class="item">
							<img src="img/p3.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/hampi.html">Hampi</a></h4>
								<div class="cat">Karnataka</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all agency">
						<div class="item">
							<img src="img/p8.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/mon.html">Mon</a></h5>
								<div class="cat">Myanmar</div>
							</div>
						</div>
					</div>
					<div class="single-portfolio col-sm-4 all portal">
						<div class="item">
							<img src="img/p11.jpg" alt="Work 1">
							<div class="p-inner">
								<h4><a href="./Pages-inside/goa.html">Colva Beach</a></h4>
								<div class="cat">Goa</div>
							</div>
						</div>
					</div>					        		        
				</div>
			</section>
			<!-- End portfolio-area Area -->	

			<!-- start footer Area -->		
			<footer class="footer-area section-gap">
				<div class="container">
					<div class="row">
						<div class="col-lg-5 col-md-6 col-sm-6">
							<div class="single-footer-widget">
								<h6>About Us</h6>
								<p>
									We provide the deep explaination of topmost must visit places in India. We are committed to delivering exceptional quality and creating meaningful connections through our services. Thank you for being a part of our journey. Together, we aspire to make a positive impact and bring you closer to what matters most.

									Let’s explore, create, and grow together.
								</p>
								<p class="footer-text">
								Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This Website is created with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://github.com/mrjatinchauhan" target="_blank">team Explore India.</a></p>	
							</div>
						</div>
						<div class="col-lg-5  col-md-6 col-sm-6">
							<div class="single-footer-widget">
								<h6>Newsletter</h6>
								<p>Stay update with our latest</p>
								<div class="" id="mc_embed_signup">
									<form target="_blank"  action="" method="get" class="form-inline">
										<input class="form-control" name="EMAIL" placeholder="Enter Email" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Your Email Here '" required="" type="email">
											<button class="click-btn btn btn-default"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
										
										<div class="info"></div>
									</form>
								</div>
							</div>
						</div>						
						<div class="col-lg-2 col-md-6 col-sm-6 social-widget">
							<div class="single-footer-widget">
								<h6>Follow Us</h6>
								<p>Let us be social</p>
								<div class="footer-social d-flex align-items-center">
									<a href="#"><i class="fa fa-facebook"></i></a>
									<a href="#"><i class="fa fa-twitter"></i></a>
									<a href="#"><i class="fa fa-snapchat"></i></a>
									<a href="#"><i class="fa fa-instagram"></i></a>
								</div>
							</div>
						</div>							
					</div>
				</div>
			</footer>	
			<!-- End footer Area -->					
		</div>
	</body>
</html>



