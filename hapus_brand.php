<?php 
	require 'connection.php';
	$id_brand = $_GET['id_brand'];
	if (isset($id_brand)) {
		if (deleteBrand($id_brand) > 0) {
			setAlert("Berhasil", "Brand Telah Dihapus!", "success");
		    header("Location: brand.php");
	    }
	} else {
	   header("Location: brand.php");
	}