<!DOCTYPE html>
<html class="dark" lang="es">
  <head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport"/>
    <meta content="mobile_tab" name="shell-type"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries">
    </script>
    <script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: {
      "background": "#0b0f17",
      "surface": "#0b0f17",
      "surface-bright": "#131b26",
      "surface-dim": "#080c13",
      "surface-container-lowest": "#111823",
      "surface-container-low": "#131b26",
      "surface-container": "#16202e",
      "surface-container-high": "#1c2636",
      "surface-container-highest": "#233146",
      "surface-variant": "#1c2636",
      "outline": "#334155",
      "outline-variant": "#233146",
      "on-surface": "#f8fafc",
      "on-surface-variant": "#94a3b8",
      "on-background": "#f8fafc",
      "primary": "#ff6b00",
      "primary-container": "#ff6b00",
      "on-primary": "#ffffff",
      "on-primary-container": "#ffd5be",
      "secondary": "#ff6b00",
      "secondary-container": "#2f1b10",
      "on-secondary": "#ffffff",
      "on-secondary-container": "#ff9e58",
      "inverse-surface": "#070a10",
      "inverse-on-surface": "#f8fafc",
      "error": "#ef4444",
      "error-container": "#451111",
      "on-error": "#ffffff",
      "secondary-fixed-dim": "#f59e0b"
      }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "gutter": "1.5rem", "space-md": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "margin-mobile": "1rem", "gutter-mobile": "1rem", "space-xl": "2.5rem", "margin": "2rem" }, fontFamily: { "headline-xl": ["Plus Jakarta Sans"], "label-md": ["Inter"], "body-lg": ["Inter"], "label-lg": ["Inter"], "headline-md": ["Plus Jakarta Sans"], "body-sm": ["Inter"], "headline-sm": ["Plus Jakarta Sans"], "headline-xl-mobile": ["Plus Jakarta Sans"], "display-hero": ["Plus Jakarta Sans"], "display-hero-mobile": ["Plus Jakarta Sans"], "body-md": ["Inter"], "headline-lg": ["Plus Jakarta Sans"], "label-sm": ["Inter"] }, fontSize: { "headline-xl": ["2.5rem", { lineHeight: "1.2", letterSpacing: "-0.025em", fontWeight: "700" }], "label-md": ["0.75rem", { lineHeight: "1.2", letterSpacing: "0.02em", fontWeight: "600" }], "body-lg": ["1.125rem", { lineHeight: "1.6", letterSpacing: "-0.005em", fontWeight: "400" }], "label-lg": ["0.875rem", { lineHeight: "1.2", letterSpacing: "0.01em", fontWeight: "600" }], "headline-md": ["1.5rem", { lineHeight: "1.3", letterSpacing: "-0.015em", fontWeight: "600" }], "body-sm": ["0.875rem", { lineHeight: "1.5", letterSpacing: "0", fontWeight: "400" }], "headline-sm": ["1.25rem", { lineHeight: "1.4", letterSpacing: "-0.01em", fontWeight: "600" }], "headline-xl-mobile": ["1.875rem", { lineHeight: "1.25", letterSpacing: "-0.02em", fontWeight: "700" }], "display-hero": ["3.5rem", { lineHeight: "1.1", letterSpacing: "-0.03em", fontWeight: "800" }], "display-hero-mobile": ["2.25rem", { lineHeight: "1.15", letterSpacing: "-0.02em", fontWeight: "800" }], "body-md": ["1rem", { lineHeight: "1.5", letterSpacing: "0", fontWeight: "400" }], "headline-lg": ["2rem", { lineHeight: "1.25", letterSpacing: "-0.02em", fontWeight: "700" }], "label-sm": ["0.6875rem", { lineHeight: "1.1", letterSpacing: "0.05em", fontWeight: "700" }] } } } };</script>
      <style>@layer base{html,body{width:100%;margin:0;padding:0;min-height:100%;background-color:#0b0f17;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}}::-webkit-scrollbar{display:none;}</style>
      <style>
        body {
        min-height: max(884px, 100dvh);
        }
      </style>
    </head>
    <body class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen">
      <header class="fixed top-0 w-full z-50 pt-safe bg-[#0b0f17]/90 backdrop-blur-xl border-b border-[#1c2636] shadow-[0_4px_20px_rgba(0,0,0,0.4)]">
        <div class="h-16 px-gutter-mobile flex items-center justify-between gap-space-sm">
          <div class="flex items-center gap-space-sm">
            <img
              alt="talleres.com Logo"
              class="h-16 w-auto object-contain brightness-110"
              src="/img/progarage.jpg"
              />
          </div>
          <div class="flex items-center gap-space-xs">
            <a class="min-h-11 px-space-md py-space-xs inline-flex items-center justify-center font-label-lg text-label-lg text-[#ff6b00] hover:text-[#ff8f3d] transition-colors" data-path="login" href="#">Ingresar</a>
            <button aria-label="Abrir menú" class="min-w-11 min-h-11 rounded-lg flex items-center justify-center text-on-surface hover:bg-surface-container active:bg-surface-container-high transition-colors" type="button">
              <span class="material-symbols-outlined text-[#94a3b8]">menu</span>
            </button>
            <div class="w-8 h-8 rounded-full bg-linear-to-br from-[#ff6b00] to-[#f59e0b] shadow-[0_0_10px_rgba(255,107,0,0.4)] flex items-center justify-center ml-space-xs shrink-0">
              <span class="material-symbols-outlined text-white text-[18px]">person</span>
            </div>
          </div>
        </div>
      </header>


      <main class="flex-1 flex flex-col relative w-full pt-16 pb-24 bg-surface">
        <div class="flex flex-col w-full">
          <!-- Top Announce / Highlight Pill -->


          <!-- Hero Section -->
          <section class="px-margin-mobile pt-space-xs pb-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col gap-space-xs text-center items-center">
              <h1 class="font-display-hero-mobile text-display-hero-mobile tracking-tight text-white">
                Tu taller en internet, <br/>
                <span class="text-[#ff6b00] drop-shadow-[0_0_16px_rgba(255,107,0,0.35)]">sin líos ni código</span>
              </h1>
              <p class="font-body-md text-body-md text-[#94a3b8] max-w-sm">
                Crea tu página web profesional en minutos con <strong class="text-white font-semibold">talleres.com/tu-taller</strong>, automatiza tus citas por WhatsApp y atrae nuevos clientes de tu zona hoy mismo.
              </p>
            </div>
            <!-- Slug Claim Interactive Box -->
            <div class="bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-[0_8px_30px_rgba(0,0,0,0.45)] flex flex-col gap-space-sm">
              <label class="font-label-sm text-label-sm uppercase tracking-wider text-[#94a3b8] font-bold flex items-center justify-between" for="workshop-slug">
                <span>Reserva tu dirección web única</span>
                <span class="text-[#ff6b00] flex items-center gap-1 font-semibold text-label-sm">
                  <span class="w-2 h-2 rounded-full bg-[#ff6b00] shadow-[0_0_8px_#ff6b00] animate-pulse inline-block">
                  </span> Disponible
                </span>
              </label>
              <div class="flex items-center bg-[#0b0f17] border border-[#233146] rounded-lg px-space-sm h-12 focus-within:border-[#ff6b00] transition-colors">
                <span class="font-label-md text-label-md text-[#94a3b8] select-none">talleres.com/</span>
                <input autocomplete="off" class="bg-transparent border-0 outline-none w-full text-white font-semibold font-body-md px-1 placeholder-[#94a3b8]/50 focus:ring-0" id="workshop-slug" placeholder="nombre-de-tu-taller" type="text" value="motormadrid"/>
              </div>
              <button class="w-full h-12 bg-gradient-to-r from-[#ff6b00] to-[#f59e0b] hover:from-[#ff7c1a] hover:to-[#fba81f] text-white font-bold rounded-lg font-label-lg text-label-lg flex items-center justify-center gap-space-xs shadow-[0_4px_16px_rgba(255,107,0,0.4)] active:scale-[0.99] transition-all" type="button">
                <span>Crear mi web gratis</span>
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
              </button>
              <div class="flex items-center justify-center gap-space-xs text-center text-[#94a3b8] font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px] text-[#ff6b00]">verified_user</span>
                <span>Prueba de 14 días • Sin tarjeta • Alta en 5 min</span>
              </div>
            </div>
            <!-- Live Preview Smartphone Mockup -->
            <div class="relative mt-space-sm pt-space-xs">
              <div class="bg-[#05070a] border border-[#2b394e] rounded-2xl p-3 shadow-2xl text-white">
                <!-- Phone Top Bar -->
                <div class="flex items-center justify-between px-2 pb-2 text-[11px] text-[#94a3b8] font-label-sm border-b border-[#1c2636]">
                  <span class="font-bold text-slate-300">talleres.com/motormadrid</span>
                  <div class="flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-[#ff6b00] shadow-[0_0_6px_#ff6b00]">
                    </span>
                    <span class="text-[#ff6b00] font-semibold">Online</span>
                  </div>
                </div>
                <!-- Phone Inner Display -->
                <div class="bg-[#111823] text-on-surface rounded-xl p-space-md flex flex-col gap-space-sm mt-2 border border-[#1f2c3f]">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center font-bold text-[#ff6b00] text-headline-sm">
                        MM
                      </div>
                      <div class="flex flex-col">
                        <span class="font-headline-sm text-headline-sm font-bold leading-tight text-white">Motor Madrid Sur</span>
                        <span class="font-label-sm text-label-sm text-[#94a3b8]">C/ Alcala 142, Madrid</span>
                      </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-[#1c2636] border border-[#2b394e] text-[#f59e0b] font-label-sm text-label-sm font-bold flex items-center gap-1">
                      ★ 4.9 <span class="text-[#94a3b8] font-normal">(184)</span>
                    </span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-full bg-[#16202e] border border-[#233146] text-[#f8fafc] font-label-sm text-label-sm flex items-center gap-1">
                      <span class="w-2 h-2 rounded-full bg-[#ff6b00] shadow-[0_0_5px_#ff6b00] inline-block">
                      </span> Abierto hoy hasta 19:30
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-[#0b0f17] border border-[#1f2c3f] text-[#cbd5e1] font-label-sm text-label-sm font-semibold">
                      Mecánica Multimarca
                    </span>
                  </div>
                  <!-- Services Mini Pills -->
                  <div class="grid grid-cols-3 gap-1.5 pt-1">
                    <div class="bg-[#16202e] border border-[#233146] p-2 rounded-lg text-center flex flex-col items-center">
                      <span class="material-symbols-outlined text-[#ff6b00] text-[20px]">oil_barrel</span>
                      <span class="font-label-sm text-label-sm font-bold mt-1 text-white">Cambio Aceite</span>
                      <span class="text-[10px] text-[#94a3b8] font-label-sm">desde 65€</span>
                    </div>
                    <div class="bg-[#16202e] border border-[#233146] p-2 rounded-lg text-center flex flex-col items-center">
                      <span class="material-symbols-outlined text-[#ff6b00] text-[20px]">car_repair</span>
                      <span class="font-label-sm text-label-sm font-bold mt-1 text-white">Frenos &amp; ITV</span>
                      <span class="text-[10px] text-[#94a3b8] font-label-sm">Revisión gratis</span>
                    </div>
                    <div class="bg-[#16202e] border border-[#233146] p-2 rounded-lg text-center flex flex-col items-center">
                      <span class="material-symbols-outlined text-[#ff6b00] text-[20px]">build_circle</span>
                      <span class="font-label-sm text-label-sm font-bold mt-1 text-white">Diagnosis OBD</span>
                      <span class="text-[10px] text-[#94a3b8] font-label-sm">Presupuesto al acto</span>
                    </div>
                  </div>
                  <!-- Direct CTA Inside Mockup -->
                  <div class="w-full bg-gradient-to-r from-[#ff6b00] to-[#f59e0b] text-white rounded-lg py-2.5 px-3 flex items-center justify-between font-label-md text-label-md shadow-md">
                    <span class="flex items-center gap-1.5 font-bold">
                      <span class="material-symbols-outlined text-[18px]">calendar_month</span> Pedir Cita Online
                    </span>
                    <span class="font-label-sm text-label-sm bg-black/30 backdrop-blur-sm text-white px-2 py-0.5 rounded-full border border-white/10">Respuesta en 10 min</span>
                  </div>
                </div>
              </div>
            </div>
          </section>


          <!-- Metrics / Authority Band -->
          <section class="bg-[#131b26] border-y border-[#1c2636] px-margin-mobile py-space-md">
            <div class="grid grid-cols-2 gap-space-sm text-center">
              <div class="bg-[#16202e] border border-[#233146] p-space-sm rounded-xl shadow-sm">
                <span class="font-headline-md text-headline-md font-bold text-white block">+1.200</span>
                <span class="font-label-sm text-label-sm text-[#94a3b8] uppercase tracking-wider">Talleres activos</span>
              </div>
              <div class="bg-[#16202e] border border-[#233146] p-space-sm rounded-xl shadow-sm">
                <span class="font-headline-md text-headline-md font-bold text-[#ff6b00] drop-shadow-[0_0_10px_rgba(255,107,0,0.3)] block">+85.000</span>
                <span class="font-label-sm text-label-sm text-[#94a3b8] uppercase tracking-wider">Citas recibidas</span>
              </div>
              <div class="bg-[#16202e] border border-[#233146] p-space-sm rounded-xl shadow-sm">
                <span class="font-headline-md text-headline-md font-bold text-white block">4.9 / 5</span>
                <span class="font-label-sm text-label-sm text-[#94a3b8] uppercase tracking-wider">Satisfacción media</span>
              </div>
              <div class="bg-[#16202e] border border-[#233146] p-space-sm rounded-xl shadow-sm">
                <span class="font-headline-md text-headline-md font-bold text-[#ff6b00] drop-shadow-[0_0_10px_rgba(255,107,0,0.3)] block">10 min</span>
                <span class="font-label-sm text-label-sm text-[#94a3b8] uppercase tracking-wider">Tiempo de montaje</span>
              </div>
            </div>
          </section>


          <!-- How It Works (3 Steps) -->
          <section class="px-margin-mobile py-space-lg flex flex-col gap-space-md">
            <div class="flex flex-col gap-1">
              <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Rápido y sin dolores de cabeza</span>
              <h2 class="font-headline-lg text-headline-lg font-bold text-white">Cómo digitalizar tu taller en 3 pasos</h2>
            </div>
            <div class="flex flex-col gap-space-md">
              <!-- Step 1 -->
              <div class="flex gap-space-md items-start bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-md">
                <div class="w-10 h-10 rounded-full bg-[#ff6b00] text-white flex items-center justify-center font-bold text-headline-sm shrink-0 shadow-[0_0_12px_rgba(255,107,0,0.4)]">
                  1
                </div>
                <div class="flex flex-col gap-0.5">
                  <h3 class="font-headline-sm text-headline-sm font-bold text-white">Reserva tu enlace</h3>
                  <p class="font-body-sm text-body-sm text-[#94a3b8]">
                    Elige <strong class="text-white">talleres.com/tu-taller</strong> y asegura el nombre de tu marca antes de que lo haga otro taller de tu barrio.
                  </p>
                </div>
              </div>
              <!-- Step 2 -->
              <div class="flex gap-space-md items-start bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-md">
                <div class="w-10 h-10 rounded-full bg-[#1c2636] border border-[#2b394e] text-white flex items-center justify-center font-bold text-headline-sm shrink-0">
                  2
                </div>
                <div class="flex flex-col gap-0.5">
                  <h3 class="font-headline-sm text-headline-sm font-bold text-white">Personaliza en el Site-Builder</h3>
                  <p class="font-body-sm text-body-sm text-[#94a3b8]">
                    Sube tu logotipo, teléfono, tus servicios habituales (mecánica, neumáticos, chapa) y fotos del taller mediante módulos listos para usar.
                  </p>
                </div>
              </div>
              <!-- Step 3 -->
              <div class="flex gap-space-md items-start bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-md">
                <div class="w-10 h-10 rounded-full bg-[#1c2636] border border-[#2b394e] text-white flex items-center justify-center font-bold text-headline-sm shrink-0">
                  3
                </div>
                <div class="flex flex-col gap-0.5">
                  <h3 class="font-headline-sm text-headline-sm font-bold text-white">Publica y llena tu elevador</h3>
                  <p class="font-body-sm text-body-sm text-[#94a3b8]">
                    Pega tu enlace en tu ficha de Google Maps, tarjetas y redes sociales. Cada solicitud entra directamente a tu WhatsApp con marca y matrícula.
                  </p>
                </div>
              </div>
            </div>
          </section>


          <!-- Key Features Grid -->
          <section class="px-margin-mobile py-space-md bg-[#131b26] border-y border-[#1c2636] flex flex-col gap-space-md">
            <div class="flex flex-col gap-1">
              <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Diseñado para mecánicos reales</span>
              <h2 class="font-headline-lg text-headline-lg font-bold text-white">Herramientas que hacen crecer tu facturación</h2>
            </div>
            <div class="flex flex-col gap-space-sm">
              <!-- Feature 1 -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
                <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center text-[#ff6b00]">
                  <span class="material-symbols-outlined text-[24px]">view_quilt</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm font-bold text-white">Constructor Visual Automotriz</h4>
                <p class="font-body-sm text-body-sm text-[#94a3b8]">
                  Sin configuraciones complejas de WordPress ni plugins raros. Diseñado con bloques exclusivos para diagnosis, neumáticos, revisiones oficiales e ITV.
                </p>
              </div>
              <!-- Feature 2 -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
                <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center text-[#ff6b00]">
                  <span class="material-symbols-outlined text-[24px]">chat</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm font-bold text-white">Cita Inteligente por WhatsApp</h4>
                <p class="font-body-sm text-body-sm text-[#94a3b8]">
                  El cliente rellena matrícula, modelo y problema en 3 clics y recibes un WhatsApp perfectamente formateado listo para presupuestar sin llamadas interminables.
                </p>
              </div>
              <!-- Feature 3 -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
                <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center text-[#ff6b00]">
                  <span class="material-symbols-outlined text-[24px]">travel_explore</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm font-bold text-white">Posicionamiento SEO Local Automático</h4>
                <p class="font-body-sm text-body-sm text-[#94a3b8]">
                  Tu página carga en menos de 0.8 segundos y viene indexada para búsquedas como <em class="text-white font-semibold">"taller mecánico cerca de mí"</em> o <em class="text-white font-semibold">"revisión coche en [tu ciudad]"</em>.
                </p>
              </div>
              <!-- Feature 4 -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
                <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center text-[#ff6b00]">
                  <span class="material-symbols-outlined text-[24px]">compare</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm font-bold text-white">Galería Antes y Después</h4>
                <p class="font-body-sm text-body-sm text-[#94a3b8]">
                  Muestra trabajos impecables de chapa, pintura y reparación de motor. La mejor forma de generar confianza ciega en conductores exigentes.
                </p>
              </div>
              <!-- Feature 5 -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm flex flex-col gap-space-xs">
                <div class="w-10 h-10 rounded-lg bg-[#1c2636] border border-[#2b394e] flex items-center justify-center text-[#ff6b00]">
                  <span class="material-symbols-outlined text-[24px]">smartphone</span>
                </div>
                <h4 class="font-headline-sm text-headline-sm font-bold text-white">Gestión 100% desde el Móvil</h4>
                <p class="font-body-sm text-body-sm text-[#94a3b8]">
                  Actualiza tus horarios de fiesta, añade una nueva oferta de aire acondicionado o sube una foto entre coche y coche sin tocar un ordenador.
                </p>
              </div>
            </div>
          </section>


          <!-- Live Example Card -->
          <section class="px-margin-mobile py-space-lg flex flex-col gap-space-md">
            <div class="flex items-center justify-between">
              <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Ejemplo en Producción</span>
              <span class="px-2 py-0.5 rounded-full bg-[#1c2636] border border-[#2b394e] text-white font-label-sm text-label-sm font-semibold">Caso de Éxito</span>
            </div>
            <div class="bg-[#131b26] border border-[#233146] rounded-xl overflow-hidden shadow-xl flex flex-col">
              <div class="relative h-44 w-full">
                <img class="w-full h-full object-cover" data-alt="Modern high-tech automotive mechanical workshop with multiple hydraulic car lifts, clean epoxy floors, bright industrial overhead LED lighting, high-end diagnostic tools, and a technician inspecting a premium vehicle engine bay in an organized professional workshop environment" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbxzUrgqEpu-J-LnjQNOHkPN2KJGm_TGijvxL5dpeuoDNjxoJkNilKzi4hsFW97e-cHPx_OCeiivKUqtwXeADO8jHkVHbIuz1JFYC5k7kacg4Gk0soLsfUz41ilAAOU6pxbjUkpi6xv-XPcIfuxiJ5mc0Oi8A69_3Gt53TGqLXh5YbsK5UHEflI_V93eNd-i8JUuZrOnijXV8Bn1mb8poPZU0vqq8YV860R2QWTw"/>
                <div class="absolute top-3 left-3 bg-[#0b0f17]/90 text-white px-3 py-1 rounded-full font-label-sm text-label-sm font-bold backdrop-blur-sm border border-[#2b394e]">
                  talleres.com/mecanica-silva
                </div>
                <div class="absolute bottom-3 right-3 bg-[#ff6b00] text-white px-2.5 py-1 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1 shadow-[0_2px_10px_rgba(255,107,0,0.5)]">
                  <span class="material-symbols-outlined text-[16px]">visibility</span> Ver demo viva
                </div>
              </div>
              <div class="p-space-md flex flex-col gap-space-xs">
                <div class="flex justify-between items-start">
                  <div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-white">AutoMecánica Silva</h3>
                    <p class="font-body-sm text-body-sm text-[#94a3b8]">Especialistas en BMW, VAG y Cajas Automáticas • Valencia</p>
                  </div>
                  <span class="bg-[#1c2636] border border-[#2b394e] text-[#f59e0b] px-2 py-1 rounded-lg font-label-sm text-label-sm font-bold">
                    ★ 4.9
                  </span>
                </div>
                <p class="font-body-sm text-body-sm text-[#94a3b8] pt-1">
                  "En el primer mes conseguimos 34 clientes nuevos directamente desde la web en Google Maps sin gastar un euro en anuncios."
                </p>
                <div class="pt-space-xs flex items-center justify-between font-label-sm text-label-sm text-[#94a3b8]">
                  <span>Tiempo de creación: <strong class="text-white font-semibold">12 minutos</strong>
                  </span>
                  <span class="text-[#ff6b00] font-bold hover:underline">Ver plantilla usada →</span>
                </div>
              </div>
            </div>
          </section>


          <!-- Pricing Section -->
          <section class="px-margin-mobile py-space-lg bg-[#131b26] border-y border-[#1c2636] flex flex-col gap-space-md">
            <div class="text-center flex flex-col items-center gap-1">
              <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Tarifas Transparentes</span>
              <h2 class="font-headline-lg text-headline-lg font-bold text-white">Un plan para cada taller</h2>
              <p class="font-body-sm text-body-sm text-[#94a3b8]">Sin letra pequeña. Cancela cuando quieras en un solo clic.</p>
            </div>

            <!-- Toggle Monthly / Annual -->
            <div class="flex justify-center">
              <div class="bg-[#0b0f17] border border-[#233146] p-1 rounded-full flex items-center gap-1">
                <button class="px-4 py-1.5 rounded-full bg-[#1c2636] text-white font-label-md text-label-md font-bold shadow-sm transition-all" id="btn-monthly" type="button">
                  Mensual
                </button>
                <button class="px-4 py-1.5 rounded-full text-[#94a3b8] font-label-md text-label-md transition-all flex items-center gap-1" id="btn-annual" type="button">
                  <span>Anual</span>
                  <span class="bg-[#ff6b00] text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold shadow-sm">-20%</span>
                </button>
              </div>
            </div>

            <!-- Pricing Cards -->
            <div class="flex flex-col gap-space-md">
              <!-- Plan Básico -->
              <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-md flex flex-col gap-space-sm">
                <div class="flex justify-between items-center">
                  <div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-white">Arranque</h3>
                    <p class="font-body-sm text-body-sm text-[#94a3b8]">Para talleres individuales que empiezan</p>
                  </div>
                  <span class="font-headline-md text-headline-md font-bold text-white">
                    19€<span class="font-body-sm text-body-sm text-[#94a3b8] font-normal">/mes</span>
                  </span>
                </div>
                <div class="flex flex-col gap-2 pt-2 text-[#cbd5e1] font-body-sm text-body-sm">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                    <span>Enlace propio <strong class="text-white">talleres.com/tu-slug</strong>
                    </span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                    <span>Botón directo Cita WhatsApp</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                    <span>Hasta 3 páginas (Inicio, Servicios, Contacto)</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                    <span>Alojamiento y SSL de alta velocidad</span>
                  </div>
                </div>
                <button class="mt-2 w-full h-11 bg-[#1c2636] border border-[#2b394e] text-white font-label-lg text-label-lg rounded-lg font-semibold hover:bg-[#233146] transition-colors" type="button">
                  Probar 14 días gratis
                </button>
              </div>
              <!-- Plan Pro (Estrella) -->
              <div class="bg-[#101722] border-2 border-[#ff6b00] text-white p-space-md rounded-xl shadow-[0_8px_30px_rgba(255,107,0,0.2)] flex flex-col gap-space-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 bg-[#ff6b00] text-white px-3 py-1 font-label-sm text-label-sm font-bold rounded-bl-xl shadow-md">
                  MÁS ELEGIDO
                </div>
                <div class="flex justify-between items-center pt-2">
                  <div>
                    <h3 class="font-headline-sm text-headline-sm font-bold text-white">Taller Estrella</h3>
                    <p class="font-body-sm text-body-sm text-[#94a3b8]">El estándar para competir fuerte en tu ciudad</p>
                  </div>
                  <span class="font-headline-md text-headline-md font-bold text-[#ff6b00] drop-shadow-[0_0_10px_rgba(255,107,0,0.4)]">
                    39€<span class="font-body-sm text-body-sm text-[#94a3b8] font-normal">/mes</span>
                  </span>
                </div>
                <div class="flex flex-col gap-2 pt-2 font-body-sm text-body-sm text-[#e2e8f0]">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                    <span>
                      <strong class="text-white">Páginas ilimitadas</strong> + Catálogo de precios</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                      <span>
                        <strong class="text-white">Sin marca de talleres.com</strong> (100% tu marca)</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Conexión de dominio propio (.es / .com)</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Galería HD de reparaciones y fotos del taller</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Estadísticas de visitas y clics de llamada</span>
                      </div>
                    </div>
                    <button class="mt-2 w-full h-12 bg-gradient-to-r from-[#ff6b00] to-[#f59e0b] hover:from-[#ff7c1a] hover:to-[#fba81f] text-white font-label-lg text-label-lg rounded-lg font-bold shadow-[0_4px_20px_rgba(255,107,0,0.4)] active:scale-[0.99] transition-transform" type="button">
                      Empezar con Taller Estrella
                    </button>
                  </div>




                  <!-- Plan Multisede -->
                  <div class="bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-md flex flex-col gap-space-sm">
                    <div class="flex justify-between items-center">
                      <div>
                        <h3 class="font-headline-sm text-headline-sm font-bold text-white">Multisede &amp; Redes</h3>
                        <p class="font-body-sm text-body-sm text-[#94a3b8]">Para franquicias y negocios con varios talleres</p>
                      </div>
                      <span class="font-headline-md text-headline-md font-bold text-white">
                        79€<span class="font-body-sm text-body-sm text-[#94a3b8] font-normal">/mes</span>
                      </span>
                    </div>
                    <div class="flex flex-col gap-2 pt-2 text-[#cbd5e1] font-body-sm text-body-sm">
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Múltiples ubicaciones y páginas por sede</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Gestor de cuentas y acceso para recepcionistas</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#ff6b00] text-[18px]">check_circle</span>
                        <span>Soporte prioritario por teléfono y WhatsApp</span>
                      </div>
                    </div>
                    <button class="mt-2 w-full h-11 bg-[#1c2636] border border-[#2b394e] text-white font-label-lg text-label-lg rounded-lg font-semibold hover:bg-[#233146] transition-colors" type="button">
                      Contactar para Redes
                    </button>
                  </div>
                </div>
              </section>


              <!-- Testimonials -->
              <section class="px-margin-mobile py-space-lg flex flex-col gap-space-md">
                <div class="flex flex-col gap-1">
                  <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Opiniones Verificadas</span>
                  <h2 class="font-headline-lg text-headline-lg font-bold text-white">Mecánicos que ya llenan su taller</h2>
                </div>
                <div class="flex flex-col gap-space-sm">
                  <!-- Testimonial 1 -->
                  <div class="bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-md flex flex-col gap-space-xs">
                    <div class="flex items-center gap-1 text-[#f59e0b]">
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <p class="font-body-md text-body-md text-[#e2e8f0]">
                      "Desde que pusimos <strong class="text-white font-semibold">talleres.com/talleres-perez</strong> en nuestro Google Maps y fichas locales, nos entran 4 o 5 solicitudes de presupuesto al día directas al WhatsApp con la foto de la ficha técnica. Nos ahorra horas de teléfono."
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                      <div class="w-10 h-10 rounded-full bg-[#1c2636] border border-[#2b394e] flex items-center justify-center font-bold text-[#ff6b00]">
                        CP
                      </div>
                      <div>
                        <span class="font-headline-sm text-headline-sm font-bold text-white block leading-tight">Carlos Pérez</span>
                        <span class="font-label-sm text-label-sm text-[#94a3b8]">Dueño de Talleres Pérez • Madrid</span>
                      </div>
                    </div>
                  </div>
                  <!-- Testimonial 2 -->
                  <div class="bg-[#131b26] border border-[#233146] p-space-md rounded-xl shadow-md flex flex-col gap-space-xs">
                    <div class="flex items-center gap-1 text-[#f59e0b]">
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                      <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <p class="font-body-md text-body-md text-[#e2e8f0]">
                      "No tengo ni idea de ordenadores ni diseño, y lo monté yo sola un martes por la tarde desde mi móvil entre coche y coche. En menos de 20 minutos ya tenía la web con fotos de nuestras máquinas de diagnosis."
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                      <div class="w-10 h-10 rounded-full bg-[#1c2636] border border-[#2b394e] flex items-center justify-center font-bold text-[#ff6b00]">
                        LG
                      </div>
                      <div>
                        <span class="font-headline-sm text-headline-sm font-bold text-white block leading-tight">Laura Gómez</span>
                        <span class="font-label-sm text-label-sm text-[#94a3b8]">Electromecánica LG • Sevilla</span>
                      </div>
                    </div>
                  </div>
                </div>
              </section>


              <!-- FAQ Accordion -->
              <section class="px-margin-mobile py-space-md bg-[#131b26] border-y border-[#1c2636] flex flex-col gap-space-md">
                <div class="flex flex-col gap-1">
                  <span class="font-label-sm text-label-sm text-[#ff6b00] uppercase font-bold tracking-wider">Dudas Frecuentes</span>
                  <h2 class="font-headline-lg text-headline-lg font-bold text-white">Resolvemos tus preguntas</h2>
                </div>
                <div class="flex flex-col gap-space-xs">
                  <!-- FAQ Item 1 -->
                  <details class="group bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm [&amp;_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm font-bold text-white">
                      <span>¿Necesito saber de informática o diseño?</span>
                      <span class="material-symbols-outlined text-[#ff6b00] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                    </summary>
                    <p class="mt-space-sm font-body-sm text-body-sm text-[#94a3b8] leading-relaxed">
                      Para nada. talleres.com está pensado exclusivamente para dueños de taller y mecánicos. Solo eliges el nombre, escribes tus servicios básicos, subes fotos si quieres y listo. No hay código, ni servidores, ni configuraciones técnicas.
                    </p>
                  </details>
                  <!-- FAQ Item 2 -->
                  <details class="group bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm [&amp;_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm font-bold text-white">
                      <span>¿Puedo usar mi propio dominio (.es o .com)?</span>
                      <span class="material-symbols-outlined text-[#ff6b00] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                    </summary>
                    <p class="mt-space-sm font-body-sm text-body-sm text-[#94a3b8] leading-relaxed">
                      Sí. Puedes comenzar usando tu enlace gratuito talleres.com/tu-taller y, si lo prefieres, en el Plan Estrella puedes conectar cualquier dominio personalizado que ya tengas registrado (o te ayudamos a comprarlo).
                    </p>
                  </details>
                  <!-- FAQ Item 3 -->
                  <details class="group bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm [&amp;_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm font-bold text-white">
                      <span>¿Cómo me contactan los clientes?</span>
                      <span class="material-symbols-outlined text-[#ff6b00] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                    </summary>
                    <p class="mt-space-sm font-body-sm text-body-sm text-[#94a3b8] leading-relaxed">
                      Las solicitudes de cita llegan directamente a tu WhatsApp personal o de empresa con los datos del vehículo (matrícula, modelo, avería) para que puedas responder en el momento o enviar presupuesto sin perder tiempo al teléfono.
                    </p>
                  </details>
                  <!-- FAQ Item 4 -->
                  <details class="group bg-[#16202e] border border-[#233146] p-space-md rounded-xl shadow-sm [&amp;_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between cursor-pointer font-headline-sm text-headline-sm font-bold text-white">
                      <span>¿Hay algún tipo de permanencia?</span>
                      <span class="material-symbols-outlined text-[#ff6b00] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                    </summary>
                    <p class="mt-space-sm font-body-sm text-body-sm text-[#94a3b8] leading-relaxed">
                      Cero permanencia. Si estás en pago mensual puedes darte de baja con un botón en tu panel en cualquier momento sin penalizaciones ni preguntas incómodas.
                    </p>
                  </details>
                </div>
              </section>


              <!-- Final High-Impact CTA -->
              <section class="px-margin-mobile py-space-xl">
                <div class="bg-[#131b26] border border-[#2b394e] rounded-2xl p-space-lg text-white shadow-2xl flex flex-col items-center text-center gap-space-md relative overflow-hidden">
                  <!-- Decorative radial glow -->
                  <div class="absolute -top-12 -left-12 w-48 h-48 bg-[#ff6b00]/20 rounded-full blur-3xl pointer-events-none">
                  </div>
                  <div class="flex flex-col items-center gap-space-xs relative z-10">
                    <span class="px-3 py-1 rounded-full bg-[#1c2636] border border-[#2b394e] text-[#f59e0b] font-label-sm text-label-sm font-bold tracking-wide uppercase">
                      Empieza en 10 minutos
                    </span>
                    <h2 class="font-headline-lg text-headline-lg font-bold text-white">
                      Pon tu taller en marcha en internet hoy
                    </h2>
                    <p class="font-body-md text-body-md text-[#94a3b8] max-w-xs">
                      Únete a más de 1.200 talleres mecánicos que ya multiplican sus citas y modernizan su imagen sin esfuerzo.
                    </p>
                  </div>
                  <div class="w-full flex flex-col gap-space-xs relative z-10">
                    <button class="w-full h-12 bg-gradient-to-r from-[#ff6b00] to-[#f59e0b] hover:from-[#ff7c1a] hover:to-[#fba81f] text-white rounded-lg font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-xs shadow-[0_6px_24px_rgba(255,107,0,0.4)] active:scale-[0.99] transition-transform" type="button">
                      <span>Empezar prueba gratis de 14 días</span>
                      <span class="material-symbols-outlined text-[20px]">bolt</span>
                    </button>
                    <span class="font-label-sm text-label-sm text-[#94a3b8]">
                      Sin tarjeta de crédito requerida • Cancelación instantánea
                    </span>
                  </div>
                </div>
              </section>


            </div>
            <script>
              // Simple micro-interaction for billing toggle
              const btnMonthly = document.getElementById('btn-monthly');
              const btnAnnual = document.getElementById('btn-annual');
              if (btnMonthly && btnAnnual) {
              btnMonthly.addEventListener('click', () => {
              btnMonthly.className = 'px-4 py-1.5 rounded-full bg-[#1c2636] text-white font-label-md text-label-md font-bold shadow-sm transition-all';
              btnAnnual.className = 'px-4 py-1.5 rounded-full text-[#94a3b8] font-label-md text-label-md transition-all flex items-center gap-1';
              });
              btnAnnual.addEventListener('click', () => {
              btnAnnual.className = 'px-4 py-1.5 rounded-full bg-[#1c2636] text-white font-label-md text-label-md font-bold shadow-sm transition-all flex items-center gap-1';
              btnMonthly.className = 'px-4 py-1.5 rounded-full text-[#94a3b8] font-label-md text-label-md transition-all';
              });
              }
            </script>
            <footer class="mt-auto bg-[#080c13] border-t border-[#1c2636] px-gutter-mobile pt-space-xl pb-space-lg">
              <div class="flex flex-col gap-space-lg">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-[#ff6b00] text-[20px]">settings_suggest</span>
                    <span class="font-headline-sm text-headline-sm font-bold text-white">talleres.com</span>
                  </div>
                  <div class="flex items-center gap-space-xs bg-[#16202e] border border-[#233146] px-space-sm py-space-xs rounded-full">
                    <span class="material-symbols-outlined text-[#94a3b8] text-[16px]">language</span>
                    <span class="font-label-md text-label-md text-white font-bold">ES</span>
                    <span class="font-label-md text-label-md text-[#94a3b8]">|</span>
                    <span class="font-label-md text-label-md text-[#94a3b8]">EN</span>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-space-md">
                  <div class="flex flex-col gap-space-xs">
                    <span class="font-label-md text-label-md uppercase tracking-wider text-[#94a3b8] font-semibold">Plataforma</span>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="features" href="#">Funcionalidades</a>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="pricing" href="#">Planes y Precios</a>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="workshops-directory" href="#">Red de Talleres</a>
                  </div>
                  <div class="flex flex-col gap-space-xs">
                    <span class="font-label-md text-label-md uppercase tracking-wider text-[#94a3b8] font-semibold">Legal &amp; Soporte</span>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="terms-conditions" href="#">Términos de Uso</a>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="privacy-policy" href="#">Privacidad</a>
                    <a class="font-body-sm text-body-sm text-[#cbd5e1] hover:text-[#ff6b00] py-space-xs min-h-[44px] flex items-center transition-colors" data-path="contact-support" href="#">Contacto</a>
                  </div>
                </div>
                <div class="pt-space-md">
                  <p class="font-body-sm text-body-sm text-[#94a3b8] leading-relaxed">© 2025 talleres.com. La plataforma digital para talleres mecánicos.</p>
                </div>
              </div>
            </footer>


          </main>


          <nav class="fixed bottom-0 w-full z-50 pb-safe bg-[#0b0f17]/95 backdrop-blur-xl border-t border-[#1c2636] shadow-[0_-4px_20px_rgba(0,0,0,0.5)]" data-active-classes="text-[#ff6b00] font-bold">
            <div class="flex justify-around items-center h-16 px-gutter-mobile">
              <a aria-current="page" class="flex flex-col items-center justify-center gap-space-xs min-w-[44px] min-h-[44px] transition-colors text-[#ff6b00] font-bold drop-shadow-[0_0_8px_rgba(255,107,0,0.35)]" data-path="saas-landing" href="#">
                <span class="material-symbols-outlined">home</span>
                <span class="font-label-sm text-label-sm">Inicio</span>
              </a>
              <a class="flex flex-col items-center justify-center gap-space-xs min-w-[44px] min-h-[44px] text-[#94a3b8] hover:text-white transition-colors" data-path="features" href="#">
                <span class="material-symbols-outlined">construction</span>
                <span class="font-label-sm text-label-sm">Solución</span>
              </a>
              <a class="flex flex-col items-center justify-center gap-space-xs min-w-[44px] min-h-[44px] text-[#94a3b8] hover:text-white transition-colors" data-path="pricing" href="#">
                <span class="material-symbols-outlined">payments</span>
                <span class="font-label-sm text-label-sm">Planes</span>
              </a>
              <a class="flex flex-col items-center justify-center gap-space-xs min-w-[44px] min-h-[44px] text-[#94a3b8] hover:text-white transition-colors" data-path="demo-request" href="#">
                <span class="material-symbols-outlined">play_circle</span>
                <span class="font-label-sm text-label-sm">Demo</span>
              </a>
            </div>
          </nav>
        </body>
      </html>