<x-layouts.app title="Student Details">

    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Student Details</h1>

        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><dt class="text-sm font-medium text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->id }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->name }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Email</dt><dd class="mt-1 break-words font-semibold text-gray-900">{{ $student->email }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Phone</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd></div>
            <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Address</dt><dd class="mt-1 text-gray-900">{{ $student->address ?? 'N/A' }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Date of Birth</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') ?? 'N/A' }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Age</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'N/A' }}</dd></div>
        </dl>

        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700">Edit Student</a>
            <a href="{{ route('students.index') }}" class="inline-flex justify-center rounded-md border border-gray-300 px-4 py-2.5 font-medium text-gray-700 hover:bg-gray-50">Back to Students</a>
        </div>
    </section>

</x-layouts.app>