<?php
	include '../dbcon.php';

	if(isset($_POST['submit'])){
		$add_date = date('Y/m/d');
		$product = strtoupper($_POST['product']);
		$category = $_POST['category'];
		$price = $_POST['price'];
		$measure = $_POST['measure'];
		$desc = $_POST['desc'];
		$imgfile=$_FILES["file"]["name"];

		$check = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(product_id) FROM tbl_product WHERE product_name='$product' AND category_id='$category'"));

		$extension = substr($imgfile,strlen($imgfile)-4,strlen($imgfile));

		$allowed_extensions = array(".jpg",".jpeg",".png",".gif");

        if(!in_array($extension,$allowed_extensions)){
            echo "<script>alert('Invalid format. Only JPG / JPEG/ PNG / GIF/ PNG format allowed');</script>";
            echo "<script>document.location='../product.php'</script>";
        }else{
        	if($check[0] > 0){
				echo "<script type='text/javascript'>alert('This Product is Already Existing!');</script>";
		        echo "<script>document.location='../product.php'</script>";
			}else{
				$imgnewfile=md5($imgfile).$extension;
				$query = mysqli_query($conn,"INSERT INTO tbl_product(product_name, category_id, product_price, product_measure, product_image, product_desc, date_added, encoded_by, status) VALUES('$product','$category','$price','$measure','$imgnewfile','$desc','$add_date','0','Active')");
				$last_id = mysqli_insert_id($conn);

				if($query){
					move_uploaded_file($_FILES["file"]["tmp_name"],"../../productImages/".$imgnewfile);
					$insert = mysqli_query($conn,"INSERT INTO tbl_inventory(product_id, inventory_quantity, encoded_by, date_added) VALUES('$last_id','0','0','$add_date')");
					if($insert){
						$get_id = mysqli_query($conn,"SELECT branch_id FROM tbl_branch");
						while($get=mysqli_fetch_array($get_id)){
							$id = $get[0];
							mysqli_query($conn,"INSERT INTO tbl_branchinventory(branch_id, product_id, branchInventory_quantity) VALUES('$id','$last_id','0')");
							echo "<script type='text/javascript'>alert('New Product Added Successfully!');</script>";
			                echo "<script>document.location='../product.php'</script>";
						}
					}else{
						echo "<script type='text/javascript'>alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');</script>";
		                echo "<script>document.location='../product.php'</script>";
					}
				}else{
					echo "<script type='text/javascript'>alert('SOMETHING WENT WRONG! PLEASE TRY AGAIN!');</script>";
		            echo "<script>document.location='../product.php'</script>";
				}
			}
        }
	}
?>