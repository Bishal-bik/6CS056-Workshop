<x-layouts.app title="Edit Student">

    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

        <x-students.form
            :student="$student"
            :action="route('students.update', $student)"
            method="PUT"
            buttonText="Update Student"
        />

        <a href="{{ route('students.index') }}" class="mt-5 inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Students</a>
    </section>

</x-layouts.app>