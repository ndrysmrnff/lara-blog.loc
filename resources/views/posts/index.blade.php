<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статьи - LaraBlog</title>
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
        .post-card { 
            background: #f8f9fa; 
            padding: 2rem; 
            margin-bottom: 2rem; 
            border-radius: 10px; 
            border-left: 4px solid #667eea;
            transition: transform 0.3s; 
        }
        .post-card:hover { transform: translateX(10px); }
        .post-title { 
            font-size: 1.5rem; 
            margin-bottom: 1rem; 
            color: #333; 
        }
        .post-title a { 
            color: inherit; 
            text-decoration: none; 
        }
        .post-title a:hover { 
            color: #667eea; 
        }
        .post-meta { 
            color: #666; 
            font-size: 0.9rem; 
            margin-bottom: 1rem; 
        }
        .post-excerpt { 
            color: #555; 
            line-height: 1.6; 
        }
        .pagination { 
            display: flex; 
            justify-content: center; 
            margin-top: 2rem; 
        }
        .pagination .page-link { 
            padding: 0.5rem 1rem; 
            margin: 0 0.25rem; 
            border: 1px solid #dee2e6; 
            border-radius: 5px; 
            text-decoration: none; 
            color: #667eea; 
        }
        .pagination .page-link:hover { 
            background: #667eea; 
            color: white; 
        }
        .pagination .active .page-link { 
            background: #667eea; 
            color: white; 
            border-color: #667eea; 
        }
        .empty-state { 
            text-align: center; 
            padding: 3rem; 
            color: #666; 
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
            <h1 style="text-align: center; margin-bottom: 2rem;">Наши статьи</h1>
            
            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <div class="post-card">
                        <h2 class="post-title">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h2>
                        <div class="post-meta">
                            Автор: {{ $post->user->name }} | 
                            Опубликовано: {{ $post->created_at->format('d.m.Y') }}
                        </div>
                        <div class="post-excerpt">
                            {{ $post->excerpt }}
                        </div>
                        <a href="{{ route('posts.show', $post) }}" style="color: #667eea; text-decoration: none; font-weight: 500;">
                            Читать далее →
                        </a>
                    </div>
                @endforeach

                <div class="pagination">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="empty-state">
                    <h2>Пока нет статей</h2>
                    <p>Скоро здесь появятся интересные материалы!</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
