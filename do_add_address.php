<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$form = add_address_form();
$error = validate_form($form, $out);
$ppl_id = get_person($_POST);

if ($out['from'] != '' && $out['until'] != '' && $out['from'] >= $out['until']) {
	$error['msg']['until'] = 'moet na de begindatum liggen';
	form_error($form, $error);
}

if (($address_id = find_address($out)) && is_resident($ppl_id, $address_id, $out['from'], $out['until'])) {
	$error['msg']['street'] = 'deze persoon woont in deze periode al op dit adres';
	form_error($form, $error);
}

$address_id = find_or_create_address($out);
mysqli_query_safe("INSERT INTO addresses2ppl ( address_id, ppl_id, priority, established, disestablished ) VALUES ( %u, %u, %u, %u, %u )",
	$address_id, $ppl_id, $out['new_priority'], create_datenode($out['from']), create_datenode($out['until']));

goto_person($ppl_id);

?>
