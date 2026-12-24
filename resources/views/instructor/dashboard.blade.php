@extends('layouts.panel')
@section('title', 'Dashboard ya Mwalimu')

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Mafunzo zangu" :value="$stats['courses']" icon="books" /></div>
    <div class="col-sm-6 col-lg-3"><x-stat-card label="Zilizochapishwa" :value="$stats['published']" icon="circle-check" color="green" /></div>

    <div class="col-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Mafunzo yangu ya hivi karibuni</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Mafunzo</th><th>Hali</th><th>Tarehe</th></tr></thead>
                    <tbody>
                    @forelse($latestCourses as $course)
                        <tr>
                            <td>{{ $course->title }}</td>
                            <td><x-status-badge :status="$course->status" /></td>
                            <td class="text-secondary">{{ $course->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">Bado hujaunda Mafunzo.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection