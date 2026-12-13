@extends('layout')

@section('content')
<div class="container kecil">
    <h1>Tambah Lapangan</h1>
    <form action="{{ route('lapangan.store') }}" method="POST">
        @csrf
        @include('lapangan._form')
    </form>
</div>
@endsection