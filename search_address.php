<?
require('lib.php');

header('Content-Type: application/json');

// every word must occur somewhere in the address, in any order
$words = preg_split('/\s+/', trim(isset($_GET['term']) && is_string($_GET['term'])?$_GET['term']:''), -1, PREG_SPLIT_NO_EMPTY);
$where = array('TRUE');
$args = array();
foreach ($words as $word) {
	// zipcode also without spaces, to find 1234 AB with 1234ab
	$where[] = "CONCAT_WS(' ', extra_line, street, number, zipcode, REPLACE(zipcode, ' ', ''), city, country) LIKE '%%%q%%'";
	$args[] = addcslashes(entenc($word), '%_\\');
}
$where = implode(' AND ', $where);

$result = mysqli_query_safe(<<<EOT
SELECT extra_line, street, number, IFNULL(zipcode, '') zipcode, city, country
FROM addresses
WHERE $where
ORDER BY street, number, city LIMIT 20
EOT
, ...$args);

$return = array();
while ($row = mysqli_fetch_assoc($result)) {
	foreach ($row as $key => $value) $row[$key] = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
	$label = trim($row['street'].' '.$row['number']).', '.trim($row['zipcode'].' '.$row['city']);
	if ($row['extra_line'] != '') $label = $row['extra_line'].', '.$label;
	if ($row['country'] != 'Nederland') $label .= ', '.$row['country'];
	$return[] = array('value' => $label, 'label' => $label, 'address' => $row);
}

echo(json_encode($return));

?>
