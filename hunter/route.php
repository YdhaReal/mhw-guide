<?php
$page=$_GET['page']??'dashboard';

switch ($page) {
	case 'guild-bulletin':
		require_once __DIR__ .'/guild-bulletin.php';
		break;
	case 'detail-bulletin':
		require_once __DIR__ .'/detail-bulletin.php';
		break;
	case 'tanggapan-hunter':
		require_once __DIR__ .'/tanggapan-hunter.php';
		break;
	
	default:
		require_once __DIR__ .'/dashboard.php';
		break;
}
?>