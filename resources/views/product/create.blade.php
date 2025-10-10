<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>
    <h1>Form Tambah Produk</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('product-store') }}" method="POST">
        @csrf
        <label>Nama Produk:</label><br>
        <input type="text" name="product_name" required><br><br>

        <label>Satuan:</label><br>
        <input type="text" name="unit" required><br><br>

        <label>Jenis:</label><br>
        <input type="text" name="type" required><br><br>

        <label>Informasi:</label><br>
        <textarea name="information"></textarea><br><br>

        <label>Jumlah (Qty):</label><br>
        <input type="number" name="qty" required><br><br>

        <label>Produsen:</label><br>
        <input type="text" name="producer" required><br><br>

        <button type="submit">Simpan Produk</button>
    </form>
</body>
</html>
