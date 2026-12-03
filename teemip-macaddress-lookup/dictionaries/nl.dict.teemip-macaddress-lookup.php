<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes and menus defined in teemip-macaddress-lookup extension
//////////////////////////////////////////////////////////////////////
//

//
// MC Lookup attributes
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:MACLookup' => 'MAC-opzoeking',
	'Menu:MACLookup+' => 'MAC-adres opzoeken',

	'teemip-macaddress-lookup/Operation:MACAddressLookup/Title' => 'MAC-adres opzoeken',
	'teemip-macaddress-lookup/Operation:DoMACAddressLookup/Title' => 'Resultaat opzoeking MAC-adres',
	'teemip-macaddress-lookup/Operation:MACAddressLookupFromCI/Title' => 'Resultaat opzoeking MAC-adres',

	'UI:MACLookup:Action:CI:Lookup' => 'MAC-adres opzoeken',
	'UI:MACLookup:Action:CI:Details' => 'Details',
	'UI:MACLookup:Action:CI:NoMAC' => 'Het CI heeft geen enkel MAC-adresattribuut of ze zijn allemaal leeg!',

	'UI:MACLookup:Action:Lookup:Title' => 'MAC-adres opzoeken',
	'UI:MACLookup:Action:Lookup:Helper' => 'Selecteer een adres of een prefix',
	'UI:MACLookup:Action:Lookup:SelectMACAddress' => 'MAC-adres',
	'UI:MACLookup:Action:Lookup:SelectMACPrefix' => 'MAC-prefix',

	'UI:MacLookup:Action:DoLookup:CannotRun:EmptyMAC' => 'Er is geen MAC-adres of prefix ingevoerd!',
	'UI:MACLookup:Action:DoLookup:HasError' => 'Opzoeken van MAC-adres mislukt',
	'UI:MACLookup:Action:DoLookup:Result' => 'MAC-adres - Resultaat opzoeking',
	'UI:MACLookup:Action:DoLookup:Result:Attribute' => 'Attribuut',
	'UI:MACLookup:Action:DoLookup:Result:MACAddressTitle' => '%1$s',
	'UI:MACLookup:Action:DoLookup:Result:MACAddress' => 'MAC-adres',
	'UI:MACLookup:Action:DoLookup:Result:MACPrefixTitle' => 'Prefix %1$s',
	'UI:MACLookup:Action:DoLookup:Result:MACPrefix' => 'Prefix',
	'UI:MACLookup:Action:DoLookup:Result:Company' => 'Bedrijf',
	'UI:MACLookup:Action:DoLookup:Result:Address' => 'Adres',
	'UI:MACLookup:Action:DoLookup:Result:Country' => 'Land',
	'UI:MACLookup:Action:DoLookup:Result:BlockStart' => 'Begin blok',
	'UI:MACLookup:Action:DoLookup:Result:BlockEnd' => 'Einde blok',
	'UI:MACLookup:Action:DoLookup:Result:BlockSize' => 'Blokgrootte',
	'UI:MACLookup:Action:DoLookup:Result:BlockType' => 'Bloktype',
	'UI:MACLookup:Action:DoLookup:Result:Updated' => 'Laatst bijgewerkt',
	'UI:MACLookup:Action:DoLookup:Result:IsRand' => 'Willekeurig MAC-adres',
	'UI:MACLookup:Action:DoLookup:Result:IsPrivate' => 'Privé-MAC-adres',
	'UI:MACLookup:Action:DoLookup:Result:NoMACAddressFound' => 'Er is geen informatie gevonden voor dit MAC-adres',
	'UI:MACLookup:Action:DoLookup:Result:ErrorLookup' => 'Fout bij opzoeken',
	'UI:MACLookup:Action:DoLookup:Result:Error' => 'Fout',
	'UI:MACLookup:Action:DoLookup:Result:ErrorCode' => 'Foutcode',
	'UI:MACLookup:Action:DoLookup:Result:MoreInfo' => 'Meer informatie vind je op',
));
