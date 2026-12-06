<?php

$id=$_GET['id'];

if(!empty($id)){
	$d1=$db->get("panduan_berburu",['id'=>$id]);
	unlink("../assets/img2/$d1[gambar]");

	$db->del("panduan_berburu",['id'=>$id]);
	echo"<script>window.location.assign('./?page=panduan-berburu');</script>";
}

?>