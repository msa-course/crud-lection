@php
    $order = $order ?? null;
@endphp

<div class="field">
    <label for="order_number">Номер заказа</label>
    <input id="order_number" name="order_number" type="text" value="{{ old('order_number', $order['order_number'] ?? null) }}" required>
</div>

<div class="field">
    <label for="customer_name">Клиент</label>
    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $order['customer_name'] ?? null) }}" required>
</div>

<div class="field">
    <label for="item_name">Товар</label>
    <input id="item_name" name="item_name" type="text" value="{{ old('item_name', $order['item_name'] ?? null) }}" required>
</div>

<div class="field">
    <label for="quantity">Количество</label>
    <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', $order['quantity'] ?? 1) }}" required>
</div>

<div class="field">
    <label for="unit_price">Цена за единицу</label>
    <input id="unit_price" name="unit_price" type="number" min="0" step="0.01" value="{{ old('unit_price', $order['unit_price'] ?? null) }}" required>
</div>

<div class="field">
    <label for="status">Статус</label>
    <select id="status" name="status" required>
        @foreach ($statuses as $status)
            <option value="{{ $status }}" @selected(old('status', $order['status'] ?? 'new') === $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
</div>

<div class="field">
    <label for="comment">Комментарий</label>
    <textarea id="comment" name="comment" rows="4">{{ old('comment', $order['comment'] ?? null) }}</textarea>
</div>
