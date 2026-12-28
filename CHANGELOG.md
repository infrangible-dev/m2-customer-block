# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- Entries have to be complete: a name needs a city, and an address needs a street and a city. Incomplete entries of
  version 1 stay in the list, but do not match.
- The notification is sent by `Model\Notification`, and the orders are checked by `Model\OrderChecker`. The observers
  for "Unhold" were replaced by `Observer\AllowUnhold`.

### Fixed

- **Canceled orders added their quantities to the stock twice.** This affected all orders in the shop, not only those of
  blocked customers. The update does not correct the quantities. With Magento's inventory management, the additional
  entries in the table `inventory_reservation` have the type `back_item_qty` and the object type
  `legacy_stock_management_api` in the column `metadata`; the command
  `inventory:reservation:list-inconsistencies` does not find them.
- Orders of virtual or downloadable products, and orders to addresses without a postcode, could not be placed.
- Postcodes with more than five characters were cut off, so such addresses never matched. Please correct existing
  entries.
- An order without a second address line matched entries with any house number in this line.
- First and last names of different addresses were combined with each other.
- Filtering the list by "Name" or "Shipping Address" caused an error, and the list could not be opened any more in
  the same session.
- Entries without any value could be saved.
- The email used the current store view instead of the one of the order.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core`, `infrangible/m2-foundation` and the used
  Magento modules.

### Changed

- The email template can be translated.
- The tables are declared in `db_schema.xml`. The entries and the blocked orders are kept.

### Added

- Translations into 24 languages and regions.
- Unit tests.
