<?php
/**
 * Bizzeee Datenschutzerklärung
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
    <title>Datenschutzerklärung | Bizzeee</title>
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

        h3 {
            font-size: 16px;
            font-weight: 600;
            margin-top: 24px;
            margin-bottom: 12px;
            color: #333;
        }

        p, li {
            margin-bottom: 12px;
            color: #444;
        }

        ul {
            margin-left: 24px;
            margin-bottom: 16px;
        }

        .contact-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 24px;
            margin: 20px 0;
        }

        .contact-info p {
            margin-bottom: 8px;
        }

        .contact-info strong {
            color: #1e3a5f;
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

        .last-updated {
            font-size: 14px;
            color: #666;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; Zurück zur Startseite</a>
        <h1>Datenschutzerklärung</h1>
    </div>

    <div class="container">
        <div class="content">
            <p class="last-updated">Stand: Januar 2026</p>

            <h2>1. Datenschutz auf einen Blick</h2>

            <h3>Allgemeine Hinweise</h3>
            <p>
                Die folgenden Hinweise geben einen einfachen Überblick darüber, was mit Ihren
                personenbezogenen Daten passiert, wenn Sie diese Website besuchen. Personenbezogene
                Daten sind alle Daten, mit denen Sie persönlich identifiziert werden können.
            </p>

            <h3>Datenerfassung auf dieser Website</h3>
            <p><strong>Wer ist verantwortlich für die Datenerfassung auf dieser Website?</strong></p>
            <p>
                Die Datenverarbeitung auf dieser Website erfolgt durch den Websitebetreiber.
                Dessen Kontaktdaten können Sie dem Impressum dieser Website entnehmen.
            </p>

            <h2>2. Verantwortliche Stelle</h2>

            <div class="contact-info">
                <p><strong>Eso-Tec GmbH</strong></p>
                <p>Bizzeee.com ist eine Marke der Eso-Tec GmbH</p>
                <p>Kaschnitzweg 19</p>
                <p>49661 Cloppenburg</p>
                <p>Deutschland</p>
                <p><strong>Telefon:</strong> +49 4471 9005789</p>
                <p><strong>E-Mail:</strong> <a href="mailto:info@bizzeee.com">info@bizzeee.com</a></p>
            </div>

            <h2>3. Erfassung von Daten</h2>

            <h3>Server-Log-Dateien</h3>
            <p>
                Der Provider der Seiten erhebt und speichert automatisch Informationen in
                sogenannten Server-Log-Dateien, die Ihr Browser automatisch an uns übermittelt. Dies sind:
            </p>
            <ul>
                <li>Browsertyp und Browserversion</li>
                <li>Verwendetes Betriebssystem</li>
                <li>Referrer URL</li>
                <li>Hostname des zugreifenden Rechners</li>
                <li>Uhrzeit der Serveranfrage</li>
                <li>IP-Adresse</li>
            </ul>
            <p>
                Eine Zusammenführung dieser Daten mit anderen Datenquellen wird nicht vorgenommen.
                Die Erfassung dieser Daten erfolgt auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO.
            </p>

            <h3>Cookies</h3>
            <p>
                Unsere Website verwendet Cookies. Das sind kleine Textdateien, die Ihr Webbrowser
                auf Ihrem Endgerät speichert. Cookies helfen uns dabei, unser Angebot
                nutzerfreundlicher, effektiver und sicherer zu machen.
            </p>
            <p>
                Einige Cookies sind "Session-Cookies". Solche Cookies werden nach Ende Ihrer
                Browser-Sitzung von selbst gelöscht. Hingegen bleiben andere Cookies auf Ihrem
                Endgerät bestehen, bis Sie diese selbst löschen.
            </p>

            <h2>4. Unsere Dienste</h2>

            <h3>Finderly (Lost & Found Service)</h3>
            <p>
                Bei Nutzung unseres Finderly-Services werden folgende Daten verarbeitet:
            </p>
            <ul>
                <li>Kontaktdaten (E-Mail, Telefon) für die Finder-Benachrichtigung</li>
                <li>Standortdaten des Fundes (optional)</li>
                <li>Status-Informationen zum verlorenen Gegenstand</li>
            </ul>
            <p>
                Diese Daten werden ausschließlich für die Wiederfindung Ihres Gegenstands verwendet
                und auf Wunsch gelöscht.
            </p>

            <h3>Bizcard (Digitale Visitenkarten)</h3>
            <p>
                Bei Nutzung unseres Bizcard-Services werden folgende Daten verarbeitet:
            </p>
            <ul>
                <li>Kontaktdaten (Name, Firma, E-Mail, Telefon, Adresse)</li>
                <li>Social-Media-Links</li>
                <li>Profilbild (optional)</li>
                <li>Zugriffs-Statistiken (Anzahl der Scans)</li>
            </ul>
            <p>
                Sie haben jederzeit die Möglichkeit, Ihre Daten zu ändern oder Ihr Profil zu löschen.
            </p>

            <h3>Notfallpass (SOS-Karte)</h3>
            <p>
                Bei Nutzung unseres Notfallpass-Services werden besonders sensible
                Gesundheitsdaten verarbeitet:
            </p>
            <ul>
                <li>Persönliche Daten (Name, Geburtsdatum)</li>
                <li>Medizinische Informationen (Blutgruppe, Allergien, Medikamente, Vorerkrankungen)</li>
                <li>Notfallkontakte</li>
                <li>Versicherungsdaten</li>
                <li>Arzt- und Krankenhausdaten</li>
            </ul>
            <p>
                <strong>Wichtig:</strong> Diese sensiblen Gesundheitsdaten werden nur mit Ihrer
                ausdrücklichen Einwilligung gespeichert (Art. 9 Abs. 2 lit. a DSGVO). Der Zugriff
                auf Ihre Notfallkarte ist nur über den direkten Link möglich. Die Bearbeitung
                Ihrer Daten ist durch einen von Ihnen festgelegten PIN geschützt.
            </p>

            <h2>5. Ihre Rechte</h2>

            <p>Sie haben jederzeit das Recht:</p>
            <ul>
                <li><strong>Auskunft</strong> über Ihre bei uns gespeicherten personenbezogenen Daten zu erhalten (Art. 15 DSGVO)</li>
                <li><strong>Berichtigung</strong> unrichtiger personenbezogener Daten zu verlangen (Art. 16 DSGVO)</li>
                <li><strong>Löschung</strong> Ihrer bei uns gespeicherten Daten zu verlangen (Art. 17 DSGVO)</li>
                <li><strong>Einschränkung</strong> der Verarbeitung Ihrer Daten zu verlangen (Art. 18 DSGVO)</li>
                <li><strong>Datenübertragbarkeit</strong> Ihrer Daten zu verlangen (Art. 20 DSGVO)</li>
                <li>Der Verarbeitung zu <strong>widersprechen</strong> (Art. 21 DSGVO)</li>
            </ul>
            <p>
                Wenn Sie glauben, dass die Verarbeitung Ihrer Daten gegen das Datenschutzrecht verstößt,
                haben Sie das Recht, sich bei einer Aufsichtsbehörde zu beschweren.
            </p>

            <h2>6. Datensicherheit</h2>
            <p>
                Diese Seite nutzt aus Sicherheitsgründen und zum Schutz der Übertragung
                vertraulicher Inhalte eine SSL- bzw. TLS-Verschlüsselung. Eine verschlüsselte
                Verbindung erkennen Sie daran, dass die Adresszeile des Browsers von "http://"
                auf "https://" wechselt und an dem Schloss-Symbol in Ihrer Browserzeile.
            </p>

            <h2>7. Speicherdauer</h2>
            <p>
                Wir speichern Ihre personenbezogenen Daten nur so lange, wie dies für die
                Erfüllung des jeweiligen Zwecks erforderlich ist oder wie es gesetzliche
                Aufbewahrungsfristen vorsehen. Nach Ablauf der Aufbewahrungsfrist werden
                die Daten routinemäßig gelöscht.
            </p>

            <h2>8. Änderung dieser Datenschutzerklärung</h2>
            <p>
                Wir behalten uns vor, diese Datenschutzerklärung anzupassen, damit sie stets
                den aktuellen rechtlichen Anforderungen entspricht oder um Änderungen unserer
                Leistungen umzusetzen. Für Ihren erneuten Besuch gilt dann die neue
                Datenschutzerklärung.
            </p>

            <h2>9. Fragen zum Datenschutz</h2>
            <p>
                Wenn Sie Fragen zum Datenschutz haben, schreiben Sie uns bitte eine E-Mail
                an <a href="mailto:info@bizzeee.com">info@bizzeee.com</a>.
            </p>

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-link">&larr; Zurück zur Startseite</a>
        </div>
    </div>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Bizzeee | <a href="<?php echo esc_url( home_url( '/impressum' ) ); ?>">Impressum</a></p>
    </div>
</body>
</html>
