<!DOCTYPE html>
<html lang="en">
<head>
<title>Neryh Real Estate</title>
	<meta charset="UTF-8">
	<meta name="description" content="Arcade - Architecture Template">
	<meta name="keywords" content="arcade, architecture, onepage, creative, html">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- Favicon -->   
	<link href="img/favicon.ico" rel="shortcut icon"/>

	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/animate.css"/>
	<link rel="stylesheet" href="css/owl.carousel.css"/>
	<link rel="stylesheet" href="css/style.css"/>

	<style>
/* Модальное окно */
.modal {
    display: none; /* Скрыто по умолчанию */
    position: fixed;
    z-index: 9999; /* Устанавливаем высокий z-index */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4); /* Чтобы было полупрозрачным */
    padding-top: 60px;
}


		/* Вміст модального вікна */
		.modal-content {
		    background-color: #fefefe;
		    margin: 5% auto;
		    padding: 20px;
		    border: 1px solid #888;
		    width: 80%;
		}

		/* Кнопка закриття модального вікна */
		.close {
		    color: #aaa;
		    float: right;
		    font-size: 28px;
		    font-weight: bold;
		}

		.close:hover,
		.close:focus {
		    color: black;
		    text-decoration: none;
		    cursor: pointer;
		}
	</style>
</head>
<body>
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>
	<!-- Header section start -->
	<header class="header-area">
	    <a href="index.php" class="logo-area">
	        <img src="img/logo.png" alt="">
	    </a>
	    <div class="nav-switch">
	        <i class="fa fa-bars"></i>
	    </div>

	    <nav class="nav-menu">
	        <ul>
	            <li class="active"><a href="index.php">Головна</a></li>
	          
	            <li><a href="solds.php">Продажі</a></li>
	             
	          
	            <li><a href="#" id="openLoginModal">Авторизація</a></li>
	            <li><a href="#" id="openRegisterModal">Реєстрація</a></li>
	        </ul>
	    </nav>
	</header>
<!-- Login Modal -->
<!-- Login Modal -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeLoginModal">&times;</span>
        <h2>Авторизація</h2>
        <form action="login.php" method="post">
            <label for="username">Логін</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
            
            <!-- Додавання вибору типу користувача на новій стрічці -->
            <label for="user_type">Тип користувача</label><br>
            <div>
                <input type="radio" id="tenant" name="user_type" value="tenant" required>
                <label for="tenant">Орендар</label>
            </div>
            <div>
                <input type="radio" id="landlord" name="user_type" value="landlord" required>
                <label for="landlord">Орендодавець</label>
            </div>
            
            <button type="submit">Авторизація</button>
        </form>
    </div>
</div>


<!-- Register Modal -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeRegisterModal">&times;</span>
        <h2>Реєстрація</h2>
		<form action="register.php" method="post">
    <label for="reg_username">Логін</label>
    <input type="text" id="reg_username" name="username" required>

    <label for="reg_password">Пароль</label>
    <input type="password" id="reg_password" name="password" required>

    <label for="reg_email">Email</label>
    <input type="email" id="reg_email" name="email" required>

    <label for="user_type">Тип користувача</label>
    <select name="user_type" id="user_type" required>
        <option value="tenant">Орендатор</option>
        <option value="landlord">Орендодатель</option>
    </select>

    <button type="submit">Зареєструватися</button>
</form>
    </div>
