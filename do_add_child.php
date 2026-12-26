<?
require('lib.php');
require('forms.php');
require('add_child_form.php');
$error = validate_form($add_child_form, $out);

echo("hoi $error");
$result = mysqli_query_safe(<<<EOT
INSERT INTO familytree ( parent_ppl_id, child_ppl_id ) VALUES ( '%q', '%q' )
EOT
, $_POST['parent_ppl_id'], $_POST['child_ppl_id']);

header('Content-Type: text/plain');
echo('Success');
exit;

?>
