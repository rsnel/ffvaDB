<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$form = edit_address_form();
$error = validate_form($form, $out);
$ppl_id = get_person($_POST);
$address = get_address($_POST['address_id']);

// the unique key on addresses doesn't catch everything, since zipcode can be NULL
$other = sprint_singular(<<<EOT
SELECT COUNT(*) FROM addresses
WHERE street = '%q' AND number = '%q' AND IFNULL(zipcode, '') = '%q' AND
	city = '%q' AND country = '%q' AND extra_line = '%q' AND address_id != %u
EOT
, $out['street'], $out['number'], $out['zipcode'], $out['city'], $out['country'], $out['extra_line'], $address['address_id']);

if ($other) {
	$error['msg']['street'] = 'dit adres staat al apart in de database';
	form_error($form, $error);
}

mysqli_query_safe(<<<EOT
UPDATE addresses SET street = '%q', number = '%q', zipcode = '%q', city = '%q', country = '%q', extra_line = '%q'
WHERE address_id = %u
EOT
, $out['street'], $out['number'], $out['zipcode'], $out['city'], $out['country'], $out['extra_line'], $address['address_id']);

goto_person($ppl_id);

?>
