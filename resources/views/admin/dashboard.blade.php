@extends('layouts.panel')
@section('title', 'Dashboard')

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Wanafunzi" :value="$stats['students']" icon="users" /></div>
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Walimu" :value="$stats['instructors']" icon="chalkboard" color="azure" /></div>
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Kozi zote" :value="$stats['courses']" icon="books" color="orange" /></div>
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Zilizochapishwa" :value="$stats['published']" icon="circle-check" color="green" /></div>

    <div class="col-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Kozi za hivi karibuni</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Kozi</th><th>Mwalimu</th><th>Hali</th><th>Tarehe</th></tr></thead>
                    <tbody>
                    @forelse($latestCourses as $course)
                        <tr>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->instructor->name }}</td>
                            <td><x-status-badge :status="$course->status" /></td>
                            <td class="text-secondary">{{ $course->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Hakuna kozi bado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection