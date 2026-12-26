<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Алгебра 8 | Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="top">
    <header class="header">
        <div class="container header-inner">
            <a class="logo" href="#top">Алгебра <span>8</span></a>
            <nav aria-label="Главное меню">
                <a href="#top" aria-current="page">Главная</a>
                <a href="#lessons">Уроки</a>
                <a href="#how">Как учиться</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="intro" aria-labelledby="intro-title">
            <div class="intro-text">
                <h1 id="intro-title">Алгебраические дроби</h1>
                <p>Научись сокращать, складывать, вычитать, умножать и делить дроби с переменными.</p>
                <a class="button" href="#lessons">Посмотреть уроки</a>
            </div>
            <div class="example">
                <h2>Попробуй сократить дробь</h2>
                <div class="formula" role="math" aria-label="Икс в квадрате минус девять, делённое на икс минус три. Икс не равен трём.">
                    <span class="fraction"><span>x² − 9</span><span>x − 3</span></span>
                    <span>= ?</span>
                    <small>x ≠ 3</small>
                </div>
                <details>
                    <summary>Разбор по шагам</summary>
                    <ol>
                        <li>При x = 3 знаменатель равен нулю. Поэтому x ≠ 3.</li>
                        <li>Примени формулу разности квадратов.<br>x² − 9 = (x − 3)(x + 3)</li>
                        <li>Сократи числитель и знаменатель на x − 3. Останется <strong>x + 3</strong>.</li>
                    </ol>
                </details>
            </div>
        </section>

        <section id="lessons" class="section" aria-labelledby="lessons-title">
            <div class="section-heading">
                <h2 id="lessons-title">Программа курса</h2>
                <span>8 уроков</span>
            </div>
            <ol class="lessons">
                <li>
                    <details>
                        <summary>Рациональные выражения и допустимые значения</summary>
                        <p>Найди значения переменной, при которых знаменатель равен нулю. Их нужно исключить.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Основное свойство дроби</summary>
                        <p>Умножь числитель и знаменатель на одно и то же ненулевое число. Значение дроби сохранится.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Сокращение дробей</summary>
                        <p>Разложи числитель и знаменатель на множители. Сокращать можно только общие ненулевые множители.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Сложение и вычитание с одинаковыми знаменателями</summary>
                        <p>Сложи или вычти числители, а знаменатель оставь прежним. При вычитании возьми второй числитель в скобки.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Сложение и вычитание с разными знаменателями</summary>
                        <p>Сначала приведи дроби к общему знаменателю. Затем выполни действие с числителями.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Умножение и возведение дробей в степень</summary>
                        <p>При умножении перемножь числители и отдельно знаменатели. При возведении в степень возведи в неё и числитель, и знаменатель.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Деление дробей</summary>
                        <p>Убедись, что вторая дробь не равна нулю. Поменяй местами её числитель и знаменатель и умножь первую дробь на полученную.</p>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Преобразование рациональных выражений</summary>
                        <p>Определи допустимые значения переменной. Начни со скобок, затем выполни остальные действия по порядку.</p>
                    </details>
                </li>
            </ol>
            <p class="final-note">В конце курса тебя ждёт итоговый тест.</p>
        </section>

        <section id="how" class="section" aria-labelledby="how-title">
            <h2 id="how-title">Как устроен каждый урок</h2>
            <div class="steps">
                <div><h3>1. Теория</h3><p>Прочитай правило и разбор примеров.</p></div>
                <div><h3>2. Практика</h3><p>Реши интерактивные задания с подсказками.</p></div>
                <div><h3>3. Тест</h3><p>Проверь, насколько хорошо ты усвоил материал.</p></div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">Алгебра для 8 класса</div>
    </footer>
</body>
</html>

