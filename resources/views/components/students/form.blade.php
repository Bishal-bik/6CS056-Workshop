@props([
    'student' => null,
    'action',
    'method' => 'POST',
    'buttonText' => 'Save Student',
])

<form action="{{ $action }}" method="POST" class="space-y-5">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form-input
        name="name"
        label="Full Name"
        :value="$student?->name"
        required
    />

    <x-form-input
        name="email"
        label="Email"
        type="email"
        :value="$student?->email"
        required
    />

    <x-form-input
        name="phone"
        label="Phone"
        :value="$student?->phone"
        required
    />

    <x-form-textarea
        name="address"
        label="Address"
        :value="$student?->address"
    />

    <x-form-input
        name="date_of_birth"
        label="Date of Birth"
        type="date"
        :value="$student?->date_of_birth?->format('Y-m-d')"
    />

    <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">
        {{ $buttonText }}
    </button>
</form>