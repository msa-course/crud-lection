@extends('example2.layout')

@section('content')
    <h2>Создание заказа</h2>

    <form action="{{ route('example2.orders.store') }}" method="POST">
        @csrf
        @include('example2.orders.form')

        <button class="btn btn-primary" type="submit">Сохранить</button>
    </form>
@endsection
