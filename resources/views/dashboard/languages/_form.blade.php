{{-- name --}}
<div class="mt-4">
    <x-input-label for="title_language" :value="__('Language')" />
    <x-text-input id="title_language" class="block mt-1 w-full" type="text" name="title_language" :value="old('title_language', $language->title_language)" />

    <x-input-error :messages="$errors->get('title_language')" class="mt-2" />
</div>
