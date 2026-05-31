@extends('layouts.admin')

@section('content')

<div class="content">

    <h1>Data Guru</h1>

    <br>

    <a href="{{ route('guru.create') }}" class="btn">
        + Tambah Guru
    </a>
    <br><br>

    <div class="table-container">

        <table class="table">

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
            </tr>

            @foreach($gurus as $guru)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $guru->name }}</td>
                <td>{{ $guru->email }}</td>
            </tr>

            @endforeach

        </table>

    </div>

    @endsection