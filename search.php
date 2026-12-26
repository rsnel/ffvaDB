<?
require('lib.php');

header('Content-Type: application/json');
//header('Content-Type: text/plain');
$term = mysqli_escape_data($_GET['term']);

switch ($_GET['type']) {
case 'street':	
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT street FROM addresses WHERE street LIKE '$term%'");
	break;
case 'zipcode':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT zipcode FROM addresses WHERE zipcode LIKE '$term%'");
	break;
case 'city':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT city FROM addresses WHERE city LIKE '$term%'");
	break;
case 'number':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT number FROM addresses WHERE number LIKE '$term%'");
	break;
case 'prefix':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT prefix FROM surnames WHERE prefix LIKE '$term%'");
	break;
case 'firstname':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT firstname FROM firstnames WHERE firstname LIKE '$term%'");
	break;
case 'surname':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT surname FROM surnames WHERE surname LIKE '$term%'");
	break;
case 'phonenumber':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT phonenumber FROM phonenumbers WHERE phonenumber LIKE '$term%'");
	break;
case 'email':
	$result = mysqli_query($GLOBALS['db'], "SELECT DISTINCT email FROM email WHERE email LIKE '$term%'");
	break;
}

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
	$return[] = $row[0];
}

echo(json_encode($return));

?>
