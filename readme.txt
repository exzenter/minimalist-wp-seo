=== ExzentSEO ===
Contributors: exzent
Tags: seo, redirects, schema, open graph, meta description, title tag, json-ld
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPL-2.0+
License URI: https://www.gnu.org/licenses/gpl-2.0.html

SEO Suite für EXZENT – Redirects, Meta Tags, Title Tags, JSON-LD Schema, Open Graph und mehr.

== Beschreibung ==

ExzentSEO ist ein schlankes, eigenständiges SEO-Plugin ohne externe Abhängigkeiten.
Es bündelt alle SEO-relevanten Funktionen, die zuvor direkt im Theme-Code lagen,
in einem verwaltbaren WordPress-Plugin.

=== Features ===

* 301-Redirects – verwaltbar über das Admin-Menü (kein Code-Edit nötig)
* SEO Title Tag – pro Seite/Beitrag überschreibbar, mit Zeichenzähler
* Meta Description – pro Seite/Beitrag, mit Zeichenzähler und Warnung
* Open Graph Tags – für Facebook, LinkedIn etc.
* Twitter Card Tags
* JSON-LD Schema – global konfigurierbar + pro Seite/Beitrag überschreibbar
* Schema-Typen: Organization, LocalBusiness, WebSite, BreadcrumbList, Service, Article
* SEO-Spalten in der Post/Seiten-Übersicht
* Quick Edit Unterstützung für SEO-Felder
* WordPress Head Cleanup (Generator, RSD, oEmbed etc.)
* Canonical URL Ausgabe

== Installation ==

1. Plugin-Ordner `exzent-seo` in `/wp-content/plugins/` hochladen
2. Plugin im WordPress-Backend unter "Plugins" aktivieren
3. Menüpunkt "ExzentSEO" in der Admin-Navigation aufrufen

== Admin-Menü ==

Nach der Aktivierung erscheint "ExzentSEO" als Top-Level-Menüpunkt in der
WordPress-Administration mit zwei Unterseiten:

=== Redirects ===

Pfad: ExzentSEO → Redirects

Hier werden 301-Weiterleitungen verwaltet. Format: ein Redirect pro Zeile.

  /alter-pfad/ => /neuer-pfad/

Änderungen werden sofort aktiv. Die Standard-Redirects aus der ursprünglichen
functions.php sind vorbelegt und können bearbeitet oder gelöscht werden.

=== Schema Einstellungen ===

Pfad: ExzentSEO → Schema Einstellungen

Globale Konfiguration für alle Schema.org-Ausgaben:

* Organisationsname, URL, Logo
* Adresse (Ort, Bundesland, PLZ, Land)
* Koordinaten (Breitengrad, Längengrad)
* Telefon, Öffnungszeiten, Preisklasse
* Social Media URLs (eine pro Zeile)
* Standard Open Graph Bild (Fallback)
* Twitter Handle

== Seiten- und Beitragsebene ==

In jedem Seiten- und Beitrags-Editor erscheinen folgende Meta-Boxen:

* "📝 SEO Title Tag" – überschreibt den Browser-Titel für diese Seite
* "🔍 SEO Meta Description" – individuelle Meta-Beschreibung
* "JSON-LD Schema" – seitenspezifisches JSON-LD (ohne <script>-Tags einfügen)

== MCP (Model Context Protocol) Integration ==

ExzentSEO stellt eine REST-API bereit, über die KI-Assistenten und
MCP-kompatible Tools die SEO-Daten lesen und schreiben können.

=== Voraussetzungen ===

* WordPress REST API muss erreichbar sein
* Ein gültiger WordPress Application Password oder Auth-Token

=== Verfügbare Endpunkte ===

Basis-URL: https://ihre-domain.de/wp-json/exzent-seo/v1/

---- Redirects ----

GET  /redirects
  Gibt alle konfigurierten Redirects zurück.

  Antwort:
  {
    "/alter-pfad/": "/neuer-pfad/",
    ...
  }

POST /redirects
  Ersetzt die gesamte Redirect-Liste.

  Body (JSON):
  {
    "/alter-pfad/": "/neuer-pfad/"
  }

  Erfordert: manage_options Berechtigung

---- Schema-Einstellungen ----

