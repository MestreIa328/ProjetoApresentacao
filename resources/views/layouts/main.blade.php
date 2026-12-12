<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5; /* Fundo levemente cinza para destacar o conteúdo branco */
        }
        
        /* Ajuste da Barra Lateral */
        .sidebar {
            min-height: 100vh;
            background-color: #fff;
            box-shadow: 1px 0 5px rgba(0,0,0,0.05);
        }

        .nav-link {
            color: #555;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }

        .nav-link:hover {
            background-color: #e9ecef;
            color: #0d6efd; /* Azul Bootstrap */
        }

        .nav-link.active {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: bold;
        }

        /* Estilo da Marca no Topo */
        .navbar-brand {
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-5" href="{{ route('home') }}">
            <i class="bi bi-book-half text-warning"></i> 
            <span class="text-secondary mx-1">|</span> 
            <i class="bi bi-code-slash text-info"></i>
            &nbsp; Portfólio
        </a>
        
        <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </header>

    <div class="container-fluid">
        <div class="row">
            
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse pt-3">
                <div class="position-sticky">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
                        <span>Navegação</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-current="page" href="{{ route('home') }}">
                                <i class="bi bi-house-door me-2"></i>
                                Início
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cursos.create') ? 'active' : '' }}" href="{{ route('cursos.create') }}">
                                <i class="bi bi-plus-square me-2"></i>
                                Novo Projeto
                            </a>
                        </li>
                    </ul>

                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
                        <span>Minha Carreira</span>
                    </h6>
                    <ul class="nav flex-column mb-2">
    <li class="nav-item">
        <a href="{{ route('teologia.index') }}" class="nav-link d-flex align-items-center">
            <i class="bi bi-mortarboard me-2"></i>
            Teologia
        </a>
                               
                            
                        </li>
                       <li class="nav-item">
    <a href="{{ route('tecnologia.index') }}" class="nav-link d-flex align-items-center">
        <i class="bi bi-laptop me-2"></i>
        Tecnologias
    </a>
</li>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                
                @if(session('msg'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('msg') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>