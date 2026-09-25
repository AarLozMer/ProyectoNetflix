<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_standard" name="shell-type"/>
    <title>CestaSmart - Comparador Inteligente de Supermercados</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
          rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
          rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
          rel="stylesheet"/>
    <style>@layer base {
            html, body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main > :first-child {
                margin-top: 0 !important;
            }

            main > :last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }</style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">tailwind.config = {
            darkMode: "class", theme: {
                extend: {
                    colors: {
                        "primary-fixed": "#85f8c4",
                        "on-tertiary-fixed": "#2f1500",
                        "on-primary": "#ffffff",
                        "surface-container-low": "#f2f3ff",
                        "inverse-on-surface": "#eef0ff",
                        "secondary-fixed-dim": "#b4c5ff",
                        "surface-container-high": "#e2e7ff",
                        "background": "#faf8ff",
                        "outline-variant": "#bccac0",
                        "tertiary-fixed-dim": "#ffb77d",
                        "primary-container": "#00855d",
                        "primary-fixed-dim": "#68dba9",
                        "surface-container-highest": "#dae2fd",
                        "error-container": "#ffdad6",
                        "on-secondary-fixed-variant": "#003ea8",
                        "on-surface": "#131b2e",
                        "surface": "#faf8ff",
                        "on-secondary": "#ffffff",
                        "secondary-fixed": "#dbe1ff",
                        "surface-bright": "#faf8ff",
                        "surface-container": "#eaedff",
                        "on-surface-variant": "#3d4a42",
                        "on-tertiary": "#ffffff",
                        "on-background": "#131b2e",
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#fffbff",
                        "secondary-container": "#316bf3",
                        "error": "#ba1a1a",
                        "on-tertiary-fixed-variant": "#6e3900",
                        "on-primary-container": "#f5fff7",
                        "primary": "#006948",
                        "surface-variant": "#dae2fd",
                        "tertiary-container": "#b15f00",
                        "surface-tint": "#006c4a",
                        "inverse-primary": "#68dba9",
                        "tertiary": "#8d4b00",
                        "inverse-surface": "#283044",
                        "outline": "#6d7a72",
                        "on-secondary-fixed": "#00174b",
                        "on-primary-fixed": "#002114",
                        "on-primary-fixed-variant": "#005137",
                        "surface-container-lowest": "#ffffff",
                        "on-error": "#ffffff",
                        "secondary": "#0051d5",
                        "on-secondary-container": "#fefcff",
                        "tertiary-fixed": "#ffdcc3",
                        "surface-dim": "#d2d9f4"
                    },
                    borderRadius: {DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px"},
                    spacing: {
                        "space-xl": "2.5rem",
                        "space-md": "1rem",
                        "space-sm": "0.5rem",
                        "margin-mobile": "1rem",
                        "space-lg": "1.5rem",
                        margin: "2rem",
                        gutter: "1.5rem",
                        "space-xs": "0.25rem",
                        "gutter-mobile": "0.75rem"
                    },
                    fontFamily: {
                        "body-md": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "price-hero": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "price-unit": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "label-xs": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "display-lg-mobile": ["Plus Jakarta Sans"]
                    },
                    fontSize: {
                        "body-md": ["0.9375rem", {lineHeight: "1.5rem", letterSpacing: "-0.005em", fontWeight: "400"}],
                        "label-sm": ["0.75rem", {lineHeight: "1rem", letterSpacing: "0.02em", fontWeight: "600"}],
                        "body-lg": ["1.125rem", {lineHeight: "1.75rem", letterSpacing: "-0.01em", fontWeight: "400"}],
                        "price-hero": ["1.875rem", {lineHeight: "2rem", letterSpacing: "-0.03em", fontWeight: "800"}],
                        "headline-xl": ["2.25rem", {lineHeight: "2.75rem", letterSpacing: "-0.025em", fontWeight: "700"}],
                        "price-unit": ["0.75rem", {lineHeight: "1rem", letterSpacing: "0.01em", fontWeight: "500"}],
                        "headline-md": ["1.25rem", {lineHeight: "1.75rem", letterSpacing: "-0.015em", fontWeight: "600"}],
                        "display-lg": ["3rem", {lineHeight: "3.5rem", letterSpacing: "-0.03em", fontWeight: "800"}],
                        "body-sm": ["0.8125rem", {lineHeight: "1.25rem", letterSpacing: "0em", fontWeight: "400"}],
                        "label-xs": ["0.6875rem", {lineHeight: "0.875rem", letterSpacing: "0.04em", fontWeight: "700"}],
                        "headline-lg": ["1.75rem", {lineHeight: "2.25rem", letterSpacing: "-0.02em", fontWeight: "700"}],
                        "label-md": ["0.875rem", {lineHeight: "1.25rem", letterSpacing: "0.01em", fontWeight: "600"}],
                        "headline-sm": ["1rem", {lineHeight: "1.5rem", letterSpacing: "-0.01em", fontWeight: "600"}],
                        "display-lg-mobile": ["2.25rem", {
                            lineHeight: "2.75rem",
                            letterSpacing: "-0.025em",
                            fontWeight: "800"
                        }]
                    }
                }
            }
        };</script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">
