<?php 
 require_once 'DB_Oper.php';
 require_once 'DbConnect.php';
 $response = array(); 
 
 if($_SERVER['REQUEST_METHOD']=='POST'){
 
 
  if(isset($_POST["patient_id"]) && isset($_POST["medicine_info"]) && isset($_POST["complaint"]) ) {

		        $patient_id = $_POST["patient_id"];
		        $medicine_info = $_POST["medicine_info"];
		        $complaint = $_POST["complaint"];
		        $report = $_POST["report"];
		        $isActive = 1;
		        $time = date("Y-m-d");
              
		       
		        // update the Customer table with new image name.
		         $db = new DB_Oper(); 
		         $dbConnect = new DbConnect(); 
               
		        
		             $sql = "INSERT INTO `checkup_follow_up`(`patient_id`, `medicine_info`, `complaint`, `report`, `date_of_checkup`) VALUES ('$patient_id','$medicine_info','$complaint','$report','$time')";
		           if(mysqli_query($dbConnect->connect(),  $sql))
		           {
		              $set = array('message' => 'Register Successful', 'error_code' => '100');  
		           }else{
		            	$set = array('message' => 'Register UnSuccessful', 'error_code' => '102'); 
		            //	echo $sql;
		           }
	
		   
		    header( 'Content-Type: application/json; charset=utf-8' );
			    $json = json_encode($set);
			    	echo $json;

  }else {
		        echo 'not set';
		    }
 }
