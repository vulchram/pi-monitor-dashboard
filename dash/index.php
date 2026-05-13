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
				<!--<main id="status-box">-->
					<?php
					#extract db connection info 
					$conf = parse_ini_file("../conf.ini", true);

					$host        = "host = " . $conf['hosting']['pg_host'];
					$port        = "port = " . $conf['hosting']['pg_port'];
					$dbname      = "dbname = " . $conf['database-access']['dbname'];
					$credentials = "user= " . $conf['database-access']['user'] . " password= " . $conf['database-access']['password'];

					$db = pg_connect( "$host $port $dbname $credentials"  );
					if(!$db) {
						echo "Error : Unable to open database\n";
					} 
					$sql =<<<EOF
						SELECT dateTime FROM alertHistory ORDER BY datetime DESC;
						EOF;

					$ret = pg_query($db, $sql);
					if(!$ret) {
						echo pg_last_error($db);
						exit;
					} 
					echo "<main id=\"status-box\"";
					if($row = pg_fetch_row($ret)) {
						$dt = new DateTimeImmutable($row[0]);
						#echo $dt->format("Y/m/d H:i:s");
						$timeLimit = date_interval_create_from_date_string("1 hour");
						$interval = date_sub(new DateTime("now", new DateTimeZone('America/Chicago')), $timeLimit);
						#echo $interval->format("Y/m/d H:i:s");
						if ($interval > $dt){
							echo " class=\"issue\">
							<p id=\"status_indicator\"> ISSUE DETECTED";
						}
						else {
							echo ">
							<p id=\"status_indicator\"> NORMAL";
						}
					} 
					else {
						echo ">
						<p id=\"status_indicator\"> NORMAL";
					}
					echo "</p>";

					pg_close($db);
				?>
					<img id="status_image" src="../assets/placeholder_spec.png" alt="waveform">
				</main>
				<time>
					<?php
						$now = new DateTime("now", new DateTimeZone('America/Chicago'));
						echo $now->format('m/d/Y, H:i:s');
					?>
				</time>
			</div>
		</div>
		</body>
	</html>