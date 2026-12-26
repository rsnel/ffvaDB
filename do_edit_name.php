<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('name_lib.php');
require('name_forms.php');

$name = get_name($_POST);
$type = $name['type'];
$users = name_users($name);
$form = edit_name_form($type, count($users['e_id']) + count($users['d_id']));
$error = validate_form($form, $out);

if ($out['from'] != '' && $out['until'] != '' && $out['from'] >= $out['until'])
	$error['msg']['until'] = 'moet na de begindatum liggen';

$found = find_name($type, $out);
if ($msg = spelling_conflict($type, $found, $out, $name['ppl_id'])) $error['msg'][$type] = $msg;
else if ($found && has_name($type, $name['ppl_id'], $found['name_id'], $out['from'], $out['until'], $name))
	$error['msg'][$type] = 'deze persoon heet in deze periode al zo';

if (isset($error['msg'])) form_error($form, $error);

$name_id = store_name($type, $found, $out);
list($e_id, $d_id) = execute_dates(plan_dates($name, $users, $out), $out);
mysqli_query_safe("UPDATE {$type}s2ppl SET {$type}_id = %u, priority = %u, established = %u, disestablished = %u WHERE ".name_where($name),
	$name_id, $out['new_priority'], $e_id, $d_id);

goto_person($name['ppl_id']);

?>
