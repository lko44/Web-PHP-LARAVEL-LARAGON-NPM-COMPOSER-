<!-- <!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class = card>

</body>
</html> -->
<x-admin.layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Profil Diri</h1>
    <p class="mt-4 text-gray-600 dark:text-gray-300">Nama: {{ $nama ?? 'Enriko Raina Patasa' }}</p>
    <p class="mt-4 text-gray-600 dark:text-gray-300">Kelas: {{ $kelas ?? 'X PPLG 1' }}</p>
    <p class="mt-4 text-gray-600 dark:text-gray-300">Sekolah: {{ $sekolah ?? 'SMK Bisa Hebat' }}</p>
</x-admin.layout>


