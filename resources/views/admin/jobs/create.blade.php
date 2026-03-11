@extends('admin.layouts.admin')
@section('title', 'Add Job')
@section('page_title', 'Add Job Listing')
@section('breadcrumb') / <a href="{{ route('admin.jobs.index') }}">Jobs</a> / Create @endsection
@section('content')
<div class="page-header"><h1>New Job Listing</h1><a href="{{ route('admin.jobs.index') }}" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Back</a></div>
<form method="POST" action="{{ route('admin.jobs.store') }}">
    @csrf
    @include('admin.jobs._form')
    <div style="display:flex;gap:12px"><button type="submit" class="btn btn-red"><i class="fas fa-save"></i> Create Job</button><a href="{{ route('admin.jobs.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection