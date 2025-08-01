<?php 
 require_once 'DB_Oper.php';
 require_once 'DbConnect.php';
 $response = array(); 
 
 if($_SERVER['REQUEST_METHOD']=='POST'){
 
 
  if(isset($_POST["clinicname"]) && isset($_POST["Uname"]) && isset($_POST["phone"]) && isset($_POST["email"])&& isset($_POST["password"])) {

		        $clinicname = $_POST["clinicname"];
		        $Uname = $_POST["Uname"];
		        $phone = $_POST["phone"];
		        $email = $_POST["email"];
		        $password=$_POST["password"];
		        $isActive = 1;
		        $time = date("Y-m-d");
                $result='';
		       
		        // update the Customer table with new image name.
		         $db = new DB_Oper(); 
		         $dbConnect = new DbConnect(); 
                if(!$db->isClinicExist($phone)){
		        
		             $sql = "INSERT INTO `clinicmasterdata`(`clinicname`, `Uname`, `phone`, `email`, `password`, `dateOfcreation`, `isActive`) VALUES ('$clinicname','$Uname','$phone','$email','$password','$time','$isActive')";
		           if(mysqli_query($dbConnect->connect(),  $sql))
		           {
		              $set = array('message' => 'Register Successful', 'error_code' => '100');  
		           }else{
		            	$set = array('message' => 'Register UnSuccessful', 'error_code' => '102'); 
		            //	echo $sql;
		           }
	
		    }else{
		           	$set = array('message' => 'Already registered', 'error_code' => '103');  
		        
		    } 
		    header( 'Content-Type: application/json; charset=utf-8' );
			    $json = json_encode($set);
			    	echo $json;
  // echo json_encode($response);
  }else {
		        echo 'not set';
		    }
 }