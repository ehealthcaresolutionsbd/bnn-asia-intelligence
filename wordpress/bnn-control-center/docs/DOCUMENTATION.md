# BNN Control Center v2 — Documentation

Version 2.0.0 · Author: Akash IT Ltd · Text domain: `bnn-cc`

## What changed from v1 — and why

v1 built a **separate** panel at `/admin` with its own forms. That was the cause
of the "data properly dhukche na" problem: it had to re-implement every editor,
meta box and taxonomy box that WordPress and your five BNN plugins already
provide — so anything it didn't re-implement simply didn't save.

v2 flips the approach: **keep WordPress, change its face.**

The panel *is* the real WordPress admin, skinned. That means:

- every editor works exactly as before (Gutenberg, classic, Elementor);
- **add / edit / remove** works everywhere, including country selection on
  Country News, urgency on Press Releases, scores on Asia Ranking, jobs, etc.;
- every plugin you install appears automatically — nothing to re-code;
- **role-based access is WordPress' own** — capabilities decide who sees what;
- data always saves, because WordPress is the one saving it.

What's removed is only the *appearance*: no toolbar at the top, no WordPress
logo, no "Howdy", no version string, no WordPress news widgets, WordPress' menu
names replaced with plain ones (Articles, Media Library, People, Extensions…),
and the whole admin recoloured into the dark-sidebar BNN look you liked.

## Installation

Requires pretty permalinks (Settings → Permalinks → anything except "Plain").

1. **Delete/deactivate the old v1 plugin** if it's still installed.
2. Upload the `bnn-control-center` folder to `wp-content/plugins/` and activate.
3. Visit `https://bnnasia.org/admin` and sign in.
4. Brand it under **Settings → Control Center**.

## Branding (Settings → Control Center)

| Option | What it does |
|---|---|
| Panel name | Text under the logo and in the browser tab ("Control Center") |
| Brand text | Two-part wordmark used when no logo is set, e.g. **BNN** + **ASIA** |
| Brand colour | Buttons, active menu item, accents (default `#d71920`) |
| Logo URL | Optional image; replaces the brand text |
| Footer text | Optional; replaces the admin footer line |
| Client menus | Hide Appearance / Extensions / Tools / Settings from non-administrators |

## How access works

Activation grants a `bnn_cc_access` capability to Administrator, Editor and
Author, and creates a **BNN Editor** role (an Editor with panel access, no site
settings). Assign clients the BNN Editor role — they get the full content
experience but not the technical menus. Administrators keep everything.

Because this is WordPress' own permission system, anything you already
configured (or add later, per plugin) keeps applying.

## The panel address

`/admin` is the front door: signed out → branded sign-in; signed in → the
skinned admin. `wp-login.php` still exists as a fallback for developers and is
branded too. To move the panel, add to `wp-config.php`:

```php
define( 'BNN_CC_BASE', 'portal' );
```

then re-save Permalinks.

## White-labelling — honest limits

The plugin removes the generator/version tags, RSD/WLW links and the REST
discovery header, blocks `?author=N` enumeration and the public REST users
endpoint, and de-brands all admin chrome. To a normal client this reads as a
bespoke application.

**It is not forensic invisibility.** Asset paths still contain `/wp-content/`,
`/wp-json` still answers, and cookies are still WordPress cookies. A determined
technical person inspecting the network tab can identify the platform. That is
an unavoidable consequence of keeping WordPress underneath — which is exactly
what makes everything work reliably. Set expectations accordingly.

## Customisation for developers

- `bnn_cc_menu_labels` — filter the map of menu slug → label.
- `bnn_cc_client_hidden_menus` — filter which menus clients don't see.
- `bnn_cc_base` — filter the panel URL segment.
- Colours are CSS custom properties (`--bnncc-red`, `--bnncc-side`, …) printed
  inline from Settings, so a child stylesheet can override anything.

## Notes

- Uninstalling removes the capability, the BNN Editor role and settings. **No
  content is touched** — it all lives in WordPress' own tables.
- The BNN Membership plugin's screens (Members, Documents, Categories, Coupons)
  appear inside this panel automatically, already skinned.
