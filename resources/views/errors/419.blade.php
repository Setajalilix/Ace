@extends('errors.layout')
@section('code', '419')
@section('emoji', '⏳')
@section('title', 'نشست منقضی شد')
@section('message', 'نشست شما تمام شده است. صفحه را تازه کنید و در صورت نیاز دوباره وارد شوید.')
@section('secondary')
    <a href="{{ route('login') }}" class="btn-secondary">ورود</a>
@endsection
