<?php
	include '../dbcon.php';

	if(isset($_POST['submit'])){
		$add_date = date('Y/m/d');
		$category = strtoupper($_POST['category']);
		$imgfile=$_FILES["file"]["name"];

		$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(category_id) FROM tbl_category WHERE category_name='$category'"));

		$extension = substr($imgfile,strlen($imgfile)-4,strlen($imgfile));

		$allowed_extensions = array(".jpg",".jpeg",".png",".gif");

		if(!in_array($extension,$allowed_extensions)){
            echo "<script>alert('Invalid format. Only JPG / JPEG/ PNG / GIF/ PNG format allowed');</script>";
            echo "<script>document.location='../category.php'</script>";
        }else{
        	$imgnewfile=md5($imgfile).$extension;

			if($check[0] > 0){
				echo "<script type='text/javascript'>alert('This Category is Already Existing!');</script>";
		        echo "<script>document.location='../category.php'</script>";
			}else{
				$query = mysqli_query($conn,"INSERT INTO tbl_category(category_name, category_image, date_added, encoded_by, status) VALUES('$category','$imgnewfile','$add_date','0','Active')");

				if($query){

					move_uploaded_file($_FILES["file"]["tmp_name"],"../../categoryImages/".$imgnewfile);
					echo "<script type='text/javascript'>alert('New Category Added Successfully!');</script>";
		            echo "<script>document.location='../category.php'</script>";
				}else{
					echo "<script type='text/javascript'>alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');</script>";
		            echo "<script>document.location='../category.php'</script>";
				}
			}
		}
	}
?>