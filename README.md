# Bai Tap CRUD Quan Ly San Pham

## Gioi Thieu

Bai tap nay la mot he thong quan ly san pham don gian su dung PHP thuan (khong framework). Cac tuy nang chinh bao gom:

- **Create (Tao)**: Them san pham moi vao he thong
- **Read (Doc)**: Hien thi danh sach tat ca san pham
- **Update (Cap nhat)**: Chinh sua thong tin san pham
- **Delete (Xoa)**: Xoa san pham khoi he thong
- **Upload Anh**: Ho tro tai len anh cho tung san pham

Bai tap nay pho hop cho nhung nguoi bat dau hoc PHP va co thoi gian lam theo do het he thong CRUD co ban.

---

## Yeu Cau He Thong

- PHP 7.0 tro len
- MySQL/MariaDB
- Web Server (Apache, Nginx,...)
- Co the dung tren localhost bang XAMPP, WAMP, MAMP, hoac Laravel Valet

---

## Huong Dan Cai Dat

### 1. Chuyen Du Lieu Database

#### Tao Database

1. Mo phan mem quan ly database (phpMyAdmin, HeidiSQL, hoac cong cu tu tuong tu)
2. Tao database moi voi ten: `php_crud`
3. Chon database `php_crud` de lam viec

#### Tao Bang Products

Chay query SQL sau de tao bang `products`:

```sql
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10, 2) NOT NULL,
  description TEXT,
  image_file VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Giai thich cac cot:**
- `id`: Khoa chinh, tu tang
- `name`: Ten san pham (bat buoc)
- `price`: Gia tien (bat buoc)
- `description`: Mo ta chi tiet san pham
- `image_file`: Ten file anh san pham
- `created_at`: Thoi diem tao san pham

### 2. Cau Hinh Ket Noi Database

Mo file `config/database.php` va chinh sua thong tin ket noi neu can:

```php
$host = 'localhost';      // Dia chi database server
$dbname = 'php_crud';     // Ten database
$username = 'root';       // Tai khoan truy cap database
$password = '';           // Mat khau (de trong neu khong co)
```

**Luu y:**
- Neu ban dung XAMPP/WAMP tren may tinh ca nhan, thong thuong tai khoan la `root` va khong co mat khau
- Neu dung ket noi database tren server, hay dung thong tin dung

### 3. Khoi Chay Du An

1. Dao vao thu muc `crud_php/public`
2. Chay tren localhost (vi du: `http://localhost/crud_php/public/`)
3. Trang chu se hien thi danh sach san pham

---

## Cau Truc Thu Muc

```
crud_php/
├── config/
│   └── database.php          # Cai dat ket noi database
├── public/
│   ├── index.php             # Trang danh sach san pham
│   ├── create.php            # Form tao san pham
│   ├── store.php             # Xu ly tao san pham va luu vao database
│   ├── edit.php              # Form chinh sua san pham
│   ├── update.php            # Xu ly cap nhat san pham
│   └── delete.php            # Xu ly xoa san pham
├── images/                   # Thu muc luu tru anh san pham (tu dong tao)
└── README.md                 # File huong dan nay
```

---

## Cach Su Dung

### Tao San Pham Moi

1. Nhan nut "Them san pham moi" tren trang chu
2. Dien day du thong tin:
   - Ten san pham (bat buoc)
   - Gia (bat buoc, phai la so)
   - Mo ta chi tiet
   - Upload anh (tuong)
3. Nhan nut "Tao" de luu san pham

### Xem Danh Sach San Pham

Trang chu (index.php) hien thi tat ca san pham voi:
- ID, Ten, Gia, Mo ta
- Anh san pham
- Nut chinh sua va xoa

### Chinh Sua San Pham

1. Nhan nut "Sua" o dong san pham can chinh sua
2. Cap nhat thong tin san pham
3. Neu muon thay doi anh, tai len anh moi (anh cu se bi xoa)
4. Nhan nut "Luu" de luu thay doi

### Xoa San Pham

1. Nhan nut "Xoa" o dong san pham can xoa
2. San pham se bi xoa khoi database va anh cung se bi xoa

---

## Thu Muc Anh

- Thu muc `images/` se tu dong tao khi ban tai len anh lan dau tien
- Cac file anh tai len se duoc luu tru day
- Khi xoa san pham, anh cung se bi xoa khoi thu muc

---

## Nhung Luu Y Quan Trong

1. **Kiem Tra Database**: Chac chan database `php_crud` da duoc tao va bang `products` cung da duoc tao
2. **Quyen Tap Tin**: Thu muc `public/` va `images/` can co quyen doc/ghi
3. **PHP Extension**: Chac chan PDO va MySQL extension da duoc bat trong PHP
4. **URL Chinh Xac**: Truy cap vao thu muc `public/`, khong phai goc du an

---

## Khac Phuc Su Co

### Loi "Database connection failed"

- Kiem tra thong tin ket noi trong `config/database.php`
- Chac chan database `php_crud` da duoc tao
- Kiem tra tai khoan va mat khau database

### Loi "Call to undefined function"

- Chac chan PHP version 7.0 tro len
- Kiem tra PDO extension da duoc cai dat

### Loi Upload Anh

- Kiem tra quyen ghi cua thu muc `images/`
- Kiem tra dung luong file anh khong qua lon
- Kiem tra dinh dang file (jpg, png, gif,...)

---

## Phat Trien Tiep Theo

Co the mo rong du an voi:
- Them chuc nang search/loc san pham
- Them pagination de hien thi san pham theo trang
- Them authentication (dang nhap, dang ky)
- Them validation chi tiet hon
- Chuyen sang framework (Laravel, Symfony)

---

## Tai Lieu Tham Khao

- [PHP Manual](https://www.php.net/manual/)
- [PDO Documentation](https://www.php.net/manual/en/class.pdo.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)

---

**Tac gia**: Mini CRUD Project  
**Phien ban**: 1.0  
**Ngay cap nhat**: 2026-06-05
