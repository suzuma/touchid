<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Registro SPAAUTES | Sistema Biométrico</title>
    <style>
        .transition-all { transition: all 0.3s ease; }
        .loader { border-top-color: #6366f1; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">

<div class="bg-white p-8 rounded-3xl shadow-2xl w-full max-w-md transition-all border border-slate-100">
    <div class="text-center mb-8">
        <div class="inline-block p-3 bg-indigo-50 rounded-2xl mb-4">
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" /></svg>
        </div>
        <h2 class="text-2xl font-bold text-slate-800">Alta de Cliente</h2>
        <p id="subtitulo" class="text-slate-400 text-xs mt-1 font-medium uppercase tracking-tighter">Detectando hardware...</p>
    </div>

    <form id="registroForm" class="space-y-4">
        <div class="space-y-3">
            <input type="text" id="nombre" placeholder="Nombre completo" required
                   class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition-all">

            <div class="grid grid-cols-2 gap-3">
                <input type="text" id="apaterno" placeholder="Ap. Paterno" required
                       class="p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                <input type="text" id="amaterno" placeholder="Ap. Materno" required
                       class="p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <input type="email" id="email" placeholder="correo@spaautes.org" required
                   class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div id="seccionPassword" class="hidden pt-2">
            <input type="password" id="password" placeholder="Crear contraseña"
                   class="w-full p-3 border border-amber-200 rounded-xl outline-none focus:ring-2 focus:ring-amber-500 bg-amber-50/20">
        </div>

        <div class="pt-4">
            <button type="button" id="btnAccion" onclick="procesarEnvio()"
                    class="w-full bg-slate-800 text-white font-bold py-4 rounded-2xl shadow-lg transition-all flex items-center justify-center gap-3 active:scale-95">
                <span id="spinner" class="hidden loader w-5 h-5 border-2 rounded-full"></span>
                <span id="textoBtn">Verificando...</span>
            </button>
        </div>
    </form>

    <p id="msg" class="mt-6 text-center text-xs font-semibold"></p>
</div>

<script>
    let supportsBiometry = false;

    // 1. UTILIDAD PARA CONVERTIR BINARIOS
    const bufferDecode = (val) => Uint8Array.from(atob(val.replace(/-/g, '+').replace(/_/g, '/')), c => c.charCodeAt(0));
    const bufferEncode = (buf) => btoa(String.fromCharCode(...new Uint8Array(buf))).replace(/\+/g, "-").replace(/\//g, "_").replace(/=/g, "");

    // 2. DETECCIÓN AL INICIAR
    window.onload = async () => {
        const btn = document.getElementById('btnAccion');
        const textoBtn = document.getElementById('textoBtn');
        const subtitulo = document.getElementById('subtitulo');
        const secPass = document.getElementById('seccionPassword');

        supportsBiometry = window.PublicKeyCredential &&
            await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();

        if (supportsBiometry) {
            subtitulo.innerText = "Touch ID / Face ID Disponible";
            subtitulo.className = "text-indigo-500 text-xs mt-1 font-bold uppercase";
            textoBtn.innerText = "Registrar con Biometría";
            btn.className = "w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-xl transition-all flex items-center justify-center gap-2";
        } else {
            subtitulo.innerText = "Registro por contraseña";
            subtitulo.className = "text-amber-500 text-xs mt-1 font-bold uppercase";
            textoBtn.innerText = "Registrar Cliente";
            btn.className = "w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-4 rounded-2xl shadow-xl transition-all flex items-center justify-center gap-2";
            secPass.classList.remove('hidden');
        }
    };

    // 3. LÓGICA DE REGISTRO
    async function procesarEnvio() {
        const msg = document.getElementById('msg');
        const spinner = document.getElementById('spinner');
        const email = document.getElementById('email').value;

        if (!email) return alert("El correo es obligatorio.");

        msg.innerText = "Procesando...";
        msg.className = "mt-6 text-center text-xs font-semibold text-slate-500";
        spinner.classList.remove('hidden');

        try {
            if (supportsBiometry) {
                // FLUJO BIOMÉTRICO (Touch ID)
                const res = await fetch('backend/generate-options.php', {
                    method: 'POST',
                    body: JSON.stringify({ email })
                });
                const options = await res.json();
                if (options.error) throw new Error(options.error);

                // Preparar datos para el hardware de Apple
                options.challenge = bufferDecode(options.challenge);
                options.user.id = bufferDecode(options.user.id);

                // Activar el sensor de la Mac
                const credential = await navigator.credentials.create({ publicKey: options });

                // Enviar al archivo de guardado final
                const saveRes = await fetch('backend/save-biometry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: credential.id,
                        response: {
                            clientDataJSON: bufferEncode(credential.response.clientDataJSON),
                            attestationObject: bufferEncode(credential.response.attestationObject)
                        }
                    })
                });

                const saveResult = await saveRes.json();
                if (saveResult.status === 'success') {
                    msg.innerText = "¡EXITO! Cliente guardado con Touch ID.";
                    msg.className = "mt-6 text-center text-xs font-bold text-green-600 bg-green-50 p-2 rounded-lg";
                }

            } else {
                // FLUJO TRADICIONAL
                msg.innerText = "¡Registro tradicional completado!";
                msg.className = "mt-6 text-center text-xs font-bold text-amber-600 bg-amber-50 p-2 rounded-lg";
            }
        } catch (err) {
            msg.innerText = "ERROR: " + err.message;
            msg.className = "mt-6 text-center text-xs font-bold text-red-500";
        } finally {
            spinner.classList.add('hidden');
        }
    }
</script>
</body>
</html>