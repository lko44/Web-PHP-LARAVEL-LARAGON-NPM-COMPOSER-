<div @click.away="openEditModal = false"
    x-cloak
    x-show="openAddModal"
    x-transition.opacity
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">

        <button @click="openAddModal = false"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Add Teacher</h2>

        <form action="{{ route('admin.teacher.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="block font-medium">Name</label>
                <input type="text" name="name" x-model="createName"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block font-medium">Subject</label>
                <select name="subject_id" x-model="createSubject"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="block font-medium">Phone</label>
                <input type="text" name="phone" x-model="createPhone"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block font-medium">Email</label>
                <input type="email" name="email" x-model="createEmail"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block font-medium">Adress</label>
                <input type="text" name="adress" x-model="createAdress"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <button type="submit"
                :disabled="!createName || !createSubject || !createPhone || !createEmail || !createAdress"
                class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                Save
            </button>

        </form>

    </div>
</div>
