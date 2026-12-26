<?
require('lib.php');
require('forms.php');
require('newperson_form.php');
validate_form($newperson_form, $out);

$result = mysqli_query_safe(<<<EOT
SELECT * FROM ppl
JOIN firstnames2ppl AS f2p
ON ppl.ppl_id = f2p.ppl_id
AND ( SELECT firstname_id FROM firstnames WHERE firstname = '%q' ) = f2p.firstname_id
JOIN surnames2ppl AS s2p
ON ppl.ppl_id = s2p.ppl_id
AND ( SELECT surname_id FROM surnames WHERE surname = '%q' AND prefix = '%q' ) = s2p.surname_id
WHERE ( SELECT date FROM datenodes WHERE datenode_id = date_of_birth ) = '%q'
EOT
, $out['firstname'], $out['surname'], $out['prefix'], $out['date_of_birth']);

if (mysqli_num_rows($result)) {
	header('Content-Type: text/plain');
	echo('Opgegeven persoon staat mogelijk al in de database');
	exit;
}

if ($out['date_of_birth']) {
	mysqli_query_safe("INSERT INTO datenodes ( date ) VALUES ( '%q' )", $out['date_of_birth']);
	$date_of_birth_id = mysqli_insert_id($GLOBALS['db']);

	mysqli_query_safe("INSERT INTO ppl ( date_of_birth ) VALUES ( '$date_of_birth_id' )");
	$ppl_id = mysqli_insert_id($GLOBALS['db']);
} else {
	mysqli_query_safe("INSERT INTO ppl ( ppl_id ) VALUES ( NULL )");
	$ppl_id = mysqli_insert_id($GLOBALS['db']);
}

if ($out['firstname']) {
	mysqli_query_safe("INSERT IGNORE INTO firstnames ( firstname ) VALUES ( '%q' )", $out['firstname']);
	if (mysqli_affected_rows($GLOBALS['db'])) $firstname_id = mysqli_insert_id($GLOBALS['db']);
	else $firstname_id = sprint_singular("SELECT firstname_id FROM firstnames WHERE firstname = '%q'", $out['firstname']);
	mysqli_query_safe("INSERT INTO firstnames2ppl ( firstname_id, ppl_id ) VALUES ( '$firstname_id', '$ppl_id' )");
}

if ($out['surname']) {
	mysqli_query_safe("INSERT IGNORE INTO surnames ( prefix, surname ) VALUES ( '%q', '%q' )", $out['prefix'], $out['surname']);
	if (mysqli_affected_rows($GLOBALS['db'])) $surname_id = mysqli_insert_id($GLOBALS['db']);
	else $surname_id = sprint_singular("SELECT surname_id FROM surnames WHERE surname = '%q' AND prefix = '%q'", $out['surname'], $out['prefix']);
	mysqli_query_safe("INSERT INTO surnames2ppl ( surname_id, ppl_id ) VALUES ( '$surname_id', '$ppl_id' )");
}


if ($out['city'] != '') {
mysqli_query_safe("INSERT IGNORE INTO addresses ( street, number, city, zipcode ) VALUES ( '%q', '%q', '%q', '%q' )",
	$out['street'], $out['number'], $out['city'], $out['zipcode']);
if (mysqli_affected_rows($GLOBALS['db'])) $address_id = mysqli_insert_id($GLOBALS['db']);
else $address_id = sprint_singular("SELECT address_id FROM addresses WHERE street = '%q' AND number = '%q' AND city = '%q' AND zipcode = '%q' AND country = 'Nederland' AND extra_line = ''", $out['street'], $out['number'], $out['city'], $out['zipcode']);

mysqli_query_safe("INSERT INTO addresses2ppl ( address_id, ppl_id ) VALUES ( '$address_id', '$ppl_id' )");
}

if ($out['email0'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO email ( email ) VALUES ( '%q' )", $out['email0']);
	if (mysqli_affected_rows($GLOBALS['db'])) $email_id = mysqli_insert_id($GLOBALS['db']);
	else $email_id = sprint_singular("SELECT email_id FROM email WHERE email = '%q'", $out['email0']);

	mysqli_query_safe("INSERT INTO email2ppl ( email_id, ppl_id, priority ) VALUES ( '$email_id', '$ppl_id', 500 )");
}

if ($out['email1'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO email ( email ) VALUES ( '%q' )", $out['email1']);
	if (mysqli_affected_rows($GLOBALS['db'])) $email_id = mysqli_insert_id($GLOBALS['db']);
	else $email_id = sprint_singular("SELECT email_id FROM email WHERE email = '%q'", $out['email1']);

	mysqli_query_safe("INSERT INTO email2ppl ( email_id, ppl_id, priority ) VALUES ( '$email_id', '$ppl_id', 400 )");
}

if ($out['email2'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO email ( email ) VALUES ( '%q' )", $out['email2']);
	if (mysqli_affected_rows($GLOBALS['db'])) $email_id = mysqli_insert_id($GLOBALS['db']);
	else $email_id = sprint_singular("SELECT email_id FROM email WHERE email = '%q'", $out['email2']);

	mysqli_query_safe("INSERT INTO email2ppl ( email_id, ppl_id, priority ) VALUES ( '$email_id', '$ppl_id', 300 )");
}

if ($out['phonenumber0'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO phonenumbers ( phonenumber ) VALUES ( '%q' )", $out['phonenumber0']);
	if (mysqli_affected_rows($GLOBALS['db'])) $phonenumber_id = mysqli_insert_id($GLOBALS['db']);
	else $phonenumber_id = sprint_singular("SELECT phonenumber_id FROM phonenumbers WHERE phonenumber = '%q'", $out['phonenumber0']);

	mysqli_query_safe("INSERT INTO phonenumbers2ppl ( phonenumber_id, ppl_id, priority ) VALUES ( '$phonenumber_id', '$ppl_id', 500 )");
}

if ($out['phonenumber1'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO phonenumbers ( phonenumber ) VALUES ( '%q' )", $out['phonenumber1']);
	if (mysqli_affected_rows($GLOBALS['db'])) $phonenumber_id = mysqli_insert_id($GLOBALS['db']);
	else $phonenumber_id = sprint_singular("SELECT phonenumber_id FROM phonenumbers WHERE phonenumber = '%q'", $out['phonenumber1']);

	mysqli_query_safe("INSERT INTO phonenumbers2ppl ( phonenumber_id, ppl_id, priority ) VALUES ( '$phonenumber_id', '$ppl_id', 400 )");
}

if ($out['phonenumber2'] != '') {
	mysqli_query_safe("INSERT IGNORE INTO phonenumbers ( phonenumber ) VALUES ( '%q' )", $out['phonenumber2']);
	if (mysqli_affected_rows($GLOBALS['db'])) $phonenumber_id = mysqli_insert_id($GLOBALS['db']);
	else $phonenumber_id = sprint_singular("SELECT phonenumber_id FROM phonenumbers WHERE phonenumber = '%q'", $out['phonenumber2']);

	mysqli_query_safe("INSERT INTO phonenumbers2ppl ( phonenumber_id, ppl_id, priority ) VALUES ( '$phonenumber_id', '$ppl_id', 300 )");
}

header('Location: index.php');

?>
