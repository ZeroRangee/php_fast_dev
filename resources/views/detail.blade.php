@extends('layouts.app')


@section('title', $bb->title)



@section('content')
    <h2>{{$bb->title}}</h2>
    <p>{{$bb->user->name}}</p>
    <a href="{{ route('index')}}/">На перечень объявлений<</a>
@endsection('content')
