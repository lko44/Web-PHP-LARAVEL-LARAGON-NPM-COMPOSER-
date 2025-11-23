 {{-- resources/views/admin/students/index.blade.php --}}
<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">

            <!-- Wrapper -->
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                
                <div
                x-data="{
                    openAddModal: false,
                    openDeleteModal: false,
                    openEditModal: false,
                    openShowModal: false,
                
                    deleteUrl: '',
                    editId: '',
                    editName: '',
                    editEmail: '',
                    editAddress: '',
                    editBirthday: '',
                    
                    showName: '',
                    showClassroom: '',
                    showAddress: '',
                    showBirthday: '',
                    showEmail: '',
                    
                
                    loadStudent(id) {
                        fetch(`/admin/student/${id}`)
                            .then(res => res.json())
                            .then(data => {
                                this.showName = data.name;
                                this.showClassroom = data.classroom?.name ?? 'No Class';
                                this.showAddress = data.adress;
                                this.showEmail = data.email;
                                this.showBirthday = data.Birthday;
                                this.openShowModal = true;
                            });
                    }
                }">

                    

                    <!-- Button Add -->
                    <div class="flex justify-end p-4">
                        <button
                            @click="openAddModal = true"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            + Add Student
                        </button>
                    </div>

                    <!-- Modal Add -->
                    <div
                        x-show="openAddModal"
                        x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50"
                    >
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-2xl p-6 relative">
                            <button
                                @click="openAddModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600"
                            >
                                ✕
                            </button>

                            @include('components.admin.student.create', ['classrooms' => $classrooms])
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-4 py-3">#</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Class</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Address</th>
                                    <th class="px-4 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition">
                                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3">{{ $student->name }}</td>
                                    <td class="px-4 py-3">{{ $student->classroom->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $student->email }}</td>
                                    <td class="px-4 py-3">{{ $student->adress }}</td>
                                   <td class="px-4 py-3 text-right">
                                       @php
                                           $dropdownId = 'student-dropdown-' . $student->id;
                                           $buttonId = $dropdownId . '-button';
                                       @endphp
                                   
                                       <!-- Dropdown button -->
                                       <button id="{{ $buttonId }}" data-dropdown-toggle="{{ $dropdownId }}"
                                           class="inline-flex items-center p-0.5 text-sm text-gray-500 hover:text-gray-800 rounded-lg focus:outline-none dark:text-gray-400 dark:hover:text-gray-100">
                                   
                                           <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                               <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/>
                                           </svg>
                                       </button>
                                   
                                       <!-- Dropdown menu -->
                                       <div id="{{ $dropdownId }}"
                                            class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                   
                                           <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                   
                                               <!-- VIEW -->
                                               <li>
                                                   <button
                                                       @click="
                                                           loadStudent({{ $student->id }});
                                                       "
                                                       class="w-full text-left py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                       View
                                                   </button>
                                                   
                                               </li>
                                   
                                               <!-- EDIT -->
                                               <li>
                                                   <button
                                                       @click="
                                                           openEditModal = true;
                                                           editId = {{ $student->id }};
                                                           editName = '{{ $student->name }}';
                                                           editEmail = '{{ $student->email }}';
                                                           editAddress = '{{ $student->adress }}';
                                                           editBirthday = '{{ $student->Birthday ? \Carbon\Carbon::parse($student->Birthday)->format('Y-m-d') : '' }}';
                                                       "
                                                       class="w-full text-left py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                                       Edit
                                                   </button>
                                               </li>
                                   
                                               <!-- DELETE -->
                                               <li>
                                                   <button
                                                       @click="
                                                           deleteUrl = '{{ route('students.destroy', $student->id) }}';
                                                           openDeleteModal = true;
                                                       "
                                                       class="w-full text-left py-2 px-4 text-red-600 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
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

                    <!-- Modal Delete -->
                    @include('components.admin.student.delete')
                    <!-- Modal Edit -->
                     <div x-show="openEditModal" x-transition
                     class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                     <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">
                 
                         <button @click="openEditModal = false"
                             class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                 
                         @include('components.admin.student.edit')
                     </div>
                 </div>

                    <!-- Modal Show -->
                    <div x-show="openShowModal" x-transition
                        class="fixed inset-0 flex items-center justify-center bg-black/50 z-50">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6 relative">
                    
                            <button @click="openShowModal = false"
                                class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>
                    
                        @include('components.admin.student.show')
                        </div>
                    </div>
                    
                    
                     

                </div>
            </div>
        </div>
    </section>
</x-admin.layout>