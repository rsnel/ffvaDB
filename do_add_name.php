<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('name_lib.php');
require('name_forms.php');

$type = get_name_type($_POST);
$ppl_id = get_person($_POST);
$open = get_open_names($type, $ppl_id);
$form = add_name_form($type, $open);
$error = validate_form($form, $out);
$replaces = isset($out['replaces'])?array_unique($out['replaces']):array();

if ($out['from'] != '' && $out['until'] != '' && $out['from'] >= $out['until'])
	$error['msg']['until'] = 'moet na de begindatum liggen';

if ($replaces && $out['from'] == '') $error['msg']['from'] = 'is nodig als een andere naam vervangen wordt';
else foreach ($replaces as $key)
	if (isset($open[$key]['e_date']) && $open[$key]['e_date'] >= $out['from'])
		$error['msg']['from'] = 'de vervangen naam geldt pas vanaf '.$open[$key]['e_date'];

$found = find_name($type, $out);
if ($msg = spelling_conflict($type, $found, $out, $ppl_id)) $error['msg'][$type] = $msg;
else if ($found && has_name($type, $ppl_id, $found['name_id'], $out['from'], $out['until']))
	$error['msg'][$type] = 'deze persoon heet in deze periode al zo';

if (isset($error['msg'])) form_error($form, $error);

$name_id = store_name($type, $found, $out);
$e_id = create_datenode($out['from']);
mysqli_query_safe("INSERT INTO {$type}s2ppl ( {$type}_id, ppl_id, priority, established, disestablished ) VALUES ( %u, %u, %u, %u, %u )",
	$name_id, $ppl_id, $out['new_priority'], $e_id, create_datenode($out['until']));

foreach ($replaces as $key)
	mysqli_query_safe("UPDATE {$type}s2ppl SET disestablished = %u WHERE ".name_where($open[$key]), $e_id);

goto_person($ppl_id);

?>
