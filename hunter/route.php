<?php
$page=$_GET['page']??'dashboard';

switch ($page) {
	case 'pengumuman':
		require_once __DIR__ .'/pengumuman.php';
		break;
	case 'detail-pengumuman':
		require_once __DIR__ .'/detail-pengumuman.php';
		break;
	case 'tanggapan-mahasiswa':
		require_once __DIR__ .'/tanggapan-mahasiswa.php';
		break;
	
	default:
		require_once __DIR__ .'/dashboard.php';
		break;
}
?>