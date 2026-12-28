<?
require('lib.php');

if (!is_date($_GET['date'])) {
	header('Location: labels_per_adres.php?date='.date('Y-m-d'));
	exit;
}

$date = mysqli_escape_data($_GET['date']);

$sub_query = <<<EOT
SELECT ppl.ppl_id, date_of_birth_nodes.date date_of_birth,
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
	( date_of_death = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = date_of_death ) > '$date' ) AND
	NOT irrelevant
ORDER BY f_priority DESC, a_priority DESC, s_priority DESC
LIMIT 18446744073709551615
EOT;


$query = <<<EOT
SELECT ppl_id, address_id, surname_id,  firstname, CONCAT(' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname) surname, date_of_birth,
	street, number, zipcode, city
FROM ( $sub_query ) sub
LEFT JOIN addresses USING (address_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE address_id IS NOT NULL
GROUP BY ppl_id
EOT;
//LEFT JOIN email USING (email_id)
//LEFT JOIN phonenumbers USING (phonenumber_id)

$outer_query = <<<EOT
SELECT address_id, CONCAT(GROUP_CONCAT(CONCAT('<input type="checkbox" class="aid', address_id, '" name="sel[]" value="', address_id, ',', ppl_id, '">', firstname) ORDER BY date_of_birth SEPARATOR ', '), ' ', IFNULL(surname, '')) naam, street, number, zipcode, city  FROM ( $query ) sub0 GROUP BY address_id, surname_id
UNION
SELECT address_id, CONCAT(GROUP_CONCAT(DISTINCT CONCAT('<input type="checkbox" class="fid', address_id, '" name="self[]" value="', address_id, ',', surname_id, '">', 'Familie', UPPER(LEFT(surname, 2)), SUBSTRING(surname, 3)))) naam, street, number, zipcode, city  FROM ( $query ) sub0 GROUP BY address_id, surname_id
EOT;

$outer_outer_query = <<<EOT
SELECT CONCAT('<a href="#" class="selector" id="aid', address_id, '">T</a>') sel, GROUP_CONCAT(naam SEPARATOR ', ') naam, street, number, zipcode, city FROM ( $outer_query ) sub1 GROUP BY address_id
EOT;

$result = mysqli_query_safe($outer_outer_query);

//header('Content-Type: text/html');
//echo(sprint_table($result));
//exit;

html_head('Family, Friends & Vague Aquiantances DB', <<<EOT
$(".selector").click(function() {
	$('.' + $(this).attr('id')).each(function(index, value) {
		var elt = $(value);
		if (elt.attr('checked')) elt.removeAttr('checked');
		else elt.attr('checked', 'checked');
	});
	return false;
});
EOT
); ?>
<form action="labels_per_adres_pdf.php" method="GET">
<?  echo(sprint_table($result)); ?>
<input type="text" name="start" value="0">
<select name="label_type"><option selected value="0">sint</option><option value="1">aldi</option><option value="2">hema3x7</option></select>
<br><input type="submit" value="Maak labels"><input type="hidden" name="date" value="<? echo($_GET['date']) ?>">
</form>
<?
html_tail(); 
?>
