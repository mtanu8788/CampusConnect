<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>librery home page </title>
	<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
	<link rel="stylesheet" href="styles.css">
	<script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<style>
		<?php require "_navbarcss.php";?>
		body {
			background: rgb(238, 174, 202);
			background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1)100%);
		}
	</style>
</head>

<body>
	<?php require "_header.php"; ?>
	<div class="wrapper">
		<div class="wrapper_inner">
			<div class="vertical_wrap">
				<div class="backdrop"></div>
				<div class="vertical_bar">

					<ul class="menu">

						<li><a href="index.php" class="active">
								<span class="icon"><i class="fas fa-home"></i></span>
								<span class="text">Home</span>
							</a></li>
						<li><a href="librerytab.php">
								<span class="icon"><i class="fas fa-file-alt"></i></span>
								<span class="text">Library</span>
							</a></li>
						<?php if (isset($_SESSION['isteacher'])) { ?>
							<li><a href="addbooks.php">
									<span class="icon"></span>
									<span class="text">Add Books</span>
								</a></li>
						<?php } ?>
						<li><a href="search.php">
								<span class="icon"></span>
								<span class="text">Search Books</span>
							</a></li>
						<li><a href="main.php">
								<span class="icon"></span>
								<span class="text">Books</span>
							</a></li>

					</ul>


				</div>
			</div>
			<div class="main_container">
				<div class="top_bar">
					<div class="hamburger">
						<i class="fas fa-bars"></i>
					</div>
					<div class="logo">
						College<span><u>Library</u></span>
					</div>
				</div>

				<div class="container">
					<div class="content">

						<div class="item">
							<h2><b>About</b></h2>
							<p>Puranmal Lahoti Government pollytechnic college library being information hub
								provides access to the students, faculty, researchers, and other users. The
								Library is well equipped with modern facilities and resources in the form of
								on-line databases, e-journals,
								e-books, video lectures, project and seminar reports, motivational,
								inspirational books, competitive examination
								books etc.¬ The library follows open access system, which permits the users to enter
								in the Library Stack Section for browsing and selecting the book. For locating and
								searching books in the library an internationally accepted classification system “Dewey
								Decimal Classification” is used. Effective utilization of
								all resources is the motto of the library. Various platforms for knowledge sharing like
								training sessions, conferences, seminars, workshops are organized.</p>
						</div>
						<div class="item">
							<h2><b>Library Sections</b></h2>
							<div class="tab-pane fade show active" id="nav-home" role="tabpanel"
								aria-labelledby="nav-home-tab">
								<p>
									<b>Stack Area: </b> Excellent collection of books are available in this section
									which are arranged subject-wise. For locating the required book, the display of Book
									Location Charts is helpful. <br>
									<b>PG Section: </b> Textbooks and reference books required for Post-Graduation
									courses are kept here. Comfortable seating arrangement is made here itself for the
									users convenience. <br>
									<b>Reference Section:: </b> The Reference Section is located on the mezzanine floor
									of the Central Library. This section includes all reference books related to the
									curriculum of the PICT. Books kept in this section are to be referred in the section
									itself only. <br>
									<b>Periodical Section: </b> All the latest periodicals are displayed here. Users
									will find back issues of periodicals in the same place. <br>
									<b>Reading Hall </b> The facility of Automated Barcode Entry Register System is
									provided in the Reading Hall. It is having the excellent infrastructure, Wi-Fi
									access, ample number of charging ports. It is kept open beyond the college timing.
									At a time 300 students can seat here. <br>
									<b>Group Study Area:</b> In this section students can have discussion among
									themselves or with teachers regarding their curricular activities. <br>
									<b>Property Section: </b>Users are supposed to keep their belongings like sack, bag,
									helmet, etc. before entering the library. <br>
								</p>
							</div>
						</div>

						
						<div class="item">
							<h2><b>Timming</b></h2>
						  
						monday:10am To 6pm <br>
						Tuesday:10am To 6pm <br>
						Wednesday:10am To 6pm <br>
						Thursday:10am To 6pm <br>
						Friday:10am To 6pm <br>
							

						</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		var hamburger = document.querySelector(".hamburger");
		var wrapper = document.querySelector(".wrapper");
		var backdrop = document.querySelector(".backdrop");

		hamburger.addEventListener("click", function () {
			wrapper.classList.add("active");
		})

		backdrop.addEventListener("click", function () {
			wrapper.classList.remove("active");
		})
	</script>
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>