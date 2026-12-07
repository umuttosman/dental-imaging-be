# Belçika diş görüntüleme merkezi: WordPress teması

Panoramik röntgen (OPG) ve 3D tomografi (CBCT) merkezi için tek sayfalık, Felemenkçe ve Fransızca iki dilli WordPress teması (`rx/`). Çalışması için eklenti gerekmez.

- Felemenkçe: `alanadi.be/`
- Fransızca: `alanadi.be/fr/`

## Canlı test linki

https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/umuttosman/dental-imaging-be/main/blueprint.json

Link, temayı bu repodan çekip tarayıcıda geçici bir WordPress kurar (ilk açılış 20-40 sn sürebilir). Herkes kendi kopyasını görür; form gönderimleri kaydedilmez. Fransızca sürüm: sağ üstteki FR.

## Kurulum

1. Sunucuya WordPress'i kurun.
2. **Görünüm > Temalar > Yeni ekle > Tema yükle** menüsünden `rx-theme.zip` dosyasını yükleyip etkinleştirin.
3. **Ayarlar > Kalıcı bağlantılar** ekranında "Yazı adı" seçeneğini işaretleyip kaydedin. `/fr/` adresi bu ayarla çalışır.
4. **Görünüm > Özelleştir > Merkez: İletişim ve Yasal Bilgiler** bölümünü doldurun: marka adı, şehir, telefon, e-posta, adres (NL/FR), çalışma saatleri, şirket unvanı, KBO/BCE numarası, sorumlu diş hekimi ve FANC izin numarası. Boş bırakılan alanlar sitede görünmez. Telefon girilmezse "Bel ons / Appelez-nous" düğmeleri de gizlenir.

## Marka adı

"Radix Dental Imaging" **geçici çalışma adıdır**. Gerçek ad belli olunca Özelleştir'deki "Marka adı" ve "Logo alt satırı" alanlarını değiştirmek yeterli: logo, sayfa başlıkları, meta açıklama ve schema güncellenir. Paylaşım görselleri (`rx/assets/img/og-nl.jpg`, `og-fr.jpg`) adı içerdiği için yeniden üretilmelidir.

Logo işareti, üstten görünen diş arkı (14 diş) ve panoramik çekimin odak katmanını gösteren iç yaydır. Renk temadan gelir; ad değişse de işaret kullanılabilir.

## Form

- Talepler yönetim panelinde **Randevu talepleri** menüsüne kaydedilir; e-posta gitmese bile kaybolmaz. Kayıt ve e-posta etiketleri Belçika'daki ekip için NL/FR'dir.
- Bildirim, Özelleştir'deki "Form bildirimlerinin gideceği e-posta" adresine gider (boşsa yönetici e-postası). Sunucudan e-posta gitmiyorsa SMTP eklentisi kurun.
- Gizlilik beyanına uygun olarak 12 aydan eski talepler günlük görevle otomatik silinir.
- Spam koruması: gizli alan, en kısa doldurma süresi, IP başına saatte 5 talep.
- Telefon alanında bayraklı ülke kodu seçici vardır (edvido-global-fe'deki gibi). Varsayılan Belçika (+32); üstte BE, NL, FR, LU, DE, GB, altında tüm ülkeler alfabetik. Ülke adları ziyaretçinin dilinde (NL/FR) gösterilir; ad, ISO kodu veya alan koduyla (+90) aranabilir. Numara kayda uluslararası biçimde düşer (0470… → +32 470…). Alan kodları `rx/inc/dial-codes.php`, bayraklar `rx/assets/img/flags.png` (intl-tel-input sprite'ı).

## Metinler

Tüm metinler `rx/inc/strings-nl.php` ve `rx/inc/strings-fr.php` dosyalarındadır. İçerik bilgilendirici yazıldı (Belçika'da sağlık hizmeti reklamı sıkı kurallara bağlı):

- Üstünlük/karşılaştırma ("beste", "le meilleur"), sonuç vaadi, "pijnloos/sans douleur" gibi iddialar yok
- Fiyat, indirim, kampanya, hasta yorumu yok
- Röntgen yalnızca diş hekimi/hekim reçetesiyle (gerekçelendirme ilkesi) çekildiği için tüm akış "voorschrift / prescription" üzerine kurulu

## Yayından önce müşteriden alınacaklar

- [ ] Gerçek marka adı ve alan adı
- [ ] Şirket unvanı, KBO/BCE numarası, adres, e-posta, telefon (Belçika'da web sitesinde zorunlu)
- [ ] Sorumlu diş hekimi/hekim adı ve RIZIV/INAMI numarası
- [ ] FANC/AFCN izin numarası
- [ ] Randevu süreleri (metinde OPG ~10 dk, CBCT ~15 dk yazıyor) ve CBCT görüntülerinin DICOM + görüntüleyici ile verilip verilmediği
- [ ] Geri ödeme cümlesinin (OPG çoğu durumda kısmen, CBCT genelde geri ödenmez) güncel RIZIV/INAMI durumuna uygunluğu
- [ ] Gizlilik beyanının (NL/FR) bir Belçika hukukçusuna kontrol ettirilmesi
- [ ] Analytics/Pixel eklenecekse çerez onay bandı (tema şu an çerez kullanmıyor)

## Logo ve marka dosyaları

`brand/` klasöründe: `radix-logo-acik-zemin.png` ve `radix-logo-koyu-zemin.png` (şeffaf zeminli logo), `radix-mark.svg` ve `radix-mark-acik.svg` (yalnız işaret), `radix-icon.svg` ve `radix-icon-512.png` (favicon/uygulama/sosyal medya profil simgesi), `radix-share-nl.jpg` ve `radix-share-fr.jpg` (1200×630 paylaşım görseli).

Tema favicon'u, apple-touch-icon'u ve og:image paylaşım görselini kendisi ekler. Playground test linkinde sekmede Playground'un kendi ikonu görünür (site bir çerçevenin içinde çalışır); kendi alan adında temanın ikonu görünür. Panelde Görünüm > Özelleştir > Site kimliği altından "Site simgesi" yüklenirse o kullanılır.

## Dosyalar

- Fotoğraflar: `rx/assets/img/` (`room`, `position`, `screen`, `reception`). Yapay zekâ ile üretildi; gerçek merkez fotoğrafları gelince aynı adlarla değiştirilebilir.
- Site simgesi ve paylaşım görseli tema tarafından eklenir; panelde "Site simgesi" yüklenirse o kullanılır.
