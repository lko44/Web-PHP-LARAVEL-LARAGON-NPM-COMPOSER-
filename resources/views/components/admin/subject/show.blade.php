<div @click.away="openEditModal = false"
    x-show="openShowModal"
    x-transition
    class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center"
    style="display: none;"
>
    <div @click.away="openShowModal = false"
        class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-md">
        
        <h2 class="text-xl font-bold mb-4">Subject Detail</h2>

        <p><strong>Name:</strong> <span x-text="showName"></span></p>
        <p><strong>Description:</strong> <span x-text="showDescription"></span></p>

        <button @click="openShowModal = false"
            class="mt-4 px-4 py-2 bg-gray-600 text-white rounded">
            Close
        </button>
    </div>
</div>
