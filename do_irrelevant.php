<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('irrelevant_form.php');
validate_form($irrelevant_form, $out);
$ppl_id = get_person(array('ppl_id' => $out['irrelevant_ppl_id']));

mysqli_query_safe("UPDATE ppl SET irrelevant = %u WHERE ppl_id = %u", (int)$out['irrelevant'], $ppl_id);

goto_person($ppl_id);

?>
