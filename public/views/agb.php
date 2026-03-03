<?php
/**
 * Bizzeee AGB
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGB | Bizzeee</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            color: #1a1a1a;
            line-height: 1.6;
        }

        .header {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f1c2e 100%);
            padding: 40px 20px;
            text-align: center;
        }

        .header h1 {
            color: white;
            font-size: 32px;
            font-weight: 700;
        }

        .header a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
        }

        .header a:hover {
            color: white;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .content {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        h2 {
            font-size: 20px;
            font-weight: 600;
            margin-top: 32px;
            margin-bottom: 16px;
            color: #1e3a5f;
        }

        h2:first-child {
            margin-top: 0;
        }

        p {
            margin-bottom: 12px;
            color: #444;
        }

        ul {
            margin: 12px 0;
            padding-left: 24px;
            color: #444;
        }

        ul li {
            margin-bottom: 6px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            color: #666;
            font-size: 14px;
        }

        .footer a {
            color: #1e3a5f;
            font-weight: 500;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 24px;
            background: #1e3a5f;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }

        .back-link:hover {
            background: #2d4a6f;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; Zur&uuml;ck zur Startseite</a>
        <h1>Allgemeine Gesch&auml;ftsbedingungen</h1>
    </div>

    <div class="container">
        <div class="content">
            <h2>&sect; 1 Geltungsbereich</h2>
            <p>
                (1) Diese Allgemeinen Gesch&auml;ftsbedingungen (nachfolgend &bdquo;AGB&ldquo;) der Eso-Tec GmbH, Kaschnitzweg 19, 49661 Cloppenburg (nachfolgend &bdquo;Anbieter&ldquo;), gelten f&uuml;r alle Vertr&auml;ge, die ein Kunde (nachfolgend &bdquo;Kunde&ldquo;) mit dem Anbieter &uuml;ber die Website bizzeee.com und zugeh&ouml;rige Dienste abschlie&szlig;t.
            </p>
            <p>
                (2) Der Anbieter bietet physische Produkte mit integrierter NFC- und/oder QR-Code-Technologie sowie zugeh&ouml;rige digitale Dienste und Software-Plattformen an.
            </p>
            <p>
                (3) Die Einbeziehung eigener Bedingungen des Kunden wird zur&uuml;ckgewiesen, sofern nicht etwas anderes vereinbart ist.
            </p>

            <h2>&sect; 2 Vertragsschluss</h2>
            <p>
                (1) Die Darstellung der Produkte und Dienstleistungen auf der Website stellt kein rechtlich bindendes Angebot dar, sondern eine Aufforderung zur Abgabe eines Angebots.
            </p>
            <p>
                (2) Der Kunde gibt durch die Bestellung ein verbindliches Angebot ab. Der Vertrag kommt zustande, wenn der Anbieter die Bestellung per Best&auml;tigungsmail annimmt oder die bestellte Ware ausliefert.
            </p>
            <p>
                (3) Der Vertragstext wird vom Anbieter gespeichert und dem Kunden nach Vertragsschluss per E-Mail zugesandt.
            </p>

            <h2>&sect; 3 Leistungsbeschreibung</h2>
            <p>
                (1) Der Anbieter stellt physische Produkte (z.&nbsp;B. Schl&uuml;sselanh&auml;nger, Visitenkarten, Magnete, Aufkleber, Armb&auml;nder, Hundemarken) mit integrierten NFC-Chips und/oder QR-Codes bereit.
            </p>
            <p>
                (2) Zu jedem physischen Produkt geh&ouml;rt ein digitaler Dienst, &uuml;ber den der Kunde Inhalte verwalten kann (z.&nbsp;B. Kontaktdaten, Fotogalerien, Fanbase-Seiten, Notfallinfos).
            </p>
            <p>
                (3) Zus&auml;tzlich bietet der Anbieter digitale Software-Plattformen an (z.&nbsp;B. Feedback-Systeme, Lead-Plattformen, Beratungsdienstleistungen).
            </p>
            <p>
                (4) Der genaue Leistungsumfang ergibt sich aus der jeweiligen Produktbeschreibung zum Zeitpunkt der Bestellung.
            </p>

            <h2>&sect; 4 Preise und Zahlung</h2>
            <p>
                (1) Alle angegebenen Preise verstehen sich in Euro inklusive der gesetzlichen Mehrwertsteuer, sofern nicht anders angegeben.
            </p>
            <p>
                (2) Versandkosten werden vor Abschluss der Bestellung gesondert ausgewiesen.
            </p>
            <p>
                (3) Die Zahlung erfolgt &uuml;ber die auf der Website angebotenen Zahlungsmethoden. Der Kaufpreis ist sofort bei Bestellung f&auml;llig.
            </p>

            <h2>&sect; 5 Lieferung</h2>
            <p>
                (1) Die Lieferung physischer Produkte erfolgt an die vom Kunden angegebene Lieferadresse.
            </p>
            <p>
                (2) Sofern nicht anders angegeben, betr&auml;gt die Lieferzeit innerhalb Deutschlands 3&ndash;7 Werktage. Internationale Lieferzeiten k&ouml;nnen abweichen.
            </p>
            <p>
                (3) Digitale Dienste und Zugangsdaten werden nach Zahlungseingang per E-Mail bereitgestellt.
            </p>

            <h2>&sect; 6 Nutzung der digitalen Dienste</h2>
            <p>
                (1) Der Kunde erh&auml;lt ein nicht-exklusives, nicht-&uuml;bertragbares Nutzungsrecht an den digitalen Diensten f&uuml;r die Dauer des Vertragsverh&auml;ltnisses.
            </p>
            <p>
                (2) Der Kunde verpflichtet sich, die digitalen Dienste nicht missbr&auml;uchlich zu nutzen und keine rechtswidrigen Inhalte zu ver&ouml;ffentlichen.
            </p>
            <p>
                (3) Der Anbieter beh&auml;lt sich vor, Inhalte zu entfernen, die gegen geltendes Recht oder diese AGB versto&szlig;en.
            </p>

            <h2>&sect; 7 Widerrufsrecht</h2>
            <p>
                (1) Verbraucher haben das Recht, binnen vierzehn Tagen ohne Angabe von Gr&uuml;nden diesen Vertrag zu widerrufen. Die Widerrufsfrist betr&auml;gt vierzehn Tage ab dem Tag, an dem der Kunde oder ein von ihm benannter Dritter die Ware in Besitz genommen hat.
            </p>
            <p>
                (2) Um das Widerrufsrecht auszu&uuml;ben, muss der Kunde den Anbieter (Eso-Tec GmbH, Kaschnitzweg 19, 49661 Cloppenburg, E-Mail: info@bizzeee.com) mittels einer eindeutigen Erkl&auml;rung &uuml;ber den Entschluss, den Vertrag zu widerrufen, informieren.
            </p>
            <p>
                (3) Das Widerrufsrecht erlischt bei Vertr&auml;gen zur Lieferung von digitalen Inhalten, die nicht auf einem k&ouml;rperlichen Datentr&auml;ger geliefert werden, wenn mit der Ausf&uuml;hrung des Vertrags begonnen wurde und der Verbraucher dem ausdr&uuml;cklich zugestimmt hat.
            </p>

            <h2>&sect; 8 Gew&auml;hrleistung und Haftung</h2>
            <p>
                (1) Es gelten die gesetzlichen Gew&auml;hrleistungsrechte.
            </p>
            <p>
                (2) F&uuml;r die digitalen Dienste gew&auml;hrleistet der Anbieter eine Verf&uuml;gbarkeit von 99&nbsp;% im Jahresmittel. Hiervon ausgenommen sind Zeiten geplanter Wartungsarbeiten sowie St&ouml;rungen au&szlig;erhalb des Einflussbereichs des Anbieters.
            </p>
            <p>
                (3) Die Haftung des Anbieters f&uuml;r leicht fahrl&auml;ssige Pflichtverletzungen ist auf wesentliche Vertragspflichten beschr&auml;nkt. Die Haftung f&uuml;r Sch&auml;den aus der Verletzung des Lebens, des K&ouml;rpers oder der Gesundheit bleibt unber&uuml;hrt.
            </p>

            <h2>&sect; 9 Datenschutz</h2>
            <p>
                (1) Der Anbieter verarbeitet personenbezogene Daten des Kunden gem&auml;&szlig; der Datenschutz-Grundverordnung (DSGVO) und dem Bundesdatenschutzgesetz (BDSG).
            </p>
            <p>
                (2) N&auml;here Informationen zur Datenverarbeitung finden sich in unserer <a href="<?php echo esc_url( home_url( '/datenschutz/' ) ); ?>">Datenschutzerkl&auml;rung</a>.
            </p>

            <h2>&sect; 10 Schlussbestimmungen</h2>
            <p>
                (1) Es gilt das Recht der Bundesrepublik Deutschland unter Ausschluss des UN-Kaufrechts.
            </p>
            <p>
                (2) Sofern der Kunde Kaufmann, juristische Person des &ouml;ffentlichen Rechts oder &ouml;ffentlich-rechtliches Sonderverm&ouml;gen ist, ist Gerichtsstand f&uuml;r alle Streitigkeiten aus diesem Vertrag der Gesch&auml;ftssitz des Anbieters.
            </p>
            <p>
                (3) Sollten einzelne Bestimmungen dieser AGB unwirksam sein oder werden, bleibt die Wirksamkeit der &uuml;brigen Bestimmungen unber&uuml;hrt.
            </p>

            <p style="margin-top: 32px; color: #6b7280; font-size: 14px;">
                <em>Stand: <?php echo esc_html( date( 'F Y' ) ); ?></em>
            </p>

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-link">&larr; Zur&uuml;ck zur Startseite</a>
        </div>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Bizzeee | <a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">Impressum</a> | <a href="<?php echo esc_url( home_url( '/datenschutz/' ) ); ?>">Datenschutz</a></p>
    </div>
</body>
</html>
