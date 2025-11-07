@extends('layouts.app')


@section('title', "Добавление объявления :: Мои объявления")

@section('content')

<form action="{{ route('bb.store')}}" method="post">

    @csrf
    <div class="mb-3">
        <label for="txtTitle" class="form-label">Товары</label>
        <input type="text" id="txtTitle" name="title" class="form-control">
    </div>


    <div class="mb-3">
        <label for="txtСontent" class="form-label">Описание</label>
        <input type="text" id="txtСontent" name="content" class="form-control">
    </div>
    <div class="mb-3">
        <label for="txtPrice" class="form-label">Цена</label>
        <input type="text" id="txtPrice" name="price" class="form-control">
    </div>
    <input type="submit" class="btn btn-primary" value="Добавить">
</form>


@endsection
