@extends("Layouts._layout")
@section("content")
   <!-- Dashboard Cards -->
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
                            <a href="" class="card-title">Utilisateurs</a>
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
            

@endsection