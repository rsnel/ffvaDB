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

$new = plan_dates($residence, $users, $out);

$changed = $new['e_id'] != $residence['e_id'] || $new['d_id'] != $residence['d_id'] || $out['new_priority'] != $residence['priority'];
if ($changed && isset($new['e_id']) && isset($new['d_id']) &&
		residence_exists($residence['ppl_id'], $residence['address_id'], $out['new_priority'], $new['e_id'], $new['d_id'])) {
	$error['msg']['new_priority'] = 'deze bewoning bestaat al';
	form_error($form, $error);
}

list($e_id, $d_id) = execute_dates($new, $out);

mysqli_query_safe(<<<EOT
UPDATE addresses2ppl SET priority = %u, established = %u, disestablished = %u
WHERE ppl_id = %u AND address_id = %u AND priority = %d AND established = %u AND disestablished = %u
EOT
, $out['new_priority'], $e_id, $d_id,
	$residence['ppl_id'], $residence['address_id'], $residence['priority'], $residence['e_id'], $residence['d_id']);

goto_person($residence['ppl_id']);

?>
