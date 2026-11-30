@extends('layouts.panel')
@section('title', 'Andikisha mwanafunzi')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.enrollments.store') }}" novalidate>
        @csrf
        <div class="card-body">
            <x-form-input name="phone" type="tel" label="Namba ya simu ya mwanafunzi" :required="true" placeholder="0712 345 678" />
            <x-form-select name="course_id" label="Kozi (zilizochapishwa)" :options="$courses" placeholder="Chagua kozi" :required="true" />
            <small class="form-hint">Muda wa kufikia unafuata mipangilio ya kozi.</small>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.enrollments.index') }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Andikisha</button>
        </div>
    </form>
</div>
@endsection