<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('death_lib.php');

$ppl_id = get_person($_POST);
$death = get_death($ppl_id);
$users = death_users($death);
$form = edit_death_form(count($users));
$error = validate_form($form, $out);
$date = $out['date_of_death'];

if ($date != '') {
	if ($out['unknown']) $error['msg']['unknown'] = 'kan niet samen met een sterfdatum';
	if ($date > date('Y-m-d')) $error['msg']['date_of_death'] = 'ligt in de toekomst';
	else if (isset($death['b_date']) && $date < $death['b_date']) $error['msg']['date_of_death'] = 'ligt voor de geboortedatum';
}
if (isset($error['msg'])) form_error($form, $error);

$d_id = $death['d_id'];
if ($out['unknown']) {
	if ($d_id == 0 || isset($death['d_date'])) {
		mysqli_query_safe("INSERT INTO datenodes ( date ) VALUES ( NULL )");
		$d_id = mysqli_insert_id($GLOBALS['db']);
	}
} else if ($date == '') $d_id = 0;
else if ($date != $death['d_date']) {
	// never change the date of birth along
	if ($d_id != 0 && $d_id != $death['b_id'] && (!$users || $out['change_shared']))
		mysqli_query_safe("UPDATE datenodes SET date = '%D' WHERE datenode_id = %u", $date, $d_id);
	else $d_id = create_datenode($date);
}

mysqli_query_safe("UPDATE ppl SET date_of_death = %u WHERE ppl_id = %u", $d_id, $ppl_id);

goto_person($ppl_id);

?>
