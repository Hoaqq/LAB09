@extends('layouts.app')

@section('title', 'Trang quản trị')

@section('content')
    <h2>Xin chào {{ Auth::user()->name }} 👋</h2>
    <p>Bạn đang ở khu vực quản trị.</p>
@endsection
