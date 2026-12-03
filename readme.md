# Purpose
- create the static html pages by the scripts folder command line, and thats any changes required, will be change in scripts folder and we will run the command line to generate the static pages html....

## Shared PHP layout

For each page in `scripts/`, load `functions/helper.php`, set `$pageTitle` and `$pageDescription`, then include `common/header.php`. Put page-specific content in a `<main id="main-content">` element and include `common/footer.php` after it. Set `$pageScripts` to asset paths such as `assets/js/page.js` when that page needs extra JavaScript; the footer loads those files after the shared `assets/js/site.js`.

Site-wide contact details, navigation, and `base_url` are in `scripts/functions/config.php`. Set `base_url` to the full site URL, including an optional public path (for example `https://courierdunia.in` or `https://courierdunia.in/loans`). Source styles and scripts live in `scripts/assets/`.

Page-specific navigation is configured once in `scripts/functions/config.php`. Add new entries there with `path` and `label`; `mobile_label` is optional.

## Generate static pages

From `test/scripts/`, run:

```sh
php functions/run.php
```

The command renders each top-level PHP page in `scripts/` to a matching `.html` file in `scripts/output/` (for example, `index.php` to `scripts/output/index.html` and `about.php` to `scripts/output/about.html`). It creates the output directory if needed, clears its contents before each successful build, and copies `scripts/assets/` to `scripts/output/assets/`.


