/**
 * Lógica del Cliente Simulado
 */

async function requestToServer(controller, action, method = 'GET', data = null) {
    // Construir URL apuntando al puerto 8080
    const url = `${SERVER_URL}/index.php?controller=${controller}&action=${action}`;
    
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        // Importante para enviar cookies/sesiones si fuera necesario
        credentials: 'omit' 
    };
    
    if (data && method === 'POST') {
        options.body = new URLSearchParams(data).toString();
    }
    
    try {
        const response = await fetch(url, options);
        if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
        
        // El servidor devuelve HTML completo, extraemos lo necesario o lo insertamos
        const html = await response.text();
        return html;
    } catch (error) {
        console.error('Error:', error);
        return `<div class="alert alert-error">Error conectando con el Nodo 2: ${error.message}</div>`;
    }
}

async function loadPage(controller, action = 'index') {
    const content = document.getElementById('content');
    content.innerHTML = '<div style="text-align:center">Cargando datos del servidor...</div>';
    
    const html = await requestToServer(controller, action);
    
    // TRUCO: Como el servidor devuelve una página entera (con head y body),
    // vamos a extraer solo el contenido del <main> si es posible, 
    // o limpiar el HTML recibido. Para este ejemplo simple, inyectamos todo
    // pero limpiamos visualmente los duplicados con CSS si fuera necesario.
    
    // Una mejor aproximación simple: crear un elemento temporal
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    const serverMain = doc.querySelector('main.container');
    
    if (serverMain) {
        content.innerHTML = serverMain.innerHTML;
    } else {
        content.innerHTML = html; // Fallback
    }
    
    initializeEvents();
}

function handleFormSubmit(form, controller, action) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);
        
        // Enviar al servidor
        const resultHTML = await requestToServer(controller, action, 'POST', data);
        
        // Verificar éxito simple buscando cadenas en el HTML devuelto
        if (resultHTML.includes('success') || resultHTML.includes('exitosamente')) {
            alert('Operación realizada en el Servidor');
            loadPage(controller, 'index');
        } else {
            // Mostrar errores (renderizar la vista devuelta con errores)
            const parser = new DOMParser();
            const doc = parser.parseFromString(resultHTML, 'text/html');
            const serverMain = doc.querySelector('main.container');
            document.getElementById('content').innerHTML = serverMain ? serverMain.innerHTML : resultHTML;
            initializeEvents();
        }
    });
}

function initializeEvents() {
    // Interceptar clicks en enlaces de edición/eliminación que vienen del servidor
    document.querySelectorAll('a[href*="index.php"]').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const url = new URL(link.href, window.location.origin); // base dummy
            // Extraer params de la URL original del link
            const urlParams = new URLSearchParams(link.href.split('?')[1]);
            
            const controller = urlParams.get('controller');
            const action = urlParams.get('action');
            const id = urlParams.get('id');
            
            if (action === 'delete') {
                if(confirm('¿Confirmar acción en el servidor?')) {
                     requestToServer(controller, action, 'GET', { id: id })
                        .then(() => loadPage(controller));
                }
            } else {
                // Para edit, create, etc.
                // Nota: Edit requiere pasar ID, create no.
                // Aquí simplificamos la lógica de renderizado de vistas con parámetros GET
                // Como requestToServer usa POST para data body, para GET usamos query params en la URL construct
                // Modificamos requestToServer ligeramente para soportar query params en GET si fuera necesario
                // O simplemente llamamos la URL directa:
                loadPageURL(controller, action, id);
            }
        });
    });

    // Interceptar formularios
    document.querySelectorAll('form').forEach(form => {
        const actionUrl = form.getAttribute('action');
        if (actionUrl) {
            const urlParams = new URLSearchParams(actionUrl.split('?')[1]);
            const controller = urlParams.get('controller');
            const action = urlParams.get('action');
            handleFormSubmit(form, controller, action);
        }
    });
}

// Función auxiliar para cargar páginas con ID (ej: editar)
async function loadPageURL(controller, action, id) {
    const content = document.getElementById('content');
    content.innerHTML = 'Cargando...';
    // Construir URL manual con ID
    let finalUrl = `${SERVER_URL}/index.php?controller=${controller}&action=${action}`;
    if (id) finalUrl += `&id=${id}`;
    
    try {
        const response = await fetch(finalUrl);
        const html = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const serverMain = doc.querySelector('main.container');
        content.innerHTML = serverMain ? serverMain.innerHTML : html;
        initializeEvents();
    } catch (e) { console.error(e); }
}