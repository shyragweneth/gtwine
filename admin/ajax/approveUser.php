<?php
	include '../dbcon.php';

    $add_date = date('Y/m/d');
	$id = $_POST['id'];

    $query = mysqli_query($conn,"UPDATE tbl_customers SET status='Active' WHERE customer_id='$id'");

    if($query){

    	$data = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM tbl_customers WHERE customer_id='$id'"));

    	$result = gwapoGidya($data['customer_number'],'Mr/Mrs '.$data['customer_last'].' your Account Registration is Confirmed Successfully!','TR-KOOPE869530_VBSGB','$i!&@w9u@b');

		if ($result == ""){
            echo 3;
            // echo "iTexMo: No response from server!!!
            // Please check the METHOD used (CURL or CURL-LESS). If you are using CURL then try CURL-LESS and vice versa.  
            // Please CONTACT US for help. ";  
        }else if ($result == 0){
            echo 1;
            // echo "<script type='text/javascript'>alert('Report Successfully Sent!');</script>";
            // echo "<script>document.location='http://distresslocator.000webhostapp.com/mobile/confirm.html?id=".$user_id."'</script>";
        }else{   
            echo 4;
            // echo $result;
            // echo "Error Num ". $result . " was encountered!";
            // echo "<script type='text/javascript'>alert('WALA NAG SEND IMO REPORT!');</script>";
            // echo "<script>document.location='http://distresslocator.000webhostapp.com/mobile/report.html?id=".$user_id."'</script>";
        }
    	// echo 1;
    }else{
    	echo 0;
    }

    function gwapoGidya($number,$message,$apicode,$passwd){
        $url = 'https://www.itexmo.com/php_api/api.php';
        $itexmo = array('1' => $number, '2' => $message, '3' => $apicode, 'passwd' => $passwd);
        $param = array(
            'http' => array(
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($itexmo),
            ),
        );
        $context  = stream_context_create($param);
        return file_get_contents($url, false, $context);
    }
?>