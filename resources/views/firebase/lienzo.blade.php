<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Firebase | Lienzo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <style>
        .firebase-wrap {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 16px;
        }
        .firebase-card {
            background: #fff;
            border: 1px solid #e6dccb;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
        }
        .firebase-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .firebase-grid .full {
            grid-column: 1 / -1;
        }
        .firebase-card label {
            display: block;
            margin: 8px 0 4px;
            color: #4c463d;
        }
        .firebase-card input,
        .firebase-card select,
        .firebase-card textarea {
            width: 100%;
            border: 1px solid #d9ccb6;
            border-radius: 10px;
            padding: 10px;
            font-family: inherit;
            font-size: 0.95rem;
        }
        .firebase-card button {
            margin-top: 12px;
            border: 1px solid #1c1b19;
            background: #1c1b19;
            color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .firebase-status {
            margin-top: 10px;
            font-size: 0.92rem;
            color: #6b6459;
        }
        .firebase-list p {
            margin: 0;
            padding: 10px 0;
            border-bottom: 1px solid #eee5d8;
        }
        @media (max-width: 760px) {
            .firebase-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body>
    <section class="section section--light">
        <div class="firebase-wrap">
            <div class="firebase-card">
                <h2 style="margin: 0 0 6px;">Firebase API | Registro Lienzo</h2>
                <p style="margin: 0; color: #6b6459;">Registra clientes/citas en Firestore y visualiza cambios en tiempo real.</p>
            </div>

            <div class="firebase-card">
                <div class="firebase-grid">
                    <div>
                        <label for="nombre">Nombre</label>
                        <input id="nombre" type="text" placeholder="Nombre">
                    </div>
                    <div>
                        <label for="correo">Correo</label>
                        <input id="correo" type="email" placeholder="correo@email.com">
                    </div>
                    <div>
                        <label for="servicio">Servicio</label>
                        <select id="servicio">
                            <option value="">Selecciona servicio</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->name }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="barbero">Barbero</label>
                        <select id="barbero">
                            <option value="">Selecciona barbero</option>
                            @foreach ($barbers as $barber)
                                <option value="{{ $barber->name }}">{{ $barber->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fecha">Fecha y hora</label>
                        <input id="fecha" type="datetime-local">
                    </div>
                    <div class="full">
                        <label for="notas">Notas</label>
                        <textarea id="notas" rows="3" placeholder="Notas de la cita"></textarea>
                    </div>
                </div>
                <button id="btn-registrar" type="button">Registrar usuario</button>
                <div id="estado" class="firebase-status"></div>
            </div>

            <div class="firebase-card">
                <h3 style="margin-top: 0;">Mensajes (tiempo real)</h3>
                <div id="mensajes" class="firebase-list"></div>
            </div>
        </div>
    </section>

    <script>
        window.firebaseLienzoConfig = @json($firebaseConfig);
    </script>
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
        import {
            getFirestore,
            collection,
            addDoc,
            onSnapshot,
            query,
            orderBy,
            serverTimestamp
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

        const firebaseConfig = window.firebaseLienzoConfig || {};
        const requiredKeys = ["apiKey", "authDomain", "projectId", "storageBucket", "messagingSenderId", "appId"];
        const estado = document.getElementById("estado");
        const div = document.getElementById("mensajes");
        const boton = document.getElementById("btn-registrar");

        const hasConfig = requiredKeys.every((key) => Boolean(firebaseConfig[key]));
        if (!hasConfig) {
            estado.textContent = "Config Firebase incompleta. Revisa variables FIREBASE_* en .env";
            boton.disabled = true;
            boton.style.opacity = "0.6";
        }

        let db = null;
        if (hasConfig) {
            const app = initializeApp(firebaseConfig);
            db = getFirestore(app);
        }

        async function guardarCliente() {
            const payload = {
                nombre: document.getElementById("nombre").value.trim(),
                correo: document.getElementById("correo").value.trim(),
                servicio: document.getElementById("servicio").value,
                barbero: document.getElementById("barbero").value,
                fecha: document.getElementById("fecha").value || null,
                notas: document.getElementById("notas").value.trim() || null,
                origen: "lienzo-web",
                createdAt: serverTimestamp(),
            };

            if (!payload.nombre || !payload.correo) {
                estado.textContent = "Llena nombre y correo.";
                return;
            }

            try {
                const docRef = await addDoc(collection(db, "lienzo_clientes"), payload);
                estado.textContent = `Registro guardado. ID: ${docRef.id}`;
            } catch (error) {
                estado.textContent = `Error al guardar: ${error.message}`;
            }
        }

        function obtenerClientesTiempoReal() {
            const q = query(collection(db, "lienzo_clientes"), orderBy("createdAt", "desc"));
            onSnapshot(q, (querySnapshot) => {
                div.innerHTML = "";
                querySnapshot.forEach((doc) => {
                    const datos = doc.data();
                    const mensaje = document.createElement("p");
                    const servicio = datos.servicio ? ` | Servicio: ${datos.servicio}` : "";
                    const barbero = datos.barbero ? ` | Barbero: ${datos.barbero}` : "";
                    const estadoCita = datos.status ? ` | Estado: ${datos.status}` : "";
                    const estadoPago = datos.payment_status ? ` | Pago: ${datos.payment_status}` : "";
                    const metodo = datos.payment_method ? ` | Metodo: ${datos.payment_method}` : "";
                    const total = typeof datos.total_amount !== "undefined" ? ` | Total: $${datos.total_amount}` : "";
                    mensaje.innerText = `Nombre: ${datos.nombre}${servicio}${barbero}${estadoCita}${estadoPago}${metodo}${total}`;
                    div.appendChild(mensaje);
                });
            });
        }

        if (db) {
            obtenerClientesTiempoReal();
            boton.addEventListener("click", guardarCliente);
        }
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






