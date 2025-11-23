<form :action="deleteUrl" method="POST">
    @csrf
    @method('DELETE')

    <p class="text-lg mb-4">Are you sure you want to delete this guardian?</p>

    <div class="flex justify-end gap-3">
        <button type="button"
                @click="openDeleteModal = false"
                class="px-4 py-2 bg-gray-500 text-white rounded">
            Cancel
        </button>

        <button class="px-4 py-2 bg-red-600 text-white rounded">
            Delete
        </button>
    </div>
</form>
