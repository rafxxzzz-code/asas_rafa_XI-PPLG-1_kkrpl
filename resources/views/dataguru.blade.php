@extends('layouts.app')
@section('title', 'Data Guru')

@section('content')
<section class="page-title"><h3>Data Guru</h3></section>

<section class="content">
    <div class="grid grid-guru">
        @foreach ($gurus as $guru)
            <div class="card">
                <div class="card-img"></div>
                <div class="card-label">{{ $guru }}</div>
            </div>
        @endforeach
    </div>
</section>
@endsection