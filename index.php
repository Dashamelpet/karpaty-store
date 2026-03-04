<!DOCTYPE html>
<html lang="en">
    <?php
session_start();
$price_old = '535';
$price_new = '200';
$discount = round((($price_old - $price_new) / $price_old) * 100);
$price_new3 = round($price_new * 2) / 3; // 1+1=3
$price_new6 = round($price_new * 4) / 6; // 2+2=6

$product_id = '';
$fbp = (isset($_GET['fbp'])) ? trim($_GET['fbp']) : '';
$_SESSION['fbp'] = $fbp;

$tiktok = (isset($_GET['tiktok'])) ? trim($_GET['tiktok']) : '';
$_SESSION['tiktok'] = $tiktok;
?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Мазь живокосту</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap"
      rel="stylesheet" />
      <link rel="shortcut icon" href="images/karpaty-store.svg" type="image/png">
</head>
<body class="page">
    <div class="wrapper">
            <img src="images/banner-main.png" alt="Мазь для суглобів Карпатське здоровʼя" />
            <div class="benefits_list ">
                <div class="benefit_item">Доставка по Україні</div>
                <div class="benefit_item">Обмежена пропозиція</div>
                <div class="benefit_item">Оплата при отриманні</div>
            </div>
            <div class="section-bg">
                <section class="price-section">
                    <div class="price-card">
                      <div class="price-label">Спеціальна пропозиція</div>
                  
                      <div class="price-wrapper">
                        <span class="old-price"><strong><?= $price_old; ?></strong> грн</span>
                  
                        <div class="new-price-block">
                          <span class="discount-badge">знижка -<?= $discount; ?>%</span>
                          <span class="new-price"><strong><?= $price_new; ?></strong> грн</span>
                        </div>
                      </div>
                  
                      <div class="price-note">Натуральний догляд за вигідною ціною</div>
                    </div>
                  </section>
                  
                  <div class="btn-block">
                    
                    <a href="#order_form" class="btn">
                        <span  style="position: absolute; left: 1.75rem; top: 0.5rem; display: flex; height: 2.5rem; width: 2.5rem;">
                            <!-- <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-200 opacity-75"></span> -->
                        </span>Замовити по знижці</a>
                </div>
                <div class="benefits-section ">
                    <!-- <section class="benefits-container"> -->
                        <h2 class="benefits-title">
                          Натуральний догляд, якому можна довіряти
                          </h2>
                          <p class="benefits-text">
                            "Мазь Живокосту" створена на основі рослинних компонентів, натхненних карпатською природою. Після нанесення зʼявляється приємне тепло та відчуття розслаблення, що допомагає підтримувати комфорт руху.
                          </p>
                          <img style="margin-bottom: 20px;" src="images/image.png" alt="">
                </div>
            </div>
            <p class="care-call">Живокіст — природна сила для суглобів і кісток</p>
            
            <div class="section-bg">
              <p class="benefits-text" style="margin: 0 20px">
                Живокіст — одна з найвідоміших рослин у народній медицині для підтримки здоров’я суглобів і кісток. Його корінь містить природний алантоїн, який сприяє відновленню тканин, допомагає зменшити запалення та набряк, а також підтримує рухливість суглобів. Завдяки своїм природним властивостям живокіст здавна використовують для полегшення болю у спині, суглобах і м’язах та для швидшого відновлення після травм і фізичних навантажень.
              </p>
              <img  style="padding:20px;" src="images/image22.png" alt="">
              <p class="care-call">Спосіб застосування</p>
              <p class="benefits-text" style="margin:20px">Мазь живокосту рекомендується наносити на чисту та суху шкіру в ділянці, де відчувається дискомфорт або напруження. Невелику кількість засобу слід рівномірно розподілити по шкірі та легкими масажними рухами втирати до повного всмоктування. Для кращого ефекту процедуру рекомендується повторювати 2–3 рази на день.

                Для більш інтенсивної дії мазь можна застосовувати у вигляді вечірнього компресу. Перед сном нанесіть більш щільний шар мазі на потрібну ділянку, накрийте чистою серветкою або марлевою пов’язкою та залиште на кілька годин або на ніч. Такий спосіб допомагає активним компонентам довше діяти на тканини та сприяє кращому догляду за шкірою і суглобами.</p>
              <img  style="padding:20px;" src="images/zywokost.png" alt="">        
              <h2 class="quality-check__title" style="text-align: center; padding-top:20px;">Відгуки</h2>
                      <!-- <section class="reviews"> -->
                          <div class="reviews__wrapper">
                            <button class="reviews__btn reviews__btn--prev">&#10094;</button>
                        
                            <div class="reviews__track" id="reviewsTrack">
                              
                              <!-- Отзыв 1 -->
                              <div class="review">
                                <div class="review__header">
                                  <img src="images/julia.jpg" alt="avatar" class="review__avatar" />
                                  <div>
                                    <div class="review__name">Юлія, 57 роки</div>
                                    <div class="review__date">23.02.2026</div>
                                  </div>
                                </div>
                        
                                <div class="review__rating" data-rating="5"></div>
                        
                                
                                <p class="review__text">
                                  Останні кілька років мене турбували коліна, особливо коли довго ходжу або щось роблю по дому. Донька принесла цю мазь з живокостом, сказала спробувати. Почала мазати коліна ввечері, іноді роблю компрес на ніч. Десь через кілька днів помітила, що стало легше ходити і менше ниє. Тепер користуюся періодично, коли відчуваю дискомфорт.
                                </p>
                              </div>
                        
                              <!-- Отзыв 2 -->
                              <div class="review">
                                <div class="review__header">
                                  <img src="images/oleg.jpeg" alt="avatar" class="review__avatar" />
                                  <div>
                                    <div class="review__name">Микола, 56 років</div>
                                    <div class="review__date">01.03.2026</div>
                                  </div>
                                </div>
                        
                                <div class="review__rating" data-rating="4"></div>
                        
                                <p class="review__text">Дружина порадила спробувати мазь з живокостом. Почав користуватися регулярно, особливо на ніч.Хороший натуральний засіб, користуюся і далі.
                                </p>
                                </p>
                              </div>
                        
                              <!-- Отзыв 3 -->
                              <div class="review">
                                <div class="review__header">
                                  <img src="images/ekateryna.jpeg" alt="avatar" class="review__avatar" />
                                  <div>
                                    <div class="review__name">Марія, 60 років</div>
                                    <div class="review__date">26.02.2026</div>
                                  </div>
                                </div>
                        
                                <div class="review__rating" data-rating="5"></div>
                        
                                <p class="review__text">
                                  У мене сидяча робота і часто болить спина та шия. Вирішила спробувати мазь з живокостом, бо читала, що це природна рослина для суглобів. Мажу спину після роботи і трохи масажую. Приємно зігріває і стає якось легше. Баночка невелика, але вистачає надовго.
                                </p>
                              </div>
                            </div>
                        
                            <button class="reviews__btn reviews__btn--next">&#10095;</button>
                          </div>
            </div>
                <div class="benefits_list ">
                    <div class="benefit_item">Доставка по Україні</div>
                    <div class="benefit_item">Обмежена пропозиція</div>
                    <div class="benefit_item">Оплата при отриманні</div>
                </div>
                <img src="images/banner.png" alt="">
                <div class="section-bg">
                <section style="padding-top: 20px ;" class="price-section ">
                    <div class="price-card">
                      <div class="price-label">Спеціальна пропозиція</div>
                  
                      <div class="price-wrapper">
                        <span class="old-price"><strong><?= $price_old; ?></strong> грн</span>
                  
                        <div class="new-price-block">
                          <span class="discount-badge">знижка -<?= $discount; ?>%</span>
                          <span class="new-price"><strong><?= $price_new; ?></strong> грн</span>
                        </div>
                      </div>
                  
                      <div class="price-note">Натуральний догляд за вигідною ціною</div>
                    </div>
                </section>
                <h2 class="quality-check__title" style="text-align: center;"><strong>Залишіть заявку</strong><br>
                    та отримайте консультацію</h2>

                    <form id="order_form" class="order_form" action="order.php" method="post">
                        <input type="hidden" name="product" id="hiddenProduct" value="Мазь Живокосту" />
                        <input type="hidden" name="product_id" id="product_id" value="<?= $product_id; ?>" />
                        <input type="hidden" name="product_price" id="product_price" value="<?= $price_new; ?>" />
                        <input type="hidden" name="fbp" id="fbp" value="<?= $fbp; ?>" />
                        <input type="hidden" name="count" value="1" />
                        <input type="hidden" name="servername" value="<?= dirname($_SERVER['SCRIPT_NAME']);?>" />
                        <input type="hidden" name="type" value="offer" />
                      
                        <select class="field" name="comment" required id="select">
                          <option value="" disabled selected>Обрати кількість</option>
                          <option value="1 шт" data-productid="<?= $product_id; ?>" data-count="1" data-prise="<?= $price_new; ?>">1 шт - <?= $price_new; ?>грн</option>
                          <option value="3 шт" data-productid="<?= $product_id; ?>" data-count="3" data-prise="<?= $price_new3; ?>">1+1=3 шт - <?= round($price_new3 *3); ?>грн</option>
                          <option value="6 шт" data-productid="<?= $product_id; ?>" data-count="6" data-prise="<?= $price_new6; ?>">2+2=6 шт - <?= round($price_new6 *6); ?>грн</option>
                        </select>
                      
                        <input class="field" type="text" name="name" placeholder="Введіть Ваше Ім'я та Прізвище" required />
                        <input class="field phone" type="tel" name="phone" placeholder="Введіть Ваш телефон" required />
                      
                        <button class="btn" type="submit">
                          <span style="position: absolute; left: 1.75rem; top: 0.5rem; display: flex; height: 2.5rem; width: 2.5rem;">
                            <!-- <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-200 opacity-75"></span> -->
                          </span>
                          Оформити замовлення
                        </button>
                      </form>
                      
                      <a style="text-align: center; text-decoration: none; color:inherit" href="politics.html" target="_blank" style="cursor: pointer;color:  #000;">Політика
                          конфіденційності</a>
                </div>

    <script>
        const track = document.getElementById('reviewsTrack');
        const reviews = document.querySelectorAll('.review');
        const prevBtn = document.querySelector('.reviews__btn--prev');
        const nextBtn = document.querySelector('.reviews__btn--next');
        
        let index = 0;
        
        function updateSlider() {
            track.style.transform = `translateX(-${index * 100}%)`;
        }
        
        nextBtn.addEventListener('click', () => {
            index = (index + 1) % reviews.length;
            updateSlider();
        });
        
        prevBtn.addEventListener('click', () => {
            index = (index - 1 + reviews.length) % reviews.length;
            updateSlider();
        });
        
        // ⭐ Генерация звезд рейтинга
        document.querySelectorAll('.review__rating').forEach(ratingBlock => {
            const rating = ratingBlock.dataset.rating;
            let stars = '';
            for (let i = 1; i <= 5; i++) {
            stars += i <= rating ? '★' : '☆';
            }
            ratingBlock.innerHTML = stars;
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        
            const form = document.getElementById('order_form');
            const phoneInput = form.querySelector('.phone');
        
            // Функция для маски +38 (0__) ___ __ __
            phoneInput.addEventListener('input', function(e) {
            let value = phoneInput.value.replace(/\D/g, ''); // оставляем только цифры
        
            if (!value.startsWith('38')) {
                value = '38' + value.replace(/^38*/, '');
            }
        
            // Формируем маску +38 (0__) ___ __ __
            if (value.length > 12) value = value.slice(0,12); // максимум 12 цифр после 38
            let formatted = '+';
        
            formatted += value.substring(0,2); // 38
            if (value.length > 2) formatted += ' (' + value.substring(2,5);
            if (value.length >= 5) formatted += ') ' + value.substring(5,8);
            if (value.length >= 8) formatted += ' ' + value.substring(8,10);
            if (value.length >= 10) formatted += ' ' + value.substring(10,12);
        
            phoneInput.value = formatted;
            });
        
            // Проверка полей перед отправкой
            form.addEventListener('submit', function(e) {
            const name = form.querySelector('[name="name"]').value.trim();
            const comment = form.querySelector('[name="comment"]').value;
            const phone = form.querySelector('[name="phone"]').value.replace(/\D/g, '');
        
            let errors = [];
        
            if (!name) errors.push('Вкажіть Ваше ім’я та прізвище.');
            if (!comment) errors.push('Оберіть кількість.');
            if (phone.length !== 12) errors.push('Введіть коректний номер телефону.');
        
            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join('\n'));
            }
            });
            
        
        });
    </script>
    <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('order_form');
                const select = form.querySelector('select[name="comment"]');
            
                select.addEventListener('change', function () {
                const selected = select.options[select.selectedIndex];
            
                // читаем data-count и data-prise
                const count = parseInt(selected.dataset.count);
                const price = parseFloat(selected.dataset.prise);
            
                // обновляем скрытые инпуты
                form.querySelector('input[name="count"]').value = count;
                form.querySelector('input[name="product_price"]').value = price;
                });
            });
    </script>
                          
                  
</body>
</html>