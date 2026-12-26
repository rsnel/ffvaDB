<?

/* A residence is a row in addresses2ppl, it has no id of its own, it is
 * identified by its primary key:
 * ppl_id, address_id, priority, e_id (established), d_id (disestablished) */
$residence_key = array('ppl_id', 'address_id', 'priority', 'e_id', 'd_id');

function get_person($src) {
	$ppl_id = isset($src['ppl_id'])?$src['ppl_id']:0;
	if (!sprint_singular("SELECT COUNT(*) FROM ppl WHERE ppl_id = %u", $ppl_id)) internal_error('ppl_id is ongeldig');
	return (int)$ppl_id;
}

// name of a person: current name, or else the most recent one
function sprint_name($ppl_id) {
	$firstname = mysqli_fetch_row(mysqli_query_safe(<<<EOT
SELECT firstname FROM firstnames2ppl
JOIN firstnames USING (firstname_id)
LEFT JOIN datenodes ON established = datenode_id
WHERE ppl_id = %u
ORDER BY disestablished = 0 DESC, priority DESC, date DESC LIMIT 1
EOT
	, $ppl_id));
	$surname = mysqli_fetch_row(mysqli_query_safe(<<<EOT
SELECT CONCAT(IF(prefix != '', CONCAT(prefix, ' '), ''), surname) FROM surnames2ppl
JOIN surnames USING (surname_id)
LEFT JOIN datenodes ON established = datenode_id
WHERE ppl_id = %u
ORDER BY disestablished = 0 DESC, priority DESC, date DESC LIMIT 1
EOT
	, $ppl_id));
	$name = entenc_once(trim(($firstname?$firstname[0]:'').' '.($surname?$surname[0]:'')));
	return '<a href="ppl.php?ppl_id='.$ppl_id.'">'.($name != ''?$name:'ppl_id='.$ppl_id).'</a>';
}

function get_address($address_id) {
	$row = mysqli_fetch_assoc(mysqli_query_safe("SELECT * FROM addresses WHERE address_id = %u", $address_id));
	if (!$row) internal_error('address_id is ongeldig');
	return $row;
}

function sprint_address($a) {
	return entenc_once(trim(($a['extra_line'] != ''?$a['extra_line'].', ':'').$a['street'].' '.$a['number']).', '.
		trim($a['zipcode'].' '.$a['city']).($a['country'] != 'Nederland'?', '.$a['country']:''));
}

function get_residences($where) {
	$args = func_get_args();
	$args[0] = <<<EOT
SELECT ppl_id, address_id, priority, established e_id, disestablished d_id,
	est.date e_date, disest.date d_date
FROM addresses2ppl
LEFT JOIN datenodes AS est ON established = est.datenode_id
LEFT JOIN datenodes AS disest ON disestablished = disest.datenode_id
WHERE $where
ORDER BY disestablished != 0, disest.date DESC, est.date, ppl_id
EOT;
	return mysqli_fetch_all(call_user_func_array('mysqli_query_safe', $args), MYSQLI_ASSOC);
}

function get_residence($src) {
	global $residence_key;
	foreach ($residence_key as $key) if (!isset($src[$key])) internal_error($key.' ontbreekt');
	$rows = get_residences('ppl_id = %u AND address_id = %u AND priority = %d AND established = %u AND disestablished = %u',
		$src['ppl_id'], $src['address_id'], $src['priority'], $src['e_id'], $src['d_id']);
	if (!$rows) internal_error('deze persoon woont niet (meer) zo op dit adres, ga terug naar de persoon en probeer het opnieuw');
	return $rows[0];
}

function residence_exists($ppl_id, $address_id, $priority, $e_id, $d_id) {
	return (bool)get_residences('ppl_id = %u AND address_id = %u AND priority = %d AND established = %u AND disestablished = %u',
		$ppl_id, $address_id, $priority, $e_id, $d_id);
}

// does someone already live at $address_id (somewhere) between $from and $until
// (inclusive, exclusive), '' means unbounded
function is_resident($ppl_id, $address_id, $from, $until) {
	foreach (get_residences('ppl_id = %u AND address_id = %u', $ppl_id, $address_id) as $r)
		if (($until == '' || $r['e_date'] < $until) &&
			($from == '' || $r['d_id'] == 0 || $r['d_date'] > $from)) return true;
	return false;
}

function sprint_period($r) {
	$out = '';
	if ($r['e_id'] != 0) $out .= ' vanaf '.(isset($r['e_date'])?$r['e_date']:'onbekende datum');
	if ($r['d_id'] != 0) $out .= ' tot '.(isset($r['d_date'])?$r['d_date']:'onbekende datum');
	return $out;
}

function sprint_residents($address_id) {
	$out = '<ul>';
	foreach (get_residences('address_id = %u', $address_id) as $r)
		$out .= '<li>'.sprint_name($r['ppl_id']).sprint_period($r).'</li>';
	return $out."</ul>\n";
}

