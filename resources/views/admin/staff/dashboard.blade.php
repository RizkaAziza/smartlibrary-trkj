<h1>Dashboard Petugas SmartLibrary</h1>
<p>Selamat datang, Petugas Perpustakaan!</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>