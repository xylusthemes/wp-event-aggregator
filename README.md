# WP Event Aggregator

> WP Event Aggregator: Easy way to import Facebook Events, Eventbrite events, MeetUp events into your WordPress Event Calendar.

[![Release Version](https://img.shields.io/github/v/release/xylusthemes/wp-event-aggregator.svg)](https://github.com/xylusthemes/wp-event-aggregator/releases/latest)
![WordPress tested up to version](https://img.shields.io/badge/WordPress-v7.2%20tested-success.svg)
[![GPLv2.0 License](https://img.shields.io/github/license/xylusthemes/wp-event-aggregator.svg)](https://github.com/xylusthemes/wp-event-aggregator/blob/master/LICENSE.txt)

## Description
WP Event Aggregator ([Pro]) allows you to import Events from anywhere - Facebook, Eventbrite, Meetup, iCalendar and ICS into your WordPress site. You can import Facebook Events, Eventbrite Events, Meetup events and other iCal supported events into WordPress.

WP Event Aggregator works as a stand-alone as well as add-on plugin with leading Event Calendar plugins listed below, which allows you to run imports from multiple sources right from your dashboard, including Facebook, Meetup, Google Calendar (using iCal URL or `.ics` file), Outlook Calendar (using iCal URL or `.ics` file), Apple Calendar (using iCal URL or `.ics` file), iCalendar, and ICS into WordPress. WP Event Aggregator is a great match for Event, Event Directory, City Directory, Hotel, or School websites that need to display events.

**Live Event Feed ([Pro]):** Display live events directly from Facebook, Eventbrite, Meetup, and more without importing or storing them locally.

**Import Events from following sources**

* Facebook Events (Using Facebook API or iCal/ICS)
* Eventbrite Events (Using Standard API or Personal OAuth Token)
* Meetup Events (Using No-Auth Public GraphQL API or OAuth)
* iCalendar / ICS files & URLs
* Google Calendar (using iCal URL or `.ics` file)
* Outlook Calendar (using iCal URL or `.ics` file)
* Apple Calendar (using iCal URL or `.ics` file)
* CSV, XML, JSON files ([Pro])

**Import Events into following plugins**

* [Easy Events Calendar](https://wordpress.org/plugins/xylus-events-calendar/)
* [The Events Calendar](https://wordpress.org/plugins/the-events-calendar/)
* [Events Manager](https://wordpress.org/plugins/events-manager/)
* [Event Organiser](https://wordpress.org/plugins/event-organiser/)
* [EventON](https://wordpress.org/plugins/eventon-lite/)
* [EventPrime](https://wordpress.org/plugins/eventprime-event-calendar-management/)
* [My Calendar](https://wordpress.org/plugins/my-calendar/)
* [Event Espresso 4 (EE4)](https://wordpress.org/plugins/event-espresso-decaf/)
* [All-in-One Event Calendar](https://wordpress.org/plugins/event-calendar-timely/)
* [WP Event Manager](https://wp-eventmanager.com/)
* [Modern Events Calendar](https://webnus.net/modern-events-calendar/)
* [Events Calendar WD](https://10web.io/plugins/wordpress-event-calendar/)
* [Eventchamp](https://gloriathemes.com/theme/eventchamp/)
* GeoDirectory Events - [Addon](https://wordpress.org/plugins/events-for-geodirectory/)
* AIT Events (AIT Themes)
* WooCommerce Events Manager
* In-built Events Management (stand-alone mode)


**Features**

* Easy and seamless event import from Facebook, Eventbrite, Meetup, iCalendar, and ICS into WordPress.
* Eventbrite Standard API (no private token required) & OAuth token support — import by Event ID, Organizer ID ([Pro]), Collection ID ([Pro]), or connected account ([Pro]), with automatic category & tag assignment, structured content, and live sold-out status check.
* Meetup No-Auth public GraphQL API & OAuth support — import by Meetup group URL, including past events import with configurable limit and automatic Meetup category & tag synchronization.
* Facebook import by Event ID, "My Pages" dropdown, Page ID ([Pro]), or Group ([Pro]), with Facebook event category import and past events import ([Pro]).
* Import iCal events using `.ics` file upload or iCal URL ([Pro]), plus built-in iCal Export.
* Import multiple events at once using multiple Event IDs ([Pro]).
* Import events into all leading WordPress event plugins or the built-in event management system.
* Scheduled event imports (Automatic import) with Hourly, Once a Day, Twice a Day, Weekly, and Monthly frequencies ([Pro]), with pause/resume control.
* Pre-configured default import settings enabled on fresh activation so Eventbrite and Meetup imports work out of the box.
* Powerful `[wp_events]` shortcode with AJAX pagination (`ajaxpagi="yes"`), multiple archive grid layouts (Styles 1–6), and single event detail layouts (Layouts 2–6 [Pro]).
* Gutenberg Block, WPBakery, and Elementor ([Pro]) support, plus Upcoming Events widget ([Pro]).
* Supports One-Time Import or scheduled sync with option to update existing events and exclude specific fields from updates.
* Auto-publish or draft imported events, assign categories/tags/authors, auto-trash past events, skip trashed events ([Pro]), and set default event thumbnails or external image URLs.
* Complete event metadata: title, description, images, start/end dates, venue, organizer, online event links, Google Maps API support, and Event Import History logs.

[Try Now (Admin Demo)](http://testdrive.xylusthemes.com/)

[Documentation](http://docs.xylusthemes.com/docs/wp-event-aggregator/)

[Pro] Add-on



[Pro]: https://xylusthemes.com/plugins/wp-event-aggregator/?utm_source=githubrepo&utm_campaign=wpaggregator&utm_medium=readme&utm_content=githubrepo-readme


You can use `[wp_events]` for display in-built events list.

**Shortcode Examples:** 
`[wp_events]`
`[wp_events ajaxpagi="yes"]`
`[wp_events layout="style3"]`
`[wp_events col="3" posts_per_page="12"]`
`[wp_events category="cat1,cat2"]`
`[wp_events next_event_text="Next Events" previous_event_text="Previous Events"]`
`[wp_events col="2" posts_per_page="12" category="cat1,cat2" past_events="yes" order="desc" orderby="post_title" start_date="YYYY-MM-DD" end_date="YYYY-MM-DD"]`

### NOTICE (FOR FACEBOOK IMPORT ONLY):
>**You need below things to work Facebook Event Importing using API.**
>
>* Facebook app ([Here](http://docs.xylusthemes.com/docs/import-facebook-events/creating-facebook-application/) is how to create FB app)
>* Your site need to HTTPS (SSL certificate)
>* You need to mark events as interested or going on facebook to get imported
>
>**You can also import Facebook events using our plugin with facebook ICS URL. You can check the documentation for how to get iCal URL or download .ics file from Facebook at [Here](http://docs.xylusthemes.com/docs/import-facebook-events/how-to-import-facebook-event-using-ical-url/)**
>

## Changelog

### 1.9.6
* **Security:** Fixed shortcode injection vulnerability in AJAX event pagination.
* **Improvements:** Enabled default Eventbrite, Meetup, and Facebook import settings on fresh install.

### 1.9.5
* **Added:** Meetup past events import with configurable past events limit, plus Meetup tags and category synchronization.
* **Added:** Eventbrite live sold-out status and structured content support.
* **Added:** Two new event archive layouts (Layout 5 and Layout 6) and five new single event details page layouts (Layouts 2 to 6) ([Pro]).
* **Added:** Facebook "My Pages" import dropdown and past events import setting.
* **Improvements:** Standardized event metadata, AJAX pagination handling, updated Meetup public GraphQL API endpoint, refreshed admin GUI, and WordPress 7.2 compatibility.
* **Security:** Strengthened AJAX nonce verification, admin capability checks, and input/SQL sanitization.

For older releases, see [README.txt](README.txt) and [CHANGELOG.md](CHANGELOG.md).
