<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');
require('death_lib.php');

$ppl_id = get_person($_GET);
$death = get_death($ppl_id);
$users = death_users($death);

html_head('Family, Friends & Vague Aquiantances DB - Overlijden');
echo('<h3>Overlijden van '.sprint_name($ppl_id).'</h3>'."\n");
if (isset($death['b_date'])) echo('<p>Geboortedatum: '.$death['b_date'].'</p>'."\n");
echo(sprint_form(edit_death_form(count($users)), array(
	'ppl_id' => $ppl_id,
	'date_of_death' => (string)$death['d_date'],
	'unknown' => $death['d_id'] != 0 && !isset($death['d_date'])?'1':'',
	'change_shared' => '1'
)));
if ($users) echo('<p>Op dezelfde datum:</p><ul><li>'.implode('</li><li>', $users).'</li></ul>'."\n");
html_tail(); ?>
