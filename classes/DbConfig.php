<?php
  /**
   *
   */
  class DbConfig  {

      protected $servername='localhost';
      protected $username="u355669643_pl_utsav25";
      protected $password="PLadmin@2025";
      protected $dbname="u355669643_pl_utsav25";

    public function connect() {
        try {

          	$connection = new PDO("mysql:host=$this->servername;dbname=$this->dbname",$this->username,$this->password);

          	$connection -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

            // echo "Connected!";

            return $connection;

          } catch(PDOException $e) {

          	echo '<br>'.$e->getMessage();

          }
    }
  }
?>
