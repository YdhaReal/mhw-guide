<?php
$page=$_GET['page']??'dashboard';

switch ($page) {
	//tampilan bulletin
	case 'guild-bulletin':
		require_once __DIR__ .'/guild-bulletin.php';
		break;
	case 'detail-bulletin':
		require_once __DIR__ .'/detail-bulletin.php';
		break;
	case 'tanggapan-hunter':
		require_once __DIR__ .'/tanggapan-hunter.php';
		break;
		
	//tampilan panduan
	case 'panduan-berburu':
		require_once __DIR__ .'/panduan-berburu.php';
		break;
	case 'detail-panduan':
		require_once __DIR__ .'/detail-panduan.php';
		break;
	case 'tanggapan-hunter-panduan':
		require_once __DIR__ .'/tanggapan-hunter-panduan.php';
		break;

	//tampilan rekomendasi
	case 'rekomendasi-build':
		require_once __DIR__ .'/rekomendasi-build.php';
		break;
	case 'detail-build':
		require_once __DIR__ .'/detail-build.php';
		break;
	case 'tanggapan-hunter-build':
		require_once __DIR__ .'/tanggapan-hunter-build.php';
		break;
	
	default:
		require_once __DIR__ .'/dashboard.php';
		break;
}
?>