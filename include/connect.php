<?php
	set_time_limit(0);
	function db_connect() {
		$conn = mysqli_connect('localhost','root','root');
		mysqli_query($conn,"SET NAMES UTF8");
		if(!$conn) {
			echo "can't connect database";
			exit;
		}
		$db = "harry_potter_website";
		if(!mysqli_select_db($conn,$db)) {
			echo "can't select database";
			exit;
		}
		return $conn;
	}
?>