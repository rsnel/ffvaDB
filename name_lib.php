<?

/* A name here is a row in firstnames2ppl or surnames2ppl, it is identified by
 * its primary key: type, ppl_id, name_id, priority, e_id, d_id.
 *
 * The rows in firstnames and surnames are shared by everyone with that name,
 * so changing the name of a person means linking to another row. */
$name_key = array('type', 'ppl_id', 'name_id', 'priority', 'e_id', 'd_id');
$name_types = array('firstname' => 'Voornaam', 'surname' => 'Achternaam');

function get_name_type($src) {
	global $name_types;
	if (!isset($src['type']) || !is_string($src['type']) || !isset($name_types[$src['type']])) internal_error('type is ongeldig');
	return $src['type'];
}

// $type must be the output of get_name_type
function get_names($type, $where) {
	$args = array_slice(func_get_args(), 1);
	$prefix = $type == 'surname'?'prefix, ':'';
	$args[0] = <<<EOT
SELECT '$type' type, ppl_id, {$type}_id name_id, $prefix$type, priority,
	established e_id, disestablished d_id, est.date e_date, disest.date d_date
FROM {$type}s2ppl
JOIN {$type}s USING ({$type}_id)
LEFT JOIN datenodes AS est ON established = est.datenode_id
LEFT JOIN datenodes AS disest ON disestablished = disest.datenode_id
WHERE $where
ORDER BY est.date, priority DESC
EOT;
	return mysqli_fetch_all(call_user_func_array('mysqli_query_safe', $args), MYSQLI_ASSOC);
}

function get_name($src) {
	global $name_key;
	foreach ($name_key as $key) if (!isset($src[$key])) internal_error($key.' ontbreekt');
	$type = get_name_type($src);
	$rows = get_names($type, "ppl_id = %u AND {$type}_id = %u AND priority = %d AND established = %u AND disestablished = %u",
		$src['ppl_id'], $src['name_id'], $src['priority'], $src['e_id'], $src['d_id']);
	if (!$rows) internal_error('deze persoon heet niet (meer) zo, ga terug naar de persoon en probeer het opnieuw');
	return $rows[0];
}

// SQL condition for exactly this row
function name_where($n) {
	return sprintf('ppl_id = %d AND %s_id = %d AND priority = %d AND established = %d AND disestablished = %d',
		$n['ppl_id'], $n['type'], $n['name_id'], $n['priority'], $n['e_id'], $n['d_id']);
}

function sprint_name_text($n) {
	return entenc_once(($n['type'] == 'surname' && $n['prefix'] != ''?$n['prefix'].' ':'').$n[$n['type']]);
}

function name_users($n) {
	return array(
		'e_id' => datenode_users($n['e_id'], NULL, $n['type'].'s2ppl', name_where($n)),
		'd_id' => datenode_users($n['d_id'], NULL, $n['type'].'s2ppl', name_where($n))
	);
}

// current names, indexed by name_id,priority,e_id
function get_open_names($type, $ppl_id) {
	$names = array();
	foreach (get_names($type, 'ppl_id = %u AND disestablished = 0', $ppl_id) as $n)
		$names[$n['name_id'].','.$n['priority'].','.$n['e_id']] = $n;
	return $names;
}

// does this person already have this name between $from and $until, not counting row $self
function has_name($type, $ppl_id, $name_id, $from, $until, $self = NULL) {
	foreach (get_names($type, "ppl_id = %u AND {$type}_id = %u", $ppl_id, $name_id) as $n) {
		if ($n == $self) continue;
		if (($until == '' || $n['e_date'] < $until) &&
			($from == '' || $n['d_id'] == 0 || $n['d_date'] > $from)) return true;
	}
	return false;
}

// returns the row in firstnames or surnames, or NULL. The database ignores case
// and accents, so the spelling can be different
function find_name($type, $out) {
	if ($type == 'surname') $result = mysqli_query_safe("SELECT surname_id name_id, prefix, surname, 'surname' type FROM surnames WHERE prefix = '%q' AND surname = '%q'", $out['prefix'], $out['surname']);
	else $result = mysqli_query_safe("SELECT firstname_id name_id, firstname, 'firstname' type FROM firstnames WHERE firstname = '%q'", $out['firstname']);
	return mysqli_fetch_assoc($result);
}

// the same name with a different spelling can't be in the database twice, so if
// $found is spelled differently, it must be respelled, that is only allowed if
// it is not used by anyone but $ppl_id. Returns an error message or false
function spelling_conflict($type, $found, $out, $ppl_id) {
	if (!$found || sprint_name_text($found) === sprint_name_text($out + array('type' => $type))) return false;
	if (!sprint_singular("SELECT COUNT(*) FROM {$type}s2ppl WHERE {$type}_id = %u AND ppl_id != %u", $found['name_id'], $ppl_id)) return false;
	return 'anderen heten al \''.html_entity_decode(sprint_name_text($found), ENT_QUOTES, 'UTF-8').'\', de database ziet geen verschil tussen deze spellingen';
}

// call spelling_conflict first
function store_name($type, $found, $out) {
	if ($found) {
		if (sprint_name_text($found) === sprint_name_text($out + array('type' => $type))) return $found['name_id'];
		if ($type == 'surname') mysqli_query_safe("UPDATE surnames SET prefix = '%q', surname = '%q' WHERE surname_id = %u", $out['prefix'], $out['surname'], $found['name_id']);
		else mysqli_query_safe("UPDATE firstnames SET firstname = '%q' WHERE firstname_id = %u", $out['firstname'], $found['name_id']);
		return $found['name_id'];
	}
	if ($type == 'surname') mysqli_query_safe("INSERT INTO surnames ( prefix, surname ) VALUES ( '%q', '%q' )", $out['prefix'], $out['surname']);
	else mysqli_query_safe("INSERT INTO firstnames ( firstname ) VALUES ( '%q' )", $out['firstname']);
	return mysqli_insert_id($GLOBALS['db']);
}

?>
