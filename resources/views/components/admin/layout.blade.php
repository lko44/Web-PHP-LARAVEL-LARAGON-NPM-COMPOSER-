<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    <script>
        function studentCrud() {
            return {
                openAddModal: false,
                openEditModal: false,
                openShowModal: false,
                openDeleteModal: false,

                deleteUrl: '',
                editUrl: '',
                showUrl: '',

                editData: {},
                viewData: {},

                // SHOW
                show(id) {
                    fetch(`/students/${id}`)
                        .then(res => res.json())
                        .then(data => {
                            this.viewData = data;
                            this.openShowModal = true;
                        });
                },

                // EDIT
                edit(id) {
                    fetch(`/students/${id}`)
                        .then(res => res.json())
                        .then(data => {
                            this.editData = data;
                            this.editUrl = `/students/${id}`;
                            this.openEditModal = true;
                        });
                },

                // DELETE
                openDelete(url) {
                    this.deleteUrl = url;
                    this.openDeleteModal = true;
                }
            }
        }
    </script>


    <title>{{ $title ?? 'Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50 dark:bg-gray-900">

    <x-admin.dash-nav />
    <x-admin.dash-sidebar />

    <main class="p-4 md:ml-64 pt-20">
        {{ $slot }}
    </main>

</body>

</html>