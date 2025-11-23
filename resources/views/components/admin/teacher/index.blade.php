<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">

            <div
                x-data="{
                    openAddModal: false,
                    openEditModal: false,
                    openDeleteModal: false,
                    openShowModal: false,

                    deleteUrl: '',
                    
                    editId: '',
                    editName: '',
                    editEmail: '',
                    editPhone: '',
                    editAddress: '',
                    editSubject: '',

                    showName: '',
                    showSubject: '',
                    showPhone: '',
                    showEmail: '',
                    showAddress: '',
                    
                    loadTeacher(id) {
                        fetch(`/admin/teacher/${id}`)
                            .then(res => res.json())
                            .then(data => {
                                this.showName = data.name;
                                this.showSubject = data.subjects?.name ?? '-';
                                this.showPhone = data.phone;
                                this.showEmail = data.email;
                                this.showAddress = data.adress;

                                this.openShowModal = true;
                            });
                    }
                }"
                class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg overflow-hidden"
            >

                <!-- ADD BUTTON -->
                <div class="flex justify-end p-4">
                    <button
                        @click="openAddModal = true"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        + Add Teacher
                    </button>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3">#</th>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Subject</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Address</th>
                                <th class="px-4 py-3 text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($teachers as $teacher)
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">{{ $teacher->name }}</td>
                                <td class="px-4 py-3">{{ $teacher->subjects->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $teacher->phone }}</td>
                                <td class="px-4 py-3">{{ $teacher->email }}</td>
                                <td class="px-4 py-3">{{ $teacher->adress }}</td>

                                <td class="px-4 py-3 text-right">
                                    @php
                                        $dropdownId = 'teacher-dropdown-' . $teacher->id;
                                        $buttonId = $dropdownId . '-btn';
                                    @endphp

                                    <!-- DROPDOWN BUTTON -->
                                    <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                        class="inline-flex items-center p-0.5 text-sm text-gray-500 hover:text-gray-800 
                                               rounded-lg focus:outline-none dark:text-gray-400 dark:hover:text-gray-100">

                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </button>

                                    <!-- DROPDOWN MENU -->
                                    <div id="{{ $dropdownId }}"
                                        class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow
                                               dark:bg-gray-700 dark:divide-gray-600">

                                        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">

                                            <!-- VIEW -->
                                            <li>
                                                <button
                                                    @click="loadTeacher({{ $teacher->id }})"
                                                    class="w-full text-left py-2 px-4 hover:bg-gray-100 
                                                           dark:hover:bg-gray-600 dark:hover:text-white">
                                                    View
                                                </button>
                                            </li>

                                            <!-- EDIT -->
                                            <li>
                                                <button  
                                                    type="button"
                                                    @click.stop="
                                                        openEditModal = true;
                                                        editId = {{ $teacher->id }};
                                                        editName = '{{ $teacher->name }}';
                                                        editEmail = '{{ $teacher->email }}';
                                                        editAddress = '{{ $teacher->adress }}';
                                                        editPhone = '{{ $teacher->phone }}';
                                                        editSubject = {{ $teacher->subject_id }};
                                                    "
                                                    class="w-full text-left py-2 px-4 hover:bg-gray-100 
                                                           dark:hover:bg-gray-600 dark:hover:text-white"
                                                >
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
                @include('components.admin.teacher.create', ['subjects' => $subjects])
                @include('components.admin.teacher.edit')
                @include('components.admin.teacher.show')

            </div>

        </div>
    </section>

</x-admin.layout>
