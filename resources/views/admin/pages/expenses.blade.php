@extends('admin.app')
@section('content')
    @include('admin.components.expenses.index')
    @include('admin.components.expenses.create')
    @include('admin.components.expenses.delete')
    @include('admin.components.expenses.update')
@endsection
