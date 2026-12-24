@extends('layouts.public')
@section('title', $course->title)
@section('meta_description', \Illuminate\Support\Str::limit($course->short_description ?: strip_tags((string) $course->description), 155))

@push('meta')
    <meta property="og:type" content="article">
    @if($image = $course->thumbnailUrl())<meta property="og:image" content="{{ $image }}">@endif
@endpush

@section('content')
@unless($isPublic)
    <div class="alert alert-warning rounded-0 mb-0 text-center">
        Mafunzo haya hayajachapishwa. Unayaona kwa sababu una ruhusa ya kuihariri; wageni hawaioni.
    </div>
@endunless

<div class="py-4 bg-dark text-white">
    <div class="container-xl">
        <nav class="small mb-2">
            <a href="{{ route('courses.index') }}" class="text-white-50">Mafunzo</a>
            @if($course->category)
                <span class="text-white-50">/</span>
                <a href="{{ route('categories.show', $course->category) }}" class="text-white-50">{{ $course->category->name }}</a>
            @endif
        </nav>
       <h1 class="mb-2 text-white">{{ $course->title }}</h1>
        @if($course->short_description)<p class="lead mb-3 text-white-50">{{ $course->short_description }}</p>@endif
        <div class="d-flex flex-wrap gap-3 small">
            <span><i class="ti ti-user me-1"></i>{{ $course->instructor->name }}</span>
            <span><i class="ti ti-chart-bar me-1"></i>{{ $course->level->label() }}</span>
            <span><i class="ti ti-language me-1"></i>{{ $course->language === 'sw' ? 'Kiswahili' : 'English' }}</span>
            <span><i class="ti ti-book me-1"></i>{{ $stats['lessons'] }} masomo</span>
            @if(($stats['students'] ?? 0) > 0)
                <li class="mb-1"><i class="ti ti-users me-2"></i>Wanafunzi {{ number_format($stats['students']) }} wamejiunga</li>
            @endif
            @if($stats['minutes'] > 0)<span><i class="ti ti-clock me-1"></i>Dakika {{ $stats['minutes'] }}</span>@endif
            @if(($stats['students'] ?? 0) > 0)
                <span><i class="ti ti-users me-1"></i>Wanafunzi {{ number_format($stats['students']) }}</span>
            @endif
        </div>
    </div>
</div>

<div class="container-xl py-4">
    <div class="row g-4">
        <div class="col-lg-4 order-first order-lg-last">
            <div class="card" style="position: sticky; top: 1rem">
                @if($image = $course->thumbnailUrl())
                    <img src="{{ $image }}" class="card-img-top" alt="{{ $course->title }}">
                @endif
                <div class="card-body">
                    @if($course->is_free)
                        <div class="h1 text-success mb-3">Bure</div>
                    @else
                        <div class="h1 mb-1">TSh {{ number_format($course->effectivePrice()) }}</div>
                        @if($course->discount_price && $course->discount_price < $course->price)
                            <div class="text-secondary mb-3">
                                <s>TSh {{ number_format($course->price) }}</s>
                                <span class="badge bg-red-lt ms-1">-{{ round((1 - $course->discount_price / $course->price) * 100) }}%</span>
                            </div>
                        @else
                            <div class="mb-3"></div>
                        @endif
                    @endif

                    @include('frontend.courses._cta')
@auth
    @if(auth()->user()->hasRole('student'))
        @php $inWishlist = auth()->user()->wishlist()->where('course_id', $course->id)->exists(); @endphp
        <form method="POST" action="{{ route('student.wishlist.toggle', $course) }}"
              class="position-absolute top-0 end-0 m-2">
            @csrf
            <button type="submit"
                    class="btn btn-icon btn-white rounded-circle shadow-sm"
                    title="{{ $inWishlist ? 'Imehifadhiwa' : 'Hifadhi' }}"
                    aria-label="{{ $inWishlist ? 'Ondoa kwenye orodha' : 'Hifadhi kwenye orodha' }}">
                <i class="ti ti-heart{{ $inWishlist ? '-filled' : '' }} fs-2 {{ $inWishlist ? 'text-red' : '' }}"></i>
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="btn btn-icon btn-white rounded-circle shadow-sm position-absolute top-0 end-0 m-2"
       aria-label="Ingia ili uhifadhi">
        <i class="ti ti-heart fs-2"></i>
    </a>
@endauth

                    <ul class="list-unstyled text-secondary small mt-4 mb-0">
                        <li class="mb-1"><i class="ti ti-book me-2"></i>{{ $stats['lessons'] }} masomo</li>
                        <li class="mb-1"><i class="ti ti-device-mobile me-2"></i>Unajifunza kwa simu au kompyuta</li>
                        <li><i class="ti ti-infinity me-2"></i>
                            Ufikiaji: {{ $course->access_days ? 'siku ' . $course->access_days : 'maisha yote' }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            @if($course->description)
                <div class="card mb-4">
                    <div class="card-header"><h2 class="card-title">Kuhusu Mafunzo haya</h2></div>
                    {{-- Maelezo yamesafishwa na Purifier wakati wa kuhifadhi --}}
                    <div class="card-body markdown">{!! $course->description !!}</div>
                </div>
            @endif

            <h2 class="mb-3">Mtaala</h2>
            @forelse($modules as $module)
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">{{ $module->title }}</h3>
                        <div class="card-actions text-secondary small">{{ $module->lessons->count() }} masomo</div>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($module->lessons as $lesson)
                            <div class="list-group-item d-flex align-items-center gap-2">
                                <i class="ti ti-{{ $lesson->content_type->icon() }} text-secondary"></i>
                                @if($lesson->is_preview)
                                    <a href="{{ route('courses.preview', [$course, $lesson]) }}" class="flex-fill">{{ $lesson->title }}</a>
                                    <span class="badge bg-azure-lt">Preview ya bure</span>
                                @else
                                    <span class="flex-fill">{{ $lesson->title }}</span>
                                    <i class="ti ti-lock text-secondary"></i>
                                @endif
                                @if($lesson->durationLabel())
                                    <span class="small text-secondary">{{ $lesson->durationLabel() }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="card"><div class="card-body text-secondary">Mtaala utaongezwa hivi karibuni.</div></div>
            @endforelse
        </div>

        @if($rating['count'] > 0)
    <h2 class="mt-4 mb-3">Maoni ya wanafunzi</h2>
    <div class="mb-3">
        <span class="h1 me-2">{{ number_format($rating['avg'], 1) }}</span>
        <span class="text-warning fs-3">★</span>
        <span class="text-secondary">({{ $rating['count'] }} maoni)</span>
    </div>
    @foreach($reviews as $item)
        <div class="card mb-2"><div class="card-body">
            <div class="d-flex justify-content-between">
                <strong>{{ $item->displayName() }}</strong>
                <span class="text-warning">{{ str_repeat('★', $item->rating) }}<span class="text-secondary">{{ str_repeat('★', 5 - $item->rating) }}</span></span>
            </div>
            @if($item->comment)<p class="mb-0 mt-1">{{ $item->comment }}</p>@endif
            <div class="small text-secondary mt-1">{{ $item->created_at->format('d/m/Y') }}</div>
        </div></div>
    @endforeach
@endif
    </div>

    @if($related->isNotEmpty())
        <h2 class="mt-5 mb-3">Mafunzo yanayofanana</h2>
        <div class="row g-3">
            @foreach($related as $item)
                <div class="col-sm-6 col-lg-4"><x-course-card :course="$item" /></div>
            @endforeach
        </div>
    @endif
</div>
@endsection