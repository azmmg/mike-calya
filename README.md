**mike-calya** is an archive of  Michael Glünz's 2017 personal website, presenting a German-language profile, book reviews, photography, music, digital culture, travel writing, and archival texts. The public entry point is `index.html`, with the German site organized under `de/`.

The files archived here have been deleted from or replaced on the server on Sunday, November 29, 2026

### Stack

- **Languages:** HTML, CSS, JavaScript, and PHP
- **Framework / runtime:** Static HTML with PHP includes and jQuery-enhanced pages
- **Notable libraries:** YAML CSS Framework, jQuery, HTML5 Shim
- **Other assets:** Local photographs and legacy inline content fragments

## How it's organized

```text
index.html          German/English language landing page
de/
  index.html        Main German homepage
  buecher.html      Books and reading recommendations
  besprechungen.php Dynamic book-review catalogue
  antiquarisch.php  Antique-book catalogue
  archiv.php        Archive of older personal texts
  profil.html       Personal profile
  foto.html         Photography
  musik.html        Music
  digitalia.html    Digital culture and technology
  Kriegsliteratur.html
                    War literature collection
  postmoderne_romane.html
                    Postmodern novels reading list
  includes/         PHP data, article text, and reusable include fragments
```

**How it fits together:** `index.html` links to `de/index.html`, from where navigation leads to the site's HTML and PHP pages. The PHP catalogue pages configure a title collection in `besprechungen.php`, `archiv.php`, or `antiquarisch.php`, then load shared metadata and routing from `includes/archive_head.inc`. `includes/docselect.inc` reads the selected entry and combines it with matching `.inc` fragments.

## How to run it

The static pages work through any local web server. PHP is only required for the catalogue and redirect pages:

```bash
git clone https://github.com/azmmg/mike-calya.git
cd mike-calya

php -S localhost:8000
```

Open:

```text
http://localhost:8000/
http://localhost:8000/de/besprechungen.php?titel=wolfhall
```
