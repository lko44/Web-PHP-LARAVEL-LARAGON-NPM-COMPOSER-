<div @click.away="openEditModal = false"
    x-show="openEditModal"
    x-transition 
    class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">
        <button 
            @click="openEditModal = false"
            class="absolute top-2 right-3 text-gray-400 hover:text-gray-600"
        >
            ✕
        </button>

        <h2 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">Edit Classroom</h2>

        <form :action="'/admin/classroom/' + editId" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                Classroom Name
            </label>
            <input 
                type="text" 
                x-model="editName"
                name="name"
                required
                class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-gray-200"
            >

            <button 
                type="submit"
                class="w-full mt-4 bg-yellow-600 hover:bg-yellow-700 text-white py-2 rounded-lg"
            >
                Update
            </button>
        </form>
    </div>
</div>
