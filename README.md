# DokuWiki plugin "html5sandbox": HTML5 Sandbox

Refere to (https://www.dokuwiki.org/plugin:html5sandbox) for detailed information.

Securely embeds **HTML5 content** (e.g. animations) and **SCORM packages** in wiki pages.

- **Secure:** Content is served from a separate subdomain (e.g. `ac.example.com`) and runs in a sandbox. Its JavaScript cannot reach wiki cookies or wiki pages.
- **Flexible:** embedded in the page, as a button, or as a preview card that opens the content in a new window.
- **Display only:** results, scores and learning time are never stored.

## Embedding

**Embedded in the page**
```
{{html5>insertionsort}}                     default height (600px)
{{html5>insertionsort 500}}                 height 500px (also 70vh, 40em …)
{{html5>insertionsort 500|Insertion Sort}}  custom title (for screen readers)
```

**In a new window**
```
{{html5>insertionsort window}}
    just a button "Open Insertion Sort ↗"

{{html5>insertionsort window|Insertion Sort|Animation of the insert step}}
    button with a short description next to it

{{html5>insertionsort preview|Insertion Sort|Each element is inserted into the sorted part.}}
    small preview with title, description and an "Open ↗" button
```

Structure: `{{html5>ID options|Title|Description}}`. Title and description are optional. Without a title, the plugin uses the content's own title (from `<title>` or the SCORM manifest).

The preview is a scaled-down, non-interactive view of the content, without sound and without pop-ups. Clicking it also opens the content in a new window.

**SCORM packages only:** `resume` / `noresume` allows or forbids resuming in the browser.

The older syntax `{{scorm>…}}` keeps working.

## Supported ZIP files

| ZIP contents | What the plugin does |
|---|---|
| HTML5 with `index.html` (also inside a single folder) | shows `index.html` |
| HTML5 without `index.html`, but exactly one `.html` file | shows that file |
| any ZIP file + **start file** field | shows exactly that file, e.g. an animation inside a SCORM package |
| SCORM package (`imsmanifest.xml`), start file empty | shows the whole package with a SCORM API that stores nothing |

## Installation

1. **Subdomain** `ac.example.com` (ac = additional content): point it to the server with a DNS A record (not a redirect!) and set up a web server without PHP. Templates for Apache, nginx and Docker are described on the plugin site on dokuwiki.org: [https://www.dokuwiki.org/plugin:html5sandbox]
(https://www.dokuwiki.org/plugin:html5sandbox)
2. **Content directory:** create it, e.g. `/var/www/additional_content`, owned by `www-data`.
3. **Plugin:** copy the folder `html5sandbox` to `lib/plugins/html5sandbox/`.
4. **PHP limits:** raise `upload_max_filesize`, `post_max_size` and `max_execution_time`.
5. **Admin → Configuration → html5sandbox:**

| Setting | Example |
|---|---|
| `contentdir` | `/var/www/additional_content` |
| `contenturl` | `https://ac.example.com/` |
| `embedorigins` | empty (= the wiki's address) or e.g. `https://wiki.example.com https://test.example.com` |

6. **Admin → HTML5 Sandbox:** everything under "Setup" should be green.


## Security

- Separate subdomain: the browser isolates the content from the wiki (same-origin policy).
- No PHP runs on the subdomain. Via `frame-ancestors`, only the wiki may embed the content.
- Embedded content runs with `sandbox` and cannot navigate the wiki page away. The preview may only run scripts.
- When opened in a new window (`rel="noopener"`), the content has no access to the wiki page that opened it.
- Extraction skips paths with `..`, absolute paths, hidden files, `__MACOSX` and script files (`.php`, also `x.php.jpg`, …). The real size is measured while extracting, which protects against ZIP bombs.

## Third-party software

- **scorm-again** (SCORM 1.2/2004 runtime, tested with 3.0.4), MIT license, Copyright (c) 2020 Jonathan Putney – <https://github.com/jcputney/scorm-again>. The license text is in `vendor/scorm-again/LICENSE`; it is also published next to the library on the content subdomain (`_lib/scorm-again-LICENSE.txt`).  The library files themselves are shipped in this ZIP; if there ist any newer version, you can replace them in `vendor/scorm-again/` yourself. Current version is 3.0.4: [https://cdn.jsdelivr.net/npm/scorm-again@3.0.4/dist/]
