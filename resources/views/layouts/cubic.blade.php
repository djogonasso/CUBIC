{{--
|=================================================================
| CUBIC BANK — Layout principal intermédiaire
| Fichier : resources/views/layouts/cubic.blade.php
|
| Toutes les vues du projet doivent étendre CE layout :
|   @extends('layouts.cubic')   ← au lieu de adminlte::page
|
| Ce layout centralise :
|   - L'extension de adminlte::page
|   - Le script auto-scroll sidebar vers le menu actif
|=================================================================
--}}

@extends('layouts.cubic')

{{-- ============================================================
     Le contenu de chaque vue est transmis tel quel via @yield
     AdminLTE::page expose : title, content_header, content, css, js
     ============================================================ --}}

@push('js')
<script src="{{ asset('vendor/cubic/sidebar-active-scroll.js') }}"></script>
@endpush
