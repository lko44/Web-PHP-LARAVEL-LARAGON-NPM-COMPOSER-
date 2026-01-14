<div @click.away="openShowModal = false">
    <h2 class="text-xl font-bold mb-4">Student Details</h2>

    <p class="text-gray-700 dark:text-gray-300 mb-2">
        <strong>Name:</strong> <span x-text="showName"></span>
    </p>

    <p class="text-gray-700 dark:text-gray-300 mb-2">
        <strong>Classroom:</strong> <span x-text="showClassroom"></span>
    </p>

    <p class="text-gray-700 dark:text-gray-300 mb-2">
        <strong>Email:</strong> <span x-text="showEmail"></span>
    </p>

    <p class="text-gray-700 dark:text-gray-300 mb-2">
        <strong>Birthday:</strong> <span x-text="showBirthday"></span>
    </p>

    <p class="text-gray-700 dark:text-gray-300 mb-2">
        <strong>Address:</strong> <span x-text="showAddress"></span>
    </p>

    <button @click="openShowModal = false"
        class="mt-4 px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
        Close
    </button>
</div>