GET  /schema-settings
  Gibt alle globalen Schema-Einstellungen zurück.

  Antwort:
  {
    "org_name": "EXZENT",
    "org_url": "https://exzent.de/",
    "org_logo": "https://...",
    "org_description": "...",
    "org_telephone": "+49...",
    "org_price_range": "€€€",
    "org_hours": "Mo-Fr 10:00-22:00",
    "org_address_locality": "Würzburg",
    "org_address_region": "Bayern",
    "org_postal_code": "97082",
    "org_country": "DE",
    "org_lat": "49.7913",
    "org_lng": "9.9534",
    "org_social": ["https://..."],
    "og_default_image": "https://...",
    "twitter_handle": "@exzent"
  }

POST /schema-settings
  Aktualisiert einzelne oder alle Schema-Einstellungen.

  Body (JSON, alle Felder optional):
  {
    "org_name": "EXZENT",
    "org_telephone": "+49 931 ...",
    ...
  }

  Erfordert: manage_options Berechtigung

---- SEO-Felder pro Seite/Beitrag ----

GET  /post/{id}/seo
  Gibt die SEO-Metadaten eines einzelnen Beitrags/Seite zurück.

  Antwort:
  {
    "id": 42,
    "title": "Seitentitel",
    "custom_title": "SEO Title Tag",
    "meta_description": "Meta Description Text",
    "json_ld_schema": "{...}",
    "permalink": "https://..."
  }

POST /post/{id}/seo
  Aktualisiert SEO-Felder eines Beitrags/Seite.

  Body (JSON, alle Felder optional):
  {
    "custom_title": "Neuer SEO Title",
    "meta_description": "Neue Meta Description",
    "json_ld_schema": "{\"@context\":\"https://schema.org\",...}"
  }

  Erfordert: edit_post Berechtigung für den jeweiligen Beitrag

=== Authentifizierung ===

Alle schreibenden Endpunkte (POST) erfordern Authentifizierung.
Empfohlen: WordPress Application Passwords (seit WP 5.6).

  Authorization: Basic base64(username:application_password)

Beispiel mit curl:

  curl -X POST https://ihre-domain.de/wp-json/exzent-seo/v1/redirects \
    -H "Authorization: Basic <base64-token>" \
    -H "Content-Type: application/json" \
    -d '{"/alter-pfad/": "/neuer-pfad/"}'

=== MCP Server Konfiguration (Beispiel) ===

Für die Nutzung mit einem MCP-kompatiblen KI-Tool (z.B. Claude Desktop,
Cursor, Kiro) kann folgender MCP-Server-Eintrag verwendet werden:

  {
    "mcpServers": {
      "exzent-seo": {
        "command": "npx",
        "args": ["-y", "@modelcontextprotocol/server-fetch"],
        "env": {
          "BASE_URL": "https://ihre-domain.de/wp-json/exzent-seo/v1",
          "AUTH_HEADER": "Basic <base64-token>"
        }
      }
    }
  }

Alternativ kann ein eigener MCP-Wrapper die Endpunkte als Tools exponieren,
z.B. mit folgenden Tool-Definitionen:

  Tool: get_redirects
    → GET /redirects

  Tool: set_redirects
    → POST /redirects
    Parameter: redirects (object)

  Tool: get_schema_settings
    → GET /schema-settings

  Tool: update_schema_settings
    → POST /schema-settings
    Parameter: settings (object)

  Tool: get_post_seo
    → GET /post/{id}/seo
    Parameter: id (integer)

  Tool: update_post_seo
    → POST /post/{id}/seo
    Parameter: id (integer), custom_title, meta_description, json_ld_schema

== Changelog ==

= 1.0.0 =
* Initiale Version – Migration aus functions.php
* Admin-Menü mit Redirects und Schema-Einstellungen
* REST API für MCP-Integration

== Häufige Fragen ==

= Kann ich das Plugin zusammen mit Yoast SEO oder RankMath verwenden? =

Nicht empfohlen. ExzentSEO gibt eigene Meta-Tags, Title-Tags und Schema-Daten aus.
Bei gleichzeitiger Nutzung anderer SEO-Plugins kommt es zu doppelten Tags.

= Werden die Redirects sofort aktiv? =

Ja. Nach dem Speichern im Admin-Menü greifen die Redirects beim nächsten
Seitenaufruf sofort.

= Was passiert mit den alten Daten aus der functions.php? =

Die Meta-Felder (_custom_title, _meta_description, json_ld_schema) verwenden
dieselben Post-Meta-Keys wie die ursprüngliche functions.php. Bestehende Daten
bleiben erhalten.
