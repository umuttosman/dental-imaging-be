<?php
/**
 * Textes en français (Fransızca, Belçika). strings-nl.php ile aynı içerik kuralları geçerlidir.
 */

defined( 'ABSPATH' ) || exit;

return array(
	'meta_title'       => '{brand} | Radiographie panoramique et scanner dentaire 3D (CBCT){city_sep}',
	'meta_description' => 'Imagerie dentaire{city_in} : radiographie panoramique (OPG) et examen 3D par cone beam CT (CBCT), sur prescription de votre dentiste ou médecin. Les images sont transmises par voie numérique à votre dentiste.',
	'og_locale'        => 'fr_BE',
	'city_in'          => ' à {city}',

	'skip'       => 'Aller au contenu',
	'menu'       => 'Menu',
	'close'      => 'Fermer',
	'nav'        => array(
		'exams'    => 'Examens',
		'dentists' => 'Pour les dentistes',
		'process'  => 'Déroulement',
		'faq'      => 'Questions',
		'contact'  => 'Contact',
	),
	'lang_label' => 'Langue',
	'cta_header' => 'Prendre rendez-vous',

	'hero_title' => 'Radiographies panoramiques et examens 3D de vos dents',
	'hero_text'  => 'Dans notre centre d’imagerie dentaire, nous réalisons des radiographies sur prescription de votre dentiste ou médecin : une radiographie panoramique (OPG) ou un examen 3D par cone beam CT (CBCT). Les images sont transmises par voie numérique à votre dentiste.',
	'hero_cta'   => 'Demander un rendez-vous',
	'hero_call'  => 'Appelez-nous',
	'hero_note'  => 'Apportez votre prescription et votre carte d’identité au rendez-vous.',

	'facts' => array(
		array( 'Sur prescription', 'de votre dentiste ou médecin' ),
		array( 'Images', 'transmises par voie numérique' ),
		array( 'Langues', 'Français, Nederlands' ),
	),
	'img' => array(
		'room'      => 'Une salle d’examen lumineuse avec un appareil de radiographie panoramique et 3D',
		'position'  => 'Un membre de l’équipe aide une patiente à se placer devant l’appareil de radiographie',
		'screen'    => 'Un dentiste examine un examen 3D et une radiographie panoramique à l’écran',
		'reception' => 'La salle d’attente et l’accueil du centre',
	),

	'exams_title' => 'Examens',
	'exams_intro' => 'L’examen dont vous avez besoin est déterminé par votre dentiste ou médecin. Voici en quoi consiste chacun d’eux.',
	'exam_uses'   => 'Utilisé notamment pour',
	'exams'       => array(
		array(
			'pano',
			'2D',
			'Radiographie panoramique (OPG)',
			'Une image d’ensemble des deux mâchoires et de toutes les dents en un seul cliché. Pendant la prise, l’appareil tourne en demi-cercle autour de votre tête ; vous restez immobile, debout ou assis, en mordant sur un petit embout.',
			array( 'une vue d’ensemble des dents et des mâchoires', 'la position des dents de sagesse', 'la planification d’un traitement orthodontique', 'le suivi après un traitement' ),
			array( 'Rendez-vous', 'environ 10 minutes' ),
		),
		array(
			'cube',
			'3D',
			'Scanner dentaire 3D (CBCT)',
			'Le cone beam CT produit une image en trois dimensions d’une partie de la mâchoire ou des deux mâchoires. Votre dentiste peut observer l’os et les dents dans tous les plans. Le champ d’examen est adapté à la question de votre dentiste.',
			array( 'la planification d’implants dentaires', 'la position de dents incluses par rapport aux nerfs', 'les traitements de canal complexes', 'l’évaluation de l’os de la mâchoire' ),
			array( 'Rendez-vous', 'environ 15 minutes' ),
		),
	),

	'dentists_title' => 'Pour les dentistes et médecins',
	'dentists_text'  => 'Vous pouvez nous adresser votre patient avec une prescription indiquant l’examen demandé et la question clinique. Nous fixons le rendez-vous avec votre patient et vous transmettons les images.',
	'dentists'       => array(
		array( 'doc', 'Prescription', 'Indiquez l’examen (OPG ou CBCT), la zone et la question clinique. Un formulaire de demande est disponible sur demande.' ),
		array( 'send', 'Images', 'Vous recevez les images par voie numérique. Les images CBCT sont fournies au format DICOM, avec un logiciel de visualisation.' ),
		array( 'chat', 'Concertation', 'Une question sur la prise de vue ou le champ d’examen ? Contactez-nous directement.' ),
	),
	'dentists_cta'   => 'Contact pour les prescripteurs',

	'process_title' => 'Déroulement de votre examen',
	'steps'         => array(
		array( 'Prescription', 'Votre dentiste ou médecin prescrit l’examen et précise la zone à examiner.' ),
		array( 'Rendez-vous', 'Vous demandez un rendez-vous via le formulaire ou par téléphone. Les examens se font sur rendez-vous.' ),
		array( 'Examen', 'Vous retirez bijoux, piercings de la tête et du cou, lunettes et prothèse amovible. Un membre de l’équipe vous aide à vous placer ; la prise de vue elle-même est courte.' ),
		array( 'Résultat', 'Les images sont transmises par voie numérique à votre dentiste ou médecin, qui vous explique les résultats.' ),
	),

	'safety_title' => 'Radioprotection',
	'safety_text'  => 'Les rayons X ne sont utilisés que lorsque l’examen est médicalement justifié. Nous appliquons pour cela les principes de justification et d’optimisation.',
	'safety'       => array(
		array( 'Uniquement sur prescription', 'Votre dentiste ou médecin décide si un examen est nécessaire, et lequel.' ),
		array( 'Adapté à la question', 'Le champ d’examen et les réglages sont adaptés à la question clinique, à votre âge et à votre morphologie.' ),
		array( 'Autorisé et contrôlé', 'Les appareils sont utilisés conformément à l’autorisation de l’AFCN et sont contrôlés régulièrement.' ),
	),
	'safety_note'  => 'Vous êtes enceinte ou pourriez l’être ? Signalez-le avant l’examen à votre dentiste et à notre équipe.',

	'faq_title' => 'Questions fréquentes',
	'faq'       => array(
		array( 'Ai-je besoin d’une prescription ?', 'Oui. Une radiographie n’est réalisée que sur prescription d’un dentiste ou d’un médecin. Apportez la prescription le jour du rendez-vous ou demandez à votre dentiste de nous l’envoyer à l’avance.' ),
		array( 'Que dois-je apporter ?', 'Votre prescription et votre carte d’identité (eID) ou une autre pièce d’identité. Si vous avez des radiographies antérieures, apportez-les également.' ),
		array( 'L’examen est-il remboursé ?', 'Cela dépend de l’examen et de votre situation. Pour une radiographie panoramique, la mutualité intervient dans de nombreux cas ; un examen 3D (CBCT) n’est en règle générale pas remboursé. Vous recevez les informations sur les frais lors de la prise de rendez-vous.' ),
		array( 'Combien de temps dure le rendez-vous ?', 'Comptez environ 10 minutes pour une radiographie panoramique et 15 minutes pour un examen 3D. La prise de vue elle-même est courte.' ),
		array( 'Je suis enceinte. Puis-je passer une radiographie ?', 'Signalez-le toujours avant l’examen. Votre dentiste ou médecin décide si l’examen peut attendre ou comment le réaliser de manière justifiée.' ),
		array( 'Les enfants peuvent-ils passer un examen ?', 'Oui, sur prescription. Les réglages sont adaptés à l’âge et à la morphologie. Un parent ou un accompagnant reste à proximité.' ),
		array( 'Quand mon dentiste reçoit-il les images ?', 'Après l’examen, les images sont transmises par voie numérique à votre dentiste ou médecin, qui vous explique les résultats.' ),
		array( 'Comment mes données sont-elles traitées ?', 'Vos données sont traitées conformément au Règlement général sur la protection des données (RGPD), uniquement pour répondre à votre demande et réaliser l’examen. Plus d’informations dans notre déclaration de confidentialité.' ),
	),

	'contact_title' => 'Demander un rendez-vous',
	'contact_text'  => 'Remplissez le formulaire et nous vous contacterons pour fixer un moment. Vous pouvez aussi nous appeler.',
	'f_name'        => 'Nom et prénom',
	'f_cc'          => 'Indicatif du pays',
	'f_cc_search'   => 'Rechercher un pays',
	'f_cc_empty'    => 'Aucun pays trouvé',
	'f_email'       => 'E-mail',
	'f_phone'       => 'Téléphone',
	'f_exam'        => 'Examen',
	'f_exam_0'      => 'Choisir',
	'f_exam_x'      => 'Je ne sais pas',
	'f_referral'    => 'Avez-vous une prescription ?',
	'f_referral_y'  => 'Oui',
	'f_referral_n'  => 'Pas encore',
	'f_dentist'     => 'Dentiste ou médecin prescripteur',
	'f_when'        => 'Jour ou heure souhaités',
	'f_when_ph'     => 'p. ex. mardi matin',
	'f_message'     => 'Remarque',
	'f_message_ph'  => 'Souhaitez-vous nous préciser quelque chose ?',
	'f_optional'    => 'facultatif',
	'f_consent'     => 'J’accepte que les données que je communique, y compris des données de santé, soient traitées pour répondre à ma demande.',
	'f_privacy_pre' => 'Plus d’informations dans notre',
	'f_privacy'     => 'déclaration de confidentialité',
	'f_privacy_post' => '.',
	'f_submit'      => 'Envoyer',
	'form_ok'       => 'Merci, nous avons bien reçu votre demande. Nous vous contacterons dès que possible.',
	'form_missing'  => 'Indiquez votre nom, une adresse e-mail ou un numéro de téléphone valide, et cochez la case de consentement.',
	'form_limit'    => 'Trop de demandes ont été envoyées en peu de temps. Réessayez plus tard ou appelez-nous.',
	'form_error'    => 'Votre demande n’a pas pu être envoyée. Réessayez ou appelez-nous.',

	'c_phone'    => 'Téléphone',
	'c_whatsapp' => 'WhatsApp',
	'c_email'    => 'E-mail',
	'c_address'  => 'Adresse',
	'c_hours'    => 'Heures d’ouverture',
	'c_bring'    => 'À apporter',
	'c_bring_v'  => 'Prescription et carte d’identité (eID)',
	'wa_text'    => 'Bonjour, je souhaite prendre rendez-vous pour une radiographie.',

	'footer_disclaimer' => 'Les informations de ce site sont générales et ne remplacent pas l’avis ou l’examen de votre dentiste ou médecin.',
	'footer_company'    => 'Entreprise',
	'footer_kbo'        => 'Numéro d’entreprise',
	'footer_manager'    => 'Dentiste responsable',
	'footer_fanc'       => 'Autorisation AFCN',
	'footer_privacy'    => 'Déclaration de confidentialité',
	'footer_rights'     => 'Tous droits réservés.',

	'privacy_title' => 'Déclaration de confidentialité',
	'privacy_body'  => array(
		'Responsable du traitement : {company}, numéro d’entreprise {kbo}, {address}. Contact : {email}.',
		'Données traitées : votre nom, adresse e-mail, numéro de téléphone, l’examen demandé, l’existence d’une prescription, le nom de votre dentiste ou médecin prescripteur, le moment souhaité et votre remarque. Lors de l’examen s’y ajoutent vos données d’identité, la prescription et les images radiographiques. Il s’agit en partie de données de santé.',
		'Finalités : répondre à votre demande, planifier le rendez-vous, réaliser l’examen, transmettre les images à votre dentiste ou médecin et respecter nos obligations légales.',
		'Bases juridiques : mesures précontractuelles prises à votre demande (art. 6.1.b RGPD), obligations légales (art. 6.1.c RGPD) et, pour les données de santé, votre consentement explicite (art. 9.2.a RGPD) et la prestation de soins de santé (art. 9.2.h RGPD).',
		'Destinataires : votre dentiste ou médecin prescripteur, votre mutualité lorsque c’est nécessaire, les autorités compétentes, ainsi que les services d’hébergement et de communication que nous utilisons. Nous ne vendons aucune donnée.',
		'Conservation : les demandes qui n’aboutissent pas à un examen sont supprimées au plus tard après 12 mois. Les données d’un examen sont conservées selon les délais légaux applicables au dossier patient.',
		'Vos droits : vous pouvez demander l’accès, la rectification, l’effacement, la limitation ou la portabilité de vos données, vous opposer au traitement et retirer votre consentement à tout moment via {email}. Vous pouvez également introduire une plainte auprès de l’Autorité de protection des données (www.autoriteprotectiondonnees.be).',
		'Cookies : ce site ne place pas de cookies de suivi.',
	),
);
