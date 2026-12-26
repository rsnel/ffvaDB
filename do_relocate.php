<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$residence = get_residence($_POST);
if ($residence['d_id'] != 0) internal_error('deze persoon is hier al vertrokken');
$housemates = get_housemates($residence);
$form = relocate_form($housemates);
$error = validate_form($form, $out);

$movers = array($residence);
if (isset($out['housemates'])) foreach (array_unique($out['housemates']) as $key) $movers[] = $housemates[$key];

$address_id = find_address($out);
if ($address_id == $residence['address_id']) $error['msg']['street'] = 'dit is het oude adres';

foreach ($movers as $m) {
	$field = $m == $residence?'date':'housemates';
	$name = strip_tags(sprint_name($m['ppl_id']));
	if (isset($m['e_date']) && $m['e_date'] >= $out['date'])
		$error['msg'][$field] = html_entity_decode($name, ENT_QUOTES, 'UTF-8').' woont pas vanaf '.$m['e_date'].' op het oude adres';
	else if ($address_id && $address_id != $residence['address_id'] && is_resident($m['ppl_id'], $address_id, $out['date'], ''))
		$error['msg'][$m == $residence?'street':'housemates'] = html_entity_decode($name, ENT_QUOTES, 'UTF-8').' woont dan al op het nieuwe adres';
}

if (isset($error['msg'])) form_error($form, $error);

// one relocation is one event, so everything shares the same datenode
$address_id = find_or_create_address($out);
$datenode_id = create_datenode($out['date']);

foreach ($movers as $m) {
	mysqli_query_safe("INSERT INTO addresses2ppl ( address_id, ppl_id, priority, established ) VALUES ( %u, %u, %d, %u )",
		$address_id, $m['ppl_id'], $m['priority'], $datenode_id);
	mysqli_query_safe(<<<EOT
UPDATE addresses2ppl SET disestablished = %u
WHERE address_id = %u AND ppl_id = %u AND priority = %d AND established = %u AND disestablished = 0
EOT
	, $datenode_id, $m['address_id'], $m['ppl_id'], $m['priority'], $m['e_id']);
}

goto_person($residence['ppl_id']);

?>
