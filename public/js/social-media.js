/**
 * Social Media Manager - Lienzo Barbería
 * Gestiona la carga y actualización de enlaces de redes sociales desde la API
 * @version 2.0.0
 */

(function() {
    'use strict';

    /**
     * Configuración de la API
     */
    const API_ENDPOINT = '/api/redes-sociales';

    /**
     * Mapeo de nombres de redes sociales a sus IDs en el DOM
     */
    const SOCIAL_ELEMENTS = {
        'Facebook': 'social-facebook',
        'Instagram': 'social-instagram',
        'X': 'social-x',
        'Whatsapp': 'social-whatsapp'
    };

    /**
     * Obtiene los datos de redes sociales desde la API
     * @param {string} endpoint - URL del endpoint de la API
     * @returns {Promise<Object|null>} Datos de la API o null en caso de error
     */
    async function fetchSocialMediaData(endpoint = API_ENDPOINT) {
        try {
            const response = await fetch(endpoint, {
                headers: {
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Error cargando redes sociales:', error);
            return null;
        }
    }

    /**
     * Actualiza un enlace de red social en el DOM por ID
     * @param {string} elementId - ID del elemento en el DOM
     * @param {Object} socialData - Datos de la red social desde la API
     */
    function updateSocialLinkById(elementId, socialData) {
        const element = document.getElementById(elementId);

        if (!element) {
            return;
        }

        if (socialData && socialData.url) {
            element.href = socialData.url;
            element.setAttribute('target', '_blank');
            element.setAttribute('rel', 'noopener noreferrer');
            element.dataset.loaded = 'true';
        }
    }

    /**
     * Actualiza enlaces de redes sociales por aria-label
     * @param {Array} socials - Array de datos de redes sociales
     */
    function updateSocialLinksByAriaLabel(socials) {
        const socialAnchors = document.querySelectorAll('.topbar__left a[aria-label], .about-socials a[aria-label]');

        socialAnchors.forEach((anchor) => {
            const label = (anchor.getAttribute('aria-label') ?? '').trim().toLowerCase();
            const social = socials.find((row) => (row.name ?? '').toLowerCase() === label);
            
            if (social && social.url) {
                anchor.setAttribute('href', social.url);
                anchor.setAttribute('target', '_blank');
                anchor.setAttribute('rel', 'noopener noreferrer');
            }
        });
    }

    /**
     * Actualiza todos los enlaces de redes sociales
     * @param {Array} socials - Array de datos de redes sociales
     */
    function updateAllSocialLinks(socials) {
        if (!socials || !Array.isArray(socials)) {
            console.warn('Datos de redes sociales inválidos');
            return;
        }

        // Actualizar por ID de elemento
        socials.forEach(social => {
            const elementId = SOCIAL_ELEMENTS[social.name];
            if (elementId) {
                updateSocialLinkById(elementId, social);
            }
        });

        // Actualizar por aria-label
        updateSocialLinksByAriaLabel(socials);
    }

    /**
     * Actualiza una lista HTML con los datos de redes sociales
     * @param {string} listId - ID del elemento <ul> o <ol>
     * @param {Array} socials - Array de datos de redes sociales
     */
    function updateSocialList(listId, socials) {
        const list = document.getElementById(listId);
        
        if (!list) {
            return;
        }

        if (!socials || socials.length === 0) {
            list.innerHTML = '<li>No hay redes sociales disponibles.</li>';
            return;
        }

        list.innerHTML = socials
            .map((social) => {
                const name = social.name ?? 'Red social';
                const username = social.username ?? '';
                const url = social.url ?? '#';
                return `<li><a href="${url}" target="_blank" rel="noopener noreferrer">${name}</a> <span>${username}</span></li>`;
            })
            .join('');
    }

    /**
     * Actualiza el timestamp de última actualización
     * @param {string} updatedId - ID del elemento donde mostrar la fecha
     * @param {string} timestamp - Timestamp en formato ISO 8601
     */
    function updateTimestamp(updatedId, timestamp) {
        const updated = document.getElementById(updatedId);
        
        if (!updated || !timestamp) {
            return;
        }

        const date = new Date(timestamp);
        if (!Number.isNaN(date.getTime())) {
            updated.textContent = 'Actualizado: ' + date.toLocaleString('es-MX');
        }
    }

    /**
     * Carga y actualiza redes sociales en una lista específica (función legacy)
     * @param {string} endpoint - URL del endpoint de la API
     * @param {string} listId - ID del elemento de lista
     * @param {string} updatedId - ID del elemento de timestamp
     */
    async function loadSocialMediaApi(endpoint, listId, updatedId) {
        try {
            const payload = await fetchSocialMediaData(endpoint);
            
            if (!payload) {
                const list = document.getElementById(listId);
                if (list) {
                    list.innerHTML = '<li>Error cargando API de redes sociales.</li>';
                }
                return;
            }

            const socials = Array.isArray(payload.data) ? payload.data : [];
            
            updateSocialList(listId, socials);
            updateAllSocialLinks(socials);
            updateTimestamp(updatedId, payload.updated_at);
        } catch (error) {
            console.error('Error en loadSocialMediaApi:', error);
            const list = document.getElementById(listId);
            if (list) {
                list.innerHTML = '<li>Error cargando API de redes sociales.</li>';
            }
        }
    }

    /**
     * Inicializa la carga automática de redes sociales
     */
    async function init() {
        // Verificar que el navegador soporte fetch
        if (!window.fetch) {
            console.warn('Este navegador no soporta fetch API');
            return;
        }

        const data = await fetchSocialMediaData();

        if (data && data.data) {
            updateAllSocialLinks(data.data);
        }
    }

    /**
     * Ejecutar cuando el DOM esté listo
     */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOM ya está cargado
        init();
    }

    /**
     * Exponer API pública para uso manual
     */
    window.SocialMediaManager = {
        load: init,
        loadApi: loadSocialMediaApi,
        updateAll: updateAllSocialLinks,
        updateList: updateSocialList,
        updateTimestamp: updateTimestamp
    };

    // Mantener compatibilidad con código legacy
    window.loadSocialMediaApi = loadSocialMediaApi;

})();
