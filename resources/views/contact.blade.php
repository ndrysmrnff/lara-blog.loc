<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - LaraBlog</title>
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
        .contact-header { text-align: center; margin-bottom: 3rem; color: white; }
        .contact-header h1 { font-size: 3rem; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem; }
        .contact-card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); text-align: center; transition: transform 0.3s; }
        .contact-card:hover { transform: translateY(-10px); }
        .contact-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
        .contact-form-container { background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.75rem 1rem; border: 2px solid #e9ecef; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
        .btn { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.75rem 2rem; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; transition: transform 0.3s; }
        .btn:hover { transform: translateY(-2px); }
        footer { background: rgba(0, 0, 0, 0.8); color: white; text-align: center; padding: 2rem 0; margin-top: 3rem; border-radius: 10px; }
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
        <div class="contact-header">
            <h1>Свяжитесь с нами</h1>
            <p>Есть вопросы или предложения? Мы всегда рады услышать вас!</p>
        </div>

        <div class="contact-grid">
            <div class="contact-card">
                <span class="contact-icon">📧</span>
                <h3>Email</h3>
                <p>blog@example.com</p>
                <p><small>Мы ответим в течение 24 часов</small></p>
            </div>
            
            <div class="contact-card">
                <span class="contact-icon">📞</span>
                <h3>Телефон</h3>
                <p>+7 (999) 123-45-67</p>
                <p><small>Пн-Пт с 9:00 до 18:00</small></p>
            </div>
            
            <div class="contact-card">
                <span class="contact-icon">🏢</span>
                <h3>Офис</h3>
                <p>г. Москва, ул. Примерная, д. 123</p>
                <p><small>БЦ "Примерный", 5 этаж</small></p>
            </div>
        </div>

        <div class="contact-form-container">
            <h2>Напишите нам</h2>
            <form action="#" method="POST" id="contactForm">
                <div class="form-group">
                    <label for="name">Ваше имя *</label>
                    <input type="text" id="name" name="name" required placeholder="Иван Иванов">
                </div>
                
                <div class="form-group">
                    <label for="email">Ваш email *</label>
                    <input type="email" id="email" name="email" required placeholder="ivan@example.com">
                </div>
                
                <div class="form-group">
                    <label for="message">Сообщение *</label>
                    <textarea id="message" name="message" required placeholder="Опишите ваш вопрос или предложение..."></textarea>
                </div>
                
                <button type="submit" class="btn">Отправить сообщение</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} LaraBlog. Все права защищены.</p>
            <p><small>Учебный проект по изучению Laravel</small></p>
        </div>
    </footer>

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('name').value;
            alert(`Спасибо, ${name}! Ваше сообщение отправлено.`);
            this.reset();
        });
    </script>
</body>
</html>