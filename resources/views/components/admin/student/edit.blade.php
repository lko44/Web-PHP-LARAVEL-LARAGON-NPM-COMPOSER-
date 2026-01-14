<form :action="'/admin/student/' + editId" method="POST">
    @csrf
    @method('PUT')
    <div @click.away="openEditModal = false">
        <h2 class="text-xl font-bold mb-4">Edit Student</h2>

        <!-- Name -->
        <label class="block text-gray-700 dark:text-gray-300">Name</label>
        <input type="text" name="name" x-model="editName" required
            class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white">

        <!-- Email -->
        <label class="block mt-3 text-gray-700 dark:text-gray-300">Email</label>
        <input type="email" name="email" x-model="editEmail" required
            class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white">

        <!-- Classroom -->
        <label class="block mt-3 text-gray-700 dark:text-gray-300">Classroom</label>
        <select name="classroom_id" required class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            @foreach ($classrooms as $classroom)
                <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
            @endforeach
        </select>

        <!-- Address -->
        <label class="block mt-3 text-gray-700 dark:text-gray-300">Address</label>
        <input type="text" name="adress" x-model="editAddress" required
            class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white">

        <!-- Birthday -->
        <label class="block mt-3 text-gray-700 dark:text-gray-300">Birthday</label>
        <input type="date" name="Birthday" x-model="editBirthday" required
            class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            

        <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Save Changes
        </button>
    </div>
</form>