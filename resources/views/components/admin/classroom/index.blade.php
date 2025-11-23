<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div x-data="{
                openAddModal: false,
                openDeleteModal: false,
                openEditModal: false,
                openShowModal: false,
                deleteUrl: '',
                editId: '',
                editName: '',
                showName: '',
                showStudents: []
            }">

                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-visible z-20">


                    {{-- Button Add --}}
                    <div class="flex justify-end p-4">
                        <button @click="openAddModal = true"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            + Add Classroom
                        </button>
                    </div>

                    {{-- Modal Add --}}
                    <div x-show="openAddModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button @click="openAddModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.classroom.create')
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-4 py-3">#</th>
                                    <th class="px-4 py-3">Room Name</th>
                                    <th class="px-4 py-3">Students List</th>
                                    <th class="px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classrooms as $classroom)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">{{ $classroom->name }}</td>
                                        <td class="px-4 py-3">
                                            @foreach ($classroom->students as $student)
                                                {{ $student->name }}<br>
                                            @endforeach
                                        </td>
                                        <td class="px-4 py-3 flex items-center justify-end">
                                            @php
                                                $dropdownId = 'classroom-dropdown-' . $classroom->id;
                                                $buttonId = $dropdownId . '-button';
                                            @endphp

                                            <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                                data-dropdown-placement="bottom-end">

                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                </svg>
                                            </button>

                                            <div id="{{ $dropdownId }}"
                                                class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                                    <li>
                                                        <button @click="
                                                               openShowModal = true;
                                                               showName = '{{ $classroom->name }}';
                                                               showStudents = {{ json_encode($classroom->students->pluck('name')) }};
                                                           "
                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            Show
                                                        </button>

                                                    </li>
                                                    <li>
                                                        <button
                                                            @click="openEditModal = true; editId = {{ $classroom->id }}; editName = '{{ $classroom->name }}'"
                                                            class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                            Edit
                                                        </button>

                                                    </li>
                                                    <li>
                                                        <button @click="
                                                                                openDeleteModal = true;
                                                                                deleteUrl = '{{ route('admin.classroom.destroy', $classroom->id) }}'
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

                    {{-- Modal Delete --}}
                    <div x-show="openDeleteModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button @click="openDeleteModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                            @include('components.admin.classroom.delete')
                        </div>
                    </div>

                    {{-- Modal Edit --}}
                    <div x-show="openEditModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button @click="openEditModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

                            @include('components.admin.classroom.edit')
                        </div>
                    </div>

                    {{-- Modal Show --}}
                    <div x-show="openShowModal" x-transition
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


                </div>
            </div>
        </div>
    </section>
</x-admin.layout>