// returns address_id or NULL
function find_address($a) {
	$row = mysqli_fetch_row(mysqli_query_safe(<<<EOT
SELECT address_id FROM addresses
WHERE street = '%q' AND number = '%q' AND IFNULL(zipcode, '') = '%q' AND
	city = '%q' AND country = '%q' AND extra_line = '%q'
ORDER BY address_id LIMIT 1
EOT
	, $a['street'], $a['number'], $a['zipcode'], $a['city'], $a['country'], $a['extra_line']));
	return $row?$row[0]:NULL;
}

function find_or_create_address($a) {
	if ($address_id = find_address($a)) return $address_id;
	mysqli_query_safe("INSERT INTO addresses ( street, number, zipcode, city, country, extra_line ) VALUES ( '%q', '%q', '%q', '%q', '%q', '%q' )",
		$a['street'], $a['number'], $a['zipcode'], $a['city'], $a['country'], $a['extra_line']);
	return mysqli_insert_id($GLOBALS['db']);
}

// returns 0 (not a datenode) if there is no date
function create_datenode($date) {
	if ($date == '') return 0;
	mysqli_query_safe("INSERT INTO datenodes ( date ) VALUES ( '%D' )", $date);
	return mysqli_insert_id($GLOBALS['db']);
}

// html descriptions of everything that happened on this datenode, except for
// residence $r itself, or the row in $own_table that satisfies $own_where
function datenode_users($datenode_id, $r, $own_table = '', $own_where = '') {
	$users = array();
	if ($datenode_id == 0) return $users;

	foreach (get_residences('( established = %u OR disestablished = %u )', $datenode_id, $datenode_id) as $s) {
		if ($s == $r) continue;
		$users[] = sprint_name($s['ppl_id']).': '.($s['e_id'] == $datenode_id?'komt wonen op ':'vertrekt van ').sprint_address(get_address($s['address_id']));
	}

	foreach (array(
		array('ppl', 'ppl_id', 'date_of_birth', 'geboortedatum'),
		array('ppl', 'ppl_id', 'date_of_death', 'sterfdatum'),
		array('firstnames2ppl', 'ppl_id', 'established', 'begin voornaam'),
		array('firstnames2ppl', 'ppl_id', 'disestablished', 'einde voornaam'),
		array('surnames2ppl', 'ppl_id', 'established', 'begin achternaam'),
		array('surnames2ppl', 'ppl_id', 'disestablished', 'einde achternaam'),
		array('email2ppl', 'ppl_id', 'established', 'begin emailadres'),
		array('email2ppl', 'ppl_id', 'disestablished', 'einde emailadres'),
		array('phonenumbers2ppl', 'ppl_id', 'established', 'begin telefoonnummer'),
		array('phonenumbers2ppl', 'ppl_id', 'disestablished', 'einde telefoonnummer'),
		array('sex2ppl', 'ppl_id', 'established', 'begin geslacht'),
		array('sex2ppl', 'ppl_id', 'disestablished', 'einde geslacht'),
		array('familytree', 'child_ppl_id', 'established', 'begin ouderschap'),
		array('familytree', 'child_ppl_id', 'disestablished', 'einde ouderschap'),
		array('relations JOIN relations2ppl USING (relation_id)', 'ppl_id', 'established', 'begin relatie'),
	) as $u) {
		$result = mysqli_query_safe("SELECT {$u[1]} FROM {$u[0]} WHERE {$u[2]} = %u".($u[0] == $own_table?" AND NOT ( $own_where )":''), $datenode_id);
		while ($row = mysqli_fetch_row($result)) $users[] = sprint_name($row[0]).': '.$u[3];
	}

	return $users;
}

// $link has e_id, e_date, d_id and d_date, $out is the output of a form with
// from, until and (if other things happened on the same datenodes) change_shared,
// $users has the datenode_users of e_id and d_id
//
// decide what to do with the dates: keep the datenode, change the date of
// the datenode or use another one (NULL: must be created)
function plan_dates($link, $users, $out) {
	$plan = array('update' => array());
	foreach (array('e_id' => array('from', 'e_date'), 'd_id' => array('until', 'd_date')) as $id => $f) {
		$date = $out[$f[0]];
		$plan[$id] = $link[$id];
		if ($date == (string)$link[$f[1]]) continue; // also keeps datenodes without a date
		if ($date == '') $plan[$id] = 0;
		else if ($link[$id] != 0 && (!$users[$id] || $out['change_shared'])) $plan['update'][$link[$id]] = $date;
		else $plan[$id] = NULL;
	}
	return $plan;
}

// returns array(established, disestablished)
function execute_dates($plan, $out) {
	foreach ($plan['update'] as $datenode_id => $date)
		mysqli_query_safe("UPDATE datenodes SET date = '%D' WHERE datenode_id = %u", $date, $datenode_id);
	return array(
		isset($plan['e_id'])?$plan['e_id']:create_datenode($out['from']),
		isset($plan['d_id'])?$plan['d_id']:create_datenode($out['until'])
	);
}

function get_countries() {
	$row = mysqli_fetch_assoc(mysqli_query_safe("SHOW COLUMNS FROM addresses LIKE 'country'"));
	preg_match_all("/'([^']*)'/", $row['Type'], $matches);
	return $matches[1];
}

function goto_person($ppl_id) {
	header('Location: ppl.php?ppl_id='.$ppl_id);
	exit;
}

?>
