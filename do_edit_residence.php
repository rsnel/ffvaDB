<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$residence = get_residence($_POST);
$users = array(
	'e_id' => datenode_users($residence['e_id'], $residence),
	'd_id' => datenode_users($residence['d_id'], $residence)
);
$form = edit_residence_form(count($users['e_id']) + count($users['d_id']));
$error = validate_form($form, $out);

if ($out['from'] != '' && $out['until'] != '' && $out['from'] >= $out['until']) {
	$error['msg']['until'] = 'moet na de begindatum liggen';
	form_error($form, $error);
}

// decide what to do with the dates: keep the datenode, change the date of
// the datenode or use another one
$new = array();
$update = array();
foreach (array('e_id' => array('from', 'e_date'), 'd_id' => array('until', 'd_date')) as $id => $f) {
	$date = $out[$f[0]];
	$new[$id] = $residence[$id];
	if ($date == (string)$residence[$f[1]]) continue; // also keeps datenodes without a date
	if ($date == '') $new[$id] = 0;
	else if ($residence[$id] != 0 && (!$users[$id] || $out['change_shared'])) $update[$residence[$id]] = $date;
	else $new[$id] = NULL; // to be created
}

$changed = $new['e_id'] != $residence['e_id'] || $new['d_id'] != $residence['d_id'] || $out['new_priority'] != $residence['priority'];
if ($changed && isset($new['e_id']) && isset($new['d_id']) &&
		residence_exists($residence['ppl_id'], $residence['address_id'], $out['new_priority'], $new['e_id'], $new['d_id'])) {
	$error['msg']['new_priority'] = 'deze bewoning bestaat al';
	form_error($form, $error);
}

foreach ($update as $datenode_id => $date)
	mysqli_query_safe("UPDATE datenodes SET date = '%D' WHERE datenode_id = %u", $date, $datenode_id);
if (!isset($new['e_id'])) $new['e_id'] = create_datenode($out['from']);
if (!isset($new['d_id'])) $new['d_id'] = create_datenode($out['until']);

mysqli_query_safe(<<<EOT
UPDATE addresses2ppl SET priority = %u, established = %u, disestablished = %u
WHERE ppl_id = %u AND address_id = %u AND priority = %d AND established = %u AND disestablished = %u
EOT
, $out['new_priority'], $new['e_id'], $new['d_id'],
	$residence['ppl_id'], $residence['address_id'], $residence['priority'], $residence['e_id'], $residence['d_id']);

goto_person($residence['ppl_id']);

?>
