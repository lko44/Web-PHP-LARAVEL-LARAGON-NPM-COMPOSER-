<div @click.away="openEditModal = false"
    x-show="openEditModal"
    class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center">

    <div @click.away="openEditModal = false"
        class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md">

        <h2 class="text-xl font-bold mb-4">Edit Subject</h2>

        <form :action="`/admin/subject/${editId}`" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="font-medium">Name</label>
                <input type="text" name="name" x-model="editName" class="w-full border p-2 rounded" required>
            </div>

            <div>
                <label class="font-medium">Description</label>
                <textarea name="description" x-model="editDescription" required class="w-full border p-2 rounded"></textarea>
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </form>

    </div>
</div>
