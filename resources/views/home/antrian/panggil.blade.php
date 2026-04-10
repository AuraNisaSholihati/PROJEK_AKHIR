@extends('layouts.master')

@section('content')

<div class="container text-center" style="margin-top:100px">

<h1 style="font-size:40px;font-weight:bold;">
SILAKAN MENUJU LOKET
</h1>

<div style="font-size:120px;font-weight:bold;color:#007bff;margin-top:20px;">
{{ $antrian->no_antrian }}
</div>

<h2 class="mt-3">
{{ $antrian->warga->nama_warga }}
</h2>

<div class="mt-5">

<a href="{{ route('antrian.index') }}" class="btn btn-primary">
Kembali
</a>

<button onclick="panggilSuara()" class="btn btn-success ml-2">
🔊 Putar Suara Lagi
</button>

</div>

</div>

<script>

function panggilSuara(){

var text = "Atas nama {{ $antrian->warga->nama_warga }}, nomor antrian {{ $antrian->no_antrian }}, silakan menuju loket pelayanan.";

var msg = new SpeechSynthesisUtterance(text);

msg.lang = "id-ID";
msg.rate = 0.9;
msg.pitch = 1;

speechSynthesis.speak(msg);

}

window.onload = function(){
panggilSuara();
}

</script>

@endsection