
<?php
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Home Page</title>
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--// Meta tag Keywords -->

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- banner -->
	<div class="slider">
		<div class="callbacks_container">
			<ul class="rslides callbacks callbacks1" id="slider4">
				<li>
					<div class="banner-top1">
						<div class="banner-info_agile_w3ls">
							<div class="container">
								<h3>Blood bank services that you
									<span>can trust</span>
								</h3>
								
							</div>
						</div>
					</div>
				</li>
				<li>
					<div class="banner-top2">
						<div class="banner-info_agile_w3ls">
							<div class="container">
								<h3>One Blood Donation Save three Lives
									<span>every day</span>
								</h3>
						
							</div>
						</div>
					</div>
				</li>
				<li>
					<div class="banner-top3">
						<div class="banner-info_agile_w3ls">
							<div class="container">
						<!-- 		<h3>"Sometimes money cannot save life
									<span>but donated blood can</span>
								</h3> -->
				
							</div>
						</div>
					</div>
				</li>
			</ul>
		</div>
	</div>
	<!-- //banner -->
	<div class="clearfix"></div>

	<!-- banner bottom -->
	<div class="banner-bottom py-5">
		<div class="d-flex container py-xl-3 py-lg-3">
			<div class="banner-left-bottom-w3ls offset-lg-2 offset-md-1">
				<h3 class="text-white my-3">High professional doctors</h3>
				<p>all specialists have extensive practical experience and regularly training courses in educational centers of the
					world</p>
			</div>
			<div class="button">
				<a href="about.php" class="w3ls-button-agile">Read More
					<i class="fas fa-hand-point-right"></i>
				</a>
			</div>
		</div>
	</div>
	<!-- //banner bottom -->
	<!-- blog -->
	<div class="blog-w3ls py-5" id="blog">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title text-white">Some of the Donar</h3>
				<span>
					<i class="fas fa-user-md text-white"></i>
				</span>
			</div>
			<div class="row package-grids mt-5">
				<?php 
$status=1;
$sql = "SELECT * from tblblooddonars where status=:status order by rand() limit 6";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>
				<div class="col-md-4 pricing" style="margin-top:2%;">
					
					<div class="price-top">
					
							<img src="images/blood-donor.jpg" alt="" class="img-fluid" />
					
						<h3><?php echo htmlentities($result->FullName);?>
						</h3>
					</div>
					<div class="price-bottom p-4">
						<h4 class="text-dark mb-3">Gender: <?php echo htmlentities($result->Gender);?></h4>
						<p class="card-text"><b>Blood Group :</b> <?php echo htmlentities($result->BloodGroup);?></p>
						
						<a class="btn btn-primary" style="color:#fff" href="contact-blood.php?cid=<?php echo $result->id;?>">Request</a>
					</div>
				</div><?php }} ?>
			
			
			</div>
		</div>
	</div>
	<!-- //blog -->

	<!-- treatments -->
	<div class="screen-w3ls py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">BLOOD GROUPS</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
				<p class="mt-2">blood group of any human being will mainly fall in any one of the following groups..</p>
			</div>
			<div class="row">
            <div class="col-lg-6">
               
                <ul>
                
                
<li>A positive or A negative</li>
<li>B positive or B negative</li>
<li>O positive or O negative</li>
<li>AB positive or AB negative.</li>
                </ul>
                <p>A healthy diet helps ensure a successful blood donation, and also makes you feel better! Check out the following recommended foods to eat prior to your donation.</p>
            </div>
            <div class="col-lg-6">
                <img class="img-fluid rounded" src="images/blood-donor (1).jpg" alt="">
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-8">
            <h4 style="padding-top: 30px;">UNIVERSAL DONORS AND RECIPIENTS</h4>
                <p style="text-align: justify;">
The most common blood type is O, followed by type A.

