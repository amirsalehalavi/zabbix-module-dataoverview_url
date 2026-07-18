# Data overview (+URL) - Zabbix widget module

A drop-in replacement for Zabbix's built-in **Data overview** dashboard widget
that adds one extra column: a value pulled from a host inventory field,
rendered as a clickable hyperlink that opens in a new tab.

Typical use case: show each host's latest item values side by side with a
link to that host's web UI, monitoring portal, or documentation page, stored
in an inventory field like *URL A*.

Built for **Zabbix 7.0+**, based directly on the core `dataover` widget
source, with the URL column layered on top - all original filtering,
tagging, and layout behavior is preserved.

## Features

- Everything the stock Data overview widget does: host group / host
  filtering, item name matching, item tags (And/Or or Or), "show suppressed
  problems", "Left" (hosts as rows) and "Top" (hosts as columns) layouts,
  and template dashboard support (host override).
- An additional column showing a value from **any** host inventory field
  (not just the three URL fields - pick whichever field you use to store
  the link).
- The value is rendered as a real `<a href="..." target="_blank" rel="noopener noreferrer">`,
  so it opens in a new tab without navigating away from the dashboard.
- Configurable column header text.
- Works in both layouts:
  - **Left** (hosts as rows): the URL appears as the last cell in each host's row.
  - **Top** (hosts as columns): the URL appears as an extra row at the bottom, one cell per host.

## Installation

1. Download or clone this repository.
2. Copy (or symlink) the `dataover_url` folder into your Zabbix frontend's
   `modules` directory:
   ```
   <zabbix-frontend-root>/modules/dataover_url/
   ```
3. In Zabbix, go to **Administration → General → Modules**, click
   **Scan directory**, find "Data overview (+URL)" in the list, and set it
   to **Enabled**.
4. Add the widget to any dashboard: **Edit dashboard → Add widget → Type: Data overview (+URL)**.

No Zabbix server restart is required - this only touches the frontend.

## Configuration

In addition to the standard Data overview fields, the widget adds:

| Field | Description |
|---|---|
| **Inventory URL field** | Which host inventory field to pull the link from (e.g. URL A, URL B, URL C, or any other inventory field). |
| **URL column name** | The header text shown for the added column. Defaults to "URL". |

The link is only shown for hosts that have a non-empty value in the
selected inventory field; hosts without one get an empty cell.

## Requirements

- Zabbix 7.0 or later.
- Hosts should have inventory mode enabled ("Automatic" or "Manual") with
  the relevant field populated for the link to appear.

## Notes / limitations

- The stock Data overview widget is deprecated in Zabbix 7.0+ in favor of
  the newer Top items widget planned for later releases. This module
  extends the pre-deprecation `dataover` codebase, so it may need
  adjustments if used against a version where that core widget's
  underlying helpers (`getDataOverview()`, `getItemDataOverviewCell()`,
  `getHostInventories()`) have changed or been removed.
- `CWidgetFieldSelect` stores its value as an integer, so the inventory
  field is stored internally as its numeric inventory field number ("nr"),
  not its string name - this is handled automatically and only matters if
  you're extending the code further.

## License

Distributed under the same terms as the original Zabbix `dataover` widget
it's derived from (GNU AGPLv3) - see the license headers in individual files.
