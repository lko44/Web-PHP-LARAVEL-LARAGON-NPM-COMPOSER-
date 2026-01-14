<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div x-data="{
                openAddModal: false,
                openEditModal: false,
                openDeleteModal: false,
                openShowModal: false,
                showName: '',
                showJob: '',
                showPhone: '',
                showEmail: '',
                editId: '',
                editName: '',
                editJob: '',
                editPhone: '',
                editEmail: '',
                deleteUrl: '',
            }" class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">

                <x-admin.admin-menu-table
                    buttonLabel="Add Guardian"
                    onClick="openAddModal = true"
                />

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Job</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($guardian as $g)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">{{ $g->name }}</td>
                                    <td class="px-4 py-3">{{ $g->Job }}</td>
                                    <td class="px-4 py-3">{{ $g->Phone }}</td>
                                    <td class="px-4 py-3">{{ $g->email }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <button @click="
                                            openShowModal = true;
                                            showName = '{{ $g->name }}';
                                            showJob = '{{ $g->Job }}';
                                            showPhone = '{{ $g->Phone }}';
                                            showEmail = '{{ $g->email }}';
                                        " class="text-blue-600 hover:underline">Show</button>
                                        <button @click="
                                            openEditModal = true;
                                            editId = {{ $g->id }};
                                            editName = '{{ $g->name }}';
                                            editJob = '{{ $g->Job }}';
                                            editPhone = '{{ $g->Phone }}';
                                            editEmail = '{{ $g->email }}';
                                        " class="text-green-600 hover:underline">Edit</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $guardian->links() }}
                </div>

                <!-- Modals -->
                <div x-show="openAddModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                        <button @click="openAddModal = false" class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                        @include('components.admin.guardian.create')
                    </div>
                </div>

                <div x-show="openEditModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                        <button @click="openEditModal = false" class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                        @include('components.admin.guardian.edit')
                    </div>
                </div>

                <div x-show="openShowModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 relative">
                        <button @click="openShowModal = false" class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                        @include('components.admin.guardian.show')
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-admin.layout>