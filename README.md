# PrivateStater for WordPress

Official WordPress plugin for [PrivateStater](https://privatestater.com) — privacy-friendly analytics, Captcha, and feedback widget.

## Features

- **One-click install**: enter your website name and PrivateStater works on public-facing pages.
- **Privacy-friendly analytics**: page views, sessions, and click counts without cookies.
- **Captcha for forms**: protect Contact Form 7, the WordPress comment form, and the login/registration form from bots.
- **Feedback widget**: a floating button visitors can use to send feedback, ratings, or screenshots.

## Requirements

- WordPress 5.8 or newer
- PHP 7.4 or newer
- A PrivateStater account. The plugin connects WordPress to the PrivateStater SaaS; all plugin code is available in this repository.

## Installation

1. Download the latest release ZIP from the [Releases page](https://github.com/gpdir16/privatestater-for-wordpress/releases).
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin** and upload the ZIP.
3. Activate the plugin.
4. Go to **Settings → PrivateStater** and paste your website name from the [PrivateStater dashboard](https://privatestater.com/dashboard/*/*/project/settings).

## Captcha for Contact Form 7

After activating the plugin and Contact Form 7:

1. In the PrivateStater settings page, enable **Contact Form 7 Captcha**.
2. Edit any CF7 form and add the form tag `[privatestater_captcha]`.
3. The form will now require a successful Captcha before submission.

## License

GPL v2 or later — see [LICENSE](LICENSE).

## Support

- Documentation: <https://privatestater.com/docs>
- Email: hello@privatestater.com
- Issues: <https://github.com/gpdir16/privatestater-for-wordpress/issues>
