<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="overflow-x-auto overflow-visible">

            <div x-data="{
                openAddModal: false,
                openEditModal: false,
                openDeleteModal: false,
                openShowModal: false,

                // SHOW DATA
                showName: '',
                showJob: '',
                showPhone: '',
                showEmail: '',

                // EDIT DATA
                editId: '',
                editName: '',
                editJob: '',
                editPhone: '',
                editEmail: '',

                deleteUrl: '',
            }">

                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-visible z-20">

                    {{-- ADD BUTTON --}}
                    <div class="flex justify-end p-4">
                        <button @click="openAddModal = true"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            + Add Guardian
                        </button>
                    </div>

                    {{-- TABLE --}}
                    <div class="overflow-x-auto overflow-visible">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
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
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">{{ $g->name }}</td>
                                        <td class="px-4 py-3">{{ $g->Job }}</td>
                                        <td class="px-4 py-3">{{ $g->Phone }}</td>
                                        <td class="px-4 py-3">{{ $g->email }}</td>

                                        <td class="px-4 py-3 flex items-center justify-end">

                                            {{-- DROPDOWN BUTTON --}}
                                            @php
                                                $dropdownId = 'guardian-dropdown-' . $g->id;
                                                $buttonId = $dropdownId . '-button';
                                            @endphp

                                            <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                                data-dropdown-placement="bottom-end">

                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                </svg>
                                            </button>

                                            {{-- DROPDOWN --}}
                                            <div id="{{ $dropdownId }}"
                                                class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">

                                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">

                                                    {{-- SHOW --}}
                                                    <li>
                                                        <button @click="
                                                                    openShowModal = true;
                                                                    showName = '{{ $g->name }}';
                                                                    showJob  = '{{ $g->Job }}';
                                                                    showPhone = '{{ $g->Phone }}';
                                                                    showEmail = '{{ $g->email }}';
                                                                "
                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            Show
                                                        </button>
                                                    </li>

                                                    {{-- EDIT --}}
                                                    <li>
                                                        <button @click="
                                                                    openEditModal = true;
                                                                    editId = '{{ $g->id }}';
                                                                    editName = '{{ $g->name }}';
                                                                    editJob = '{{ $g->Job }}';
                                                                    editPhone = '{{ $g->Phone }}';
                                                                    editEmail = '{{ $g->email }}';
                                                                "
                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            Edit
                                                        </button>
                                                    </li>

                                                    {{-- DELETE --}}
                                                    <li>
                                                        <button @click="
                                                                    openDeleteModal = true;
                                                                    deleteUrl = '{{ route('admin.guardian.destroy', $g->id) }}'
                                                                "
                                                            class="block w-full text-left py-2 px-4 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            Delete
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


                    {{-- MODAL ADD --}}
                    <div x-show="openAddModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button @click="openAddModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.guardian.create')
                        </div>
                    </div>

                    {{-- MODAL EDIT --}}
                    <div x-show="openEditModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button @click="openEditModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.guardian.edit')
                        </div>
                    </div>

                    {{-- MODAL DELETE --}}
                    <div x-show="openDeleteModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-xl p-6 relative">
                            <button @click="openDeleteModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.guardian.delete')
                        </div>
                    </div>

                    {{-- MODAL SHOW --}}
                    <div x-show="openShowModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 relative">
                            <button @click="openShowModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.guardian.show')
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

</x-admin.layout>