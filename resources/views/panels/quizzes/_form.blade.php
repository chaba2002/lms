<x-form-input name="title" label="Jina la mtihani" :required="true" :value="$quiz->title" />
<x-form-textarea name="description" label="Maelezo / maagizo" rows="2" :value="$quiz->description" />
    <div class="mb-3">
    <label class="form-label">Mtihani huu ni wa somo gani?</label>
    <select name="lesson_id" class="form-select">
        <option value="">Mtihani wa mwisho wa Mafunzo (si wa somo)</option>
        @foreach($lessons as $id => $title)
            <option value="{{ $id }}" @selected(old('lesson_id', $quiz->lesson_id) == $id)>{{ $title }}</option>
        @endforeach
    </select>
</div>
<div class="row">
    <div class="col-md-4"><x-form-input name="pass_mark" type="number" min="1" max="100" label="Alama ya kufaulu (%)" :required="true" :value="$quiz->pass_mark ?? 70" /></div>
    <div class="col-md-4"><x-form-input name="max_attempts" type="number" min="1" label="Idadi ya majaribio" :value="$quiz->max_attempts" hint="Acha tupu = bila kikomo." /></div>
    <div class="col-md-4"><x-form-input name="time_limit_minutes" type="number" min="1" label="Muda (dakika)" :value="$quiz->time_limit_minutes" hint="Acha tupu = bila kikomo." /></div>
</div>
<input type="hidden" name="is_required" value="0">
<label class="form-check form-switch mb-0">
    <input type="checkbox" class="form-check-input" name="is_required" value="1" @checked(old('is_required', $quiz->is_required ?? true))>
    <span class="form-check-label">Lazima kufaulu ili kupata cheti</span>
</label>