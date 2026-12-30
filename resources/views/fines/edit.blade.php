@extends('layouts.app') @section('heading','Edit Fine Record') @section('content')
<p class="muted mb-3">Update the selected fine record.</p><form method="POST" action="{{ route('fines.update',$fine) }}">@csrf @method('PUT') @include('fines.form')</form>
@endsection
