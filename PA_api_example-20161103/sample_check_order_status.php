<?PHP

require_once('paAPI.php');
$order = new paAPI();//construct paAPI class
$order->setUser('username','pass');//api account username and pass
$order->setAccountNum('64###');// Customer Account#
$order->setClient("Sample Client v1");//passes the name of the connection client *optional*

$order->setPoNumber('ORDER_PO_NUMBER'); // PO Number of the order to lookup

$order->set_status('test');//takes either ('test') or ('live')
$ret = json_decode($order->checkOrderStatus()); //order query response in json string

?>
