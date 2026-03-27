@extends('example1.layout')

@section('content')
    <h2>Редактирование заказа #{{ $order->id }}</h2>

    <form action="{{ route('example1.orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')
        @include('example1.orders.form', ['order' => $order])

        <button class="btn btn-primary" type="submit">Обновить</button>
    </form>
@endsection
