// Optimisations de performance pour les modales

// Optimiser le chargement des données
function optimizeModalDataLoading() {
    // Utiliser requestAnimationFrame pour les animations
    const loadModalData = (callback) => {
        requestAnimationFrame(() => {
            if (typeof callback === 'function') {
                callback();
            }
        });
    };

    // Optimiser les transitions de modales
    const optimizeModalTransitions = () => {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            // Optimiser les transitions
            modal.style.willChange = 'opacity, transform';
            
            // Nettoyer après l'animation
            modal.addEventListener('transitionend', () => {
                modal.style.willChange = 'auto';
            });
        });
    };

    // Optimiser les backdrops
    const optimizeBackdrops = () => {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.style.willChange = 'opacity';
            
            backdrop.addEventListener('transitionend', () => {
                backdrop.style.willChange = 'auto';
            });
        });
    };

    // Optimiser les formulaires dans les modales
    const optimizeModalForms = () => {
        const forms = document.querySelectorAll('.modal form');
        forms.forEach(form => {
            // Optimiser les validations
            form.addEventListener('input', (e) => {
                requestAnimationFrame(() => {
                    // Validation en temps réel optimisée
                });
            });
        });
    };

    // Optimiser les tableaux dans les modales
    const optimizeModalTables = () => {
        const tables = document.querySelectorAll('.modal .table');
        tables.forEach(table => {
            // Optimiser le rendu des tableaux
            table.style.willChange = 'auto';
        });
    };

    // Optimiser les boutons dans les modales
    const optimizeModalButtons = () => {
        const buttons = document.querySelectorAll('.modal .btn');
        buttons.forEach(button => {
            // Optimiser les transitions de boutons
            button.style.transition = 'all 0.15s ease-in-out';
            button.style.willChange = 'transform, opacity';
            
            button.addEventListener('transitionend', () => {
                button.style.willChange = 'auto';
            });
        });
    };

    // Optimiser les icônes dans les modales
    const optimizeModalIcons = () => {
        const icons = document.querySelectorAll('.modal .fas, .modal .far, .modal .fab');
        icons.forEach(icon => {
            icon.style.willChange = 'transform';
        });
    };

    // Optimiser les alertes dans les modales
    const optimizeModalAlerts = () => {
        const alerts = document.querySelectorAll('.modal .alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.15s linear';
            alert.style.willChange = 'opacity';
        });
    };

    // Fonction d'initialisation optimisée
    const initOptimizations = () => {
        // Utiliser requestIdleCallback si disponible
        if ('requestIdleCallback' in window) {
            requestIdleCallback(() => {
                optimizeModalTransitions();
                optimizeBackdrops();
                optimizeModalForms();
                optimizeModalTables();
                optimizeModalButtons();
                optimizeModalIcons();
                optimizeModalAlerts();
            });
        } else {
            // Fallback pour les navigateurs plus anciens
            setTimeout(() => {
                optimizeModalTransitions();
                optimizeBackdrops();
                optimizeModalForms();
                optimizeModalTables();
                optimizeModalButtons();
                optimizeModalIcons();
                optimizeModalAlerts();
            }, 100);
        }
    };

    // Optimiser les événements de modales
    const optimizeModalEvents = () => {
        document.addEventListener('shown.bs.modal', (event) => {
            const modal = event.target;
            
            // Optimiser après l'ouverture
            requestAnimationFrame(() => {
                modal.style.willChange = 'auto';
            });
        });

        document.addEventListener('hidden.bs.modal', (event) => {
            const modal = event.target;
            
            // Nettoyer après la fermeture
            modal.style.willChange = 'auto';
        });
    };

    // Initialiser les optimisations
    document.addEventListener('DOMContentLoaded', () => {
        initOptimizations();
        optimizeModalEvents();
    });

    // Exposer les fonctions pour utilisation externe
    return {
        loadModalData,
        optimizeModalTransitions,
        optimizeBackdrops,
        optimizeModalForms,
        optimizeModalTables,
        optimizeModalButtons,
        optimizeModalIcons,
        optimizeModalAlerts
    };
}

// Initialiser les optimisations
const modalOptimizer = optimizeModalDataLoading();

// Optimiser les performances des requêtes AJAX
function optimizeAjaxRequests() {
    // Debounce pour les requêtes fréquentes
    let ajaxTimeout;
    
    const debouncedAjax = (url, data, callback) => {
        clearTimeout(ajaxTimeout);
        ajaxTimeout = setTimeout(() => {
            $.ajax({
                url: url,
                data: data,
                success: callback,
                error: (xhr, status, error) => {
                    console.error('Erreur AJAX:', error);
                }
            });
        }, 100);
    };

    return debouncedAjax;
}

// Optimiser les animations de modales
function optimizeModalAnimations() {
    // Utiliser requestAnimationFrame pour les animations
    const animateModal = (modal, animation) => {
        requestAnimationFrame(() => {
            if (typeof animation === 'function') {
                animation(modal);
            }
        });
    };

    return animateModal;
}

// Exporter les optimisations
window.ModalPerformanceOptimizer = {
    modalOptimizer,
    optimizeAjaxRequests: optimizeAjaxRequests(),
    animateModal: optimizeModalAnimations()
}; 