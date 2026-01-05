@extends('template.app')
@section('TITLE','Ubah Data Juara')
@section('KONTEN')
<div class="container">

<form action="{{ route('juara.update', $data->id ) }}" method="POST">
    @csrf
    @method('PUT')
    @include('juara.forms', ['submit'=>'Ubah Data'] )

</form>

</div>
@endsection