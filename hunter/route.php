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
	case 'panduan-berburu':
		require_once __DIR__ .'/panduan-berburu.php';
		break;
	case 'detail-panduan':
		require_once __DIR__ .'/detail-panduan.php';
		break;
	case 'rekomendasi-build':
		require_once __DIR__ .'/rekomendasi-build.php';
		break;
	case 'detail-build':
		require_once __DIR__ .'/detail-build.php';
		break;
	
	default:
		require_once __DIR__ .'/dashboard.php';
		break;
}
?>