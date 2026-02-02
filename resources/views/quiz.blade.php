<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тест: Безопасность веб-приложений</title>
    <style>
        :root {
            --primary: #4a90e2;
            --success: #2ecc71;
            --error: #e74c3c;
            --bg: #f4f7f6;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .quiz-card {
            background: white;
            width: 100%;
            max-width: 550px;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .q-header { font-size: 14px; color: #888; margin-bottom: 10px; }
        
        .progress-bar {
            height: 6px; background: #eee; border-radius: 3px; margin-bottom: 25px;
        }
        .progress-fill {
            height: 100%; background: var(--primary); border-radius: 3px;
            width: {{ ($current / $total) * 100 }}%; transition: 0.3s;
        }

        .question-title { font-size: 20px; font-weight: 600; margin-bottom: 25px; line-height: 1.4; }

        .answers-list { display: flex; flex-direction: column; gap: 12px; }

        .answer-item {
            width: 100%; padding: 14px 20px; text-align: left;
            border: 2px solid #f0f0f0; border-radius: 12px;
            background: white; font-size: 16px; cursor: pointer;
            transition: 0.2s; outline: none;
        }

        .answer-item:hover:not(:disabled) { border-color: var(--primary); background: #f9fbff; }

        /* Цвета при нажатии */
        .answer-item.correct { 
            background: #e8f8f0 !important; border-color: var(--success) !important; color: #1e7e34;
            font-weight: 600;
        }
        .answer-item.wrong { 
            background: #fdf2f2 !important; border-color: var(--error) !important; color: #a94442;
        }

        .feedback {
            margin-top: 25px; padding: 15px; border-radius: 10px;
            display: none; /* Скрыто по умолчанию */
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        .nav-block {
            display: flex; justify-content: space-between; margin-top: 25px;
            opacity: 0; pointer-events: none; transition: 0.3s;
        }
        .nav-block.visible { opacity: 1; pointer-events: auto; }

        .btn-next {
            background: var(--primary); color: white; border: none;
            padding: 10px 25px; border-radius: 8px; cursor: pointer; text-decoration: none;
        }
    </style>
</head>
<body>

<div class="quiz-card">
    <div class="q-header">Вопрос {{ $current }} из {{ $total }}</div>
    <div class="progress-bar"><div class="progress-fill"></div></div>

    <div class="question-title">{{ $question->question }}</div>

    <div class="answers-list" id="answersGroup">
        @foreach([$question->answer_1, $question->answer_2, $question->answer_3, $question->answer_4] as $ans)
            <button class="answer-item" 
                    onclick="checkAnswer(this)" 
                    data-is-correct="{{ $ans == $question->answer_correct ? 'true' : 'false' }}">
                {{ $ans }}
            </button>
        @endforeach
    </div>

    <div id="feedbackBox" class="feedback"></div>

    <div class="nav-block" id="navBlock">
        <a href="/back" style="color: #888; text-decoration: none;">⬅ Назад</a>
        <a href="/next" class="btn-next">Далее ➝</a>
    </div>
</div>

<script>
function checkAnswer(selectedBtn) {
    const buttons = document.querySelectorAll('.answer-item');
    const feedbackBox = document.getElementById('feedbackBox');
    const navBlock = document.getElementById('navBlock');
    const isCorrect = selectedBtn.getAttribute('data-is-correct') === 'true';

    // 1. Блокируем все кнопки
    buttons.forEach(btn => btn.disabled = true);

    // 2. Подсвечиваем результат
    if (isCorrect) {
        selectedBtn.classList.add('correct');
        feedbackBox.style.display = 'block';
        feedbackBox.style.background = '#e8f8f0';
        feedbackBox.style.color = '#1e7e34';
        feedbackBox.innerHTML = '<b>✅ Верно!</b> Отличный результат.';
    } else {
        selectedBtn.classList.add('wrong');
        
        // Подсветим правильный, чтобы пользователь знал истину
        buttons.forEach(btn => {
            if(btn.getAttribute('data-is-correct') === 'true') btn.classList.add('correct');
        });

        feedbackBox.style.display = 'block';
        feedbackBox.style.background = '#fdf2f2';
        feedbackBox.style.color = '#a94442';
        feedbackBox.innerHTML = '<b>❌ Ошибка.</b> Правильный ответ выделен зеленым.';
    }

    // 3. Показываем кнопку "Далее"
    navBlock.classList.add('visible');

    // 4. (Опционально) Если нужно отправить результат на сервер в фоне:
    // fetch('/save-result', { method: 'POST', body: ... });
}
</script>

</body>
</html>