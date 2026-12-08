<?PHP

require_once('paAPI.php');
$order = new paAPI();//construct paAPI class
$order->setUser('username','pass');//api account username and pass

$order->setAccountNum('64###');// Customer Account#

$order->setClient("Sample Client v1");//passes the name of the connection client *optional*

$order->setLineCode('AB');
$order->setPartNumber('12');

$order->set_status('test');//takes either ('test') or ('live')
$ret = json_decode($order->sendOrder('checkStock')); //order query response in json string
print "<html><body><pre>Data return:  (\n\n";
var_dump($ret);
print "\n\n)</pre></body></html>";

?>

