@extends('layouts.admin')

@section('content')

<div class="content">

    <h1>Tambah Guru</h1>

    <form action="{{ route('guru.store') }}" method="POST">

        @csrf

        <p>Nama</p>
        <input type="text" name="name">

        <br><br>

        <p>Email</p>
        <input type="email" name="email">

        <br><br>

        <p>Password</p>
        <input type="password" name="password">

        <br><br>

        <button type="submit">
            Simpan
        </button>

    </form>

</div>

@endsection