<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// ==================== ГЛАВНАЯ СТРАНИЦА ====================
Route::get('/', function () {
    return '
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Главная - LaraBlog</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: "Segoe UI", system-ui, sans-serif;
                line-height: 1.6;
                color: #333;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
            .navbar {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 1rem 0;
                border-radius: 10px;
                margin-bottom: 2rem;
            }
            .nav-container { display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
            .logo { color: white; font-size: 1.5rem; font-weight: bold; text-decoration: none; }
            .nav-links { display: flex; list-style: none; gap: 2rem; }
            .nav-links a { color: white; text-decoration: none; font-weight: 500; padding: 0.5rem 1rem; border-radius: 5px; transition: background 0.3s; }
            .nav-links a:hover { background: rgba(255, 255, 255, 0.2); }
            .hero { text-align: center; color: white; margin-bottom: 3rem; }
            .hero h1 { font-size: 3rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
            .hero p { font-size: 1.2rem; opacity: 0.9; margin-bottom: 2rem; }
            .content { background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
            .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem; }
            .feature-card { background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; transition: transform 0.3s; }
            .feature-card:hover { transform: translateY(-5px); }
            .feature-icon { font-size: 3rem; margin-bottom: 1rem; }
            .btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.75rem 2rem; border: none; border-radius: 8px; font-size: 1rem; text-decoration: none; display: inline-block; margin: 0.5rem; }
        </style>
    </head>
    <body>
        <nav class="navbar">
            <div class="nav-container">
                <a href="/" class="logo">LaraBlog</a>
                <ul class="nav-links">
                    <li><a href="/">Главная</a></li>
                    <li><a href="/about">О нас</a></li>
                    <li><a href="/contact">Контакты</a></li>
                    <li><a href="/posts">Статьи</a></li>
                </ul>
            </div>
        </nav>

        <div class="container">
            <div class="hero">
                <h1>Добро пожаловать в LaraBlog! 🎉</h1>
                <p>Ваш учебный проект на Laravel успешно запущен и работает!</p>
                <div>
                    <a href="/about" class="btn">Узнать больше</a>
                    <a href="/contact" class="btn">Связаться с нами</a>
                </div>
            </div>

            <div class="content">
                <h2 style="text-align: center; margin-bottom: 2rem;">Что мы изучили на занятии 1</h2>
                
                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">🚀</div>
                        <h3>Установка Laravel</h3>
                        <p>Настроили окружение OpenServer 6.x и установили фреймворк</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🛣️</div>
                        <h3>Маршрутизация</h3>
                        <p>Создали основные маршруты: главная, о нас, контакты</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🎨</div>
                        <h3>Blade шаблоны</h3>
                        <p>Научились создавать красивые HTML страницы</p>
                    </div>
                </div>

                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Проверка работы</h3>
                        <p>Тестовые маршруты:</p>
                        <p><a href="/test" style="color: #667eea;">/test</a> - JSON ответ</p>
                        <p><a href="/debug" style="color: #667eea;">/debug</a> - отладочная информация</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">⚙️</div>
                        <h3>Инструменты</h3>
                        <p>Освоили работу с Git, Composer и настройку окружения</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🔮</div>
                        <h3>Что дальше?</h3>
                        <p>В следующих занятиях изучим базы данных, аутентификацию и API</p>
                    </div>
                </div>
            </div>
        </div>

        <footer style="background: rgba(0, 0, 0, 0.8); color: white; text-align: center; padding: 2rem 0; margin-top: 3rem; border-radius: 10px;">
            <div class="container">
                <p>&copy; ' . date('Y') . ' LaraBlog. Учебный проект по Laravel.</p>
                <p><small>Занятие 1: Основы Laravel и инструменты разработки</small></p>
            </div>
        </footer>
    </body>
    </html>
    ';
})->name('home');

// ==================== СТРАНИЦА "О НАС" ====================
Route::get('/about', function () {
    return '
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>О нас - LaraBlog</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { 
                font-family: "Segoe UI", system-ui, sans-serif;
                line-height: 1.6;
                color: #333;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
            .navbar {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 1rem 0;
                border-radius: 10px;
                margin-bottom: 2rem;
            }
            .nav-container { display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
            .logo { color: white; font-size: 1.5rem; font-weight: bold; text-decoration: none; }
            .nav-links { display: flex; list-style: none; gap: 2rem; }
            .nav-links a { color: white; text-decoration: none; font-weight: 500; padding: 0.5rem 1rem; border-radius: 5px; transition: background 0.3s; }
            .nav-links a:hover { background: rgba(255, 255, 255, 0.2); }
            .content { background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
            .header { text-align: center; margin-bottom: 3rem; }
            .header h1 { font-size: 2.5rem; color: #333; margin-bottom: 1rem; }
            .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem; }
            .feature-card { background: #f8f9fa; padding: 2rem; border-radius: 10px; text-align: center; transition: transform 0.3s; }
            .feature-card:hover { transform: translateY(-5px); }
            .feature-icon { font-size: 3rem; margin-bottom: 1rem; }
        </style>
    </head>
    <body>
        <nav class="navbar">
            <div class="nav-container">
                <a href="/" class="logo">LaraBlog</a>
                <ul class="nav-links">
                    <li><a href="/">Главная</a></li>
                    <li><a href="/about">О нас</a></li>
                    <li><a href="/contact">Контакты</a></li>
                    <li><a href="/posts">Статьи</a></li>
                </ul>
            </div>
        </nav>

        <div class="container">
            <div class="content">
                <div class="header">
                    <h1>О нашем блоге</h1>
                    <p>Добро пожаловать в <strong>LaraBlog</strong> - учебный проект по изучению фреймворка Laravel!</p>
                </div>

                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">🚀</div>
                        <h3>Современные технологии</h3>
                        <p>Изучаем последние версии Laravel, PHP 8+ и современные подходы к веб-разработке</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">💡</div>
                        <h3>Практический подход</h3>
                        <p>Теория сразу закрепляется практикой на реальных проектах и примерах</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">👨‍💻</div>
                        <h3>Сообщество</h3>
                        <p>Присоединяйтесь к сообществу разработчиков, изучающих Laravel вместе</p>
                    </div>
                </div>

                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">📚</div>
                        <h3>Что мы изучаем:</h3>
                        <ul style="text-align: left; list-style: none;">
                            <li>✅ Основы Laravel и MVC архитектуры</li>
                            <li>✅ Работу с базой данных через Eloquent ORM</li>
                            <li>✅ Создание интерфейса с Blade шаблонами</li>
                            <li>✅ Систему аутентификации и авторизации</li>
                            <li>✅ RESTful API разработку</li>
                        </ul>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">🎯</div>
                        <h3>Наша миссия</h3>
                        <p>Помочь начинающим разработчикам освоить современную веб-разработку на PHP с использованием лучших практик и инструментов.</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    ';
})->name('about');

// ==================== СТРАНИЦА "КОНТАКТЫ" ====================
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// ==================== ТЕСТОВЫЙ МАРШРУТ ====================
Route::get('/test', function () {
    return response()->json([
        'message' => 'LaraBlog работает корректно!',
        'timestamp' => now(),
        'version' => app()->version(),
        'status' => 'success'
    ]);
})->name('test');

// ==================== ОТЛАДОЧНЫЙ МАРШРУТ ====================
Route::get('/debug', function () {
    return [
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version(),
        'base_path' => base_path(),
        'app_url' => config('app.url'),
        'db_connection' => config('database.default'),
        'routes_working' => true
    ];
});

// ==================== МАРШРУТЫ ДЛЯ СТАТЕЙ ====================
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