</div>


	<!-- JavaScript для відкриття та закриття модальних вікон -->
	<script>
	    document.addEventListener('DOMContentLoaded', (event) => {
	        var loginModal = document.getElementById("loginModal");
	        var registerModal = document.getElementById("registerModal");
	        var openLoginModal = document.getElementById("openLoginModal");
	        var openRegisterModal = document.getElementById("openRegisterModal");
	        var closeLoginModal = document.getElementById("closeLoginModal");
	        var closeRegisterModal = document.getElementById("closeRegisterModal");

	        openLoginModal.onclick = function() {
	            loginModal.style.display = "block";
	        }

	        openRegisterModal.onclick = function() {
	            registerModal.style.display = "block";
	        }

	        closeLoginModal.onclick = function() {
	            loginModal.style.display = "none";
	        }

	        closeRegisterModal.onclick = function() {
	            registerModal.style.display = "none";
	        }

	        window.onclick = function(event) {
	            if (event.target == loginModal) {
	                loginModal.style.display = "none";
	            }
	            if (event.target == registerModal) {
	                registerModal.style.display = "none";
	            }
	        }
	    });
	</script>

	<!-- Hero section start -->
	<section class="hero-section">
		<!-- left social link ber -->
		<div class="left-bar">
			<div class="left-bar-content">
				<div class="social-links">
					<a href="#"><i class="fa fa-pinterest"></i></a>
					<a href="#"><i class="fa fa-linkedin"></i></a>
					<a href="#"><i class="fa fa-instagram"></i></a>
					<a href="#"><i class="fa fa-facebook"></i></a>
					<a href="#"><i class="fa fa-twitter"></i></a>
				</div>
			</div>
		</div>
		<!-- hero slider area -->
		<div class="hero-slider">
			<div class="hero-slide-item set-bg" data-setbg="img/bg.jpg">
				<div class="slide-inner">
					<div class="slide-content">
                    <h2>Мінімалістична <br>Архітектура <br> та більше</h2>
                    <a href="#" class="site-btn sb-light">Дивитися проект</a>

					</div>	
				</div>
			</div>	
			<div class="hero-slide-item set-bg" data-setbg="img/bg.jpg">
				<div class="slide-inner">
					<div class="slide-content">
                    <h2>Мінімалістична <br>Архітектура <br> та більше</h2>
                    <a href="#" class="site-btn sb-light">Дивитися проект</a>
					</div>	
				</div>
			</div>	
		</div>
		<div class="slide-num-holder" id="snh-1"></div>
		<div class="hero-right-text">архітектура</div>
	</section>
	<!-- Hero section end -->


	<!-- Intro section start -->
	<section class="intro-section pt100 pb50">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 intro-text mb-5 mb-lg-0">
                <h2 class="sp-title">Ми творча <span>Компанія</span> нерухомості</h2>
                    <a href="#" class="site-btn sb-dark">Дивитися проект</a>
				</div>
				<div class="col-lg-5 pt-4">
					<img src="img/intro.png" alt="">
				</div>
			</div>
		</div>
	</section>
	<!-- Intro section end -->


	<!-- Service section start -->
	<section class="service-section spad">
		<div class="container">
			<div class="section-title">
				<h2>Послуги</h2>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="service-box">
						<div class="sb-icon">
							<i class="fa fa-paint-brush"></i>
						</div>
                        <h3>Архітектура</h3>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="service-box">
						<div class="sb-icon">
							<i class="fa fa-puzzle-piece"></i>
						</div>
                        <h3>Дизайн інтер'єр</h3>


					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="service-box">
						<div class="sb-icon">
							<i class="fa fa-pencil"></i>
						</div>
                        <h3>3D Моделювання</h3>
                    					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- Service section end -->


	<!-- Extra section start -->
	<section class="extra-section spad set-bg" data-setbg="img/extra-bg.jpg">
		<div class="container text-white">
			<div class="row">
				<div class="col-lg-7 extra-text">
                <h2>Отримайте найбільш вражаючий<br>дизайн інтер'єру</h2>
                <a href="#" class="site-btn sb-light">Дивитися проект</a>
				</div>
			</div>
		</div>
	</section>
	<!-- Extra section end -->

	<!-- Footer section start -->
	<footer class="footer-section">
		<div class="container">
			<div class="row">
				<div class="col-lg-4 footer-text">
                <h2>Зв'яжіться з нами</h2>
                <ul>
                    <li>Головна вул., 23, Нью-Йорк</li>
                    <li>+546 990221 123</li>
                    <li>contact@industryalinc.com</li>
                </ul>
				</div>
				
			</div>
		</div>
	</footer>
	<!-- Footer section end -->

	<!--====== Javascripts & Jquery ======-->
	<script src="js/jquery-2.1.4.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/isotope.pkgd.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/jquery.owl-filter.js"></script>
	<script src="js/magnific-popup.min.js"></script>
	<script src="js/circle-progress.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