Type O individuals are often called "universal donors" since their blood can be transfused into persons with any blood type. Those with type AB blood are called "universal recipients" because they can receive blood of any type.</p>
            </div>
            <div class="col-md-4" style="padding-top: 30px;"> 
    
                <a class="btn btn-lg btn-secondary btn-block login-button ml-lg-5 mt-lg-0 mt-4 mb-lg-0 mb-3" data-toggle="modal" data-target="#exampleModalCenter1" href="#" data-toggle="modal" data-target="#exampleModalCenter1"> Become a Donar</a>
            </div>
        </div>
		</div>
	
	  <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Features Section */
        .features {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .feature-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 1rem;
            color: #333;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: #666;
        }

        /* Donation Tracker Section */
        .donation-tracker {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .donation-tracker h2 {
            color: #333;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .progress-bar {
            background: #f1f1f1;
            border-radius: 25px;
            height: 25px;
            overflow: hidden;
            margin: 1.5rem 0;
        }

        .progress {
            background: linear-gradient(90deg, #c0392b, #e74c3c);
            height: 100%;
            width: 0;
            transition: width 1.5s ease;
        }

        /* Blood Type Showcase Section */
        .blood-type-showcase {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .blood-type-showcase h2 {
            color: #333;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .blood-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
        }

        .blood-type-item {
            background: #f9f9f9;
            padding: 1rem;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s, transform 0.3s;
        }

        .blood-type-item:hover {
            background: #f1ebeb;
            transform: scale(1.1);
        }

        .blood-type-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 0.5rem;
        }

        .blood-type-item h3 {
            color: #c0392b;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .blood-type-item p {
            color: #555;
            font-size: 0.9rem;
        }

        /* Donation Campaign Highlights Section */
        .campaign-highlights {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .campaign-highlights h2 {
            color: #333;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .campaign-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .campaign-card {
            background: #f9f9f9;
            padding: 2rem;
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
        }

        .campaign-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .campaign-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .campaign-card h3 {
            color: #c0392b;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .campaign-card p {
            color: #555;
        }

        .campaign-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #c0392b;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        /* Blood Type Compatibility Wheel Section */
        .compatibility-wheel {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .compatibility-wheel h2 {
            color: #333;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .wheel-container {
            position: relative;
            width: 300px;
            height: 300px;
            margin: 0 auto;
            perspective: 1000px;
        }

        .wheel-item {
            position: absolute;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.5s, box-shadow 0.3s;
            cursor: pointer;
        }

        .wheel-item:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transform: scale(1.1) translateZ(20px);
        }

        .wheel-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

        .wheel-item span {
            position: absolute;
            bottom: -30px;
            color: #333;
            font-size: 0.9rem;
            text-align: center;
            width: 100px;
            left: 50%;
            transform: translateX(-50%);
        }

        .wheel-info {
            margin-top: 2rem;
            color: #555;
            font-size: 1rem;
            display: none;
        }

        .wheel-info.active {
            display: block;
        }

        /* Donor Appreciation Wall Section */
        .appreciation-wall {
            max-width: 1500px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .appreciation-wall h2 {
            text-align: center;
            color: #333;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .wall-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .wall-item {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }

        .wall-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .wall-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 0.5rem;
        }

        .wall-item p {
            color: #555;
            font-size: 0.9rem;
        }

        .wall-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #c0392b;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50%;
            font-size: 0.8rem;
        }

        /* Footer */
        

        /* Responsive Design */
        @media (max-width: 768px) {
            .blood-type-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }

            .wheel-container {
                width: 250px;
                height: 250px;
            }

            .wheel-item {
                width: 60px;
                height: 60px;
            }

            .wheel-item img {
                width: 40px;
                height: 40px;
            }

            .wheel-item span {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
   
    
    <section class="campaign-highlights">
        <h2>Donation Campaign Highlights</h2>
        <div class="campaign-grid">
            <div class="campaign-card">
                <span class="campaign-tag">Summer 2025</span>
               <img src="images/img4.jpeg">
                <h3>Summer Drive</h3>
                <p>Collected 2000 units across community events.</p>
            </div>
            <div class="campaign-card">
                <span class="campaign-tag">Winter 2024</span>
               <img src="images/blog2.jpg">
                <h3>Winter Campaign</h3>
                <p>Engaged 500 new donors in cold months.</p>
            </div>
            <div class="campaign-card">
                <span class="campaign-tag">Spring 2024</span>
               <img src="images/img2.jpeg">
                <h3>Spring Outreach</h3>
                <p>Promoted donation awareness in schools.</p>
            </div>
        </div>
    </section>

   
    <section class="appreciation-wall">
        <h2>Donor Appreciation Wall</h2>
        <div class="wall-grid">
            <div class="wall-item">
                <div class="wall-badge">10+</div>
                <img src="images/images (6).jpeg">
                <p>Recognized for multiple lifesaving donations.</p>
            </div>
            <div class="wall-item">
                <div class="wall-badge">5+</div>
                <img src="images/img6.jpeg">
                <p>Organized local donation drives.</p>
            </div>
            <div class="wall-item">
                <div class="wall-badge">New</div>
                <img src="images/images (13).jpeg">
                <p>First donation made a big impact.</p>
            </div>
            <div class="wall-item">
                <div class="wall-badge">20+</div>
                <img src="images/images (7).jpeg">
                <p>Decades of consistent contributions.</p>
            </div>
        </div>
    </section>
</div>

    <script>
        // Animation on scroll for cards
        const cards = document.querySelectorAll('.feature-card, .blood-type-item, .campaign-card, .wheel-item, .wall-item');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.2 });

        cards.forEach(card => {
            card.style.opacity = 0;
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s ease';
            observer.observe(card);
        });

        // Progress bar animation
        window.addEventListener('load', () => {
            const progress = document.querySelector('.progress');
            setTimeout(() => {
                progress.style.width = '85%';
            }, 500);
        });

        // Compatibility wheel interaction
        const wheelItems = document.querySelectorAll('.wheel-item');
        const wheelInfos = document.querySelectorAll('.wheel-info');

        wheelItems.forEach(item => {
            item.addEventListener('click', () => {
                wheelInfos.forEach(info => info.classList.remove('active'));
                const type = item.getAttribute('data-type');
                document.getElementById(type).classList.add('active');
            });
        });
    </script>
	<!-- //treatments -->

	<!-- footer -->
	<?php include('includes/footer.php');?>


	<!-- Js files -->
	<!-- JavaScript -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- Default-JavaScript-File -->

	<!-- banner slider -->
	<script src="js/responsiveslides.min.js"></script>
	<script>
		$(function () {
			$("#slider4").responsiveSlides({
				auto: true,
				pager: true,
				nav: true,
				speed: 1000,
				namespace: "callbacks",
				before: function () {
					$('.events').append("<li>before event fired.</li>");
				},
				after: function () {
					$('.events').append("<li>after event fired.</li>");
				}
			});
		});
	</script>
	<!-- //banner slider -->

	<!-- fixed navigation -->
	<script src="js/fixed-nav.js"></script>
	<!-- //fixed navigation -->

	<!-- smooth scrolling -->
	<script src="js/SmoothScroll.min.js"></script>
	<!-- move-top -->
	<script src="js/move-top.js"></script>
	<!-- easing -->
	<script src="js/easing.js"></script>
	<!--  necessary snippets for few javascript files -->
	<script src="js/medic.js"></script>

	<script src="js/bootstrap.js"></script>
	<!-- Necessary-JavaScript-File-For-Bootstrap -->

	<!-- //Js files -->

</body>

</html>
put more features after this BLOOD GROUPS