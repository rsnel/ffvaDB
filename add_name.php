<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('name_lib.php');
require('name_forms.php');

$type = get_name_type($_GET);
$ppl_id = get_person($_GET);
$open = get_open_names($type, $ppl_id);

// first name gets the default priority, extra names come after the existing ones
$priority = $open?max(0, min(array_column($open, 'priority')) - 100):500;

html_head('Family, Friends & Vague Aquiantances DB - '.$name_types[$type].' toevoegen', name_script());
echo('<h3>'.$name_types[$type].' toevoegen voor '.sprint_name($ppl_id).'</h3>'."\n");
echo(sprint_form(add_name_form($type, $open), array('type' => $type, 'ppl_id' => $ppl_id, 'new_priority' => $priority)));
html_tail(); ?>
