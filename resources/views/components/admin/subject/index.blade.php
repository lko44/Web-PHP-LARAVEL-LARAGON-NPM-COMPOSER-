<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            
            <div
                x-data="{
                    openAddModal: false,
                    openEditModal: false,
                    openShowModal: false,
                    openDeleteModal: false,

                    deleteUrl: '',

                    // EDIT
                    editId: '',
                    editName: '',
                    editDescription: '',

                    // SHOW
                    showName: '',
                    showDescription: '',

                    loadSubject(id) {
                        fetch(`/admin/subject/${id}`)
                            .then(res => res.json())
                            .then(data => {
                                this.showName = data.name;
                                this.showDescription = data.description;
                                
                                this.openShowModal = true;
                            });
                    }
                }"
                class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden">

                <!-- ADD BUTTON -->
                <div class="flex justify-end p-4">
                    <button @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        + Add Subject
                    </button>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Description</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($subjects as $s)
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">{{ $s->name }}</td>
                                <td class="px-4 py-3">{{ $s->description }}</td>

                                <td class="px-4 py-3 text-right">

                                    @php
                                        $ddId = 'subject-dropdown-' . $s->id;
                                        $btnId = $ddId . '-btn';
                                    @endphp

                                    <!-- DROPDOWN BUTTON -->
                                    <button 
                                    id="{{ $btnId }}" 
                                    data-dropdown-toggle="{{ $ddId }}"
                                    data-dropdown-trigger="click"
                                        class="p-1 text-gray-500 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                        </svg>
                                    </button>

                                    <!-- DROPDOWN MENU -->
                                    <div id="{{ $ddId }}"
                                        class="hidden z-10 w-44 bg-white rounded shadow dark:bg-gray-700">

                                        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">

                                            <li>
                                                <button
                                                    @click="loadSubject({{ $s->id }})"
                                                    class="block w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    View
                                                </button>
                                            </li>

                                            <li>
                                                <button
                                                    @click.stop="
                                                        openEditModal = true;
                                                        editId = {{ $s->id }};
                                                        editName = '{{ $s->name }}';
                                                        editDescription = '{{ $s->description }}';
                                                    "
                                                    class="block w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                                    Edit
                                                </button>
                                            </li>

                                        </ul>
                                    </div>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <!-- MODALS -->
                @include('components.admin.subject.create')
                @include('components.admin.subject.edit')
                @include('components.admin.subject.show')

            </div>
        </div>
    </section>
</x-admin.layout>
