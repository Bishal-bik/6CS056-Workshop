<x-layouts.app title="Edit Course">

    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-form-input
                name="name"
                label="Course Name"
                :value="$course->name"
                required
            />

            <x-form-textarea
                name="description"
                label="Description"
                :value="$course->description"
            />

            <x-form-input
                name="duration"
                label="Duration"
                :value="$course->duration"
                required
            />

            <x-form-input
                name="fee"
                label="Fee"
                type="number"
                step="0.01"
                :value="$course->fee"
                required
            />

            <div>
                <label for="difficulty" class="mb-1.5 block text-sm font-medium text-gray-700">Difficulty</label>
                <select name="difficulty" id="difficulty" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                    @foreach (['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
                @error('difficulty')
                    <span class="mt-1.5 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="is_active" class="mb-1.5 block text-sm font-medium text-gray-700">Status</label>
                <select name="is_active" id="is_active" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                    <option value="1" @selected((string) old('is_active', (int) $course->is_active) === '1')>Active</option>
                    <option value="0" @selected((string) old('is_active', (int) $course->is_active) === '0')>Inactive</option>
                </select>
                @error('is_active')
                    <span class="mt-1.5 block text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Update Course</button>
        </form>

        <a href="{{ route('courses.index') }}" class="mt-5 inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
    </section>

</x-layouts.app>