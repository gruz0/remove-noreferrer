# Remove Noreferrer

[![Version](https://img.shields.io/wordpress/plugin/v/remove-noreferrer?label=version)](https://wordpress.org/plugins/remove-noreferrer/)
[![Active installs](https://img.shields.io/wordpress/plugin/installs/remove-noreferrer)](https://wordpress.org/plugins/remove-noreferrer/)
[![Rating](https://img.shields.io/wordpress/plugin/rating/remove-noreferrer)](https://wordpress.org/support/plugin/remove-noreferrer/reviews/)
[![Tested WordPress version](https://img.shields.io/wordpress/plugin/tested/remove-noreferrer)](https://wordpress.org/plugins/remove-noreferrer/)
[![Tests](https://github.com/gruz0/remove-noreferrer/actions/workflows/tests.yml/badge.svg?branch=master)](https://github.com/gruz0/remove-noreferrer/actions/workflows/tests.yml)

A WordPress plugin that removes `noreferrer` from the links on your site, so the sites you link to can see that the visitor came from you.

```html
<!-- Before -->
<a href="https://example.com" target="_blank" rel="noopener noreferrer nofollow">Example</a>

<!-- After -->
<a href="https://example.com" target="_blank" rel="noopener nofollow">Example</a>
```

## Why you may need it

`noreferrer` tells the browser not to say which site a visitor came from. In the other site's analytics, your visitors then look like direct traffic. That can matter for affiliate programs, partners and sponsors.

You may have such links even if you never added them. WordPress put `noreferrer` on links that open in a new tab until version 5.6, and the File block still does it today.

## Install

1. In your WordPress dashboard, open **Plugins > Add New** and search for **Remove Noreferrer**. You can also download it from [WordPress.org](https://wordpress.org/plugins/remove-noreferrer/).
2. Install and activate the plugin.
3. Open **Settings > Remove Noreferrer** and choose where it should work.

**The plugin changes nothing until you finish step 3.**

![Plugin settings](.wordpress-org/screenshot-3.png)

## Where it works

| Setting | What it covers |
| --- | --- |
| Post | Single posts |
| Posts Page | The page that lists your latest posts |
| Single Page | Pages |
| Comments | Links in comments |
| Text, Custom HTML, Block | Widgets of these types |

It doesn't cover category and tag pages, [navigation menus](https://github.com/gruz0/remove-noreferrer/issues/25), or links that your theme adds outside the content.

## Questions

**Does it change my posts?**
No. Links are cleaned while the page is being built, and the database stays as it is. Turn the plugin off, and the original links are back.

**Does it remove `nofollow`, `noopener` or `sponsored`?**
No. Only `noreferrer` is removed. If nothing else is left in `rel`, the empty attribute is removed too.

**I still see `noreferrer`. What should I check?**
First, check that the right boxes are ticked in the settings. Then clear your page cache, because it may still hold the old version of the page.

**Will the other site always see where the visitor came from?**
Not always. A `Referrer-Policy` on your site, a browser setting or an extension can still hide it.

## Requirements

WordPress 6.2 and PHP 7.4, or newer. Automated tests cover WordPress 6.2 and the latest version, on PHP 7.4 to 8.6.

## Ideas and help

Something is broken, or a feature is missing? [Open an issue](https://github.com/gruz0/remove-noreferrer/issues/new) and describe your case. An example of a link that isn't handled correctly helps the most. You can also write to [hi@alexkadyrov.com](mailto:hi@alexkadyrov.com).

These ideas are open, and pull requests are welcome:

- [Clean links in navigation menus](https://github.com/gruz0/remove-noreferrer/issues/25)
- [Remove `noreferrer` when a post is saved](https://github.com/gruz0/remove-noreferrer/issues/4)
- [Open the settings after activation](https://github.com/gruz0/remove-noreferrer/issues/51)
- [Test the plugin on multisite](https://github.com/gruz0/remove-noreferrer/issues/54)

[CONTRIBUTING.md](CONTRIBUTING.md) explains how to take part, and [DEVELOPMENT.md](DEVELOPMENT.md) shows how to run the plugin and its tests on your computer.

## Author

Made by [Alex Kadyrov](https://alexkadyrov.com). I also maintain [Widget to Display Posts from Current Category](https://github.com/gruz0/widget-to-display-posts-from-current-category).

If the plugin is useful to you, [leave a review](https://wordpress.org/support/plugin/remove-noreferrer/reviews/) or [buy me a coffee](https://buymeacoffee.com/gruz0).

## License

[GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html)
