<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Mobile scaling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #ffe6f0;
        }
        .service-section {
            padding: 50px 0;
        }
        .service-section:nth-child(even) {
            background-color: #fce4ec;
        }
        .service-img {
            border-radius: 10px;
            width: 100%;
            max-width: 300px;
            max-height: 200px;
            object-fit: cover;
        }
        .service-text h2 {
            color: #c2185b;
            font-weight: bold;
        }
        .service-text p {
            font-size: 18px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .service-section .row {
                flex-direction: column;
                text-align: center;
            }
            .service-section .col-md-6 {
                order: unset;
            }
            #bot-service .service-text,
            #health-checkup .service-text {
                order: 2;
            }
            #bot-service .text-center,
            #health-checkup .text-center {
                order: 1;
            }
            #service-24x7 .service-text {
                order: 2;
            }
            #service-24x7 .text-center {
                order: 1;
            }
            .service-text {
                margin-top: 20px;
                padding: 0 15px;
            }
            .service-img {
                max-width: 90%;
                height: auto;
                margin: 0 auto 20px;
            }
        }
    </style>
</head>
<body>

<div class="container text-center my-5">
    <h1 class="display-5 fw-bold text-secondary">Our Services</h1>
    <p class="lead">Comprehensive health checkup packages with expert consultation and follow-up. Discover how we’re redefining accessible and responsive healthcare.</p>
</div>

<!-- Service 1: Bot Service -->
<div class="container service-section" id="bot-service">
    <div class="row align-items-center">
        <div class="col-md-6 service-text">
            <h2>Bot . . . Service</h2>
            <p>
                Our AI-powered bot provides instant health suggestions, triage recommendations, and basic self-diagnosis based on symptoms you enter. 
                It’s like having a health assistant ready 24/7 at your fingertips. 
                This intelligent assistant can also help book appointments or guide you to relevant services.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <img src="images/img-1_service.jpeg" class="service-img img-fluid" alt="Bot Service">
        </div>
    </div>
</div>

<!-- Service 2: 24x7 Service -->
<div class="container service-section" id="service-24x7">
    <div class="row align-items-center">
        <div class="col-md-6 text-center">
            <img src="images/img-2_service.jpeg" class="service-img img-fluid" alt="24x7 Service">
        </div>
        <div class="col-md-6 service-text">
            <h2>24×7 Service</h2>
            <p>
                Health concerns don’t wait for business hours — neither do we. Our team of healthcare professionals and support staff are available 24×7 to assist you. 
                Whether it’s a late-night fever or an early-morning emergency, help is just a click away. 
                Get prescriptions, consultations, and answers, day or night.
            </p>
        </div>
    </div>
</div>

<!-- Service 3: Health Checkup -->
<div class="container service-section" id="health-checkup">
    <div class="row align-items-center">
        <div class="col-md-6 service-text">
            <h2>Health Checkup</h2>
            <p>
                Schedule full-body health checkups, blood tests, COVID tests, and more — all from the comfort of your home. 
                Our diagnostics team ensures timely sample collection, accurate reporting, and expert review. 
                Stay on top of your health with preventive testing and personalized recommendations.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <img src="images/img-3_service.jpeg" class="service-img img-fluid" alt="Health Checkup">
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
