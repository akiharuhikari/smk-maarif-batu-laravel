@extends('layouts.admin')

@section('content')

<div class="content">

    <h1 class="dashboard-title">
        Dashboard Admin
    </h1>

    <div class="cards">

        <div class="card">
            <h3>Total Guru</h3>
            <h1>{{ $totalGuru }}</h1>
        </div>

        <div class="card">
            <h3>Total Siswa</h3>
            <h1>{{ $totalSiswa }}</h1>
        </div>

        <div class="card">
            <h3>Total Admin</h3>
            <h1>{{ $totalAdmin }}</h1>
        </div>

        <div class="card">
            <h3>Total Pengguna</h3>
            <h1>
                {{ $totalGuru + $totalSiswa + $totalAdmin }}
            </h1>
        </div>

    </div>

</div>

@endsection