@extends('errors.layout')

@section('title', '403 - Akses Dibatasi | OpenDonasi')
@section('code', '403')
@section('svg_code', '403')

@section('badge', 'Opss.. • Akses Terbatas / Ditolak')

@section('headline')
    Akses halaman dibatasi, namun <span style="color:var(--primary)">pintu kebaikan selalu terbuka.</span>
@endsection

@section('message', 'Akun atau sesi Anda saat ini tidak memiliki hak akses untuk membuka halaman ini. Silakan kembali ke beranda, atau hubungi administrator jika Anda memerlukan otorisasi.')

