<?php
/**
 * Nederlandse teksten (Felemenkçe, Belçika).
 * İçerik kuralı: bilgilendirici dil; üstünlük/karşılaştırma, sonuç vaadi, fiyat/indirim, hasta yorumu yok.
 * Röntgen çekimi yalnız diş hekimi/hekim reçetesiyle yapılır (gerekçelendirme ilkesi); metinler buna göre yazıldı.
 * {brand} ve {city} yer tutucuları Özelleştir ayarlarından doldurulur.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'meta_title'       => '{brand} | Panoramische röntgenfoto en 3D-tandscan (CBCT){city_sep}',
	'meta_description' => 'Tandheelkundige beeldvorming{city_in}: panoramische röntgenfoto (OPG) en 3D-scan met cone beam CT (CBCT), op voorschrift van uw tandarts of arts. De beelden gaan digitaal naar uw tandarts.',
	'og_locale'        => 'nl_BE',
	'city_in'          => ' in {city}',

	'skip'       => 'Naar de inhoud',
	'menu'       => 'Menu',
	'close'      => 'Sluiten',
	'nav'        => array(
		'exams'    => 'Onderzoeken',
		'dentists' => 'Voor tandartsen',
		'process'  => 'Verloop',
		'faq'      => 'Vragen',
		'contact'  => 'Contact',
	),
	'lang_label' => 'Taal',
	'cta_header' => 'Afspraak maken',

	'hero_title' => 'Panoramische röntgenfoto’s en 3D-scans van uw gebit',
	'hero_text'  => 'In ons centrum voor tandheelkundige beeldvorming maken we röntgenopnames op voorschrift van uw tandarts of arts: een panoramische opname (OPG) of een 3D-scan met cone beam CT (CBCT). De beelden gaan digitaal naar uw tandarts.',
	'hero_cta'   => 'Afspraak aanvragen',
	'hero_call'  => 'Bel ons',
	'hero_note'  => 'Breng uw voorschrift en uw identiteitskaart mee naar de afspraak.',

	'facts' => array(
		array( 'Op voorschrift', 'van uw tandarts of arts' ),
		array( 'Beelden', 'digitaal naar uw tandarts' ),
		array( 'Talen', 'Nederlands, Français' ),
	),
	'img' => array(
		'room'      => 'Een lichte onderzoeksruimte met een toestel voor panoramische en 3D-opnames',
		'position'  => 'Een medewerker helpt een patiënt in de juiste houding aan het röntgentoestel',
		'screen'    => 'Een tandarts bekijkt een 3D-scan en een panoramische opname op een scherm',
		'reception' => 'De rustige wachtruimte en het onthaal van het centrum',
	),

	'exams_title' => 'Onderzoeken',
	'exams_intro' => 'Welk onderzoek u nodig hebt, bepaalt uw tandarts of arts. Hieronder leest u wat elk onderzoek inhoudt.',
	'exam_uses'   => 'Wordt onder meer gebruikt voor',
	'exams'       => array(
		array(
			'pano',
			'2D',
			'Panoramische röntgenfoto (OPG)',
			'Een overzichtsbeeld van beide kaken en alle tanden in één opname. Tijdens de opname draait het toestel in een halve cirkel rond uw hoofd; u staat of zit stil en bijt op een klein bijtblokje.',
			array( 'een algemeen overzicht van gebit en kaken', 'de ligging van wijsheidstanden', 'de planning van een orthodontische behandeling', 'de opvolging na een behandeling' ),
			array( 'Afspraak', 'ongeveer 10 minuten' ),
		),
		array(
			'cube',
			'3D',
			'3D-tandscan (CBCT)',
			'Cone beam CT maakt een driedimensionaal beeld van een deel van de kaak of van beide kaken. Uw tandarts kan bot en tanden in elke richting bekijken. Het beeldveld wordt afgestemd op de vraag van uw tandarts.',
			array( 'de planning van tandimplantaten', 'de ligging van ingesloten tanden ten opzichte van zenuwen', 'complexe wortelkanaalbehandelingen', 'de beoordeling van het kaakbot' ),
			array( 'Afspraak', 'ongeveer 15 minuten' ),
		),
	),

	'dentists_title' => 'Voor tandartsen en artsen',
	'dentists_text'  => 'U kunt uw patiënt doorverwijzen met een voorschrift waarop het gevraagde onderzoek en de klinische vraag staan. Wij plannen de afspraak met uw patiënt en bezorgen u de beelden.',
	'dentists'       => array(
		array( 'doc', 'Voorschrift', 'Vermeld het onderzoek (OPG of CBCT), de zone en de klinische vraag. Een verwijsformulier is op aanvraag beschikbaar.' ),
		array( 'send', 'Beelden', 'U ontvangt de beelden digitaal. CBCT-beelden worden in DICOM-formaat bezorgd, samen met een viewer.' ),
		array( 'chat', 'Overleg', 'Hebt u een vraag over de opname of het beeldveld? Neem rechtstreeks contact met ons op.' ),
	),
	'dentists_cta'   => 'Contact voor verwijzers',

	'process_title' => 'Zo verloopt uw onderzoek',
	'steps'         => array(
		array( 'Voorschrift', 'Uw tandarts of arts schrijft het onderzoek voor en noteert wat er in beeld moet komen.' ),
		array( 'Afspraak', 'U vraagt een afspraak aan via het formulier of telefonisch. Opnames gebeuren op afspraak.' ),
		array( 'Opname', 'U neemt sieraden, piercings in het hoofd- en halsgebied, een bril en een uitneembare prothese af. Een medewerker helpt u in de juiste houding; de opname zelf duurt kort.' ),
		array( 'Resultaat', 'De beelden gaan digitaal naar uw tandarts of arts, die de resultaten met u bespreekt.' ),
	),

	'safety_title' => 'Stralingsbescherming',
	'safety_text'  => 'Röntgenstraling wordt alleen gebruikt als het onderzoek medisch verantwoord is. Daarvoor volgen we de principes van rechtvaardiging en optimalisatie.',
	'safety'       => array(
		array( 'Alleen op voorschrift', 'Uw tandarts of arts beslist of een opname nodig is en welke.' ),
		array( 'Afgestemd op de vraag', 'Het beeldveld en de instellingen worden aangepast aan de klinische vraag, uw leeftijd en uw lichaamsbouw.' ),
		array( 'Vergund en gecontroleerd', 'De toestellen worden gebruikt volgens de vergunning van het FANC en worden regelmatig gecontroleerd.' ),
	),
	'safety_note'  => 'Bent u zwanger of mogelijk zwanger? Meld het vóór de opname aan uw tandarts en aan onze medewerker.',

	'faq_title' => 'Veelgestelde vragen',
	'faq'       => array(
		array( 'Heb ik een voorschrift nodig?', 'Ja. Een röntgenopname gebeurt alleen op voorschrift van een tandarts of arts. Breng het voorschrift mee naar uw afspraak of laat uw tandarts het vooraf naar ons sturen.' ),
		array( 'Wat moet ik meebrengen?', 'Uw voorschrift en uw identiteitskaart (eID) of een ander identiteitsbewijs. Hebt u eerdere röntgenbeelden, breng die dan ook mee.' ),
		array( 'Wordt het onderzoek terugbetaald?', 'Dat hangt af van het onderzoek en van uw situatie. Voor een panoramische röntgenfoto is er in veel gevallen een tussenkomst van het ziekenfonds; een 3D-scan (CBCT) wordt in de regel niet terugbetaald. Bij het maken van uw afspraak krijgt u informatie over de kosten.' ),
		array( 'Hoe lang duurt de afspraak?', 'Reken op ongeveer 10 minuten voor een panoramische opname en 15 minuten voor een 3D-scan. De opname zelf duurt kort.' ),
		array( 'Ik ben zwanger. Kan ik een opname laten maken?', 'Meld het altijd vóór de opname. Uw tandarts of arts beslist of het onderzoek kan wachten of hoe het verantwoord kan gebeuren.' ),
		array( 'Kunnen kinderen een opname laten maken?', 'Ja, op voorschrift. De instellingen worden aangepast aan leeftijd en lichaamsbouw. Een ouder of begeleider blijft in de buurt.' ),
		array( 'Wanneer heeft mijn tandarts de beelden?', 'Na het onderzoek worden de beelden digitaal aan uw tandarts of arts bezorgd. Die bespreekt de resultaten met u.' ),
		array( 'Hoe worden mijn gegevens verwerkt?', 'Uw gegevens worden verwerkt volgens de Algemene Verordening Gegevensbescherming (AVG/GDPR), alleen om uw aanvraag te beantwoorden en het onderzoek uit te voeren. Meer informatie staat in onze privacyverklaring.' ),
	),

	'contact_title' => 'Afspraak aanvragen',
	'contact_text'  => 'Vul het formulier in en we nemen contact met u op om een moment af te spreken. U kunt ons ook bellen.',
	'f_name'        => 'Naam en voornaam',
	'f_cc'          => 'Landcode',
	'f_cc_search'   => 'Zoek een land',
	'f_cc_empty'    => 'Geen land gevonden',
	'f_email'       => 'E-mail',
	'f_phone'       => 'Telefoon',
	'f_exam'        => 'Onderzoek',
	'f_exam_0'      => 'Kies',
	'f_exam_x'      => 'Weet ik niet',
	'f_referral'    => 'Hebt u een voorschrift?',
	'f_referral_y'  => 'Ja',
	'f_referral_n'  => 'Nog niet',
	'f_dentist'     => 'Verwijzende tandarts of arts',
	'f_when'        => 'Voorkeur dag of uur',
	'f_when_ph'     => 'bv. dinsdagvoormiddag',
	'f_message'     => 'Opmerking',
	'f_message_ph'  => 'Wilt u nog iets laten weten?',
	'f_optional'    => 'optioneel',
	'f_consent'     => 'Ik geef toestemming om de gegevens die ik deel, inclusief gezondheidsgegevens, te verwerken om mijn aanvraag te beantwoorden.',
	'f_privacy_pre' => 'Meer informatie vindt u in onze',
	'f_privacy'     => 'privacyverklaring',
	'f_privacy_post' => '.',
	'f_submit'      => 'Versturen',
	'form_ok'       => 'Bedankt, we hebben uw aanvraag ontvangen. We nemen zo snel mogelijk contact met u op.',
	'form_missing'  => 'Vul uw naam en een geldig e-mailadres of telefoonnummer in, en vink het toestemmingsvakje aan.',
	'form_limit'    => 'Er zijn te veel aanvragen verstuurd in korte tijd. Probeer het later opnieuw of bel ons.',
	'form_error'    => 'Uw aanvraag kon niet worden verstuurd. Probeer het opnieuw of bel ons.',

	'c_phone'    => 'Telefoon',
	'c_whatsapp' => 'WhatsApp',
	'c_email'    => 'E-mail',
	'c_address'  => 'Adres',
	'c_hours'    => 'Openingsuren',
	'c_bring'    => 'Meebrengen',
	'c_bring_v'  => 'Voorschrift en identiteitskaart (eID)',
	'wa_text'    => 'Goedendag, ik wil graag een afspraak voor een röntgenopname.',

	'footer_disclaimer' => 'De informatie op deze website is algemeen en vervangt geen advies of onderzoek door uw tandarts of arts.',
	'footer_company'    => 'Onderneming',
	'footer_kbo'        => 'Ondernemingsnummer',
	'footer_manager'    => 'Verantwoordelijke tandarts',
	'footer_fanc'       => 'FANC-vergunning',
	'footer_privacy'    => 'Privacyverklaring',
	'footer_rights'     => 'Alle rechten voorbehouden.',

	'privacy_title' => 'Privacyverklaring',
	'privacy_body'  => array(
		'Verwerkingsverantwoordelijke: {company}, ondernemingsnummer {kbo}, {address}. Contact: {email}.',
		'Welke gegevens: uw naam, e-mailadres, telefoonnummer, het gevraagde onderzoek, of u een voorschrift hebt, de naam van uw verwijzende tandarts of arts, uw voorkeursmoment en uw opmerking. Bij het onderzoek komen daar uw identiteitsgegevens, het voorschrift en de röntgenbeelden bij. Dit zijn deels gezondheidsgegevens.',
		'Doeleinden: uw aanvraag beantwoorden, de afspraak plannen, het onderzoek uitvoeren, de beelden aan uw tandarts of arts bezorgen en voldoen aan wettelijke verplichtingen.',
		'Rechtsgronden: maatregelen op uw verzoek vóór het onderzoek (art. 6.1.b AVG), wettelijke verplichtingen (art. 6.1.c AVG) en, voor gezondheidsgegevens, uw uitdrukkelijke toestemming (art. 9.2.a AVG) en de verstrekking van gezondheidszorg (art. 9.2.h AVG).',
		'Ontvangers: uw verwijzende tandarts of arts, uw ziekenfonds waar dat nodig is, bevoegde overheden, en de hosting- en communicatiediensten die we gebruiken. We verkopen geen gegevens.',
		'Bewaring: aanvragen die niet tot een onderzoek leiden, worden na uiterlijk 12 maanden verwijderd. Gegevens van een onderzoek worden bewaard volgens de wettelijke termijnen voor het patiëntendossier.',
		'Uw rechten: u kunt inzage, verbetering, wissing, beperking of overdracht van uw gegevens vragen, bezwaar maken en uw toestemming op elk moment intrekken via {email}. U kunt ook een klacht indienen bij de Gegevensbeschermingsautoriteit (www.gegevensbeschermingsautoriteit.be).',
		'Cookies: deze website plaatst geen cookies om u te volgen.',
	),
);
