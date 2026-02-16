<!DOCTYPE html>
<html lang="en">
<?php include 'includes/header.php';?>
<head>
	<style>
	body {
    background: radial-gradient(#fff, #f5e1ed);
    margin-top: 0px;
    padding: 0px 0;
}

.contact-info, .contact-form {
    background: #f4f4f4;
    padding: 20px;
    margin: 20px 0;
    border-radius: 5px;
}

.contact-info h2, .contact-form h2 {
    margin-top: 0;
}

.contact-form label {
    display: block;
    margin: 10px 0 5px;
}

.contact-form input, .contact-form textarea {
    width: 100%;
    padding: 10px;
    margin: 5px 0 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.contact-form button {
    background: #e122b4;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
}

.contact-form button:hover {
    background: #00b4d8;
}

.map {
    margin-top: 20px;
}

.map iframe {
    width: 100%;
    height: 300px;
    border: 0;
}
</style>
</head>

<body>
    <?php include 'includes/navbar.php';?>

        <div class="container">   
            <h1>Contact Us</h1>
            <p>We're here to help!</p>
        </div>

    <div class="container">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>If you have any questions, feel free to reach out to us!</p>
            <p><strong>Email:</strong> ebilihomeservicesbooking@gmail.com</p>
            <p><strong>Phone:</strong> 09948228212</p>
        </div>

        <div class="contact-form">
            <h2>Contact Form</h2>
            <form action="#" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>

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