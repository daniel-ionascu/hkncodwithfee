<div class="box">
    <h3 class="page-subheading">
        {l s='Your order is confirmed' mod='hkncodwithfee'}
    </h3>

    <p>
        <strong>{l s='Order Reference:' mod='hkncodwithfee'}</strong> {$order_reference}
    </p>

    <p>
        <strong>{l s='Total Amount:' mod='hkncodwithfee'}</strong> {$order_total}
    </p>

    <p class="cod-instructions">
        {l s='Please prepare the exact amount for payment upon delivery.' mod='hkncodwithfee'}
    </p>

    <p class="cod-thanks">
        {l s='Thank you for shopping at' mod='hkncodwithfee'} {$shop_name}!
    </p>
</div>

<style>
.cod-instructions {
    background: #fff3cd;
    border: 1px solid #ffc107;
    padding: 15px;
    margin: 15px 0;
    border-radius: 4px;
}

.cod-thanks {
    margin-top: 20px;
    font-style: italic;
}
</style>
