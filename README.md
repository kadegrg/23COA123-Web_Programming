# 23COA123 Web Programming Coursework

This repository contains my coursework submission for **23COA123 Web Programming** at **Loughborough University**, Completed Semester 2, Year 1.

**Final mark:** 81/100

This project is a responsive PHP web application for searching and comparing wedding venues from the COA123WDB dataset, with interactive filtering, venue detail views, availability checking, and client-side visualisations.

## Project Summary

The application, branded as *Angelic Aisle Weddings*, allows users to search UK wedding venues using optional filters for location radius, capacity, price, date range, catering quality/cost, and alcohol licence status. Search results are generated from SQL queries and additional PHP filtering logic (including Haversine distance checks and date availability checks), then presented with key venue data and links to a detailed venue page.

Each venue page loads data asynchronously from dedicated PHP endpoints and includes pricing, catering coverage by grade, map display, address reverse geocoding, monthly booking availability calendar, and a review score chart. Shared page components are composed with reusable PHP includes for dependencies, header, footer, and search form. A cookie-based dark mode toggle is implemented across the site.

## Main Features

- Multi-criteria venue search with optional filters and location-radius matching.
- Detailed venue pages with map, catering table, booking calendar, and review analytics chart.
- Responsive UI with reusable PHP includes and persistent cookie-based dark mode.

## Skills Demonstrated

This coursework helped develop skills in:

- Building dynamic server-rendered web applications with PHP and MySQL.
- Combining SQL queries with server-side/business logic filtering.
- Integrating third-party JavaScript libraries and external geocoding/map APIs.

## Files

| File | Description |
|---|---|
| `wedding.php` | Homepage with carousel, project overview, and embedded search form. |
| `wedding-search.php` | Processes search input, queries/filter venues, and renders results. |
| `wedding-venue.php` | Venue detail page with carousel, pricing, catering, location, calendar, and reviews. |
| `wedding-info.php` | Information page with catering grade explanations and coursework notes. |
| `wedding-hidden-searchform.php` | Reusable search form component and filter UI. |
| `wedding-hidden-header.php` | Shared navigation/header with dark mode toggle. |
| `wedding-hidden-footer.php` | Shared footer with module/student details. |
| `wedding-hidden-dependencies.php` | Shared CDN and local CSS/JS dependencies. |
| `wedding-data-venue.php` | JSON endpoint for venue metadata by venue ID. |
| `wedding-data-catering.php` | Endpoint generating catering grade support/cost table for a venue. |
| `wedding-data-booking.php` | JSON endpoint for booking dates in a venue/date range. |
| `wedding-data-review.php` | JSON endpoint returning aggregated review score distribution. |
| `js-locationAutocomplete.js` | Location autocomplete using Nominatim search API. |
| `js-searchMisc.js` | Search utilities: reverse geocoding display and filter reset behaviour. |
| `js-map.js` | OpenLayers map rendering for venue coordinates. |
| `js-calendar.js` | Dynamic month-view availability calendar from booking data. |
| `js-chart.js` | Chart.js helper for rendering review score bar charts. |
| `js-darkmode.js` | Dark mode class switching and cookie persistence. |
| `data-config.php` | Database connection configuration for the COA123WDB instance. |
| `style-main.css` | Core site styling and layout rules. |
| `style-light.css` | Light theme colour scheme styles. |
| `style-dark.css` | Dark theme colour scheme styles. |
| `style-fonts.css` | Typography styling using imported Google Fonts. |
| `style-autocomplete.css` | Styling for autocomplete/search UI elements. |

## Technologies / Tools

- PHP
- MySQL (COA123WDB)
- HTML5 and CSS3
- JavaScript (ES6), jQuery, jQuery UI
- Bootstrap 5
- OpenLayers with OpenStreetMap tiles
- Chart.js
- Date Range Picker (with Moment.js)
- Nominatim geocoding/reverse geocoding API
- Google Fonts

## Notes

This submission follows coursework constraints noted in the project: JavaScript libraries are imported via CDN, the site is responsive, and dark mode preference is stored in cookies. Venue and booking data are sourced from the university COA123WDB database, and location labels shown in the interface are derived via external geocoding APIs from latitude/longitude values. The site is designed as a venue discovery and comparison tool rather than a direct booking platform.