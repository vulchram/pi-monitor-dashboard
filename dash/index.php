<!DOCTYPE HTML>
	<html>
        <head>
            <title>Noise-Monitor Status</title>

            <meta http-equiv='content-type' content='text/html; charset=UTF-8'>
            <meta name='apple-mobile-web-app-capable' content='yes' />
            <meta name='apple-mobile-web-app-status-bar-style' content='black-translucent' />
            <meta http-equiv='refresh' content='200'>

            <link rel="stylesheet" href='../static/status.css'/>
        </head>
        <body>
		<div id="background-wrapper">
			<div id="main-container">
				<nav id="page-nav">
					<img id="logo-long" src="../assets/logo-long.png" alt="EchoWAV logo">
					<a href="index.php" class="active">STATUS</a>
					<a href="./logs.php">LOGS</a>
					<a href="./email_management.php">ALERT-SUB</a>
					<a href="./calibrate.php">CALIBRATE</a>
				</nav>
				<main id="status-box">
					<p id="status_indicator">NORMAL</p>
					<!--<img id="status_image" src="placeholder-wav.png" alt="waveform">-->
				</main>
				<time>
					<?php
						echo date("Y/m/d H:i:s");
					?>
				</time>
			</div>
		</div>
		</body>
	</html>