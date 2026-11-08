<?php
header('Content-type: application/json');
require_once('class.php');
$accountNumber = 'HAMYON';//payeer.com xamyon raqami
$apiId = 'API_ID';//payeer.com apiid
$apiKey = 'API_KEY';//payeer.com api kalit
$payeer = new GetPayeer($accountNumber, $apiId, $apiKey);
if($payeer->isAuth()){
$getHistory = $payeer->getHistoryInfo($_GET['id']);
echo json_encode($getHistory,JSON_PRETTY_PRINT);
}else{
echo '<b>'.json_encode($payeer->getErrors()).'</b>';
}
?>