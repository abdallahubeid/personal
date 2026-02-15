{{-- start_date --}}
<div class="mt-4">
    <x-input-label for="start_date" :value="__('Start date')" />
    <x-text-input id="start_date" class="block mt-1 w-full" type="text" name="start_date" :value="old('start_date', $education->start_date)" />

    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
{{-- end_date --}}
<div class="mt-4">
    <x-input-label for="end_date" :value="__('End date')" />
    <x-text-input id="end_date" class="block mt-1 w-full" type="text" name="end_date" :value="old('end_date', $education->end_date)" />

    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
{{-- college --}}
<div class="mt-4">
    <x-input-label for="college" :value="__('College')" />
    <x-text-input id="college" class="block mt-1 w-full" type="text" name="college" :value="old('college', $education->college)" />

    <x-input-error :messages="$errors->get('college')" class="mt-2" />
</div>
{{-- location --}}
<div class="mt-4">
    <x-input-label for="location" :value="__('Location')" />
    <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location', $education->location)" />

    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>
{{-- academic_degree --}}
<div class="mt-4">
    <x-input-label for="academic_degree" :value="__('Academic Degree')" />
    <x-text-input id="academic_degree" class="block mt-1 w-full" type="text" name="academic_degree"
        :value="old('academic_degree', $education->academic_degree)" />

    <x-input-error :messages="$errors->get('academic_degree')" class="mt-2" />
</div>
{{-- field --}}
<div class="mt-4">
    <x-input-label for="field" :value="__('Field')" />
    <x-text-input id="field" class="block mt-1 w-full" type="text" name="field"
        :value="old('field', $education->field)" />

    <x-input-error :messages="$errors->get('field')" class="mt-2" />
</div>
{{-- description --}}
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <textarea id="description" class="block mt-1 w-full" name="description"
        rows = "5">{{ old('description', $education->description) }}</textarea>

    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
