<!DOCTYPE Html>
<Html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FlexiSync</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.6/flowbite.min.css" integrity="sha512-WbF8yIQYIZn6+8uOYLdO96KABCQehWnUXpmDE0Gl8kPj/ud821xkAeVdZ0BJvC4Qdh4TKqR80oVDQr4tDpLcFg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
    </head>
    <body>
        <main class="page">
            <section class="card">
                <h1 class="title">Bienvenue sur FlexiSync</h1>
                <p class="subtitle">Votre espace simple pour gérer les accès et les emplois du temps au quotidien.</p>
                <div class="actions">
                    <a href="{{ route('register') }}" class="btn btn-primary">S'inscrire</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">Se connecter</a>
                </div>
            </section>
        </main>
    </body>
</Html>

<style>
            body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; background: #0f172a; color: #e2e8f0; }
            .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
            .card { text-align: center; max-width: 640px; width: 100%; padding: 3rem 2rem; border-radius: 1.5rem; background: rgba(15, 23, 42, 0.92); box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35); }
            .title { font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 800; line-height: 1.05; margin-bottom: 1rem; }
            .subtitle { font-size: 1.125rem; color: #94a3b8; margin-bottom: 2rem; }
            .actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
            .btn { display: inline-flex; align-items: center; justify-content: center; min-width: 160px; padding: 0.9rem 1.25rem; border-radius: 9999px; font-weight: 700; text-decoration: none; transition: transform .15s ease, box-shadow .15s ease; }
            .btn:hover { transform: translateY(-1px); }
            .btn-primary { background: #f16363; color: #ffffff; box-shadow: 0 12px 30px rgba(99, 102, 241, 0.24); }
            .btn-secondary { background: transparent; border: 2px solid rgba(13, 225, 126, 0.18); color: #e2e8f0; }
        </style>