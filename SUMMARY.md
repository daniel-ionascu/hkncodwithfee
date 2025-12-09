# Module Summary

## HK Cash on Delivery with Fee

Payment module for PrestaShop 8/9.

### Structure

```
hkcodwithfee/
├── controllers/
│   └── front/
│       └── validation.php       Order processing
├── views/
│   └── templates/
│       └── hook/
│           ├── payment.tpl      Payment option display
│           └── payment_return.tpl  Confirmation page
├── hkcodwithfee.php            Main module class
├── README.md
├── INSTALL.md
└── logo.txt
```

### Key Features

1. **Configurable Fee**
   - Fixed amount or percentage
   - Applied at checkout

2. **Country Restrictions**
   - Limit COD to specific countries
   - Leave empty for all countries

3. **Transparent Pricing**
   - Fee displayed before payment
   - Included in order total

4. **Order Management**
   - Uses standard COD order state
   - Fee recorded in order message

### Configuration Options

| Setting | Type | Description |
|---------|------|-------------|
| Enable COD | Boolean | Turn module on/off |
| Fee Type | Radio | Fixed or Percentage |
| Fee Amount | Decimal | Value of surcharge |
| Countries | Multi-select | Allowed countries |

### Hooks Used

- `paymentOptions` - Display payment method
- `paymentReturn` - Confirmation page
- `displayOrderDetail` - Order details

### Fee Calculation

Fixed: `fee = configured_amount`
Percentage: `fee = (cart_total * percentage) / 100`

### Order Flow

1. Customer selects COD at checkout
2. Fee calculated and displayed
3. Order validated with total + fee
4. Confirmation page shows final amount

### Files

- **7 files total**
- **1 PHP controller**
- **2 Smarty templates**
- **1 main module file**
- **3 documentation files**

### Testing Checklist

- [ ] Configuration saves correctly
- [ ] Fee displays at checkout
- [ ] Fixed fee calculates properly
- [ ] Percentage fee calculates properly
- [ ] Country restrictions work
- [ ] Order total includes fee
- [ ] Confirmation page displays correctly
- [ ] Fee appears in order message

### Version

1.0.0

### Author

HK
