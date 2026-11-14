<x-form-input name="name" label="Jina la kundi" :required="true" :value="$category->name" />
<x-form-textarea name="description" label="Maelezo" rows="3" :value="$category->description" />
<x-form-input name="sort_order" type="number" min="0" label="Mpangilio wa kuonyeshwa" :value="$category->sort_order" />

<input type="hidden" name="is_active" value="0">
<label class="form-check form-switch">
    <input type="checkbox" class="form-check-input" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
    <span class="form-check-label">Linaonekana kwa wanafunzi</span>
</label>