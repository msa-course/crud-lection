@extends('example2.layout')

@section('content')
    <h2>Редактирование заказа #{{ $order['id'] }}</h2>

    <form action="{{ route('example2.orders.update', $order['id']) }}" method="POST">
        @csrf
        @method('PUT')
        @include('example2.orders.form', ['order' => $order])

        <button class="btn btn-primary" type="submit">Обновить</button>
    </form>
@endsection
