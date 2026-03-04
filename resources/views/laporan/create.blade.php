<!DOCTYPE html>
<html>
<head>
    <title>Buat Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #efe3e3;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1);
        }

        h2 {
            text-align: center;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    
    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Pelapor</label>
        <input type="text" name="nama_pelapor">

        <label>Asal Fakultas</label>
        <input type="text" name="fakultas_pelapor">

        <label>Asal Jurusan</label>
        <input type="text" name="jurusan_pelapor">

        <label>Nama Pelaku</label>
        <input type="text" name="nama_pelaku">

        <label>Status Pelaku di Kampus</label>
        <select name="status_pelaku">
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
            <option value="staff">Staff</option>
            <option value="satpam">Satpam</option>
            <option value="cleaning service">Cleaning Service</option>
            <option value="orang luar">Orang Luar</option>
        </select>

        <label>Jenis Laporan</label>
        <select name="jenis_laporan">
            <option value="Pelecehan Seksual">Pelecehan Seksual</option>
            <option value="Diskriminasi">Diskriminasi</option>
            <option value="Kekerasan Fisik">Kekerasan Fisik</option>
            <option value="Kekerasan Verbal">Kekerasan Verbal</option>
            <option value="Perundungan">Perundungan</option>
        </select>

        <textarea name="deskripsi"></textarea>
        <input type="file" name="bukti_file">


        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
