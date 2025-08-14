<?php 
use Cake\Core\Configure;
//$session = $this->request->session();
$session = $this->getRequest()->getSession();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? h($pageTitle . ' - ') : '' ?></title>
  <!-- Favicons -->
   <link href="/img/favicon.ico" rel="icon">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden; /* Prevent scrolling */
      background-color: #fff; /* Set background color to white */
    }

    #curtainLeft, #curtainRight {
      position: fixed;
      top: 0;
      width: 50%;
      height: 100%;
      z-index: 9999; /* Ensure it's above other elements */
      opacity: 1; /* Initially visible */
      transition: transform 2s ease-in-out; /* Smooth transition for movement */
      box-shadow: 0px 0px 20px rgba(0,0,0,0.5); /* Add a shadow to the curtains */
      background: url('https://www.shutterstock.com/shutterstock/videos/1324399/thumb/1.jpg') center/cover no-repeat; /* Set the image as the background */
    }

    #curtainLeft {
      left: 0;
      transform-origin: right; /* Set the origin to the right */
    }

    #curtainRight {
      right: 0;
      transform-origin: left; /* Set the origin to the left */
    }

    #openButton {
      display: block;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      padding: 15px 30px;
      font-size: 18px;
      background-color: #fff;
      color: #000; /* Text color */
      border: 2px solid #000;
      cursor: pointer;
      z-index: 10000; /* Ensure it's above the curtain */
    }

    #content {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: #000; /* Text color */
      z-index: 10000; /* Ensure it's above the curtain */
    }

    #content img {
      display: none;
      margin: auto;
      margin-bottom: 10px;
    }

    #countdown {
      display: none;
      font-size: 24px;
      margin-top: 20px;
      color: #fff; /* Text color */
      background-color: red; /* Red background */
      border-radius: 50%; /* Circular shape */
      width: 50px; /* Adjust size */
      height: 50px; /* Adjust size */
      line-height: 50px; /* Center countdown text */
    }




  </style>
</head>
<body>

  <?php echo $this->fetch('content') ?>  
  
</body>
</html>
