<?php
  $title = "IBI Semper Training - Donate";
  $metaDesc = "Engage Veterans and First Responders with PTSD, improve lives and help dogs in need through PTSD Service
  Dog training and promoting awareness of PTSD";
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="<?php echo $metaDesc; ?>">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,600,700,900" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="public/css/bootstrap.css" type="text/css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="public/css/style.css">
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="public/img/favicon.ico">
  <title><?php echo $title; ?></title>
</head>

<body class="d-flex flex-column">
  <?php include_once "includes/navbar.php"; ?>


  <div class="secondary-heading">
    <div class="container">
      <h1>Make a Difference. Change a Life.</h1>
      <hr>
    </div>
  </div>

  <div class="secondary-content mt-4 mb-5">
    <div class="container">
      <p>Your generosity helps Ibi Semper Training provide life-changing PTS Service Dog training to Veterans and First Responders at no cost to them. Every donation, no matter the size, helps us continue our mission of improving lives, helping dogs in need, and raising awareness of PTS.</p>

      <p>Please consider supporting our mission by making a donation through PayPal or Venmo below.</p>

      <p><b>Together, we can make a difference. Thank you for your support!</b></p>

      <div class="row text-center mt-5 mb-4 align-items-center">

        <!-- PayPal Donation -->
        <div class="col-md-6 mb-4">
          <h3>Donate with PayPal</h3>
          <p>Make a secure online donation.</p>

          <a href="https://www.paypal.com/donate/?hosted_button_id=F3Y33KXX3RCWL" class="btn btn-primary btn-lg" target="_blank" rel="noopener noreferrer">
            Donate with PayPal
          </a>
        </div>


        <!-- Venmo Donation -->
        <div class="col-md-6 mb-4">
          <h3>Donate with Venmo</h3>
          <p>Scan the QR code below to donate.</p>

          <img src="/public/img/venmo.png" alt="Ibi Semper Training Venmo donation QR code" class="img-fluid" style="max-width: 250px;">

          <div class="mt-3">
            <a href="https://account.venmo.com/u/IbiSemper" class="btn btn-primary btn-lg" target="_blank" rel="noopener noreferrer">
              Donate with Venmo
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php include_once "includes/footer.php"; ?>

  <script src="public/js/jquery.min.js"></script>
  <script src="public/js/bootstrap.bundle.min.js"></script>
  <script src="public/js/util.js"></script>
  <script src="public/js/smooth-scroll.min.js"></script>
  <script src="public/js/scripts.js"></script>
  <script src="public/js/facebookPixel.js"></script>

</body>

</html>