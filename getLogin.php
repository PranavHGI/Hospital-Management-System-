<?php 
 require_once 'connect.php';
 $response = array(); 
 
 if($_SERVER['REQUEST_METHOD']=='GET'){
 
 $Uname = $_GET['Uname'];
$password = $_GET['password'];
	 
	 $queryId="SELECT * FROM `clinicmasterdata` WHERE Uname='$Uname' AND password='$password'";
	 //echo $queryId;
			$results = mysqli_query($conn, $queryId);
			    $row = mysqli_fetch_row($results);
			    if(!is_null($row)){
			    $isActive = $row[7];
				$response['error_code']=100;
				$response['message']=$isActive;
			    }else{
			       
				$response['error_code']=102;
				$response['isAgentActive']=0;
			    }
				  
		
 }else{
 $response['error']=true;
 $response['message']='Invalid Request...';
 }

 echo json_encode($response);