# Cash App Payment Gateway for WooCommerce

A lightweight, zero-dependency WooCommerce payment gateway plugin that adds Cash App as a manual payment option at checkout. No Square account, no Stripe account, no third-party API required.

Supports both **classic shortcode-based checkout** and the modern **WooCommerce block-based checkout**.

---

## Background

This plugin was built after the most widely available Cash App WooCommerce plugin (by The African Boss) was found to crash sites running WordPress 6.7+ due to a premature `get_plugin_data()` call triggering output before headers were sent. Rather than continue patching a broken plugin, this was written from scratch as a clean, stable alternative.

---

## How It Works

- Customer selects **Cash App** at checkout
- Your **$Cashtag** and **QR code** are displayed with payment instructions
- Order is placed with **On-Hold** status
- You confirm payment in your Cash App, then manually mark the order as **Processing** in WooCommerce

Simple, reliable, no API keys needed.

---

## Features

- ✅ Works with classic and block-based WooCommerce checkout
- ✅ Fully configurable from WooCommerce Settings — no hardcoded values
- ✅ Displays your $Cashtag and QR code image at checkout
- ✅ Custom instructions field
- ✅ Custom on-hold order message
- ✅ No Square, Stripe, or third-party account required
- ✅ Lightweight — two files, no dependencies

---

## Requirements

- WordPress 5.8+
- WooCommerce 6.0+
- PHP 7.4+
- SSL certificate (required for all WooCommerce payment methods)

---

## Installation

1. Download or clone this repository
2. Upload the `cashapp-gateway` folder to `/wp-content/plugins/`
3. Activate the plugin via **Plugins → Installed Plugins** in your WordPress dashboard
4. Go to **WooCommerce → Settings → Payments**
5. Click **Cash App** to configure

---

## Configuration

All settings are managed from **WooCommerce → Settings → Payments → Cash App**:

| Setting | Description |
|---|---|
| Enable/Disable | Toggle the payment method on or off |
| Payment Method Title | The label customers see at checkout (default: "Cash App") |
| Your $Cashtag | Your Cash App $Cashtag (e.g. `$YourName`) |
| QR Code Image URL | URL of your QR code image uploaded to the WordPress media library |
| Additional Instructions | Optional message shown to customers (e.g. "Include your order number in the note") |
| Order On-Hold Message | Internal order note added when an order is placed |

### Getting Your QR Code

1. Go to [goqr.me](https://goqr.me) or [qr-code-generator.com](https://www.qr-code-generator.com)
2. Generate a QR code pointing to `https://cash.app/$YourCashTag`
3. Download the image
4. Upload it to **WordPress → Media Library**
5. Copy the image URL and paste it into the QR Code Image URL setting

---

## File Structure

```
cashapp-gateway/
├── cashapp-gateway.php   # Main plugin file — gateway class, settings, block registration
├── cashapp-block.js      # Block checkout integration script
└── README.md
```

---

## Order Workflow

```
Customer places order → Status: On-Hold
        ↓
You receive Cash App payment
        ↓
You verify payment in Cash App app
        ↓
You update order to Processing in WooCommerce
        ↓
Order fulfilled
```

---

## Why Not Use an Existing Plugin?

The most popular Cash App WooCommerce plugins either:

- **Require a Square merchant account** to process payments via API
- **Crash on WordPress 6.7+** due to calling `get_plugin_data()` at the file level before WordPress is fully loaded, triggering premature output and a cascade of header errors
- **Route through third-party middleware** (e.g. `square.theafricanboss.com`) adding unnecessary dependencies

This plugin does none of those things.

---

## Limitations

- Payment confirmation is **manual** — you must verify payment in your Cash App and update the order status yourself
- Cash App does not offer a public merchant API outside of Square, so full automation is not possible without a Square account
- This plugin is best suited for **low-to-medium volume stores** where manual order confirmation is manageable

---

## License

GPL-2.0+ — see [LICENSE](https://www.gnu.org/licenses/gpl-2.0.html)

---

## Author

**Jake Cannon Studios** — Web development and localized AI tools for small businesses in the Salt Lake City, Utah area.

- Website: [jakecannon.site](https://jakecannon.site)
- GitHub: [@GlitchyHopkins](https://github.com/GlitchyHopkins)
