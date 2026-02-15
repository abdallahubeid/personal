{{-- name --}}
<div class="mt-4">
    <x-input-label for="name" :value="__('Name')" />
    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $skill->name)" />

    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
