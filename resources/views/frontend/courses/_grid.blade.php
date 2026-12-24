@if($courses->isEmpty())
    <div class="card"><div class="card-body text-center text-secondary py-5">
        Hakuna Mafunzo yaliyopatikana. Jaribu kubadilisha utafutaji wako.
    </div></div>
@else
    <div class="row g-3">
        @foreach($courses as $course)
            <div class="col-sm-6 col-lg-4"><x-course-card :course="$course" /></div>
        @endforeach
    </div>

    @if($courses->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $courses->links() }}</div>
    @endif
@endif