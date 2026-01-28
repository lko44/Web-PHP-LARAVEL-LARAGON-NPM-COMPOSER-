<h2 class="text-xl font-bold mb-4">Add Guardian</h2>

<form action="{{ route('admin.guardian.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label class="block font-medium">Name</label>
        <input type="text" name="name" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Job</label>
        <input type="text" name="Job" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Phone</label>
        <input type="text" name="phone" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Email</label>
        <input type="email" name="email" class="w-full border p-2 rounded">
    </div>

    <div class="flex justify-end space-x-2">
        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded-md hover:bg-blue-800">
            Save
        </button>
</form>