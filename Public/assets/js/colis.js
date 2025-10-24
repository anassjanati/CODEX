// colis.js - Main colis functionality
class ColisManager {
    constructor() {
        this.currentPage = 1;
        this.itemsPerPage = 50;
        this.init();
    }

    init() {
        this.loadColis();
        this.setupEventListeners();
        this.loadFilters();
    }

    setupEventListeners() {
        // Filter toggle
        document.getElementById('filtrer').addEventListener('click', (e) => {
            e.preventDefault();
            const filterSection = document.getElementById('filterSection');
            filterSection.style.display = filterSection.style.display === 'none' ? 'block' : 'none';
        });

        // Statistics toggle
        document.getElementById('statistiques').addEventListener('click', (e) => {
            e.preventDefault();
            const statsSection = document.getElementById('statisticsCards');
            statsSection.style.display = statsSection.style.display === 'none' ? 'flex' : 'none';
            if (statsSection.style.display === 'flex') {
                this.loadStatistics();
            }
        });

        // Filter form submission
        document.getElementById('filterForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.currentPage = 1;
            this.loadColis();
        });

        // Quick search
        let searchTimeout;
        document.getElementById('quickSearch').addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.quickSearch(e.target.value);
            }, 500);
        });
    }

    async loadColis() {
        try {
            const formData = new FormData(document.getElementById('filterForm'));
            formData.append('page', this.currentPage);
            formData.append('limit', this.itemsPerPage);

            const response = await fetch('api/colis.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            
            if (data.success) {
                this.renderColisTable(data.colis);
                this.updateResultCount(data.total);
                this.renderPagination(data.total);
            } else {
                this.showError('Erreur lors du chargement des colis');
            }
        } catch (error) {
            console.error('Error loading colis:', error);
            this.showError('Erreur de connexion');
        }
    }

    renderColisTable(colis) {
        const tbody = document.getElementById('colisTableBody');
        tbody.innerHTML = '';

        colis.forEach(col => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>${col.code_envoi}</strong></td>
                <td>${col.numero_commande}</td>
                <td>${col.produit_ref ? `Réf : ${col.produit_ref} // Nom : ${col.produit_nom} // Qty : ${col.quantite}` : 'Inconnu'}</td>
                <td>${col.nom_complet}</td>
                <td>${col.telephone}</td>
                <td>${col.prix}.00</td>
                <td>${col.ville_nom}</td>
                <td>${col.date_ramassage_formatted || ''}</td>
                <td>${col.date_livraison_formatted || ''}</td>
                <td><span class="badge ${this.getPaymentBadgeClass(col.etat_paiement)}">${col.etat_paiement}</span></td>
                <td><span class="badge ${this.getStatusBadgeClass(col.statut)}">${col.statut}${col.date_livraison_formatted ? `<br>Le ${col.date_livraison_formatted}` : ''}</span></td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-info" onclick="colisManager.viewDetails(${col.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-warning" onclick="colisManager.editColis(${col.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i>
                            </button>
                            <ul class="dropdown-menu">
                                ${this.getStatusOptions(col.statut, col.id)}
                            </ul>
                        </div>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    getStatusBadgeClass(status) {
        const classes = {
            'En attente': 'bg-warning text-dark',
            'Ramassé': 'bg-info',
            'En transit': 'bg-primary',
            'Livré': 'bg-success',
            'Retourné': 'bg-danger',
            'Annulé': 'bg-dark'
        };
        return classes[status] || 'bg-secondary';
    }

    getPaymentBadgeClass(status) {
        const classes = {
            'Non Payé': 'bg-warning text-dark',
            'Payé': 'bg-success',
            'Facturé': 'bg-info'
        };
        return classes[status] || 'bg-secondary';
    }

    getStatusOptions(currentStatus, colisId) {
        const allStatuses = ['En attente', 'Ramassé', 'En transit', 'Livré', 'Retourné', 'Annulé'];
        let options = '';
        
        allStatuses.forEach(status => {
            if (status !== currentStatus) {
                options += `<li><a class="dropdown-item" href="#" onclick="colisManager.updateStatus(${colisId}, '${status}')">${status}</a></li>`;
            }
        });
        
        return options;
    }

    async updateStatus(colisId, newStatus) {
        if (!confirm(`Changer le statut vers "${newStatus}" ?`)) return;

        try {
            const response = await fetch('api/update_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ colis_id: colisId, status: newStatus })
            });

            const data = await response.json();
            
            if (data.success) {
                this.showSuccess('Statut mis à jour avec succès');
                this.loadColis();
            } else {
                this.showError(data.error || 'Erreur lors de la mise à jour');
            }
        } catch (error) {
            console.error('Error updating status:', error);
            this.showError('Erreur de connexion');
        }
    }

    async viewDetails(colisId) {
        try {
            const response = await fetch(`api/colis_details.php?id=${colisId}`);
            const data = await response.json();
            
            if (data.success) {
                this.renderColisDetails(data.data);
                new bootstrap.Modal(document.getElementById('colisModal')).show();
            } else {
                this.showError('Erreur lors du chargement des détails');
            }
        } catch (error) {
            console.error('Error loading details:', error);
            this.showError('Erreur de connexion');
        }
    }

    renderColisDetails(data) {
        const { colis, history, calls } = data;
        
        // Render details tab
        document.getElementById('colisDetailsContent').innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Informations Générales</h6>
                    <p><strong>Code d'envoi:</strong> ${colis.code_envoi}</p>
                    <p><strong>Numéro commande:</strong> ${colis.numero_commande}</p>
                    <p><strong>Prix:</strong> ${colis.prix} MAD</p>
                    <p><strong>Statut:</strong> <span class="badge ${this.getStatusBadgeClass(colis.statut)}">${colis.statut}</span></p>
                    <p><strong>Date création:</strong> ${new Date(colis.date_creation).toLocaleDateString('fr-FR')}</p>
                </div>
                <div class="col-md-6">
                    <h6>Informations Client</h6>
                    <p><strong>Nom:</strong> ${colis.nom_complet}</p>
                    <p><strong>Téléphone:</strong> ${colis.telephone}</p>
                    <p><strong>Adresse:</strong> ${colis.adresse}</p>
                    <p><strong>Ville:</strong> ${colis.ville_nom}</p>
                    ${colis.secteur_nom ? `<p><strong>Secteur:</strong> ${colis.secteur_nom}</p>` : ''}
                </div>
            </div>
            ${colis.produit_nom ? `
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Produit</h6>
                        <p><strong>Nom:</strong> ${colis.produit_nom}</p>
                        <p><strong>Référence:</strong> ${colis.produit_ref}</p>
                        <p><strong>Quantité:</strong> ${colis.quantite}</p>
                    </div>
                </div>
            ` : ''}
            ${colis.commentaire ? `
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Commentaire</h6>
                        <p>${colis.commentaire}</p>
                    </div>
                </div>
            ` : ''}
        `;

        // Render status history
        let statusHistoryHTML = '<div class="timeline">';
        history.forEach(h => {
            statusHistoryHTML += `
                <div class="timeline-item">
                    <div class="timeline-marker bg-primary"></div>
                    <div class="timeline-content">
                        <h6>${h.nouveau_statut}</h6>
                        <p class="text-muted">${h.date_formatted} par ${h.changed_by_name}</p>
                        ${h.commentaire ? `<p>${h.commentaire}</p>` : ''}
                    </div>
                </div>
            `;
        });
        statusHistoryHTML += '</div>';
        document.getElementById('colisStatusContent').innerHTML = statusHistoryHTML;

        // Render calls history
        let callsHTML = '<div class="list-group">';
        calls.forEach(call => {
            callsHTML += `
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">Appel ${call.type_appel}</h6>
                        <small>${call.date_formatted}</small>
                    </div>
                    <p class="mb-1"><strong>Numéro:</strong> ${call.numero_telephone}</p>
                    ${call.duree_appel ? `<p class="mb-1"><strong>Durée:</strong> ${call.duree_appel}</p>` : ''}
                    ${call.commentaire ? `<p class="mb-1">${call.commentaire}</p>` : ''}
                    <small>Par ${call.created_by_name}</small>
                </div>
            `;
        });
        if (calls.length === 0) {
            callsHTML += '<p class="text-center text-muted">Aucun appel enregistré</p>';
        }
        callsHTML += '</div>';
        document.getElementById('colisCallsContent').innerHTML = callsHTML;
    }

    async loadStatistics() {
        try {
            const response = await fetch('api/colis_statistics.php');
            const data = await response.json();
            
            if (data.success) {
                const stats = data.statistics;
                document.getElementById('totalColis').textContent = stats.total;
                document.getElementById('enAttente').textContent = stats.en_attente;
                document.getElementById('ramasse').textContent = stats.ramasse;
                document.getElementById('livre').textContent = stats.livre;
                document.getElementById('retourne').textContent = stats.retourne;
                document.getElementById('chiffreAffaires').textContent = `${stats.ca_livre} MAD`;
            }
        } catch (error) {
            console.error('Error loading statistics:', error);
        }
    }

    updateResultCount(total) {
        const start = ((this.currentPage - 1) * this.itemsPerPage) + 1;
        const end = Math.min(this.currentPage * this.itemsPerPage, total);
        document.getElementById('resultCount').textContent = `Affichage de ${start} à ${end} sur ${total} colis`;
    }

    renderPagination(total) {
        const totalPages = Math.ceil(total / this.itemsPerPage);
        const pagination = document.getElementById('pagination');
        pagination.innerHTML = '';

        if (totalPages <= 1) return;

        // Previous button
        const prevButton = document.createElement('li');
        prevButton.className = `page-item ${this.currentPage === 1 ? 'disabled' : ''}`;
        prevButton.innerHTML = '<a class="page-link" href="#">Précédente</a>';
        if (this.currentPage > 1) {
            prevButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.currentPage--;
                this.loadColis();
            });
        }
        pagination.appendChild(prevButton);

        // Page numbers
        const startPage = Math.max(1, this.currentPage - 2);
        const endPage = Math.min(totalPages, this.currentPage + 2);

        for (let i = startPage; i <= endPage; i++) {
            const pageButton = document.createElement('li');
            pageButton.className = `page-item ${i === this.currentPage ? 'active' : ''}`;
            pageButton.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            pageButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.currentPage = i;
                this.loadColis();
            });
            pagination.appendChild(pageButton);
        }

        // Next button
        const nextButton = document.createElement('li');
        nextButton.className = `page-item ${this.currentPage === totalPages ? 'disabled' : ''}`;
        nextButton.innerHTML = '<a class="page-link" href="#">Suivante</a>';
        if (this.currentPage < totalPages) {
            nextButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.currentPage++;
                this.loadColis();
            });
        }
        pagination.appendChild(nextButton);
    }

    showSuccess(message) {
        // Implementation for success notifications
        alert(message); // Replace with proper notification system
    }

    showError(message) {
        // Implementation for error notifications
        alert(message); // Replace with proper notification system
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.colisManager = new ColisManager();
});
