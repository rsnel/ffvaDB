<?
require('lib.php');

header('Content-Type: application/json');

$term = addcslashes(entenc(trim(isset($_GET['term'])?$_GET['term']:'')), '%_\\');

$result = mysqli_query_safe(<<<EOT
SELECT extra_line, street, number, IFNULL(zipcode, '') zipcode, city, country
FROM addresses
WHERE CONCAT_WS(' ', street, number, zipcode, city) LIKE '%%%q%%' OR
	CONCAT_WS(' ', street, number, city) LIKE '%%%q%%' OR extra_line LIKE '%%%q%%'
ORDER BY street, number, city LIMIT 20
EOT
, $term, $term, $term);

$return = array();
while ($row = mysqli_fetch_assoc($result)) {
	foreach ($row as $key => $value) $row[$key] = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
	$label = trim($row['street'].' '.$row['number']).', '.trim($row['zipcode'].' '.$row['city']);
	if ($row['extra_line'] != '') $label = $row['extra_line'].', '.$label;
	$return[] = array('value' => $label, 'label' => $label, 'address' => $row);
}

echo(json_encode($return));

?>
