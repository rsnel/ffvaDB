<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$ppl_id = get_person($_GET);
$address = get_address(isset($_GET['address_id'])?$_GET['address_id']:0);

html_head('Family, Friends & Vague Aquiantances DB - Adres wijzigen', address_script());
echo('<h3>Adres wijzigen: '.sprint_address($address).'</h3>'."\n");
echo('<p>Voor het verbeteren of aanvullen van een adres. Is er iemand verhuisd? Gebruik dan \'verhuizing\' bij <a href="ppl.php?ppl_id='.$ppl_id.'">de persoon</a>.</p>'."\n");
echo(sprint_form(edit_address_form(), array('ppl_id' => $ppl_id) + $address));
echo('<p>De wijziging geldt voor iedereen die hier woont of heeft gewoond:</p>'."\n");
echo(sprint_residents($address['address_id']));
html_tail(); ?>
