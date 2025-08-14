<?php 
use Cake\Core\Configure;
$session = $this->getRequest()->getSession();
$userData = $session->read('User'); //print_r($userData); exit;
?>


<audio id="audio" src="<?= $this->Url->build('/img/launch-1.mp3') ?>" controls></audio>
<!-- Audio file -->
  <div id="curtainLeft"></div> <!-- Left curtain element -->
  <div id="curtainRight"></div> <!-- Right curtain element -->
  <!--<button id="openButton" onclick="openCurtain()">Click here to Launch Paliwal Sewa Mandal Website</button> --> <!-- Button to trigger animation -->
  <button id="openButton" onclick="openCurtain()">Go to Website</button>
  
  <div id="content">
    <!-- <img id="logo" src="assets/images/logo-1.png" alt="Logo" style="width: 30%;"> -->
    <!-- Logo image -->
     <?php 
     echo htmlspecialchars_decode($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'','width'=>'', 'class'=>'', 'id'=>'logo', 'style'=>"width: 100%;"]));
     //echo htmlspecialchars_decode($this->Html->link($this->Html->image('/img/logo-main.png', ['class'=>'', 'alt'=>Configure::read('SITENAME_MAR'),'height'=>'','width'=>'800']),'/',['title'=>Configure::read('SITENAME_MAR'),'class'=>'', 'id'=>'logo', 'style'=>"width: 30%;"])); ?> <hr>

    <h1 id="title" style="display: none;">पालीवाल सेवा मंडल , नागपुर | 2025</h1>
    <h1 id="message" style="display: none;">Website opening in...</h1>
    <center><div id="countdown" style="display: none;"></div></center>
  </div>

  <script type="text/javascript">
    function openCurtain() {
      var curtainLeft = document.getElementById("curtainLeft");
      var curtainRight = document.getElementById("curtainRight");
      curtainLeft.style.transform = "translateX(-100%)"; // Move left curtain to the left
      curtainRight.style.transform = "translateX(100%)"; // Move right curtain to the right
      document.getElementById("openButton").style.display = "none"; // Hide the button
      document.getElementById("content").style.display = "block"; // Show the content
      startCountdown(); // Start the countdown
      playAudio(); // Play audio
    }

    function startCountdown() {
      setTimeout(function() {
        document.getElementById("logo").style.display = "block"; // Show the logo
      }, 500);
      setTimeout(function() {
        document.getElementById("title").style.display = "block"; // Show the title
      }, 1000);
      setTimeout(function() {
        document.getElementById("message").style.display = "block"; // Show the message
      }, 1500);
      setTimeout(function() {
        document.getElementById("countdown").style.display = "block"; // Show the countdown
      }, 2000);
      var countdownElement = document.getElementById("countdown");
      var seconds = 30;
      var timer = setInterval(function() {
        countdownElement.textContent = seconds;
        seconds--; 
        if (seconds < 0) {
          clearInterval(timer);
          window.location.href = "https://www.paliwalsewamandal.com/";    
        }
      }, 1000);
    }

    function playAudio() {
      var audio = document.getElementById("audio");
      audio.play();
    }
  </script>