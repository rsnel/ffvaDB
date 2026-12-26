<?
require('lib.php');

function get_tree_anc($ppl_id, $rownum, $colnum) {
	global $people, $familierelaties, $familie;
	$result = mysqli_query_safe(<<<EOT
SELECT parent_ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, 'onbekend'), ')'), YEAR(dob.date), MONTH(dob.date), DAY(dob.date)
FROM familytree
JOIN ppl ON ppl.ppl_id = familytree.parent_ppl_id
LEFT JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
LEFT JOIN firstnames2ppl AS f2p ON  f2p.ppl_id = parent_ppl_id
LEFT JOIN surnames2ppl AS s2p ON  s2p.ppl_id = parent_ppl_id
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE child_ppl_id = '%q'
GROUP BY parent_ppl_id
ORDER BY dob.date
EOT
, $ppl_id);

	while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
		if (isset($people[$row[0]])) {
			$familie[$row[0]]['ppl_id'] = $row[0];
			$familie[$row[0]]['year'] = $row[2];
			$familie[$row[0]]['month'] = $row[3];
			$familie[$row[0]]['day'] = $row[4];
			$familie[$row[0]]['naam'] = $people[$row[0]];
			$familie[$row[0]]['relatie'] = $familierelaties[$colnum][$rownum];
			$familie[$row[0]]['relatievv'] = $familierelaties[$rownum][$colnum];
			$familie[$row[0]]['graad'] = $colnum + $rownum;
			$familie[$row[0]]['generatie'] = $rownum - $colnum;
			unset($people[$row[0]]);
			get_tree_desc($row[0], $rownum + 1, $colnum);
			get_tree_anc($row[0], $rownum, $colnum + 1);
		}
	}
	return NULL;
	//return $out;
}

function get_tree_desc($ppl_id, $rownum, $colnum) {
	global $people, $familierelaties, $familie;
	$result = mysqli_query_safe(<<<EOT
SELECT child_ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, 'onbekend'), ')'), YEAR(dob.date), MONTH(dob.date), DAY(dob.date)
FROM familytree
JOIN ppl ON ppl.ppl_id = familytree.child_ppl_id
LEFT JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
LEFT JOIN firstnames2ppl AS f2p ON  f2p.ppl_id = child_ppl_id
LEFT JOIN surnames2ppl AS s2p ON  s2p.ppl_id = child_ppl_id
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE parent_ppl_id = '%q'
GROUP BY child_ppl_id
ORDER BY dob.date
EOT
, $ppl_id);

	while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
		if (isset($people[$row[0]])) {
			$familie[$row[0]]['ppl_id'] = $row[0];
			$familie[$row[0]]['year'] = $row[2];
			$familie[$row[0]]['month'] = $row[3];
			$familie[$row[0]]['day'] = $row[4];
			$familie[$row[0]]['naam'] = $people[$row[0]];
			$familie[$row[0]]['relatie'] = $familierelaties[$colnum][$rownum];
			$familie[$row[0]]['relatievv'] = $familierelaties[$rownum][$colnum];
			$familie[$row[0]]['graad'] = $colnum + $rownum;
			$familie[$row[0]]['generatie'] = $rownum - $colnum;
			unset($people[$row[0]]);
			get_tree_desc($row[0], $rownum + 1, $colnum);
		}
	}
	//return $out;
	return NULL;
}

$result = mysqli_query_safe(<<<EOT
SELECT ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, 'onbekend'), ')') 
FROM ppl
LEFT JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
LEFT JOIN datenodes AS dod ON date_of_death = dod.datenode_id
LEFT JOIN firstnames2ppl USING (ppl_id)
LEFT JOIN surnames2ppl USING (ppl_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE ppl_id != '%q'
GROUP BY ppl_id
EOT
, $_GET['ppl_id']);

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
	$people[$row[0]] = $row[1];
}

get_tree_desc($_GET['ppl_id'], 1, 0);
get_tree_anc($_GET['ppl_id'], 0, 1);

//print_r($familie);

html_head('Family, Friends & Vague Aquiantances DB');
foreach ($familie as $key => $row) {
	    $generatie[$key]  = $row['generatie'];
	    $graad[$key]  = $row['graad'];
}

array_multisort($generatie, SORT_ASC, $graad, SORT_ASC, $familie);

echo('<table>'."\n");
echo('<tr><th>ppl_id</th><th>naam</th><th>relatie</th><th>relatievv</th><th>graad</th><th>generatie</th></tr>');
foreach ($familie as $key => $v) {
	echo('<tr><td><a href="relations.php?ppl_id='.$v['ppl_id'].'">'.$v['ppl_id'].'</a></td><td>'.$v['naam'].'</td><td>'.$v['relatie'].'</td><td>'.$v['relatievv'].'</td><td>'.$v['graad'].'</td><td>'.$v['generatie'].'</td></tr>');
}
echo('</table>');

html_tail();
?>
