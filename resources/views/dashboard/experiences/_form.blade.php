{{-- start_date --}}
<div class="mt-4">
    <x-input-label for="start_date" :value="__('Start date')" />
    <x-text-input id="start_date" class="block mt-1 w-full" type="text" name="start_date" :value="old('start_date', $experience->start_date)" />

    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
{{-- end_date --}}
<div class="mt-4">
    <x-input-label for="end_date" :value="__('End date')" />
    <x-text-input id="end_date" class="block mt-1 w-full" type="text" name="end_date" :value="old('end_date', $experience->end_date)" />

    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
{{-- field --}}
<div class="mt-4">
    <x-input-label for="field" :value="__('Field')" />
    <x-text-input id="field" class="block mt-1 w-full" type="text" name="field" :value="old('field', $experience->field)" />

    <x-input-error :messages="$errors->get('field')" class="mt-2" />
</div>
{{-- company --}}
<div class="mt-4">
    <x-input-label for="company" :value="__('Company')" />
    <x-text-input id="company" class="block mt-1 w-full" type="text" name="company" :value="old('company', $experience->company)" />

    <x-input-error :messages="$errors->get('company')" class="mt-2" />
</div>
{{-- location --}}
<div class="mt-4">
    <x-input-label for="location" :value="__('Location')" />
    <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location', $experience->location)" />

    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>
{{-- description --}}
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <textarea id="description" class="block mt-1 w-full" name="description"
        rows = "5">{{ old('description', $experience->description) }}</textarea>

    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
