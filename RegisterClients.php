<?php 
 require_once 'DB_Oper.php';
 require_once 'DbConnect.php';
 $response = array(); 
 
 if($_SERVER['REQUEST_METHOD']=='POST'){
 
 
  if(isset($_POST["patientname"]) && isset($_POST["age"]) && isset($_POST["gender"]) && isset($_POST["mobno"])) {

		        $patientname = $_POST["patientname"];
		        $age = $_POST["age"];
		        $mobno = $_POST["mobno"];
		        $gender = $_POST["gender"];
		        $isActive = 1;
		        $time = date("Y-m-d");
                $result='';
		       
		        // update the Customer table with new image name.
		         $db = new DB_Oper(); 
		         $dbConnect = new DbConnect(); 
                if(!$db->isUserExist($mobno)){
		        
		             $sql = "INSERT INTO `patientinfo`(`patient_name`, `age`, `mobileno`, `gender`, `created_on`) VALUES ('$patientname','$age','$mobno','$gender','$time')";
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
