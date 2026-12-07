<?php
require_once(__DIR__ . '/../nvdigestmq/logging.php');
	function dbConnection(){
		try {//fixing in here
			$mysqli = new mysqli("localhost","nvd","universal14$","nvdb");
		} catch (exception $e){
			logError('logDB', 'dbConnection', 'Failed to connect to MySQL courtesay of mr broker: ' . $e->getMessage());
			throw $e;
		}
		// Check connection
		if ($mysqli -> connect_errno) {
  			echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
			exit();
		}
		return $mysqli;
	}
	echo "Connected Successfully";
?>
