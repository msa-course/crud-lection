@extends('example2.layout')

@section('content')
    <a class="btn btn-primary" href="{{ route('example2.orders.create') }}">+ Новый заказ</a>

    <form class="filters" action="{{ route('example2.orders.index') }}" method="GET">
        <div class="field">
            <label for="status">Фильтр по статусу</label>
            <select id="status" name="status">
                <option value="">Все</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($activeStatus === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">Применить</button>
        <a class="btn" href="{{ route('example2.orders.index') }}">Сбросить</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Номер</th>
            <th>Клиент</th>
            <th>Товар</th>
            <th>Кол-во</th>
            <th>Цена</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order['id'] }}</td>
                <td>{{ $order['order_number'] }}</td>
                <td>{{ $order['customer_name'] }}</td>
                <td>{{ $order['item_name'] }}</td>
                <td>{{ $order['quantity'] }}</td>
                <td>{{ number_format((float) $order['unit_price'], 2, '.', ' ') }}</td>
                <td>{{ number_format((float) $order['total_amount'], 2, '.', ' ') }}</td>
                <td>{{ $order['status'] }}</td>
                <td class="actions">
                    <a class="btn" href="{{ route('example2.orders.edit', $order['id']) }}">Изменить</a>
                    <form class="inline" action="{{ route('example2.orders.destroy', $order['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit" onclick="return confirm('Удалить заказ?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Заказов пока нет.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">
        @if ($orders->onFirstPage())
            <span>Предыдущая</span>
        @else
            <a href="{{ $orders->previousPageUrl() }}">Предыдущая</a>
        @endif

        <span>Страница {{ $orders->currentPage() }} из {{ $orders->lastPage() }}</span>

        @if ($orders->hasMorePages())
            <a href="{{ $orders->nextPageUrl() }}">Следующая</a>
        @else
            <span>Следующая</span>
        @endif
    </div>
@endsection
