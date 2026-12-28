<?
require('lib.php');

header('Content-Type: application/json');
//header('Content-Type: text/plain');

$term = mysqli_escape_data($_GET['term']);

$cross = html_entity_decode('&#x271D;', ENT_QUOTES, 'UTF-8');

$current = sql_name('ppl.ppl_id');

$query = <<<EOT
SELECT * FROM (
SELECT ppl_id id, $current current, GROUP_CONCAT(DISTINCT
	CONCAT_WS(' ', firstname, NULLIF(prefix, ''), surname)
	COLLATE utf8_unicode_ci
	ORDER BY fe.date, se.date
	SEPARATOR ', ') names, CONCAT(' (', IFNULL(dob.date, '?'), ')', IF(date_of_death != 0 AND IFNULL(dod.date <= NOW(), TRUE), ' $cross'
, ''), IF(irrelevant, ' (niet relevant)', '')) suffix
FROM ppl
LEFT JOIN datenodes AS dob ON ppl.date_of_birth = dob.datenode_id
LEFT JOIN datenodes AS dod ON ppl.date_of_death = dod.datenode_id
LEFT JOIN firstnames2ppl USING (ppl_id)
LEFT JOIN surnames2ppl USING (ppl_id)
LEFT JOIN datenodes AS fe ON firstnames2ppl.established = fe.datenode_id
LEFT JOIN datenodes AS fd ON firstnames2ppl.disestablished = fd.datenode_id
LEFT JOIN datenodes AS se ON surnames2ppl.established = se.datenode_id
LEFT JOIN datenodes AS sd ON surnames2ppl.disestablished = sd.datenode_id
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE
	( sd.date > fe.date OR fe.date IS NULL OR sd.date IS NULL ) AND
	( fd.date > se.date OR se.date IS NULL OR fd.date IS NULL )
GROUP BY ppl_id
ORDER BY surname, firstname, prefix
) bla WHERE CONCAT(current, suffix, ', ', IFNULL(names, ''), suffix) LIKE '%%$term%%'
EOT;

$result = mysqli_query_safe($query);

// people can be found by all of their names
while ($row = mysqli_fetch_assoc($result)) {
	$others = array_diff(explode(', ', (string)$row['names']), array($row['current'], ''));
	$return[] = array('value' => $row['id'], 'label' => $row['current'].$row['suffix'].($others?', ook: '.implode(', ', $others):''));
}

echo(json_encode($return));

?>