<header class="fixed top-0 w-full z-50 bg-surface/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-20 max-w-[1440px] mx-auto px-margin flex items-center justify-between gap-gutter">
        <div class="flex items-center gap-space-lg">
            <div class="flex items-center gap-space-sm"><img alt="CestaSmart Logo" class="h-8 w-auto object-contain"
                                                             src="https://lh3.googleusercontent.com/aida/AEtjO1XH2AZ1YEBc12_qjJL-VfoVQ7RGbyMqgFp5UOuEvfpA_dwkZUgZqIpVlRhWMEJzs2v6NVPAn6aMHtoBGSetIBsXzH7CaZZX9fihwOwlzfOdWEeZAHY7FcmyCGzsoKIlaRYdikxnMKtxLzbJg7y4c8F43-GD_IN3KhoCohYmfW4p3zTIv82HV_ykvkM4kUDSeNK1WOs-ITXf5Tq3YmpKKSS5thKsJ_JV_RbIG7CBJ-dUbSu5g1wKbOCeeI4"/><span
                    class="font-headline-md text-headline-md font-bold tracking-tight text-primary">CestaSmart</span>
            </div>
            <div class="hidden xl:flex items-center gap-space-xs px-space-sm py-1.5 rounded-full bg-surface-container text-on-surface-variant">
                <span class="material-symbols-outlined text-base text-primary">location_on</span><span
                    class="font-label-sm text-label-sm font-semibold">Madrid, 28001</span>
                <button class="material-symbols-outlined text-sm hover:text-on-surface transition-colors" type="button">
                    keyboard_arrow_down
                </button>
            </div>
        </div>
        <div class="flex-1 max-w-xl mx-space-md hidden md:block">
            <div class="relative flex items-center w-full"><span
                    class="material-symbols-outlined absolute left-space-md text-outline text-lg pointer-events-none">search</span><input
                    class="w-full h-11 pl-11 pr-20 bg-surface-container-lowest rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary shadow-[0_1px_4px_rgba(0,0,0,0.04)] transition-all"
                    placeholder="Buscar producto, marca o EAN..." type="text"/>
                <div class="absolute right-space-sm flex items-center gap-1"><kbd
                        class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-xs text-label-xs uppercase">Ctrl+K</kbd>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-space-md">
            <div class="hidden lg:flex items-center gap-space-sm px-space-md py-1.5 rounded-full bg-surface-container-low">
                <div class="flex flex-col text-left"><span
                        class="font-label-xs text-label-xs uppercase tracking-wider text-outline">Ahorro mes</span><span
                        class="font-label-md text-label-md text-primary font-bold leading-tight">74,50 €</span></div>
                <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-xs text-label-xs font-bold">Óptimo</span>
            </div>
            <button aria-label="Notificaciones de precios"
                    class="relative p-2 rounded-full text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"
                    type="button"><span class="material-symbols-outlined text-xl">notifications</span><span
                    class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-tertiary"></span></button>
            <div class="flex items-center gap-space-sm pl-space-xs">
                <div class="text-right hidden sm:block">
                    <div class="font-label-md text-label-md text-on-surface font-bold leading-none">Elena Gómez</div>
                    <div class="font-label-xs text-label-xs text-on-surface-variant leading-tight">Plan Familiar</div>
                </div>
                <img alt="Profile" class="w-8 h-8 rounded-full object-cover"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAe3VNv-Xtk-0AGW_Le3Hly0p61rfJBgbxDrK8FxZLaLOiDP0uyAGh41gQ7lctjHC4JHCv8LIEbqM1q8Vz3rxl1xQBSlJjQ4czrWxER4qmE9y1fHsR-jlN5Jq_ZpUscaa0TRDzjNhS0V3ctGCDaw7tr6OdMR_8lOwC7Oswmfop-G6W3jq6z2WxkWHRtgvsaH4DNgljBAbFM1VzwlK4XuS_UJugsOqRzhcXcYnqg9E3c4nrGcWgBnGo"/>
            </div>
        </div>
    </div>
    <div class="max-w-[1440px] mx-auto px-margin">
        <nav class="flex items-center gap-space-lg overflow-x-auto"
             data-active-classes="text-primary font-bold border-b-2 border-primary"><a
                class="py-2.5 font-label-md text-label-md text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors"
                data-path="comparador-and-escaner" href="#">Comparador &amp; Escáner</a><a
                class="py-2.5 font-label-md text-label-md text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors"
                data-path="mercado-de-frescos" href="#">Mercado de Frescos</a><a
                class="py-2.5 font-label-md text-label-md text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors"
                data-path="mis-listas-inteligentes" href="#">Mis Listas Inteligentes</a><a
                class="py-2.5 font-label-md text-label-md text-on-surface-variant hover:text-on-surface whitespace-nowrap transition-colors"
                data-path="detalle-y-evolucion" href="#">Detalle y Evolución</a></nav>
    </div>
</header>
