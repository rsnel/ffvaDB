<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

validate_form(delete_residence_form(), $out);
$residence = get_residence($_POST);

mysqli_query_safe(<<<EOT
DELETE FROM addresses2ppl
WHERE ppl_id = %u AND address_id = %u AND priority = %d AND established = %u AND disestablished = %u
EOT
, $residence['ppl_id'], $residence['address_id'], $residence['priority'], $residence['e_id'], $residence['d_id']);

goto_person($residence['ppl_id']);

?>
