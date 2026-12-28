# Infrangible Customer Block

Puts orders of blocked customers on hold, and informs the shop by email, so that the orders can be checked before they
are shipped.

## Features

- A list of blocked customers with four kinds of entries:
  - email address
  - first name, last name and city
  - shipping address: street, house number (second address line), postcode and city
  - PayPal payer ID
- Each order is checked as soon as it gets the status of new orders of its payment method, or else "processing".
- Matching orders are put on hold. Only an admin can release them with "Unhold" in the order or in the order grid; other
  changes, for example by an incoming payment, put them on hold again.
- An email informs one or more receivers about each blocked order.

## Configuration

- **Entries:** Infrangible > Customers Block > Manage Criteria, with a button for each kind of entry.
- **Email:** Stores > Configuration > Infrangible Solutions > Customers Block > Notification for blocked Order, with the
  sender, the template and the receivers, separated by commas.

## How the values are compared

- Upper and lower case do not matter. Otherwise, the values have to be the same, so other spellings are not found.
- An entry with several kinds of values matches if one of them matches.
- Names are taken from the customer, the billing address and the shipping address.
- If the house number or the postcode of an entry is empty, only addresses without one match.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-customer-block
bin/magento module:enable Infrangible_CustomerBlock
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Customer Block is licensed under the MIT License - see the LICENSE file for details.
