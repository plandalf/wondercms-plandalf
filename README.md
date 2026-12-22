# Plandalf for WonderCMS

Add a Buy button, an inline Checkout or a Deadline timer. Sellers need a Plandalf account. Free for your first $2k in sales.

## Install

In Settings > Plugins, paste this address into Custom module, click Add, then click Install on the Plandalf card.

```
https://raw.githubusercontent.com/plandalf/wondercms-plandalf/main/wcms-modules.json
```

Or download [wondercms-plandalf-1.0.0.zip](https://github.com/plandalf/wondercms-plandalf/releases/download/v1.0.0/wondercms-plandalf-1.0.0.zip) and extract the wondercms-plandalf folder into plugins. Open Settings > Plugins and choose Plandalf settings at the top. Tested with WonderCMS 3.7.2 and PHP 8.4.19.

## Use

Paste one shortcode per paragraph in the editor or Markdown. Replace course with a Checkout link or slug. A link uses its last path segment. Replace launch with your timer slug.

```
[plandalf-checkout link="course" label="Join for $249" frame="modal" size="standard" align="left" class="button" timer="" mode=""]

[plandalf-embed link="course" mode=""]

[plandalf-timer timer="launch" frame="inline"]
```

See settings for all choices. Deadline timers need your shop's own Plandalf host. Mode defaults to Live. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

The visitor's browser loads https://admin.plandalf.dev/js/plandalf-sdk.js asynchronously once on pages with elements, or on every public page if selected. Your configured shop host replaces admin.plandalf.dev. No server requests or API keys. See [content security policy](https://plandalf.com/docs/help/troubleshooting#csp).

Validation checks syntax only. Verify the destination before publishing. The signed-in editor keeps the shortcode source editable and shows validation messages below the content. Sign out to see the result. Remove shortcodes before deactivation to avoid displaying them as text.

Run `php tests/run.php` from the source repository. MIT licence.
