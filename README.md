# N-Kollej OpenServer Version

Bu loyiha OpenServer muhitida ishlash uchun tayyorlangan, dizayni va backend oqimi optimallashtirilgan PHP + MySQL versiya.

## Papka nomi
Loyihani OpenServer `domains` ichiga aynan shu nom bilan joylang:

`nkollej.uz`

## Ishga tushirish
1. Loyihani `OpenServer/domains/nkollej.uz` ichiga joylang.
2. OpenServerni qayta ishga tushiring.
3. `http://nkollej.uz` manzilini oching.
4. phpMyAdmin orqali `database.sql` faylni import qiling.
5. Zarur bo‘lsa `.env` ichida DB parolini moslang.

## `.env` namunasi
- `APP_URL=http://nkollej.uz`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_NAME=kollej_web_local`
- `DB_USER=root`
- `DB_PASS=`

## Admin kirish
- Login: `admin`
- Parol: `admin123`

## Optimallashtirishlar
- Barcha sahifalar yagona `bootstrap` orqali ishlaydi.
- Tashqi frontend kutubxonalariga qaramlik olib tashlangan.
- Forma validatsiyasi va fayl yuklash oqimi kuchaytirilgan.
- Matn kodlash muammolari tozalangan.
- `database.sql` ichiga indekslar qo‘shilgan.

## Tuzilma
- `config/` - konfiguratsiya va DB ulanishi
- `includes/` - helperlar va umumiy layout qismlari
- `admin/` - admin panel
- `assets/` - CSS, JS va rasmlar
- `uploads/` - yuklangan fayllar
- `database.sql` - sxema va seed ma’lumotlar
