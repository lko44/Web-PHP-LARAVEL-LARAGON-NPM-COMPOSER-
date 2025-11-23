<div @click.away="openShowModal = false" x-show="openShowModal" x-transition
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 relative">
        <button @click="openShowModal = false"
            class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

        <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">
            Classroom Details
        </h2>

        <div class="mb-3">
            <p class="font-medium text-gray-700 dark:text-gray-300">Room Name:</p>
            <p class="text-gray-900 dark:text-white" x-text="showName"></p>
        </div>

        <div>
            <p class="font-medium text-gray-700 dark:text-gray-300">Students:</p>
            <template x-for="student in showStudents" :key="student">
                <p class="text-gray-900 dark:text-white" x-text="student"></p>
            </template>
        </div>
    </div>
</div>