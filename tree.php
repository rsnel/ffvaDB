<?
require('lib.php');
require('forms.php');
require('ppl_search_form.php');
require('add_child_form.php');

$root = sprint_singular(<<<EOT
SELECT CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, '?'), ')') 
FROM ppl
LEFT JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
LEFT JOIN datenodes AS dod ON date_of_death = dod.datenode_id
LEFT JOIN firstnames2ppl USING (ppl_id)
LEFT JOIN surnames2ppl USING (ppl_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE ppl_id = '%q'
GROUP BY ppl_id
EOT
, $_GET['ppl_id']);

function get_tree_anc($ppl_id) {
	$result = mysqli_query_safe(<<<EOT
SELECT parent_ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, '?'), ')') 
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

	if (mysqli_num_rows($result)) {
		$out .= '<ul>';
		while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
			$out .= '<li>'.$row[1];
			$out .= get_tree_anc($row[0]);
			$out .= '</li>';
		}
		$out .= '</ul>';
	}
	return $out;
}

function get_tree_desc($ppl_id) {
	$result = mysqli_query_safe(<<<EOT
SELECT child_ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', IFNULL(dob.date, '?'), ')') 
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

	if (mysqli_num_rows($result)) {
		$out .= '<ul>';
		while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
			$out .= '<li>'.$row[1];
			$out .= get_tree_desc($row[0]);
			$out .= '</li>';
		}
		$out .= '</ul>';
	}
	return $out;
}

$out .= get_tree_anc($_GET['ppl_id']);
$out .= $root;
$out .= get_tree_desc($_GET['ppl_id']);

html_head('Family, Friends & Vague Aquiantances DB');

echo($out);

html_tail(); ?>
