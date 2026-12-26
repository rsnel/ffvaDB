<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$ppl_id = get_person($_GET);

// first address gets the default priority, extra addresses come after the existing ones
$lowest = sprint_singular("SELECT MIN(priority) FROM addresses2ppl WHERE ppl_id = %u AND disestablished = 0", $ppl_id);
$priority = isset($lowest)?max(0, $lowest - 100):500;

html_head('Family, Friends & Vague Aquiantances DB - Adres toevoegen', address_script());
echo('<h3>Adres toevoegen voor '.sprint_name($ppl_id).'</h3>'."\n");
if (isset($lowest)) echo('<p>Deze persoon heeft al een adres, dit wordt een extra adres. Is de persoon verhuisd? Gebruik dan \'verhuizing\' bij <a href="ppl.php?ppl_id='.$ppl_id.'">de persoon</a>.</p>'."\n");
echo(sprint_form(add_address_form(), array('ppl_id' => $ppl_id, 'new_priority' => $priority, 'country' => 'Nederland')));
html_tail(); ?>
