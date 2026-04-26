<?php
session_start(); //Store info on server
include ("functions.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Welcome to Martin Llano's homepage</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/slick.css">
<link rel="stylesheet" href="assets/css/main.css">
<link href="assets/css/bootstrap.css" rel="stylesheet">
</head>

<body>

	<!-- Navigation -->
	<nav class="site-navigation">
		<div class="site-navigation-inner site-container">
			<img src="assets/./images/site-logo.png" alt="site logo">
			<div class="main-navigation">
				<ul class="main-navigation__ul">
					<?php
						if(!isset($_GET['page']))
							$page="home.php";
						else
							$page = $_GET['page'];
						include('navigation.php');
					?>
				</ul>
			</div>
			<div id="myBtn" class="burger-container" onclick="myFunction(this)">
				<div class="bar1"></div>
				<div class="bar2"></div>
				<div class="bar3"></div>
			</div>
			<script>
				function myFunction(x) {
					x.classList.toggle("change");
				}
			</script>

		</div>
	</nav>
	<!-- Navigation end -->

	<!-- About me -->
	<section class="fh5co-about-me">
		<div class="about-me-inner site-container">
			<article class="portfolio-wrapper">
				<div class="portfolio__img">
					<img src="assets/./images/about-me.jpg" class="about-me__profile" alt="about me profile picture">
				</div>
				<div class="portfolio__bottom">
					<div class="portfolio__name">
						<h2 class="universal-h2">Welcome to Martin's Website!</h2>
					</div>
				</div>
			</article>
			<div class="about-me__text">
				<div class="about-me-slider">
					<div class="about-me-single-slide">
						<?php //what's inside this section changes based on the value of page

							switch($page) {
								case "schoolInformation":
									include("SchoolInformation.html");
									break;
								case "hobbies":
									include("hobbies.html");
									break;
								case "dreamJob":
									include("dreamJob.html");
									break;
								case "contactInformation":
									include("contact.php");
									break;
								case "results":
									include("results.php");
									break;
								default:
									include("home.php");
									break;
							}
						?>
            			<a href="#top" class="white">Go to Top</a>
					</div>
				</div>
			</div>
		</div>
		<div class="about-me-bckg"></div>
	</section>
	<!-- About me end -->

	<!-- Scripts -->
	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/js/slick.min.js"></script>
	<script src="assets/js/main.js"></script>

</body>
</html>