<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel Blog</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; background: #f4f6f9; color: #333; }
        
        /* Header & Navbar */
        header { background: #2c3e50; color: #fff; padding: 20px 0; text-align: center; }
        nav { background: #34495e; padding: 10px; text-align: center; }
        nav a { color: #fff; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #1abc9c; }

        /* Container Layout */
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; display: flex; flex-wrap: wrap; gap: 30px; }
        
        /* Main Content Area */
        .main-content { flex: 7; min-width: 300px; }
        .card { background: #fff; padding: 25px; margin-bottom: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card h2 { margin-bottom: 10px; color: #2c3e50; }
        .card .date { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 15px; }
        .btn { display: inline-block; background: #1abc9c; color: #fff; padding: 8px 15px; text-decoration: none; border-radius: 4px; margin-top: 15px; }
        .btn:hover { background: #16a085; }

        /* Sidebar Area */
        .sidebar { flex: 3; min-width: 250px; }
        .widget { background: #fff; padding: 20px; margin-bottom: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .widget h3 { border-bottom: 2px solid #1abc9c; padding-bottom: 8px; margin-bottom: 15px; color: #2c3e50; }
        .widget ul { list-style: none; }
        .widget ul li { padding: 8px 0; border-bottom: 1px solid #eee; }
        .widget ul li a { color: #34495e; text-decoration: none; }
        .widget ul li a:hover { color: #1abc9c; }

        /* Footer */
        footer { background: #2c3e50; color: #bdc3c7; text-align: center; padding: 20px 0; margin-top: 40px; }
    </style>
</head>
<body>

    <header>
        <h1>Shamim's Tech Blog 🚀</h1>
    </header>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
    </nav>

    <div class="container">
        
        <div class="main-content">
            @yield('blog_posts')
        </div>

        <div class="sidebar">
            <div class="widget">
                <h3>About Me</h3>
                <p>Welcome to my blog! I am a full-stack web developer passionate about Laravel, Git, and modern web tech.</p>
            </div>
            <div class="widget">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Laravel (5)</a></li>
                    <li><a href="#">Web Development (12)</a></li>
                    <li><a href="#">Git & GitHub (3)</a></li>
                </ul>
            </div>
        </div>

    </div>

    <footer>
        <p>© 2026 Shamim. Built with Laravel & Passion.</p>
    </footer>

</body>
</html>