<!DOCTYPE html>
<html lang="en">

<?php include 'includes/header.php';?>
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
<?php include 'includes/navbar.php';?>

    <main>
        <section class="about">
            <center>
            <h2>Welcome to eBili Home Services Booking!</h2>
            </center>
            <center>
            <p style="text-align: 'justify';">Your trusted partner for all your home service needs. We are dedicated to simplifying your life by offering a seamless platform to book top-rated professionals for a variety of services in your home. Whether you need cleaning, plumbing, electrical repairs, or home improvement services, we have a wide range of experts ready to assist you.</p>
            </center>
            <br>

            <center>
            <p style="text-align: 'justify';">At eBili Home Services Booking, we understand the importance of your home, and we are committed to delivering reliable, convenient, and affordable solutions. Let us help you create a safe, comfortable living environment with our trusted home service professionals.</p>
            </center>
            <br>
            <hr>
            <br>

            <center>
            <h3>Mission</h3>
            </center>
            <center>
            <p style="text-align: 'justify';">Our mission is to make home maintenance easy and stress-free by connecting homeowners with skilled professionals who are reliable, vetted, and experienced. At eBili Home Services Booking, we believe that your home deserves the best care, and we strive to provide you with high-quality services at competitive prices.</p>
            <br>
            <hr>
            <br>

            <center>
            <h3>Why Choose Us?</h3>
            </center>
            <ul>
                <li>Wide Range of Services</li>
                <li>Professional Experts</li>
                <li>Easy Booking Process</li>
                <li>Dedicated customer support</li>
            </ul>
            <br>
        </section>
    </main>

    <!-- footer -->
    <?php include 'includes/footer.php';?>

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