<!DOCTYPE HTML>
	<html>
        <head>
            <title>Noise-Monitor Logs</title>

            <meta http-equiv='content-type' content='text/html; charset=UTF-8'>
            <meta name='apple-mobile-web-app-capable' content='yes' />
            <meta name='apple-mobile-web-app-status-bar-style' content='black-translucent' />
           

            <link rel="stylesheet" href='../static/email.css'/>
        </head>
        <body>
		<div id="background-wrapper">
			<nav id="page-nav">
				<img id="logo-long" src="../assets/logo-long.png" alt="EchoWAV logo">
				<a href="status.php">STATUS</a>
				<a href="logs.php">LOGS</a>
				<a href="email_management.php" class="active">ALERT-SUB</a>
				<a href="calibrate.php">CALIBRATE</a>
			</nav>
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
				<fieldset id="actionField">
					<legend>Action</legend>
					<label><input type="radio" name="action" value="insert">ADD</label>
					<label><input type="radio" name="action" value="delete">DELETE</label>
				</fieldset>
				<fieldset id="subField">
					<legend>Subscription Info</legend>
					<label for="employeeID">ID:</label> <input type="text" name="employeeID" placeholder="Employee ID"><br>
					<label for="eemail">E-mail:</label> <input type="text" name="eemail" placeholder="Email"><br>
				</fieldset>
			<input type="submit">
			</form>
			<?php
					$host        = "host = localhost";
					$port        = "port = 5432";
					$dbname      = "dbname = postgres";
					$credentials = "user = postgres password=catcat";

					$db = pg_connect( "$host $port $dbname $credentials"  );
					if(!$db) {
						echo "Error : Unable to open database\n";
					} 
					if ($_POST["action"] == "insert"){
					$ret = pg_insert($db, "emails", array("id"=>$_POST["employeeID"], "email"=>$_POST["eemail"]));
					} else if ($_POST["action"] == "delete"){
					$ret = pg_delete($db, "emails", array("id"=>$_POST["employeeID"], "email"=>$_POST["eemail"]));
					}
					if(!$ret) {
						echo pg_last_error($db);
						exit;
					} 
					pg_close($db);
				?>
		</div>
		</body>
	</html>