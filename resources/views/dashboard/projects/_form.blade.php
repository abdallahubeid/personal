{{-- title --}}
<div class="mt-4">
    <x-input-label for="title" :value="__('Title')" />
    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $project->title)" />

    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>
{{-- Image --}}
<div class="mt-4">
    <x-input-label for="image" :value="__('Image')" />
    <x-text-input id="image" class="block mt-1 w-full" type="file" name="image" />

    @if ($project && $project->image)
        <img src="{{ asset($project->image) }}" alt="" width="80">
    @endif

    <x-input-error :messages="$errors->get('image')" class="mt-2" />
</div>
{{-- description --}}
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <textarea id="description" class="block mt-1 w-full" name="description" rows = "5">{{ old('description', $project->description) }}</textarea>

    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
{{-- link --}}
<div class="mt-4">
    <x-input-label for="link" :value="__('Link')" />
    <x-text-input id="link" class="block mt-1 w-full" type="text" name="link" :value="old('link', $project->link)" />

    <x-input-error :messages="$errors->get('link')" class="mt-2" />
</div>
