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
				<a href="/dash/">STATUS</a>
				<a href="logs.php" class="active">LOGS</a>
				<a href="email_management.php">ALERT-SUB</a>
				<a href="calibrate.php">CALIBRATE</a>
			</nav>
			<main>
				<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="get">
					<fieldset id="id">
						<legend>System:</legend>
							<label for="system ID">System ID:</label> <input type="number" name="sysID" min="1" step="1"><br>
					</fieldset>
					<fieldset id="date">
						<legend>Date Range:</legend>
							<label for="date Start">Start:</label> <input type="datetime-local" name="dateStart"><br>
							<label for="date End">End:</label> <input type="datetime-local" name="dateEnd"><br>
					</fieldset>
					<input type="submit">
				</form>
			<table>
				<tr>
					<th>System ID</th><th>Start Date/Time</th><th>End Date/Time</th>
				</tr>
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

					$conditions = array();
					#if any field is set, add WHERE _ is _ to sql query
					if(!empty($_GET['sysID'])){
						$conditions += ["systemid" => $_GET['sysID']];
						#echo $_GET['sysID'];
					}
					#date fields filtered "up to" rather than "equal to"
					if(!empty($_GET['dateStart'])){
						$ds = strtotime($_GET['dateStart']);
						$ds = date("Y-m-d H:i:s", $ds); 
						$conditions += ["datetime" => $ds];
						#echo $_GET['dateStart'];
					}
					if(!empty($_GET['dateEnd'])){
						$de = strtotime($_GET['dateEnd']);
						$de = date("Y-m-d H:i:s", $de);
						$conditions += ["endtime" => $de];
						#secho $_GET['dateEnd'];
					}	
					$cond = "";
					if(count($conditions) > 0){
						$cond = "WHERE ";
						$lastKey = array_key_last($conditions);
						foreach(array_keys($conditions) as $key){
							if($key == 'systemid'){
								$cond .= "systemid = '{$conditions[$key]}'";
							}
							else if($key == 'datetime'){
								$cond .= "datetime >= '{$conditions[$key]}'";
							}
							else{
								$cond .= "endtime <= '{$conditions[$key]}'";
							}
							if ($key != $lastKey){
								$cond .= " AND ";
							}
						}
					}
					#echo $cond;

					$sql =<<<EOF
						SELECT * FROM alertHistory {$cond} ORDER BY datetime DESC;
						EOF;
					$ret = pg_query($db, $sql);

					#$rec = pg_select($db, "alerthistory", $conditions);

					#$ret = pg_query($db, $sql);
					if(!$ret) {
						echo pg_last_error($db);
						exit;
					} 
					while($row = pg_fetch_row($ret)) {
						echo "<tr>";
							foreach($row as $data){
								echo "<td>" . $data . "</td>";
							}
						echo "</tr>";
					}
					pg_close($db);
				?>
			</main>
		</div>
		</body>
	</html>