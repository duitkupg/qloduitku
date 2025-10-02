{capture name=path}
    <a href="{$link->getPageLink('order', true, NULL, "step=3")|escape:'html':'UTF-8'}" title="{l s='Go back to the Checkout' mod='qloduitku'}">{l s='Checkout' mod='qloduitku'}</a><span class="navigation-pipe">{$navigationPipe}</span>{l s='Indonesia rupiah online payment' mod='qloduitku'}
{/capture}

<h1 class="page-heading">
    {l s='Order summary' mod='qloduitku'}
</h1>

{assign var='current_step' value='payment'}
{include file="$tpl_dir./errors.tpl"}
{include file="$tpl_dir./order-steps.tpl"}

{if $nbProducts <= 0}
    <p class="alert alert-warning">
        {l s='Your shopping cart is empty.' mod='qloduitku'}
    </p>
{else}
    <form action="{$link->getModuleLink('qloduitku', 'createInvoice', [], true)|escape:'html':'UTF-8'}" method="post">
        <div class="box cheque-box">
            <h3 class="page-subheading">
                {$payment_label|escape:'htmlall':'UTF-8'} {l s='| Indonesia rupiah online payment' mod='qloduitku'}
            </h3>
            <p class="cheque-indent">
                <strong class="dark">
                    {l s='You have chosen to pay with' mod='qloduitku'} {$payment_label|escape:'htmlall':'UTF-8'}. {l s='Here is a short summary of your order:' mod='qloduitku'}
                </strong>
            </p>
            <p>
                - {l s='The total amount of your order is' mod='qloduitku'}
                <span id="amount" class="price">{displayPrice price=$total}</span>
                {if $use_taxes == 1 && $display_tax_label}
                    {l s='(tax incl.)' mod='qloduitku'}
                {/if}
            </p>
            <p>
                - {l s='Payment information will be displayed on the next page.' mod='qloduitku'}
                <br />
                - {l s='Please confirm your order by clicking "I confirm my order".' mod='qloduitku'}
            </p>
        </div>
        <p class="cart_navigation clearfix" id="cart_navigation">
            <a href="{$link->getPageLink('order', true, NULL, "step=3")|escape:'html':'UTF-8'}" class="button-exclusive btn btn-default">
				<i class="icon-chevron-left"></i>{l s='Other payment methods' mod='qloduitku'}
			</a>
            
            {if !$restrict_order}
                <button class="btn pull-right button button-medium confirm_order" type="submit">
                    <span>{l s='I confirm my order' mod='qloduitku'}&nbsp;<i class="icon-chevron-right right"></i></span>
                </button>
            {/if}
        </p>
    </form>
{/if}
