<?
require('lib.php');
require('forms.php');
require('address_lib.php');
require('newperson_form.php');

$form = sprint_form($newperson_form, array('country' => 'Nederland'));

html_head('Family, Friends & Vague Aquiantances DB - Entry', <<<EOT
	$('#street').autocomplete({ source: "search.php?type=street" });
	$('#zipcode').autocomplete({ source: "search.php?type=zipcode" });
	$('#number').autocomplete({ source: "search.php?type=number" });
	$('#city').autocomplete({ source: "search.php?type=city" });
	$('#prefix').autocomplete({ source: "search.php?type=prefix" });
	$('#surname').autocomplete({ source: "search.php?type=surname" });
	$('#phonenumber0').autocomplete({ source: "search.php?type=phonenumber" });
	$('#phonenumber1').autocomplete({ source: "search.php?type=phonenumber" });
	$('#phonenumber2').autocomplete({ source: "search.php?type=phonenumber" });
	$('#email0').autocomplete({ source: "search.php?type=email" });
	$('#email1').autocomplete({ source: "search.php?type=email" });
	$('#email2').autocomplete({ source: "search.php?type=email" });
EOT
); 

echo($form);

html_tail(); ?>
