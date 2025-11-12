# 🌐 Praktikum 7 – PHP Dasar

### 👨‍🎓 Universitas Pelita Bangsa 
 
**Nama:** LENI

**NIM:** 312410442

**Kelas:** TI.24.A5 

**Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom  

**Mata Kuliah:** Pemrograman Web  

---

## 📂 Struktur Folder

```
lab7_php_dasar/
│
├── php_dasar.php
├── variable.php
├── latihan2.php
├── form_input.php
├── operator.php
├── kondisi_if.php
├── kondisi_switch.php
├── perulangan_for.php
├── perulangan_while.php
├── perulangan_dowhile.php
└── tugas.php

---

## ⚙️ Persiapan Lingkungan
1. Install **XAMPP** untuk menjalankan Apache dan PHP.  
2. Simpan semua file ke dalam folder:
```

C:\xampp\htdocs\lab7\

```
3. Jalankan **Apache** di XAMPP Control Panel.  
4. Akses melalui browser:
```

[http://localhost/lab7/](http://localhost/lab7/)

---
```
## 💻 Langkah-langkah Praktikum

### 1. PHP Dasar – `php_dasar.php`
Menampilkan teks sederhana menggunakan PHP.
```php
<?php
echo "Hello World";
?>
```

#### 📸 Menampilkan tulisan "Hello World".

<img src="img/php_dasar.png">

---

### 2. Variabel – `variable.php`

Menggunakan variabel untuk menampilkan data.

```php
<?php
$nim  = "0411590400";
$nama = "Sabda Ginannjar";

echo "NIM : " . $nim . "<br>";
echo "Nama : $nama";
?>
```

#### 📸 Menampilkan NIM dan Nama.
<img src="img/variable.png">

---

### 3. Predefine Variable – `latihan2.php`

Menangkap data dari URL menggunakan `$_GET`.

```php
<?php
if (isset($_GET['name'])) {
    echo 'Selamat Datang ' . htmlspecialchars($_GET['name']);
} else {
    echo 'Selamat Datang';
}
?>
```

#### 📸 Capture

<img src="img/latihan2.png">

---

### 4. Form Input – `form_input.php`

Mengirim data ke server menggunakan method **POST**.

```php
<form method="post">
    <label>Nama:</label>
    <input type="text" name="nama">
    <input type="submit" value="Kirim">
</form>
```

#### 📸 Menampilkan hasil input nama.

<img src="img/input.png">

---

### 5. Operator – `operator.php`

Melakukan perhitungan aritmatika dasar.

```php
$gaji  = 1000000;
$pajak = 0.1;
$thp   = $gaji - ($gaji * $pajak);
```

#### 📸 Menampilkan gaji sebelum dan sesudah pajak.

<img src="img/operator.png">

---

### 6. Kondisi IF – `kondisi_if.php`

Menentukan hari menggunakan struktur if-elseif.

```php
<?php
$nama_hari = date("l");

if ($nama_hari == "Monday") {
    echo "Senin";
} elseif ($nama_hari == "Tuesday") {
    echo "Selasa";
} else {
    echo "Rabu";
}
?>
```
#### 📸 Capture

<img src="img/if.png">

---

### 7. Kondisi Switch – `kondisi_switch.php`

Alternatif kondisi menggunakan *switch-case*.

```php
switch ($nama_hari) {
    case "Sunday": echo "Minggu"; break;
    case "Monday": echo "Senin"; break;
    case "Tuesday": echo "Selasa"; break;
    default: echo "Sabtu";
}
```
#### 📸 Capture

<img src="img/switch.png">

---

### 8. Perulangan For – `perulangan_for.php`

Melakukan perulangan naik dan turun.

```php
for ($i=1; $i<=10; $i++) echo "Perulangan ke: $i<br>";
```
#### 📸 Capture

<img src="img/for.png">

---

### 9. Perulangan While & Do-While

Menampilkan perulangan dengan kondisi sebelum dan sesudah blok.

```php
while ($i<=10) { echo "Perulangan ke: $i<br>"; $i++; }
```
#### 📸 Capture

<img src="img/dowhile.png">

---

### 10. Tugas – `tugas.php`

Program PHP dengan input **nama, tanggal lahir, dan pekerjaan**.
Hasilnya menampilkan **umur dan gaji** berdasarkan pekerjaan.

```php
$pekerjaan = $_POST['pekerjaan'];
switch ($pekerjaan) {
    case "Programmer": $gaji = 8000000; break;
    case "Desainer": $gaji = 7000000; break;
    case "Manager": $gaji = 10000000; break;
    case "Freelancer": $gaji = 5000000; break;
}
```

#### 📸 Menampilkan nama, umur, pekerjaan, dan gaji sesuai input.

<img src="img/input_data.png">
<img src="img/hasil_input.png">

---


```



