   <x-slot:judul>Guardian Details</x-slot:judul>

    <div class="p-6 max-w-lg mx-auto">

        <h2 class="text-xl font-bold mb-4">Guardian Detail</h2>

        <div class="space-y-2">
            <p><strong>Name:</strong> <span x-text="showName"></span></p>
            <p><strong>Job:</strong> <span x-text="showJob"></span></p>
            <p><strong>Phone:</strong> <span x-text="showPhone"></span></p>
            <p><strong>Email:</strong> <span x-text="showEmail"></span></p>

        </div>

        <a href="{{ route('admin.guardian.index') }}"
            class="inline-block mt-6 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            Back
        </a>
    </div>
