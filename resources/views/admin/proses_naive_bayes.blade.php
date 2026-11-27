{{-- resources/views/admin/proses_naive_bayes.blade.php --}}

@extends('layouts.app')

@section('title', 'Proses Naive Bayes')
@section('page-title', 'Proses Naive Bayes')
@section('page-subtitle', 'Klasifikasi data menggunakan algoritma Naive Bayes.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/naive-bayes.css') }}">
@endpush

@section('content')
<div class="nb-wrap">

    {{-- ══ STEPS BAR ══ --}}
    <div class="nb-steps" id="stepsBar">
        <div class="nb-step is-active" id="step1">
            <div class="nb-step-num">1</div>
            <div class="nb-step-label"><strong>Upload Data</strong>Training &amp; Testing</div>
        </div>
        <div class="nb-step" id="step2">
            <div class="nb-step-num">2</div>
            <div class="nb-step-label"><strong>Prior</strong>Probabilitas Prior</div>
        </div>
        <div class="nb-step" id="step3">
            <div class="nb-step-num">3</div>
            <div class="nb-step-label"><strong>Likelihood</strong>Pencocokan Fitur</div>
        </div>
        <div class="nb-step" id="step4">
            <div class="nb-step-num">4</div>
            <div class="nb-step-label"><strong>Posterior</strong>Klasifikasi Hasil</div>
        </div>
    </div>

    {{-- ══ SECTION 1: UPLOAD ══ --}}
    @include('admin._section_upload')

    {{-- ══ SECTION 2: PRIOR ══ --}}
    @include('admin._section_prior')

    {{-- ══ SECTION 3: LIKELIHOOD ══ --}}
    @include('admin._section_likelihood')

    {{-- ══ SECTION 4: POSTERIOR ══ --}}
    @include('admin._section_posterior')

</div>
@endsection

@push('scripts')
    {{-- Variabel global JS — harus dimuat SEBELUM naive-bayes.js --}}
    <script>
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const CSRF = csrfMeta ? csrfMeta.content : '';

        const UPLOAD_TRAINING_URL  = '{{ route("dataset.upload-training") }}';
        const UPLOAD_TESTING_URL   = '{{ route("dataset.upload-testing") }}';
        const CHECK_TESTING_URL    = '{{ route("dataset.check-testing") }}';
        const RESET_TRAINING_URL   = '{{ route("dataset.reset-training") }}';
        const RESET_TESTING_URL    = '{{ route("dataset.reset-testing") }}';
        const PREVIEW_TRAINING_URL = '{{ route("dataset.preview-training") }}';
        const SIMPAN_PRIOR_URL     = '{{ route("naive-bayes.simpan-prior") }}';
        const PROSES_URL           = '{{ route("naive-bayes.proses") }}';
        const SIMPAN_URL           = '{{ route("naive-bayes.simpan") }}';
        const HITUNG_AKURASI_URL   = '{{ route("naive-bayes.hitung-akurasi") }}';
        const SIMPAN_AKURASI_URL   = '{{ route("naive-bayes.simpan-akurasi") }}';

        let VERSI_TRAINING_ID = null;
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="{{ asset('js/naive-bayes.js') }}"></script>
    <script src="{{ asset('js/akurasi.js') }}"></script>
@endpush