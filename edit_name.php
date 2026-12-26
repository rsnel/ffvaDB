<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('name_lib.php');
require('name_forms.php');

$name = get_name($_GET);
$type = $name['type'];
$users = array_merge(...array_values(name_users($name)));

html_head('Family, Friends & Vague Aquiantances DB - '.$name_types[$type].' wijzigen', name_script().<<<EOT
	$('form[name=delete_name]').submit(function() {
		return confirm('Weet je zeker dat je deze naam wilt verwijderen?');
	});

EOT
);
echo('<h3>'.$name_types[$type].' wijzigen van '.sprint_name($name['ppl_id']).'</h3>'."\n");
echo('<p>Voor het verbeteren van een naam, dit geldt alleen voor deze persoon. Heeft de persoon een nieuwe naam gekregen? ');
echo('Gebruik dan <a href="add_name.php?type='.$type.'&amp;ppl_id='.$name['ppl_id'].'">toevoegen</a>.</p>'."\n");
echo(sprint_form(edit_name_form($type, count($users)), $name + array(
	'from' => (string)$name['e_date'],
	'until' => (string)$name['d_date'],
	'new_priority' => $name['priority'],
	'change_shared' => '1'
)));
if ($users) echo('<p>Op dezelfde datum(s):</p><ul><li>'.implode('</li><li>', $users).'</li></ul>'."\n");
echo('<h3>'.$name_types[$type].' verwijderen</h3>'."\n");
echo('<p>Alleen als deze persoon nooit zo geheten heeft. Heet de persoon niet meer zo? Vul dan hierboven een einddatum in.</p>'."\n");
echo(sprint_form(delete_name_form(), $name));
html_tail(); ?>
