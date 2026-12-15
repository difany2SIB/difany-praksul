
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

<div class="row">

    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>01</h3>
                <p>Dashboard</p>
            </div>
            <i class="small-box-icon bi bi-speedometer2"></i>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>02</h3>
                <p>Menu</p>
            </div>
            <i class="small-box-icon bi bi-list-ul"></i>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>03</h3>
                <p>Pages</p>
            </div>
            <i class="small-box-icon bi bi-file-earmark"></i>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Selamat Datang</h3>
            </div>

            <div class="card-body">
                <h4>Selamat datang di Admin Dashboard!</h4>
                <p>
                    Ini adalah halaman dashboard project Difany Praksul
                    yang menggunakan template AdminLTE 4.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
