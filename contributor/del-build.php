<?php

$id=$_GET['id'];

if(!empty($id)){
	$d1=$db->get("rekomendasi_build",['id'=>$id]);
	unlink("../assets/img2/$d1[gambar]");

	$db->del("rekomendasi_build",['id'=>$id]);
	echo"<script>window.location.assign('./?page=rekomendasi-build');</script>";
}

?>