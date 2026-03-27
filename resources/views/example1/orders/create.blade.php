@extends('example1.layout')

@section('content')
    <h2>Создание заказа</h2>

    <form action="{{ route('example1.orders.store') }}" method="POST">
        @csrf
        @include('example1.orders.form')

        <button class="btn btn-primary" type="submit">Сохранить</button>
    </form>
@endsection
