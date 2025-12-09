# Installation

## Requirements

- PrestaShop 8.0+
- PHP 7.2.5+

## Install

1. Upload `hkcodwithfee` to `/modules/`
2. Install from Module Manager
3. Configure settings in Back Office

## Configuration

Navigate to: Modules > Payment > Cash on Delivery with Fee > Configure

Set:
- Fee type (fixed or percentage)
- Fee amount
- Allowed countries (optional)

## Usage

The COD option will appear at checkout with the fee displayed.
Orders will include the surcharge in the total amount.

## Order States

Module uses PS_OS_COD order state.
If not available, uses PS_OS_PREPARATION.

## Testing

1. Add products to cart
2. Go to checkout
3. Select COD payment
4. Verify fee is displayed
5. Complete order
6. Check order total in Back Office
