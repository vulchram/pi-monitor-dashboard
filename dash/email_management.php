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
				<a href="/dash/">STATUS</a>
				<a href="logs.php">LOGS</a>
				<a href="email_management.php" class="active">ALERT-SUB</a>
				<a href="calibrate.php">CALIBRATE</a>
			</nav>
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
				<fieldset id="actionField">
					<legend>Action</legend>
					<div>
						<label><input type="radio" name="action" value="insert" required>ADD</label><!--
						--><label><input type="radio" name="action" value="delete" required>DELETE</label>
					</div>
				</fieldset>
				<fieldset id="subField">
					<legend>Subscription Info</legend>
					<label for="eemployeeID">ID:</label> <input type="text" name="eemployeeID" placeholder="Employee ID" required><br>
					<label for="eemail">E-mail:</label> <input type="text" name="eemail" placeholder="Email" required><br>
				</fieldset>
			<input type="submit">
			</form>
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

					#instantiate form values to get rid of warnings
					$formValues = array();
					$formValues['action'] = isset($_POST['action']) ? $_POST['action'] : 'insert';
					$formValues['id'] = isset($_POST['eemployeeID']) ? $_POST['eemployeeID'] : '';
					$formValues['email'] = isset($_POST['eemail']) ? $_POST['eemail'] : '';

					if (!($formValues['id'] == ''||$formValues['email'] == '')){
					if ($formValues['action'] == "insert"){
					$ret = pg_insert($db, 'alertemails', array("employeeid"=>$formValues['id'], "email"=>$formValues['email']));
					} else if ($formValues['action'] == "delete"){
					$ret = pg_delete($db, 'alertemails', array("employeeid"=>$formValues['id'], "email"=>$formValues['email']));
					}
					} else $ret = null;
					if(!$ret) {
						echo pg_last_error($db);
						exit;
					} 
					pg_close($db);
				?>
		</div>
		</body>
	</html>