<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('name_lib.php');
require('name_forms.php');

validate_form(delete_name_form(), $out);
$name = get_name($_POST);

mysqli_query_safe("DELETE FROM {$name['type']}s2ppl WHERE ".name_where($name));

goto_person($name['ppl_id']);

?>
