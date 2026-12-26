<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$residence = get_residence($_GET);
$users = array_merge(datenode_users($residence['e_id'], $residence), datenode_users($residence['d_id'], $residence));

html_head('Family, Friends & Vague Aquiantances DB - Bewoning wijzigen', <<<EOT
	$('form[name=delete_residence]').submit(function() {
		return confirm('Weet je zeker dat je deze bewoning wilt verwijderen?');
	});

EOT
);
echo('<h3>Bewoning wijzigen van '.sprint_name($residence['ppl_id']).'</h3>'."\n");
echo('<p>Adres: '.sprint_address(get_address($residence['address_id'])).'</p>'."\n");
echo(sprint_form(edit_residence_form(count($users)), $residence + array(
	'from' => (string)$residence['e_date'],
	'until' => (string)$residence['d_date'],
	'new_priority' => $residence['priority'],
	'change_shared' => '1'
)));
if ($users) echo('<p>Op dezelfde datum(s):</p><ul><li>'.implode('</li><li>', $users).'</li></ul>'."\n");
echo('<h3>Bewoning verwijderen</h3>'."\n");
echo('<p>Alleen als deze persoon hier nooit gewoond heeft. Is de persoon vertrokken? Vul dan hierboven een einddatum in.</p>'."\n");
echo(sprint_form(delete_residence_form(), $residence));
html_tail(); ?>
