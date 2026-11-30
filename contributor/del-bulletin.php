<?php

$id=$_GET['id'];

if(!empty($id)){
	$d1=$db->get("guild_bulletin",['id'=>$id]);
	unlink("../assets/img2/$d1[gambar]");

	$db->del("guild_bulletin",['id'=>$id]);
	echo"<script>window.location.assign('./?page=guild-bulletin');</script>";
}

?>