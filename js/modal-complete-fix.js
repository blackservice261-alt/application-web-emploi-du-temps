/* ===== CORRECTION COMPLÈTE DES MODALES - SCRIPT JAVASCRIPT ===== */

(function() {
    'use strict';
    
    console.log('🔧 Initialisation du correcteur complet des modales...');
    
    // ===== FONCTIONS DE CORRECTION =====
    
    /**
     * Nettoie tous les backdrops multiples
     */
    function cleanMultipleBackdrops() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            console.log('🧹 Nettoyage de', backdrops.length, 'backdrops multiples');
            // Garder seulement le premier backdrop
            for (let i = 1; i < backdrops.length; i++) {
                backdrops[i].remove();
            }
        }
    }
    
    /**
     * Nettoie le body des classes modal-open
     */
    function cleanBodyModalOpen() {
        const body = document.body;
        if (body.classList.contains('modal-open')) {
            // Vérifier s'il y a vraiment des modales ouvertes
            const openModals = document.querySelectorAll('.modal.show');
            if (openModals.length === 0) {
                body.classList.remove('modal-open');
                body.style.overflow = '';
                body.style.paddingRight = '';
                console.log('🧹 Nettoyage de modal-open du body');
            }
        }
    }
    
    /**
     * Force l'affichage des modales
     */
    function forceModalDisplay() {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (modal.classList.contains('show')) {
                modal.style.display = 'block';
                modal.style.visibility = 'visible';
                modal.style.opacity = '1';
                modal.style.zIndex = '1050';
            }
        });
    }
    
    /**
     * Force l'affichage des backdrops
     */
    function forceBackdropDisplay() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            if (backdrop.classList.contains('show')) {
                backdrop.style.display = 'block';
                backdrop.style.visibility = 'visible';
                backdrop.style.opacity = '0.5';
                backdrop.style.zIndex = '1040';
            }
        });
    }
    
    /**
     * Corrige les z-index des modales
     */
    function fixModalZIndex() {
        // Modales de base
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.style.zIndex = '1050';
        });
        
        // Dialogues de modales
        const dialogs = document.querySelectorAll('.modal-dialog');
        dialogs.forEach(dialog => {
            dialog.style.zIndex = '1055';
        });
        
        // Contenu de modales
        const contents = document.querySelectorAll('.modal-content');
        contents.forEach(content => {
            content.style.zIndex = '1060';
        });
        
        // Backdrops
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => {
            backdrop.style.zIndex = '1040';
        });
    }
    
    /**
     * Corrige les modales spécifiques
     */
    function fixSpecificModals() {
        // Modales de disponibilités
        const disponibilitesModals = document.querySelectorAll('#toutesDisponibilitesModal, #toutesDisponibilitesEnseignantsModal');
        disponibilitesModals.forEach(modal => {
            modal.style.zIndex = '1060';
            const dialog = modal.querySelector('.modal-dialog');
            if (dialog) dialog.style.zIndex = '1065';
            const content = modal.querySelector('.modal-content');
            if (content) content.style.zIndex = '1070';
        });
        
        // Modales de confirmation
        const confirmationModals = document.querySelectorAll('#confirmationSuppressionModal');
        confirmationModals.forEach(modal => {
            modal.style.zIndex = '1070';
            const dialog = modal.querySelector('.modal-dialog');
            if (dialog) dialog.style.zIndex = '1075';
            const content = modal.querySelector('.modal-content');
            if (content) content.style.zIndex = '1080';
        });
        
        // Modales de formulaires
        const formModals = document.querySelectorAll('#viewModal, #editModal, #deleteModal');
        formModals.forEach(modal => {
            modal.style.zIndex = '1060';
            const dialog = modal.querySelector('.modal-dialog');
            if (dialog) dialog.style.zIndex = '1065';
            const content = modal.querySelector('.modal-content');
            if (content) content.style.zIndex = '1070';
        });
    }
    
    /**
     * Corrige le body:before qui peut bloquer les modales
     */
    function fixBodyBefore() {
        // Créer un style global pour corriger le body:before
        const style = document.createElement('style');
        style.textContent = `
            body:before {
                z-index: -1 !important;
                pointer-events: none !important;
            }
        `;
        document.head.appendChild(style);
    }
    
    /**
     * Corrige les événements de modales
     */
    function fixModalEvents() {
        // Événement d'ouverture de modale
        $(document).on('show.bs.modal', '.modal', function() {
            console.log('🔧 Correction lors de l\'ouverture de modale');
            cleanMultipleBackdrops();
            fixModalZIndex();
            fixSpecificModals();
        });
        
        // Événement d'affichage de modale
        $(document).on('shown.bs.modal', '.modal', function() {
            console.log('🔧 Correction après affichage de modale');
            forceModalDisplay();
            forceBackdropDisplay();
            cleanMultipleBackdrops();
        });
        
        // Événement de fermeture de modale
        $(document).on('hide.bs.modal', '.modal', function() {
            console.log('🔧 Correction lors de la fermeture de modale');
        });
        
        // Événement de fermeture de modale
        $(document).on('hidden.bs.modal', '.modal', function() {
            console.log('🔧 Correction après fermeture de modale');
            cleanBodyModalOpen();
            cleanMultipleBackdrops();
        });
    }
    
    /**
     * Corrige les clics sur les boutons de modales
     */
    function fixModalButtons() {
        // Corriger les boutons d'ouverture de modales
        $(document).on('click', '[data-toggle="modal"], [data-bs-toggle="modal"]', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const target = $(this).data('target') || $(this).data('bs-target');
            if (target) {
                console.log('🔧 Ouverture de modale:', target);
                $(target).modal('show');
            }
        });
        
        // Corriger les boutons de fermeture de modales
        $(document).on('click', '[data-dismiss="modal"], [data-bs-dismiss="modal"]', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const modal = $(this).closest('.modal');
            if (modal.length) {
                console.log('🔧 Fermeture de modale');
                modal.modal('hide');
            }
        });
    }
    
    /**
     * Corrige les problèmes de focus
     */
    function fixModalFocus() {
        $(document).on('shown.bs.modal', '.modal', function() {
            // Focus sur le premier élément focusable
            const focusableElements = this.querySelectorAll(
                'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
            );
            if (focusableElements.length > 0) {
                focusableElements[0].focus();
            }
        });
    }
    
    /**
     * Corrige les problèmes de scroll
     */
    function fixModalScroll() {
        // Empêcher le scroll du body quand une modale est ouverte
        $(document).on('show.bs.modal', '.modal', function() {
            document.body.style.overflow = 'hidden';
        });
        
        // Restaurer le scroll du body quand toutes les modales sont fermées
        $(document).on('hidden.bs.modal', '.modal', function() {
            const openModals = document.querySelectorAll('.modal.show');
            if (openModals.length === 0) {
                document.body.style.overflow = '';
            }
        });
    }
    
    /**
     * Surveillance continue des problèmes de modales
     */
    function watchModalIssues() {
        // Observer les changements dans le DOM
        if (window.MutationObserver) {
            const observer = new MutationObserver(function(mutations) {
                let shouldFix = false;
                
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        // Détecter les backdrops multiples
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        if (backdrops.length > 1) {
                            shouldFix = true;
                        }
                        
                        // Détecter les modales orphelines
                        const orphanedModals = document.querySelectorAll('.modal.show:not([data-bs-backdrop])');
                        if (orphanedModals.length > 0) {
                            shouldFix = true;
                        }
                    }
                });
                
                if (shouldFix) {
                    console.log('🔧 Correction automatique détectée');
                    cleanMultipleBackdrops();
                    fixModalZIndex();
                    fixSpecificModals();
                }
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
        
        // Nettoyage périodique
        setInterval(function() {
            cleanMultipleBackdrops();
            cleanBodyModalOpen();
        }, 5000);
    }
    
    /**
     * Initialisation complète
     */
    function initModalFix() {
        console.log('🚀 Initialisation du correcteur de modales...');
        
        // Attendre que le DOM soit prêt
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                applyModalFix();
            });
        } else {
            applyModalFix();
        }
    }
    
    /**
     * Appliquer toutes les corrections
     */
    function applyModalFix() {
        console.log('🔧 Application des corrections de modales...');
        
        // Corrections immédiates
        fixBodyBefore();
        cleanMultipleBackdrops();
        cleanBodyModalOpen();
        fixModalZIndex();
        fixSpecificModals();
        forceModalDisplay();
        forceBackdropDisplay();
        
        // Corrections d'événements
        fixModalEvents();
        fixModalButtons();
        fixModalFocus();
        fixModalScroll();
        
        // Surveillance continue
        watchModalIssues();
        
        console.log('✅ Correcteur de modales initialisé avec succès');
    }
    
    // ===== EXPOSITION GLOBALE =====
    
    // Exposer les fonctions globalement pour usage manuel
    window.ModalFix = {
        cleanMultipleBackdrops: cleanMultipleBackdrops,
        cleanBodyModalOpen: cleanBodyModalOpen,
        forceModalDisplay: forceModalDisplay,
        forceBackdropDisplay: forceBackdropDisplay,
        fixModalZIndex: fixModalZIndex,
        fixSpecificModals: fixSpecificModals,
        fixBodyBefore: fixBodyBefore,
        applyModalFix: applyModalFix
    };
    
    // Démarrer automatiquement
    initModalFix();
    
})(); 