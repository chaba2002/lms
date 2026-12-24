<form method="GET" action="{{ $action }}" class="card mb-4">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-12 col-md">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tafuta Mafunzo...">
            </div>

            @if(! empty($categories))
                <div class="col-6 col-md-2">
                    <select name="category" class="form-select">
                        <option value="">Makundi yote</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-6 col-md-2">
                <select name="level" class="form-select">
                    <option value="">Viwango vyote</option>
                    @foreach(\App\Enums\CourseLevel::cases() as $lvl)
                        <option value="{{ $lvl->value }}" @selected(request('level') === $lvl->value)>{{ $lvl->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="price" class="form-select">
                    <option value="">Zote</option>
                    <option value="free" @selected(request('price') === 'free')>Bure</option>
                    <option value="paid" @selected(request('price') === 'paid')>Za kulipia</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <select name="sort" class="form-select">
                    @foreach($sorts as $key => $label)
                        <option value="{{ $key }}" @selected(request('sort', 'new') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-auto"><button class="btn btn-primary w-100">Chuja</button></div>
        </div>
    </div>
</form>