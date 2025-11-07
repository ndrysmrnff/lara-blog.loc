<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - LaraBlog</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: "Segoe UI", system-ui, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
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
        .post-header { margin-bottom: 2rem; }
        .post-title { 
            font-size: 2.5rem; 
            margin-bottom: 1rem; 
            color: #333; 
            line-height: 1.2;
        }
        .post-meta { 
            color: #666; 
            font-size: 1rem; 
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .post-content { 
            font-size: 1.1rem; 
            line-height: 1.8; 
            color: #444;
        }
        .post-content p {
            margin-bottom: 1.5rem;
        }
        .back-link {
            display: inline-block;
            margin-top: 2rem;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="/" class="logo">LaraBlog</a>
            <ul class="nav-links">
                <li><a href="/">Главная</a></li>
                <li><a href="/about">О нас</a></li>
                <li><a href="/posts">Статьи</a></li>
                <li><a href="/contact">Контакты</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="content">
            <div class="post-header">
                <h1 class="post-title">{{ $post->title }}</h1>
                <div class="post-meta">
                    <strong>Автор:</strong> {{ $post->user->name }} | 
                    <strong>Опубликовано:</strong> {{ $post->created_at->format('d.m.Y в H:i') }} |
                    <strong>Обновлено:</strong> {{ $post->updated_at->format('d.m.Y в H:i') }}
                </div>
            </div>
            
            <div class="post-content">
                {!! nl2br(e($post->content)) !!}
            </div>

            <a href="{{ route('posts.index') }}" class="back-link">← Назад к списку статей</a>
        </div>
    </div>
</body>
</html>
