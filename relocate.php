<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('address_forms.php');

$residence = get_residence($_GET);
if ($residence['d_id'] != 0) internal_error('deze persoon is hier al vertrokken');

html_head('Family, Friends & Vague Aquiantances DB - Verhuizing', address_script());
echo('<h3>Verhuizing van '.sprint_name($residence['ppl_id']).'</h3>'."\n");
echo('<p>Oude adres: '.sprint_address(get_address($residence['address_id'])).sprint_period($residence).'</p>'."\n");
echo(sprint_form(relocate_form(get_housemates($residence)), $residence + array('country' => 'Nederland')));
html_tail(); ?>
