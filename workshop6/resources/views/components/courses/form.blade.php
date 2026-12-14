@props(['course'])

<div class="space-y-5">
    <x-form-input name="name" label="Name" :value="$course->name" />
    <x-form-textarea name="description" label="Description" :value="$course->description" />
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
                      :value="$course->duration" />
        <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
                      :value="$course->fee" />
    </div>

    <x-form-select name="difficulty" label="Difficulty"
                   :options="\App\Models\Course::DIFFICULTIES" :value="$course->difficulty" />

    <div class="form-group checkbox">
        {{-- A browser does not send an unchecked checkbox, so the hidden input sends 0 instead --}}
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                   @checked(old('is_active', $course->is_active))>
            Active
        </label>
        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
