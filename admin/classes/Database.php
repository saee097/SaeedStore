<?php

/**
 * 
 */
class Database
{
	
	private $con;
	public function connect(){
		require_once dirname(__DIR__, 2) . '/config/constants.php';
		mysqli_report(MYSQLI_REPORT_OFF);
		$this->con = @new mysqli(HOST, USER, PASSWORD, DATABASE_NAME);
		if (!$this->con->connect_error) {
			$this->con->set_charset('utf8mb4');
		}
		return $this->con;
	}
}

?>
