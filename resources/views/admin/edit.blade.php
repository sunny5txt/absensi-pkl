<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
<title>Edit</title>
</head>

<body class="p-6 bg-gray-100">

<div class="bg-white p-6 rounded shadow max-w-lg mx-auto">

<h2 class="text-xl font-bold mb-4">Edit Absensi</h2>

<form action="/admin/update/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

<label>Jam Datang</label>
<input type="time" name="jam_datang" value="{{ $data->jam_datang }}" class="w-full border p-2 mb-2">

<label>Status Datang</label>
<select name="status_datang" class="w-full border p-2 mb-2">
<option value="hadir">Hadir</option>
<option value="telat">Telat</option>
<option value="izin">Izin</option>
<option value="sakit">Sakit</option>
</select>

<label>Jam Pulang</label>
<input type="time" name="jam_pulang" value="{{ $data->jam_pulang }}" class="w-full border p-2 mb-2">

<label>Status Pulang</label>
<select name="status_pulang" class="w-full border p-2 mb-4">
<option value="hadir">Hadir</option>
<option value="telat">Telat</option>
<option value="izin">Izin</option>
<option value="sakit">Sakit</option>
</select>

<button class="bg-blue-500 text-white px-4 py-2 rounded">
    Update
</button>

</form>

</div>

</body>
</html>