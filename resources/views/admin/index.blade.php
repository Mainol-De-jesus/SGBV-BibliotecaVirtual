@extends('layouts.admin')
@section('content')
<h1>Bienvenido, {{ auth()->user()->name ?? 'Usuario' }}</h1>
  @include('admin.widgets')
@endsection