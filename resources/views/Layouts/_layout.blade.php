<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }
        
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark-color);
            height: 100vh;
            color: white;
            position: fixed;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .sidebar-collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }
        
        .sidebar-header {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .sidebar-header h3 {
            margin-bottom: 0;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--light-color);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--primary-color);
        }
        
        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-menu .active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--primary-color);
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            min-height: 100vh;
        }
        
        .main-content-expanded {
            margin-left: 0;
        }
        
        /* Navbar */
        .top-navbar {
            height: 70px;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--dark-color);
            cursor: pointer;
            margin-right: 20px;
        }
        
        .user-profile {
            margin-left: auto;
            display: flex;
            align-items: center;
        }
        
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .user-role {
            font-size: 0.8rem;
            color: #777;
        }
        
        /* Dashboard Cards */
        .dashboard-cards {
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            padding: 15px;
            display: flex;
            align-items: center;
        }
        
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
            color: white;
        }
        
        .card-title {
            font-size: 0.9rem;
            color: #777;
            margin-bottom: 5px;
            text-decoration: none;
        }
        
        .card-value {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .card-footer {
            padding: 10px 15px;
            background-color: rgba(0, 0, 0, 0.03);
            font-size: 0.8rem;
            color: #777;
        }
        
        /* Recent Activity */
        .recent-activity {
            padding: 20px;
        }
        
        .activity-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        .activity-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1rem;
        }
        
        .activity-details {
            flex: 1;
        }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #777;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            
            .sidebar.active {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-book-open me-2"></i> BiblioApp</h3>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route("dashboard") }}" class="active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#">
                <i class="fas fa-book"></i>
                <span>Livres</span>
            </a>
            <a href="{{ route("profile") }}">
                <i class="fas fa-users"></i>
                <span>Utilisateurs</span>
            </a>
            <a href="#">
                <i class="fas fa-calendar-alt"></i>
                <span>Emprunts</span>
            </a>
            <a href="#">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
            <div class="mt-4">
                @auth
                <form method="POST" action="{{route('logout')}}">
                    @csrf 
                    @method('delete')
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </form>
                @else
                <a href="{{route('login')}}">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Connexion</span>
                </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Invité') }}&background=3498db&color=fff" alt="Profile">
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->name ?? 'Invité' }}</span>
                    <span class="user-role">Administrateur</span>
                </div>
            </div>
        </nav>

        <!-- Dashboard Content -->
        {{-- <div class="container-fluid"> --}}
            {{-- <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <div class="card-title">Livres Totaux</div>
                            <div class="card-value">1,254</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <i class="fas fa-arrow-up text-success me-1"></i> 12% depuis le mois dernier
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon bg-success">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <div class="card-title">Utilisateurs</div>
                            <div class="card-value">324</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <i class="fas fa-arrow-up text-success me-1"></i> 8% depuis le mois dernier
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div>
                            <div class="card-title">Emprunts Actifs</div>
                            <div class="card-value">187</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <i class="fas fa-arrow-down text-danger me-1"></i> 3% depuis le mois dernier
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="card-title">Retards</div>
                            <div class="card-value">23</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <i class="fas fa-arrow-up text-danger me-1"></i> 5% depuis le mois dernier
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity Section -->
            <div class="recent-activity">
                <h4 class="mb-4">Activité Récente</h4>
                <div class="activity-card">
                    <div class="activity-item">
                        <div class="activity-icon bg-primary">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="activity-details">
                            <div class="activity-title">Nouveau livre ajouté</div>
                            <div class="activity-desc">"Le Petit Prince" a été ajouté à la collection</div>
                            <div class="activity-time">Il y a 2 heures</div>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon bg-success">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-details">
                            <div class="activity-title">Nouvel utilisateur</div>
                            <div class="activity-desc">Marie Dupont s'est inscrite</div>
                            <div class="activity-time">Il y a 5 heures</div>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon bg-warning">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="activity-details">
                            <div class="activity-title">Emprunt effectué</div>
                            <div class="activity-desc">Jean Martin a emprunté "1984"</div>
                            <div class="activity-time">Il y a 1 jour</div>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon bg-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="activity-details">
                            <div class="activity-title">Livre en retard</div>
                            <div class="activity-desc">"Le Seigneur des Anneaux" n'a pas été retourné</div>
                            <div class="activity-time">Il y a 2 jours</div>
                        </div>
                    </div>
                </div>
            </div>
             --}}
            <!-- Main Content Section -->
            <div class="content mt-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"> 

    </script>
</body>
</html>