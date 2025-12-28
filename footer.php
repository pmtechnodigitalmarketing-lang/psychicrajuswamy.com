<!-- footer start -->
<style>
	#footer1 {
    background: #5f7d89;
    padding: 40px 0;
    background-size: cover;
    background: #ff6000;
    background: -webkit-linear-gradient(to right, #5f7d89, #5f7d89);
    background: linear-gradient(to right, #5f7d89, #5f7d89);
}

</style>
<div id="footer1">
    
	<div class="container">
		<div class="row">
			<div class="col-md-12 col-sm-12 footer-top">
				<div class="foot-bottom hidden-xs">
					<ul> 
						<li class="foot-call"> <a href=""><span style="font-size: 1.9rem;">Call Support : </span></a><a href="tel:<?php echo $linkphone ?>"style="font-size: 1.9rem;"><?php echo $phone ?></a> </li>
						<li class="foot-call foot-mail"> <a href="mailto:<?php echo $email ?>"style="font-size: 1.9rem;"><span>Email Support :<?php echo $email ?> </span></a> </li>
						
					</ul>
				</div>
			</div>
			<div class="footer-box-section">
			
		
				
					<div class="col-md-3 col-sm-12 footer-box">
					<h6>About Raj Swamy </h6>
					<p style="color: white;">Meet Psychic Raju Swamy, a distinguished astrologer renowned for his remarkable ability to navigate life's complexities. With over 15 years of dedicated experience, he has established himself as one of New York's premier astrologers, providing insightful horoscope predictions and expert match-making services.

                     His journey into astrology began under the tutelage of esteemed mentors, where he honed his skills in Vedic astrology and numerology. A young and dynamic practitioner, Psychic Raju Swamy blends traditional wisdom with a modern perspective, ensuring his predictions resonate with clients from all walks of life. 
				   </p>
				</div>
				
				
				<div class="col-md-3 col-sm-12 footer-box">
					<h6>Psychic Services </h6>
					
					<ul>
						<li> <a href="./love-astrologer.php">Best Love Astrologer </a> </li>
						<li> <a href="./black-magic.php">Best Black Magic Astrologer</a> </li>
						<li> <a href="./negative-energy.php">Best Negative Astrologer</a> </li>
						<li> <a href="spirtual-healing.php">Spirtual-healing</a> </li>
						<li> <a href="./health-problem.php">Best Health Astrologer</a> </li>
						<li> <a href="love-marriage.php">Love marriage</a> </li>
					</ul>
					
				</div>
						<div class="col-md-3 col-sm-12 footer-box">
					    <h6>Home Links </h6>
					
					<ul>
						<li> <a href="index.php">Home </a> </li>
						<li> <a href="about-us.php">About Psychic </a> </li>
					    <li> <a href="contact-us.php">Contact Us </a> </li>
					</ul>
					
				</div>
				
		
				
				<div class="col-md-3 col-sm-12 footer-box">
					<h6>Contact Us </h6>
					
					<div class="foot-contact">
                    	<img src="images/footer-address-icon.png" alt="footer address">
                        <p><span> Address: </span> 
						   <?php echo $address ?>
						</p>
                    </div>
					
					<div class="foot-contact">
                    	<img src="images/footer-email-icon.png" alt="email-address">
                        <p><span> Email Support:</span> 
							<?php echo $email ?>
						</p>
                    </div>
					
					<div class="foot-contact">
                    	<img src="images/footer-phone-icons.png" alt="phone address">
                        <p><span> Phone No: </span>
							<a href="tel:<?php echo $linkphone ?>"style="color:#ffffff"> 
								<?php echo $phone ?>
							</a>
							<br>
						</p>
                    </div>
					
							<ul class="" style="margin-left: 13px;">
					    
             <a href="">
                  <img src="images/fbb.png" style="width:30px;    border: 2px solid white;
    border-radius: 51px;">
              </a>
             
                  <a href="">
                       <img src="images/inn.png" style="width:30px;    border: 2px solid white;
    border-radius: 51px;">
                  </a>
                 
             <a href=""> <img src="images/ytt.png" style="width:30px;    border: 2px solid white;
    border-radius: 51px;"></a>
            </ul>
				</div>
			
			
			</div>
			
			
			
		</div>
	</div>
</div>
<section id="disclaimer">
    <div class="container-fluid">
        <div class="disclaimer">
            <p><b>Disclaimer:</b>Result May Vary From Person To Person.It May Depends Upon Lot Of Factors</p>
        </div>
    </div>
</section>
<!-- footer end -->
</body>	
	 <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.0.min.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
	<!-- slider js -->
	<script src="js/jssor.slider-27.5.0.min.js" type="text/javascript"></script>
    <script type="text/javascript">jssor_1_slider_init();</script>
	<!-- End slider js -->
    <!-- Bootsnavs -->
    <script src="js/bootsnav.js"></script>
	<!-- Testimonial js -->
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>
	<script>
		$(document).ready(function() {
		$("#news-slider").owlCarousel({
			items:
			3,
			itemsDesktop:[1199,2],
			itemsDesktopSmall:[980,2],
			itemsMobile:[600,1],
			pagination:false,
			navigationText:false,
			autoPlay:true
		});
	});
	</script>
	<script>
	$(document).ready(function(){
    $("#testimonial-slider").owlCarousel({
        items:3,
        itemsDesktop:[1000,1],
        itemsDesktopSmall:[979,1],
        itemsTablet:[768,1],
        pagination:false,
        navigation:true,
        navigationText:["",""],
        autoPlay:true
    });
});
</script>
<!--Start of Tawk.to Script-->

<!--End of Tawk.to Script-->
</html>