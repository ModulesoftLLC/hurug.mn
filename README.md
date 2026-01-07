# Hurug.mn - Мэдээний Вэб Сайт

Мэргэжлийн мэдээний вэб сайт. PHP, MySQL, HTML5, CSS3, JavaScript технологи ашигласан.

## 🚀 Суулгах заавар

### 1. Шаардлага
- PHP 7.4 эсвэл түүнээс дээш
- MySQL 5.7 эсвэл түүнээс дээш
- Apache эсвэл Nginx вэб сервер
- XAMPP, WAMP, MAMP эсвэл Laragon (Windows-д хялбар)

### 2. Өгөгдлийн сан үүсгэх

1. phpMyAdmin эсвэл MySQL console нээнэ
2. `database.sql` файлыг import хийнэ:

```sql
-- phpMyAdmin дээр database.sql файлыг import хийх
-- эсвэл command line дээр:
mysql -u root -p < database.sql
```

### 3. Тохиргоо

`config/database.php` файлд өөрийн мэдээллийг оруулна:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Өөрийн MySQL хэрэглэгч
define('DB_PASS', '');            // Өөрийн MySQL нууц үг
define('DB_NAME', 'hurug_news');  // Өгөгдлийн сан
define('SITE_URL', 'http://localhost/hurug.mn'); // Сайтын URL
```

### 4. Хавтасын эрх

```bash
# uploads хавтасанд бичих эрх өгөх
chmod -R 755 uploads/
```

### 5. Ажиллуулах

1. Вэб серверээ асаана (XAMPP дээр Apache + MySQL)
2. Браузер дээр нээнэ: `http://localhost/hurug.mn`

## 👤 Админ нэвтрэх

- **URL:** `http://localhost/hurug.mn/admin/`
- **Нэвтрэх нэр:** `admin`
- **Нууц үг:** `admin123`

⚠️ **Анхаар:** Үйлдвэрлэлд ашиглахаасаа өмнө нууц үгээ заавал солино уу!

## 📁 Бүтэц

```
hurug.mn/
├── admin/                  # Админ хэсэг
│   ├── includes/          # Админ header, footer
│   ├── index.php          # Дашбоард
│   ├── login.php          # Нэвтрэх
│   ├── logout.php         # Гарах
│   ├── add-news.php       # Мэдээ нэмэх
│   ├── edit-news.php      # Мэдээ засах
│   ├── delete-news.php    # Мэдээ устгах
│   ├── news-list.php      # Мэдээний жагсаалт
│   └── categories.php     # Ангилал удирдах
├── assets/
│   ├── css/
│   │   └── style.css      # Үндсэн стиль
│   └── js/
│       ├── main.js        # Үндсэн JS
│       └── admin.js       # Админ JS
├── config/
│   └── database.php       # Тохиргоо
├── includes/
│   ├── functions.php      # Туслах функцууд
│   ├── header.php         # Header
│   └── footer.php         # Footer
├── uploads/
│   ├── images/            # Зураг хадгалах
│   └── videos/            # Видео хадгалах
├── index.php              # Нүүр хуудас
├── news.php               # Мэдээний дэлгэрэнгүй
├── search.php             # Хайлт
└── database.sql           # SQL schema
```

## ✨ Онцлог

- ✅ Бүрэн CRUD үйлдэл (мэдээ нэмэх, засах, устгах)
- ✅ Зураг болон видео upload
- ✅ Responsive дизайн (Mobile, Tablet, Desktop)
- ✅ SQL injection хамгаалалт (PDO Prepared Statements)
- ✅ XSS хамгаалалт
- ✅ Файлын төрөл, хэмжээ шалгалт
- ✅ Мэдээний ангилал
- ✅ Хайлтын систем
- ✅ Хуудаслалт
- ✅ Их уншсан мэдээнүүд
- ✅ Холбоотой мэдээнүүд
- ✅ Унших явцын индикатор
- ✅ Хуваалцах товчууд

## 🔒 Аюулгүй байдал

- PDO Prepared Statements ашигласан (SQL Injection-аас хамгаалсан)
- HTML специал тэмдэгт escape хийсэн (XSS-аас хамгаалсан)
- Файлын MIME төрөл шалгасан
- Файлын хэмжээ хязгаарласан (50MB)
- Session-based authentication

## 📱 Responsive Design

- Mobile: < 768px
- Tablet: 768px - 992px
- Desktop: > 992px

## 🎨 Дизайн

Business.mn, iToim.mn сайтуудын загвар дээр суурилсан:
- Цэвэрхэн, мэргэжлийн харагдац
- Card layout мэдээний жагсаалт
- Сайн typography
- Гарчиг тод, зураг том

## 📝 Лиценз

MIT License

---

Хөгжүүлсэн ❤️ -ээр

