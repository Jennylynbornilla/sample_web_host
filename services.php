<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php'; ?>
<head>
<style>
	body {
    background: radial-gradient(#fff, #f5e1fd);
    margin-top: 0px;
    padding: 0px 0;
}
</style>
</head>

<body>
<div class="header">
        <div class="container">
        <?php include 'includes/navbar.php'; ?>  
        </div>
    </div>

    <!-- All Services -->
    <div class="small-container">
        <div class="row row-2">
            <h2>All Services</h2>
        </div>

        <div class="row">
            <div class="col-4">
             <a href="homecleaning.php"><img src="images/homecleaning.jpg"></a>
            <h4 style="font-weight: bold; color: #000000;">Home Cleaning</h4>
            <p>Starting from Php 500</p>
            </div>

        <div class="col-4">
            <a href="plumbing_step1.php"><img src="images/plumbing.jpg"></a>
            <h4 style="font-weight: bold; color: #000000;">Plumbing Services</h4>
            <p>Starting from Php 800</p>
        </div>     
</div>
        
        <div class="row">
             <div class="col-4">
             <a href="electricalservices_step1.php"><img src="images/electrical.jpg"></a>
            <h4 style="font-weight: bold; color: #000000;">Electrical services</h4>
            <p>Starting from Php 800</p>
        </div>

        <div class="col-4">
            <a href="handymanservices_step1.php"><img src="images/handyman.jpg"></a>
            <h4 style="font-weight: bold; color: #000000;">Handyman services</h4>
            <p>Starting from Php 500</p>
        </div>
    </div>

        <div class="row">
             <div class="col-4">
             <a href="gardeningservices_step1.php"><img src="images/gardening.jpg"></a>
            <h4 style="font-weight: bold; color: #000000;">Gardening and Landscaping</h4>
            <p>Starting from Php 800</p>
        </div>

            <div class="col-4">
               <a href="applianceservices_step1.php"><img src="images/appliance.jpg"></a>
               <h4 style="font-weight: bold; color: #000000;">Appliances Repair</h4>
               <p>Starting from Php 500</p>
            </div>

        <div class="row">
            <div class="col-4">
               <a href="pestcontrolservices_step1.php"><img src="images/pestcontrol.jpg"></a>
               <h4 style="font-weight: bold; color: #000000;">Pest Control</h4>
               <p>Starting from Php 1,000</p>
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
    </div>
</body>
</html>