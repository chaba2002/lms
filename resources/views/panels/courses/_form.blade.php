@if($errors->any())
    <div class="alert alert-danger">Kuna makosa kwenye fomu. Tafadhali yarekebishe.</div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <x-form-input name="title" label="Jina la kozi" :required="true" :value="$course->title" />
                <x-form-textarea name="short_description" label="Maelezo mafupi" rows="2"
                    :value="$course->short_description" hint="Hadi herufi 300." />

                <div class="mb-3">
                    <label class="form-label">Maelezo kamili</label>
                    <input id="description" type="hidden" name="description" value="{{ old('description', $course->description) }}">
                    <trix-editor input="description" class="form-control" style="min-height: 14rem"></trix-editor>
                    @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <x-form-select name="category_id" label="Kundi" :options="$categories"
                    :selected="$course->category_id" placeholder="Chagua kundi" :required="true" />

                @if(auth()->user()->isAdmin())
                    <x-form-select name="instructor_id" label="Mwalimu" :options="$instructors"
                        :selected="$course->instructor_id ?? auth()->id()" :required="true" />
                        <input type="hidden" name="is_featured" value="0">
                        <label class="form-check form-switch mb-3">
                            <input type="checkbox" class="form-check-input" name="is_featured" value="1"
                                @checked(old('is_featured', $course->is_featured))>
                            <span class="form-check-label">Onyesha ukurasa wa mwanzo (featured)</span>
                        </label>
                @endif

                <x-form-select name="level" label="Kiwango" :options="$levels"
                    :selected="$course->level?->value ?? 'beginner'" />
                <x-form-select name="language" label="Lugha"
                    :options="['sw' => 'Kiswahili', 'en' => 'English']" :selected="$course->language ?? 'sw'" />
                <x-form-input name="duration_minutes" type="number" min="0" label="Muda wa kozi (dakika)"
                    :value="$course->duration_minutes ?? 0" />
                <x-form-input name="access_days" type="number" min="1" label="Siku za kufikia Mafunzo"
                    :value="$course->access_days" hint="Acha tupu = maisha yote." />
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Bei</h3></div>
            <div class="card-body">
                <input type="hidden" name="is_free" value="0">
                <label class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input" name="is_free" value="1" id="is_free"
                           @checked(old('is_free', $course->is_free))>
                    <span class="form-check-label">Mafunzo ni bure</span>
                </label>
                <div id="price-fields">
                    <x-form-input name="price" type="number" min="0" label="Bei (TSh)" :value="$course->price ?? 0" />
                    <x-form-input name="discount_price" type="number" min="0" label="Bei ya punguzo (TSh)"
                        :value="$course->discount_price" hint="Acha tupu kama hakuna punguzo." />
                </div>
                @if(auth()->user()->isAdmin())
    <x-form-input name="affiliate_percent" type="number" step="0.01" min="0" max="90"
                  label="Commission ya affiliate (%)" :value="$course->affiliate_percent" />
    <small class="form-hint">Acha tupu = asilimia ya kawaida ({{ config('lms.affiliate.default_percent', 10) }}%). Weka 0 kuzima affiliate kwenye Mafunzo haya.</small>
@endif
                <hr>
                    <input type="hidden" name="certificate_enabled" value="0">
                    <label class="form-check form-switch mb-0">
                        <input type="checkbox" class="form-check-input" name="certificate_enabled" value="1"
                            @checked(old('certificate_enabled', $course->exists ? $course->certificate_enabled : true))>
                        <span class="form-check-label">Toa cheti baada ya kumaliza</span>
                    </label>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <label class="form-label">Picha ya jalada</label>
                @if($course->exists && ($url = $course->thumbnailUrl()))
                    <img src="{{ $url }}" class="img-fluid rounded mb-2" alt="">
                @endif
                <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('thumbnail') is-invalid @enderror">
                @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <small class="form-hint">JPG, PNG au WebP, hadi MB 2. Uwiano wa 16:9 unapendekezwa.</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const free = document.getElementById('is_free');
    const box = document.getElementById('price-fields');
    const sync = () => box.querySelectorAll('input').forEach(i => i.disabled = free.checked);
    free.addEventListener('change', sync);
    sync();
</script>
@endpush