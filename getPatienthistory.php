<?php
 require_once 'DB_Oper.php';
 require_once 'DbConnect.php';
 $response = array();

 if($_SERVER['REQUEST_METHOD']=='POST'){

                  $patient_id = $_POST["patient_id"];

		        // update the Customer table with new image name.
		         $db = new DB_Oper();
		         $dbConnect = new DbConnect();
                $sql = "SELECT * FROM `checkup_follow_up` WHERE `patient_id`=".$patient_id;
                $yourArray = array();
		           if(mysqli_query($dbConnect->connect(),  $sql))
		           {
		               $result = mysqli_query($dbConnect->connect(),  $sql);
		               // make a new array to hold all your data
                        $index = 0;
                        while($row = mysqli_fetch_assoc($result)){
                        $yourArray[$index] = $row;

                        $index++;
                        }

		              $set = array('message' => 'Successful', 'error_code' => '100','patients'=>$yourArray);
		           }else{
		            	$set = array('message' => 'UnSuccessful', 'error_code' => '102');
		            //	echo $sql;
		           }
		    header( 'Content-Type: application/json; charset=utf-8' );
			    $json = json_encode($set);
			    	echo $json;
  // echo json_encode($response);

 }