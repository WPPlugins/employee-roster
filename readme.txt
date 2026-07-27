=== EmpRoster ===
Contributors: thealiflab
Tags: employee management, leave management, attendance, schedule, roster
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.8.16
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Self-hosted staff rostering and shift scheduling for WordPress. No per-user fees. Your data, your server.

== Description ==

EmpRoster is a self-hosted WordPress plugin for managing staff schedules. Everything is stored in your own database — no external APIs, no SaaS dependencies, no per-seat pricing.

Core features:

* Visual weekly and monthly roster views
* Shift creation with direct assignment or open-slot mode
* Clock in / clock out attendance with break tracking
* Leave requests with manager approval workflow
* Weekly availability management per employee
* Shift swap requests between employees
* Payroll calculations with optional tax
* Daily labour budget tracking
* Email notifications for key events
* Frontend employee portal via shortcodes
* Profile Mode to restrict employee WordPress logins

== Installation ==

1. Upload the plugin folder to /wp-content/plugins/
2. Activate via Plugins > Installed Plugins
3. Navigate to EmpRoster > Settings to configure
4. Assign the Roster Manager role to your scheduling staff

== Screenshots ==

1. Weekly roster view showing staff schedules across the week
2. Shift creation modal with employee assignment and availability hints
3. Employee clock in/out interface with break tracking
4. Leave request approval workflow for managers
5. Timesheet summary with payroll calculations
6. EmpRoster Settings panel view of various options

== Changelog ==

= 2.8.16 =
* Your Brand Colour setting now applies across the whole plugin instead of just the main buttons and links. Set it once under EmpRoster > Settings and it flows through every screen.
* The "today" highlight in the shift calendar, the weekly roster and the daily budget row now use your brand colour — the day cell, its top accent bar, the highlighted date circle and the TODAY label.
* Button hover glows, input focus rings and toggle focus outlines now tint to your brand colour rather than staying blue.
* Soft blue panel borders, the availability panel and the setup wizard rows now follow your brand colour.
* The printed roster PDF and the public roster shortcode now match your brand colour too. Both render outside the main app, so they previously stayed blue no matter what you set.
* Shifts and locations you have not given a colour to now fall back to your brand colour instead of the default blue. Colours you picked yourself are unchanged.

= 2.8.12 =
* Any pay rates you already entered stay stored against each staff record, untouched. Nothing is erased, reset, or zeroed, and the figures reappear exactly as they were if the site later moves to a product that includes payroll.
* Fixed: A staff record could still accept a pay-rate value sent directly to the server even though no screen offered the field. That write is no longer performed here.


== Frequently Asked Questions ==

= Do I need to pay monthly? =

No. EmpRoster uses annual licences, not subscriptions. One payment per year.

= Is my data stored on your servers? =

No. All data stays on your WordPress server. The plugin has no SaaS dependency.

= Can employees access without logging into WordPress admin? =

Yes. Five frontend shortcode pages let employees view shifts, clock in/out, submit leave, and set availability without accessing WP Admin. Profile Mode can block employee logins entirely.
