{{-- kole-react demo/pages/OrderForm.tsx — $current: customer · items · payment --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoOrder;

    $n = fn (string $k, array $v = []) => t('pages.newOrder.texts.'.$k, $v);
    $sec = fn (string $k) => t('pages.newOrder.sections.'.$k);
    $d = DemoOrder::draft();
    $attempted = session('demo.order.attempted', false);
    $pending = DemoOrder::errors($d);
    $menu = array_map(fn ($id, $f) => ['id' => $id, 'label' => t($f['label']), 'icon' => $f['icon'], 'href' => $f['route'],
        'pendingCount' => $attempted ? count($pending[$id]) : null], array_keys(DemoOrder::FORMS), DemoOrder::FORMS);
    $isCompany = old('personType', $d['personType']) === 'J';
    $products = array_map(fn ($p) => $n($p[0]), DemoOrder::PRODUCTS);
    $prices = array_map(fn ($p) => $p[1], DemoOrder::PRODUCTS);
    $subtotal = DemoOrder::subtotal($d);
    $total = DemoOrder::total($d);
@endphp
<x-layouts.demo :title="t('pages.newOrder.title')">
    <x-kole::form :title="t('pages.newOrder.title')" icon="shopping-cart" :breadcrumb="[['label' => t(DemoOrder::FORMS[$current]['label'])]]"
                  :action="route('demo.order.save', $current)" back="/orders" :menu="$menu" :menu-title="$n('orderDetails')" :active-menu="$current" id="wb-order-form">
        @if ($current === 'customer')
            <x-kole::form-section :legend="$sec('customer')" icon="user">
                <x-kole::person-type-field name="personType" :label="$n('personType')" :value="$d['personType']" />
                <x-kole::cpf-cnpj-field name="document" :label="$isCompany ? $n('cnpj') : $n('cpf')" required :value="$d['document']" />
                <x-kole::text-field name="customer" class="kl-col-2" :label="$isCompany ? $n('companyName') : $n('fullName')" required :value="$d['customer']" />
                <x-kole::email-field name="email" class="kl-col-2" :label="$n('email')" :value="$d['email']" :tooltip="$n('receivesOrderConfirmation')" />
                <x-kole::phone-field name="phone" class="kl-col-2" :label="$n('phone')" :value="$d['phone']" />
            </x-kole::form-section>

            <x-kole::form-section :legend="$sec('shippingAddress')" icon="map-pin">
                <x-kole::cep-field name="cep" :label="$n('zipCode')" :value="$d['cep']" />
                <x-kole::state-field name="uf" :label="$n('state')" :value="$d['uf']" />
                <x-kole::text-field name="city" class="kl-col-2" :label="$n('city')" :value="$d['city']" />
                <x-kole::text-field name="street" class="kl-col-2" :label="$n('street')" :value="$d['street']" />
                <x-kole::text-field name="number" :label="$n('number')" :value="$d['number']" />
                <x-kole::text-field name="complement" :label="$n('addressLine2')" :value="$d['complement']" />
                <x-kole::text-field name="district" class="kl-col-2" :label="$n('neighborhood')" :value="$d['district']" />
            </x-kole::form-section>
        @elseif ($current === 'items')
            <x-kole::form-section :legend="$sec('orderItems')" icon="list">
                <x-slot:actions>
                    <x-kole::button type="submit" :formaction="route('demo.order.items.add')" :label="$n('addItem')" icon="plus" severity="secondary" appearance="outline" />
                </x-slot:actions>
                <x-kole::select-field name="product" class="kl-col-2" :label="$n('product')" with-search :options="$products" :value="old('product')"
                                      :data-wb-prices="json_encode($prices)" data-wb-price-target="price" />
                <x-kole::integer-field name="quantity" :label="$n('quantity')" :value="old('quantity', 1)" />
                <x-kole::currency-field name="price" id="price" :label="$n('unitPrice')" :value="old('price')" :tooltip="$n('listPriceYouCan')" />
                <div class="kl-col-full">
                    <x-kole::table :label="$n('orderItems')" :empty="! $d['items']" :empty-title="$n('noItemsOrder')" :empty-description="$n('chooseProductAboveClick')"
                                   :class="$errors->has('items') ? 'is-invalid' : ''">
                        <x-slot:header>
                            <th scope="col">{{ $n('product') }}</th>
                            <th scope="col" class="is-right" {!! \Celke\Kole\Css::attr(['width' => '5rem']) !!}>{{ $n('qty') }}</th>
                            <th scope="col" class="is-right">{{ $n('unitPrice2') }}</th>
                            <th scope="col" class="is-right">{{ $n('subtotal') }}</th>
                            <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                        </x-slot:header>
                        @foreach ($d['items'] as $item)
                            <tr>
                                <td class="is-featured">{{ $n($item['product']) }}</td>
                                <td class="is-right">{{ $item['quantity'] }}</td>
                                <td class="is-right">{{ Format::currency($item['price']) }}</td>
                                <td class="is-right">{{ Format::currency($item['quantity'] * $item['price']) }}</td>
                                <td class="kl-table-col-actions">
                                    <div class="kl-table-actions">
                                        {{-- inside the order form: the button posts to its own address (formaction) as DELETE --}}
                                        <x-kole::row-action icon="trash-2" :label="$n('removeItem')" severity="danger" type="submit"
                                                            :formaction="route('demo.order.items.remove', $item['id'])" name="_method" value="DELETE" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-kole::table>
                    @error('items')<p class="kl-field-msg is-error" role="alert">{{ $message }}</p>@enderror
                </div>
            </x-kole::form-section>

            <x-kole::form-section :legend="$sec('amounts')" icon="calculator" data-wb-order-totals :data-subtotal="$subtotal">
                <x-kole::currency-field name="subtotal_view" :label="$n('subtotal')" :value="$subtotal" disabled :tooltip="$n('itemS', ['n' => count($d['items'])])" />
                <x-kole::currency-field name="discount" :label="$n('discount')" :value="$d['discount']" />
                <x-kole::currency-field name="shipping" :label="$n('shipping')" :value="$d['shipping']" />
                <x-kole::currency-field name="total_view" :label="$n('orderTotal')" :value="$total" disabled :tooltip="$n('subtotalDiscountShipping')" />
            </x-kole::form-section>
        @else
            @php $payment = old('payment', $d['payment']); @endphp
            <x-kole::form-section :legend="$sec('payment')" icon="wallet">
                <x-kole::choice-group name="payment" class="kl-col-2" :label="$n('paymentMethod')" :value="$payment" data-wb-installments-switch
                                      :options="[['value' => 'pix', 'label' => $n('pix')], ['value' => 'boleto', 'label' => $n('bankSlip')], ['value' => 'credito', 'label' => $n('card')], ['value' => 'prazo', 'label' => $n('credit')]]" />
                <x-kole::select-field name="installments" :label="$n('installments')" :value="$d['installments']" :disabled="! in_array($payment, ['credito', 'prazo'], true)" data-wb-installments
                                      :options="collect([1, 2, 3, 4, 6, 10, 12])->mapWithKeys(fn ($i) => [(string) $i => $i === 1 ? $n('paidFull') : $n('of', ['n' => $i, 'value' => Format::currency($total / $i)])])" />
                <x-kole::date-field name="due" :label="$n('dueDate')" :value="$d['due']" />
                <x-kole::checkbox-field name="paid" class="kl-col-full" appearance="switch" :label="$n('paymentAlreadyConfirmed')" :value="$d['paid']" :tooltip="$n('releasesOrderPickingWarehouse')" />
            </x-kole::form-section>

            <x-kole::form-section :legend="$sec('deadlinesDelivery')" icon="truck">
                <x-kole::date-field name="orderDate" :label="$n('orderDate')" :value="$d['orderDate']" />
                <x-kole::date-field name="delivery" :label="$n('estimatedDelivery')" required :value="$d['delivery']" />
                <x-kole::time-field name="time" :label="$n('deliveryTime')" :value="$d['time']" />
                <x-kole::select-field name="carrier" :label="$n('carrier')" :placeholder="$n('select')" :value="$d['carrier']"
                                      :options="['propria' => $n('ownDelivery'), 'correios' => $n('postalService'), 'rapida' => $n('rapidaLog'), 'retirada' => $n('storePickup')]" />
                <x-kole::textarea-field name="notes" class="kl-col-full" :label="$n('notes')" maxlength="300" :value="$d['notes']" />
            </x-kole::form-section>
        @endif
    </x-kole::form>
</x-layouts.demo>
