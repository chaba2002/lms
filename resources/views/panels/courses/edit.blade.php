@extends('layouts.panel')
@section('title', 'Hariri kozi')

@section('actions')
    <a href="{{ route($prefix . '.courses.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('actions')
    <a href="{{ route($prefix . '.courses.builder', $course) }}" class="btn btn-primary">
        <i class="ti ti-list-details me-1"></i> Mtaala (moduli na masomo)
    </a>
    <a href="{{ route($prefix . '.courses.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection