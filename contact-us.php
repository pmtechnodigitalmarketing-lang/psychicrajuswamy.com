<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <title>Contact Us</title>
    <?php include('header.php'); ?>

    <style>
        body {
            background-color: #e1f5fe; /* Light background for the page */
            font-family: Arial, sans-serif;
        }

        section {
            padding: 40px 0;
        }

        .container-fluid {
            max-width: 1200px;
            margin: auto;
        }

        .contact-card {
            background-color: white; /* Light teal background color for cards */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Soft shadow */
            padding: 20px; /* Padding inside card */
            text-align: center;
            margin: 10px auto; /* Center the card with auto margins */
            width: 400px; /* Increased width for the card */
            transition: transform 0.2s, box-shadow 0.2s; /* Transition effects */
        }

        .contact-card:hover {
            transform: translateY(-3px); /* Lift effect on hover */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); /* Enhanced shadow on hover */
        }

        .contact-icon {
            font-size: 40px; /* Larger icon size */
            color: #ff6000; /* Updated icon color */
            margin-bottom: 15px; /* Space below icon */
        }

        .contact-info {
            font-size: 18px; /* Slightly larger text size */
            color: black; /* Text color */
        }

        .contact-info a {
            color:black; /* Link color */
            text-decoration: none; /* No underline */
        }

        .contact-info a:hover {
            text-decoration: underline; /* Underline on hover */
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .contact-card {
                width: 300px; /* Adjust width for smaller screens */
                margin: 5px auto; /* Reduce margins for mobile */
            }
        }
    </style>
</head>
<body>
    <section>
        <div class="container-fluid">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <?php include('contact-in.php'); ?>
                    </div>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <div class="contact-card">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <p class="contact-info"><?php echo $address; ?></p>
                        </div>
                        <div class="contact-card">
                            <i class="fas fa-mobile-alt contact-icon"></i>
                            <p class="contact-info"><a href="tel:<?php echo $linkphone; ?>"><?php echo $phone; ?></a></p>
                        </div>
                        <div class="contact-card">
                            <i class="far fa-envelope-open contact-icon"></i>
                            <p class="contact-info"><?php echo $email; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include('footer.php'); ?>
</body>
</html>
