<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php'; ?>

<body>  
    <div class="header">
        <div class="container">
        <?php include 'includes/navbar.php'; ?>
            <div class="row">
            <div class="col-2">
              <h1>Easy, reliable way <br> to take care <br> of your <span class="highlight">HOME</span></h1>
              <p>We provide you with the best people <br> to take care of your home</p>
              <a href="services.php" class="btn">Get Started &#8594;</a>
            </div>
            <div class="col-2">
                <img src="images/homeimg.png">
            </div>
        </div>
    </div>
	

	<div class="small-container">
        <h2 class="title">Our Category</h2>
        <div class="row">
            <div class="col-4">
                <a href="services.php" ><img src="images/homecleaning.jpg" alt="Home services"></a>
                <h4>Home Cleaning</h4>
                <p>Professional cleaning for your home or office.</p>

            </div>
            <div class="col-4">
                <a href="services.php"><img src="images/plumbing.jpg" alt="plumbing services"></a>
                <h4>Plumbing Services</h4>
                <p>Fix leaks, unclog drains, and install plumbing fixtures.</p>
            </div>
            <div class="col-4">
                <a href="services.php"><img src="images/electrical.jpg" alt="electrical services"></a>
                <h4>Electrical Services</h4>
                <p>Safe installation, repair, and maintenance of electrical systems and appliances. </p>
            </div>
            <div class="col-4">
                <a href="services.php"><img src="images/handyman.jpg" alt="handyman services"></a>
                <h4>Handyman Services</h4>
                <p>Quick fixes for home and office, including repairs, installations, and small upgrades.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-4">
                <a href="services.php"><img src="images/gardening.jpg" alt="gardening services"></a>
                <h4>Gardening & Landscaping</h4>
                <p>Design and upkeep of gardens and outdoor spaces for a beautiful, healthy environment.</p>
            </div>
            <div class="col-4">
                <a href="services.php"><img src="images/appliance.jpg" alt="appliance repair services"></a>
                <h4>Appliance Repair</h4>
                <p>Installation, maintenance, and repair of home and commercial appliances.</p>
            </div>
            <div class="col-4">
                <a href="services.php"><img src="images/pestcontrol.jpg" alt="pest control services"></a>
                <h4>Pest Control</h4>
                <p>Effective solutions to eliminate pests and protect your property.</p>
            </div>
        </div>
    </div>

    <!-- Testimonial -->
    <div class="testimonial">
        <h2 class="title">Founders</h2>
        <div class="small-container">
            <div class="row">
                <div class="col-3">
                    <img src="images/fate.jpg">
                    <h3>Kristine Fate Guanzon</h3>
                    <p>kristine.guanzon@gmail.com</p>
                    <p>09948228212</p>
                </div>
                <div class="col-3">
                    <img src="images/carl.jpg">
                    <h3>Carl Joshua Mirabueno</h3>
                    <p>carl.mirabueno@gmail.com</p>
                    <p>09994885670</p>
                </div>
                <div class="col-3">
                    <img src="images/jen.jpg">
                    <h3>Jennylyn May Bornilla</h3>
                    <p>jennbornilla@gmail.com</p>
                    <p>09488226245</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- javascript -->
    <script>
        var MenuItems = document.getElementById("MenuItems");
        MenuItems.style.maxHeight = "0px";
        function menutoggle() {
            if (MenuItems.style.maxHeight == "0px") {
                MenuItems.style.maxHeight = "200px"
            }
            else {
                MenuItems.style.maxHeight = "0px"
            }
        }
    </script>

</body>

</html>