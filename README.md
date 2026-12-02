# Publish two rounds of Harbor Hall results

The event desk corrected Indigo’s score, canceled Willow’s entry and added Copper. Leave the results page open while you publish the new register. Its address and shortcode can stay the same.

[Open the TablePress workshop](https://bulldo.gs/demos/woocommerce-variation-import/?via=tablepress_template#two-round-results) · [Download the editor workbook and CSV practice kit](https://bulldo.gs/demos/workshop-companion/two-round-results.zip)

## Open the first edition

Choose **Open the TablePress editor in WordPress Playground** in the workshop. It creates a disposable WordPress site in your browser and shows a real shortcode table populated by TablePress 3.5. No WordPress account is needed. Juniper has 12 points, Indigo has 9 and Willow has 7. The stable result IDs belong to the entries, even when a score changes.

Open **event-register.xlsx** in Google Sheets or your spreadsheet editor. Keep the **Round one**, **Round two changes** and **Official register** tabs separate. In Sheets, choose the intended tab and select **File → Download → Comma-separated values (.csv)**. The ZIP includes those exact three CSVs.

## Reproduce the repeated header

1. In the browser practice site, go to **Dashboard → TablePress**. If the plugin offers optional connection or tracking, choose **Skip** to continue. Open **Import**. Select **File Upload** and choose **round-two.csv**.
2. Choose **Append rows to existing table** and select **ID 1: Harbor Hall results**. Import the file. Go back to the site’s home page and refresh.
3. The public table still has its regular header. In the body, another “Result ID / Team / Points” row now appears. Indigo appears twice under R-102, once with 9 and once with 14. Willow still appears.
4. Append the same CSV again. The body now has two header-like rows and three R-102 rows. Removing the header from a delta can make sense for a batch of entirely new entries. It does not merge a corrected result ID or remove a canceled entry.

## Publish one official register

The **Official register** tab assembles the current edition. Juniper carries forward, Indigo has 14, Copper has 11 and Willow is omitted because the event desk confirmed its cancellation. A row missing from a change-only batch would be insufficient evidence for removing that entrant.

Open **Import** again, choose **official-register.csv**, select **Replace existing table**, and select the original table ID. Refresh the same results page. It now has three entrants and one header. Repeat the replacement with the same file to check that a retry produces the same three entries.

| Result ID | Team | Published points |
| --- | --- | --- |
| R-101 | Juniper | 12 |
| R-102 | Indigo | 14 |
| R-104 | Copper | 11 |

Choose **Read the official Harbor Hall results in WordPress Playground** in the workshop to open a fresh, signed-out reader copy of the corrected edition. Both blueprints install the published TablePress plugin. The editor starts with round one. The reader blueprint creates the same shortcode page and runs the native replacement. WordPress Playground’s temporary sites are independent of each other.

The MIT license covers the original workbook, sample data, workshop and blueprint code. WordPress and TablePress keep their own licenses. [Publisher’s original Google Drive CSV question and the maintainer’s reply](https://wordpress.org/support/topic/how-do-you-append-ignoring-header/) · [TablePress plugin](https://wordpress.org/plugins/tablepress/)
