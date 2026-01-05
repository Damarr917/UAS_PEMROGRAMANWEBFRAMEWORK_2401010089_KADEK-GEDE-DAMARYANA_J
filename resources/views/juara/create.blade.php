@extends('template.app')
@section('TITLE','Tambah Data Juara')
@section('KONTEN')
<div class="container">
    
<form action="{{ route('juara.store') }}" method="POST">
    @csrf
    @include('juara.forms', ['submit'=>'Tambah Data'] )

</form>

</div>
@endsection