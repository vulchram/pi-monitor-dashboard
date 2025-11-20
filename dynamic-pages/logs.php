<!DOCTYPE HTML>
	<html>
        <head>
            <title>Noise-Monitor Logs</title>

            <meta http-equiv='content-type' content='text/html; charset=UTF-8'>
            <meta name='apple-mobile-web-app-capable' content='yes' />
            <meta name='apple-mobile-web-app-status-bar-style' content='black-translucent' />
            <meta http-equiv='refresh' content='200'>

            <link rel="stylesheet" href='../static/logs.css'/>
        </head>
        <body>
		<div id="background-wrapper">
			<nav id="page-nav">
				<img id="logo-long" src="../assets/logo-long.png" alt="EchoWAV logo">
				<a href="status.php">STATUS</a>
				<a href="logs.php" class="active">LOGS</a>
				<a href="email_management.php">ALERT-SUB</a>
				<a href="calibrate.php">CALIBRATE</a>
			</nav>
			<main>
			<table>
			<tr>
				<th>System ID</th><th>TIME</th><th>DATE</th>
			</tr>
				<?php
					$host        = "host = localhost";
					$port        = "port = 5432";
					$dbname      = "dbname = postgres";
					$credentials = "user = postgres password=catcat";

					$db = pg_connect( "$host $port $dbname $credentials"  );
					if(!$db) {
						echo "Error : Unable to open database\n";
					} 
					$sql =<<<EOF
						SELECT * FROM alertlog;
						EOF;

					$ret = pg_query($db, $sql);
					if(!$ret) {
						echo pg_last_error($db);
						exit;
					} 
					while($row = pg_fetch_row($ret)) {
						echo "<tr>";
							echo "<td>" . $row[0] . "</td>";
							echo "<td>" . $row[1] . "</td>";
							echo "<td>" . $row[2] . "</td>";
						echo "</tr>";
					}
					pg_close($db);
				?>
			</main>
		</div>
		</body>
	</html>