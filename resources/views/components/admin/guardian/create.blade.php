<h2 class="text-xl font-bold mb-4">Add Guardian</h2>

<form action="{{ route('admin.guardian.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label class="block font-medium">Name</label>
        <input type="text" name="name" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Job</label>
        <input type="text" name="job" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Phone</label>
        <input type="text" name="phone" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-medium">Email</label>
        <input type="email" name="email" class="w-full border p-2 rounded">
    </div>

    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        Save
    </button>
</form>
