<!-- SHOW TEACHER MODAL -->
<div @click.away="openEditModal = false"
    x-cloak
    x-show="openShowModal"
    x-transition.opacity
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">

        <!-- Close Button -->
        <button @click="openShowModal = false"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">
            Teacher Detail
        </h2>

        <div class="space-y-3">

            <div>
                <span class="font-semibold">Name:</span>
                <p class="text-gray-700 dark:text-gray-300" x-text="showName"></p>
            </div>

            <div>
                <span class="font-semibold">Subject:</span>
                <p class="text-gray-700 dark:text-gray-300" x-text="showSubject"></p>
            </div>

            <div>
                <span class="font-semibold">Phone:</span>
                <p class="text-gray-700 dark:text-gray-300" x-text="showPhone"></p>
            </div>

            <div>
                <span class="font-semibold">Email:</span>
                <p class="text-gray-700 dark:text-gray-300" x-text="showEmail"></p>
            </div>

            <div>
                <span class="font-semibold">Address:</span>
                <p class="text-gray-700 dark:text-gray-300" x-text="showAddress"></p>
            </div>

        </div>

        <button
            @click="openShowModal = false"
            class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
        >
            Close
        </button>

    </div>
</div>
