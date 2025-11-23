<!-- MODAL EDIT TEACHER -->
<div @click.away="openEditModal = false"
    x-cloak
    x-show="openEditModal"
    x-transition.opacity
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">

        <!-- Close Button -->
        <button @click="openEditModal = false"
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
            ✕
        </button>

        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Edit Teacher</h2>

        <form method="POST" :action="`/admin/teacher/${editId}`">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" x-model="editName" name="name"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" x-model="editEmail" name="email"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" x-model="editPhone" name="phone"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>
            
            <div class="mb-3">
                <label class="block mb-1 font-medium">Address</label>
                <input type="text" x-model="editAddress" name="adress"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>
            
            <div class="mb-3">
                <label class="block mb-1 font-medium">Subject</label>
                <select x-model="editSubject" name="subject_id"
                    class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            

            <button type="submit"
                :disabled="!editName || !editEmail || !editPhone || !editSubject"
                class="mt-4 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed">
                Save Changes
            </button>
            
        </form>

    </div>
</div>
