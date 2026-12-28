<?
require('lib.php');

if (!is_date($_GET['date'])) {
	header('Location: ?date='.date('Y-m-d'));
	exit;
}

$date = mysqli_escape_data($_GET['date']);

$relevant = show_irrelevant()?'':'AND NOT irrelevant';

$sub_query = <<<EOT
SELECT ppl.ppl_id, irrelevant, date_of_birth_nodes.date date_of_birth,
	f2p.priority f_priority, firstname_id,
	s2p.priority s_priority, surname_id,
	p2p.priority p_priority, phonenumber_id,
	e2p.priority e_priority, email_id,
	a2p.priority a_priority, address_id
FROM ppl 
LEFT JOIN datenodes AS date_of_birth_nodes ON date_of_birth = datenode_id
LEFT JOIN firstnames2ppl AS f2p ON ppl.ppl_id = f2p.ppl_id AND
	( f2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.established ) <= '$date' ) AND
	( f2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.disestablished ) > '$date' )
LEFT JOIN surnames2ppl AS s2p ON ppl.ppl_id = s2p.ppl_id AND
	( s2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.established ) <= '$date' ) AND
	( s2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.disestablished ) > '$date' )
LEFT JOIN phonenumbers2ppl AS p2p ON ppl.ppl_id = p2p.ppl_id AND
	( p2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.established ) <= '$date' ) AND
	( p2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.disestablished ) > '$date' )
LEFT JOIN email2ppl AS e2p ON ppl.ppl_id = e2p.ppl_id AND
	( e2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.established ) <= '$date' ) AND
	( e2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.disestablished ) > '$date' )
LEFT JOIN addresses2ppl AS a2p ON ppl.ppl_id = a2p.ppl_id AND
	( a2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.established ) <= '$date' ) AND
	( a2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.disestablished ) > '$date' )
WHERE ( ( SELECT date FROM datenodes WHERE datenode_id = date_of_birth ) <= '$date' OR date_of_birth = 0 ) AND
	( date_of_death = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = date_of_death ) > '$date' ) $relevant
ORDER BY f_priority DESC, a_priority DESC, s_priority DESC
LIMIT 18446744073709551615
EOT;


$date_parm = sprint_date_parm();
$query = <<<EOT
SELECT CONCAT('<a href="ppl.php?ppl_id=', ppl_id, '$date_parm">', ppl_id, '</a>') id, CONCAT(IFNULL(CONCAT(firstname, ' '), ''), IF(prefix != '', CONCAT(prefix, ' '), ''), IFNULL(surname, ' '), IF(irrelevant, ' (niet relevant)', '')) name, date_of_birth,
	IFNULL(CONCAT(street, ' ', number), '-') street_number, IFNULL(zipcode, '-') zipcode, IFNULL(city, '-') city, IFNULL(email, '-') email, IF(phonenumber IS NULL, '-', IF(phonenumber LIKE '+31(0)%%', CONCAT('0', SUBSTRING(phonenumber, 7)), phonenumber)) phonenumber
FROM ( $sub_query ) sub
LEFT JOIN addresses USING (address_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
LEFT JOIN email USING (email_id)
LEFT JOIN phonenumbers USING (phonenumber_id)
GROUP BY ppl_id
ORDER BY city, street, number, date_of_birth, surname, firstname, prefix
EOT;

$result = mysqli_query_safe($query);
//$res2 = mysqli_query($GLOBALS['db'], "SELECT 1");
//if (!($res2 = mysqli_query($GLOBALS['db'], "SELECT 1 one"))) internal_error("mysqli_query(\"$out\"):".mysqli_errno($GLOBALS['db']).':'.mysqli_error($GLOBALS['db']));
//$res2 = mysqli_query_safe("SELECT 1");

html_head('Family, Friends & Vague Aquiantances DB', <<<EOT
EOT
); ?>
<p>
<a href="newperson.php">invoeren</a>,
<a href="calendar.php">calendar</a>,
<a href="labels_per_persoon.php">labels per persoon</a>
<a href="labels_per_adres.php">labels per adres</a>,
<? echo(sprint_irrelevant_link('date='.$date)) ?>

</p>
<? echo(sprint_table($result));
// echo(sprint_table($res2));

html_tail(); ?>
