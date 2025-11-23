<form :action="'/admin/guardian/' + editId" method="POST" class="space-y-4">
    @csrf
    @method('PUT')
    <div @click.away="openEditModal = false">
        <div>
            <label class="block font-medium">Name</label>
            <input type="text" name="name" x-model="editName" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium">Job</label>
            <input type="text" name="Job" x-model="editJob" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium">Phone</label>
            <input type="text" name="Phone" x-model="editPhone" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium">Email</label>
            <input type="email" name="email" x-model="editEmail" class="w-full border p-2 rounded">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            Update
        </button>
    </div>
</form>