@extends('layouts.app') @section('heading','Add New Fine') @section('content')
<p class="muted mb-3">Enter the student and fine details below.</p><form method="POST" action="{{ route('fines.store') }}">@csrf @include('fines.form')</form>
@endsection
