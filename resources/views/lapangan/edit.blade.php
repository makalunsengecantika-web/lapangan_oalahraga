@extends('layout')

@section('content')
<div class="container kecil">
    <h1>Edit Lapangan</h1>
    <form action="{{ route('lapangan.update', $lapangan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('lapangan._form')
    </form>
</div>
@endsection