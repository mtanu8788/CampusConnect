<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title></title>
	<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
 <style>
			<?php require "_navbarcss.php";?>
		body {
			background: rgb(238, 174, 202);
			background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1)100%);
		}
 </style>
	<link rel="stylesheet" href="libreryhome.css">
	<script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php require "_header.php"; ?>
	<div class="wrapper">
		<div class="wrapper_inner">
			<div class="vertical_wrap">
			<div class="backdrop"></div>
			<div class="vertical_bar">
				
				<ul class="menu">
					<li><a href="index.php" >
						<span class="icon"><i class="fas fa-home"></i></span>
						<span class="text">Home</span>
					</a></li>
					<li><a href="librerytab.php" class="active">
						<span class="icon"><i class="fas fa-file-alt"></i></span>
						<span class="text">Library</span>
					</a></li>
					<?php if(isset($_SESSION['isteacher'])){ ?>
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
					
					<div class="item">  <h2><b>Library PHOTO GAllERY</b></h2>
                        <img src="li1.png" class="img-fluid" alt="Responsive image">
                        <img src="l1.jpg" class="img-fluid" alt="Responsive image">
                        <img src="l2.jpg" class="img-fluid" alt="Responsive image">
                        <img src="l3.jpg" class="img-fluid" alt="Responsive image">
                        
                    </div>
                </div>
			</div>
		</div>
		</div>
	</div>

<script>
	var hamburger = document.querySelector(".hamburger");
	var wrapper  = document.querySelector(".wrapper");
	var backdrop = document.querySelector(".backdrop");

	hamburger.addEventListener("click", function(){
		wrapper.classList.add("active");
	})

	backdrop.addEventListener("click", function(){
		wrapper.classList.remove("active");
	})
</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>