<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div x-data="{ openAddModal: false, openEditModal: false }" class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">

                <x-admin.admin-menu-table 
                    buttonLabel="Add Teacher"
                    onClick="openAddModal = true"
                />

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Subject</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teachers as $teacher)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">{{ $teacher->name }}</td>
                                    <td class="px-4 py-3">{{ $teacher->subjects->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $teacher->phone }}</td>
                                    <td class="px-4 py-3">{{ $teacher->email }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <!-- Actions -->
                                        <button @click="openEditModal = true" class="text-blue-600 hover:underline">Edit</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $teachers->links() }}
                </div>

                <!-- Modals -->
                @include('components.admin.teacher.create', ['subjects' => $subjects])
                @include('components.admin.teacher.edit')

            </div>
        </div>
    </section>
</x-admin.layout>
