<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Submit Feedback
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h2 class="text-xl font-bold mb-4">Submit Feedback</h2>
        <form method="POST" action="{{ route('form.submit') }}">
            @csrf
            <textarea name="message" rows="4" class="w-full border p-2 rounded" placeholder="Your message...">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
        </form>
    </div>
</x-app-layout>