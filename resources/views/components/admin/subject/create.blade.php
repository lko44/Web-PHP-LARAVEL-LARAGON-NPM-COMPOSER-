<div @click.away="openEditModal = false"
    x-show="openAddModal"
    x-transition
    class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
    style="display: none;"
>
    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md">
        
        <h2 class="text-xl font-bold mb-4">Add Subject</h2>

        <form action="{{ route('admin.subject.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="font-medium block">Name</label>
                <input type="text" name="name" required class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="font-medium block">Description</label>
                <textarea name="description" required class="w-full border p-2 rounded"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button 
                    type="button"
                    @click="openAddModal = false"
                    class="px-4 py-2 bg-gray-500 text-white rounded"
                >
                    Cancel
                </button>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Save
                </button>
            </div>

        </form>

    </div>
</div>
