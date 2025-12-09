<div class="cod-payment-info">
    <p class="cod-description">
        {l s='Pay with cash upon delivery.' mod='hkncodwithfee'}
    </p>

    <div class="cod-fee-info alert alert-info">
        <strong>{l s='COD Fee:' mod='hkncodwithfee'}</strong> {$fee_formatted}

        {if $fee_type == 'percentage'}
            ({$fee_amount}%)
        {/if}
    </div>

    <div class="cod-total-info">
        <strong>{l s='Total with COD fee:' mod='hkncodwithfee'}</strong>
        <span class="cod-total-amount">{$total_with_fee_formatted}</span>
    </div>
</div>

<style>
.cod-payment-info {
    padding: 15px;
}

.cod-description {
    margin-bottom: 10px;
    color: #666;
}

.cod-fee-info {
    padding: 10px;
    margin: 10px 0;
    border-left: 3px solid #0275d8;
}

.cod-total-info {
    margin-top: 10px;
    font-size: 1.1em;
}

.cod-total-amount {
    color: #28a745;
    font-weight: bold;
}
</style>
