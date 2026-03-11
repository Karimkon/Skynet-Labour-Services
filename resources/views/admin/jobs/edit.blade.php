@extends('admin.layouts.admin')
@section('title', 'Edit Job')
@section('page_title', 'Edit Job Listing')
@section('breadcrumb') / <a href="{{ route('admin.jobs.index') }}">Jobs</a> / Edit @endsection
@section('content')
<div class="page-header"><h1>Edit: {{ $job->title }}</h1><a href="{{ route('admin.jobs.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a></div>
<form method="POST" action="{{ route('admin.jobs.update', $job) }}">
    @csrf @method('PUT')
    @include('admin.jobs._form')
    <div style="display:flex;gap:12px"><button type="submit" class="btn btn-red"><i class="fas fa-save"></i> Update Job</button><a href="{{ route('admin.jobs.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection