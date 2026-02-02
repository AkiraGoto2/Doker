<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuizController extends Controller
{
   // Показ вопроса
    public function index()
    {
        $questions = Question::all();

        // если тест ещё не начат
        if (!session()->has('current')) {
            session(['current' => 0]);
        }

        $currentIndex = session('current');

        // если закончились вопросы
        if ($currentIndex >= $questions->count()) {
            return view('finish', [
                'total' => $questions->count()
            ]);
        }

        return view('quiz', [
            'question' => $questions[$currentIndex],
            'total' => $questions->count(),
            'current' => $currentIndex + 1,
            'result' => session('result') // покажет верно/неверно
        ]);
    }

    // Ответ на вопрос
    public function answer(Request $request)
    {
        $questions = Question::all();
        $currentIndex = session('current');

        $question = $questions[$currentIndex];

        $userAnswer = $request->answer;

        $correct = ($userAnswer === $question->answer_correct);

        // сохраняем результат (покажем снизу)
        session([
            'result' => [
                'correct' => $correct,
                'correctAnswer' => $question->answer_correct
            ]
        ]);

        return redirect('/');
    }

    // Следующий вопрос
    public function next()
    {
        session(['current' => session('current') + 1]);

        // очищаем результат чтобы не висел
        session(['result' => null]);

        return redirect('/');
    }

    // Назад
    public function back()
    {
        $current = session('current');

        if ($current > 0) {
            session(['current' => $current - 1]);
        }

        session(['result' => null]);

        return redirect('/');
    }

    // Сброс теста
    public function restart()
    {
        session()->flush();
        return redirect('/');
    }
}
