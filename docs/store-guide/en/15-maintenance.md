# 15. Maintenance

[Contents](README.md)

## 15.1 WooCommerce status

**WooCommerce → Status** has: **System status** (facts about the site, useful for a developer), **Tools**, **Logs** and **Scheduled Actions**. Looking is safe. Do not run anything under **Tools** unless a developer asks; some actions delete data.

## 15.2 Scheduled actions

The store does things later: cancels unpaid orders, sends some emails, starts and ends sales. **WooCommerce → Status → Scheduled Actions** shows them. A few pending entries are normal. Many **Failed**, or old **Pending** ones past their time, means something is wrong: tell a developer.

The server timer that runs these on the minute is **not active yet** on either site, so timed actions can be late or not run at all, especially on staging.

## 15.3 Logs

**WooCommerce → Status → Logs** records errors. The store's own entries are under the source `cigarholic`; the payment add-ons have their own. Logs can contain customer details: send them only to a developer, privately.

## 15.4 Updates

Developers update WordPress, WooCommerce and the add-ons in a new release: they test on staging, then the owner approves it for the live site. **Never update from the Plugins or Updates screens**, and do not install or remove plugins. A shop manager cannot; an administrator should not.

## 15.5 Backups

Developers and the owner look after backups. A copy of the database is taken automatically before each release. The regular off-site backup is **not active yet**. So before any large change, export your products (3.6), and if something is lost or wrong, stop, do not try to repair it by hand, and tell the owner immediately, noting the time.

## 15.6 If the site is down

1. Check from another device and network.
2. Note the time and what you see.
3. Tell the owner and a developer. Automatic monitoring is **not active yet**, so do not assume they know.

## 15.7 Accounts and access

Each person has their own account with the lowest role that does the job. When someone leaves, ask an administrator to remove their account the same day.
