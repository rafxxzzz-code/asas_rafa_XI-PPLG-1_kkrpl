@extends('layouts.app')
@section('title', 'About')

@section('content')
<section class="page-title">
    <h3>About</h3>
    <p>Identitas Singkat Pembuatan Web</p>
</section>

<section class="content about">
    <div class="profile">
        <img src="{{ asset('images/rafa.jpg') }}" alt="Foto">
        <div class="profile-info">
            <p>Nama : Rafa Abdel Ahfari</p>
            <p>Kelas : XI PPLG 1</p>
            <p>Cita-cita : Psikolog</p>
        </div>
    </div>
</section>
@endsection