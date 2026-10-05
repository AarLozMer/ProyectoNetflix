<main class="w-full pt-16 bg-surface min-h-[calc(100vh-16rem)]">
    <div class="flex flex-col w-full">
        <!-- HERO BANNER SECTION (Bleeds under shell header) -->
        <section class="relative w-full h-[901px] min-h-[580px] -mt-16 flex items-end justify-between overflow-hidden">
            <!-- Cinematic Backdrop Image & Lighting FX -->
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat scale-105 transform transition-transform duration-1000 ease-out"
                 data-alt="Epic sci-fi cinematic scene from Stranger Voices featuring a mysterious glowing neon crimson monolith towering over misty dystopian Madrid streets at midnight, rain reflections on asphalt, atmospheric moody volumetric haze, cinematic 8k quality, cinematic lighting with stark high contrast deep blacks and vivid scarlet glow."
                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCiaZVSPb8QsSvMtFcKjlm9M6EdTW0hdl1esFJ7nfATipJPDeww5UNMSL-hy3w7I6W7q_lCUiWK_M4Au7symI13NeVFUbzCSitkdN4tyzAG0tkZhjLkBeWNDk21qzZYK_vk1Mentq6h4jFErOXMwH89Oj94NzDyzDrAF6u3Bm3COQfZ9DIgf6LcCgGNY7LzzekWJbCjPH7eJSyE-_980AIo54_uJ3fp-8X39yi0Ujyraee5tXPNslFK')">
            </div>
            <!-- Scrim Gradients -->
            <div class="absolute inset-0 bg-gradient-to-r from-surface-container-lowest via-surface-container-lowest/70 to-transparent w-full lg:w-3/5 z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-surface-container-lowest/80 via-transparent to-transparent h-32 z-10"></div>
            <!-- Hero Content Overlay -->
            <div class="relative z-20 w-full px-margin-mobile md:px-margin pb-space-xl flex flex-col justify-end">
                <div class="max-w-2xl flex flex-col gap-space-sm">
                    <!-- N SERIES Tagline & Ranking Badge -->
                    <div class="flex items-center gap-space-sm">
                        <div class="flex items-center gap-1.5">
                            <span class="bg-primary-container text-on-primary-container font-headline-md text-headline-md px-1.5 py-0.5 rounded-DEFAULT leading-none select-none tracking-tighter">N</span>
                            <span class="font-label-md text-label-md tracking-[0.25em] text-on-surface uppercase font-bold">SERIE</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-surface-container-high/70 backdrop-blur-md px-2.5 py-1 rounded-DEFAULT">
                            <span class="bg-primary-container text-on-primary-container text-[11px] font-black px-1 rounded-DEFAULT uppercase">TOP 1</span>
                            <span class="font-label-md text-label-md text-on-surface tracking-wide uppercase">en España hoy</span>
                        </div>
                    </div>
                    <!-- Title Artwork Treatment -->
                    <div class="py-space-xs">
                        <h1 class="font-display-xl text-display-xl tracking-tighter uppercase font-black text-on-surface drop-shadow-2xl leading-[0.9]">
                            CYBER<br/><span class="text-primary-container">CHRONICLES</span>
                        </h1>
                    </div>
                    <!-- Match and Metadata pill strip -->
                    <div class="flex items-center gap-space-sm font-label-md text-label-md text-on-surface-variant">
                        <span class="text-secondary font-bold">99% de coincidencia</span>
                        <span class="bg-surface-container-highest px-1.5 py-0.5 text-on-surface rounded-DEFAULT font-mono text-[11px]">2024</span>
                        <span class="bg-surface-container-high px-1.5 py-0.5 rounded-DEFAULT text-[11px] text-on-surface">16+</span>
                        <span>4 Temporadas</span>
                        <span class="bg-surface-container-highest/80 px-1 py-0.5 rounded-DEFAULT text-[10px] text-on-surface font-semibold">ULTRA HD 4K</span>
                        <span class="bg-surface-container-highest/80 px-1 py-0.5 rounded-DEFAULT text-[10px] text-on-surface font-semibold">DOLBY ATMOS</span>
                    </div>
                    <!-- Synopsis (3 lines max) -->
                    <p class="font-body-lg text-body-lg text-on-surface/90 line-clamp-3 max-w-xl drop-shadow-md pr-4">
                        Tras una perturbación electromagnética que borra los recuerdos de Madrid, una investigadora
                        cibernética descubre transmisiones fantasmales provenientes del subsuelo que desafían la línea
                        entre la realidad aumentada y una invasión dimensional.
                    </p>
                    <!-- CTA Action Buttons & Right-aligned Audio/Rating Badge -->
                    <div class="flex items-center justify-between pt-space-sm w-full">
                        <div class="flex items-center gap-space-md">
                            <!-- Play Primary Button -->
                            <button class="flex items-center gap-space-xs px-space-xl py-space-sm bg-on-surface hover:bg-on-surface/90 text-surface-container-lowest font-headline-sm text-headline-sm rounded-DEFAULT transition-all duration-200 transform hover:scale-[1.02] shadow-2xl active:scale-95 group">
                                <span class="material-symbols-outlined text-[32px] text-surface-container-lowest transition-transform group-hover:scale-110"
                                      style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                                <span class="font-bold tracking-tight">Reproducir</span>
                            </button>
                            <!-- More Info Button -->
                            <button class="flex items-center gap-space-xs px-space-lg py-space-sm bg-surface-container-high/80 hover:bg-surface-container-highest/90 backdrop-blur-md text-on-surface font-title-md text-title-md rounded-DEFAULT transition-all duration-200 shadow-xl group">
                                <span class="material-symbols-outlined text-[24px]">info</span>
                                <span>Más información</span>
                            </button>
                        </div>
                        <!-- Age Certification & Volume Pill (Right Aligned) -->
                        <div class="hidden sm:flex items-center gap-space-md pl-4">
                            <button aria-label="Silenciar o activar sonido"
                                    class="w-10 h-10 rounded-full bg-surface-container-lowest/60 hover:bg-surface-container-high/80 backdrop-blur-md text-on-surface flex items-center justify-center transition-colors"
                                    id="hero-sound-toggle">
                                <span class="material-symbols-outlined text-[22px]">volume_off</span>
                            </button>
                            <div class="h-8 flex items-center bg-surface-container-lowest/70 backdrop-blur-md pl-3 pr-4 rounded-l-DEFAULT font-label-md text-label-md text-on-surface tracking-wider">
                                16+
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- CONTENT RAILS STACK -->
        <div class="relative z-30 flex flex-col gap-space-xl px-margin-mobile md:px-margin -mt-10 pb-space-xl">

            <!-- ROW 3: TOP 10 DE PELÍCULAS EN ESPAÑA HOY (Stylized Giant Numbers + Vertical Posters) -->
            <section class="flex flex-col gap-space-sm pt-space-xs">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight hover:text-primary transition-colors cursor-pointer flex items-center gap-1 group">
                        Top 10 de películas en España hoy
                        <span class="material-symbols-outlined text-primary text-[20px] opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all">chevron_right</span>
                    </h2>
                </div>
                <div class="flex gap-gutter overflow-x-auto no-scrollbar scroll-smooth py-4">
                    <!-- Top 1 Item -->
                    <div class="flex-none flex items-end group cursor-pointer">
                        <!-- Giant Stylized Number Outline Effect -->
                        <div class="relative -mr-6 z-0 select-none">
                            <span class="font-black text-[120px] lg:text-[145px] leading-none text-surface-container-lowest drop-shadow-[0_4px_8px_rgba(0,0,0,0.9)]"
                                  style="-webkit-text-stroke: 4px #5e3f3b;">1</span>
                        </div>
                        <!-- Vertical Cinema Poster Card -->
                        <div class="relative z-10 w-36 lg:w-44 aspect-[2/3] rounded-DEFAULT overflow-hidden shadow-2xl transition-transform duration-300 group-hover:scale-105 group-hover:-translate-y-2">
                            <div class="w-full h-full bg-cover bg-center"
                                 data-alt="Vertical cinema movie poster of a psychological sci-fi thriller titled 'El Ojo de Titán' featuring an enigmatic female astronaut looking upwards with a reflective solar visor reflecting an alien aurora."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD3BUXX7p1owh1zhgQnk0Sr9EghM0O1MB6auRHmjFaGIrLRRZEgUL89zlm5qfQI3PeMV20ELl2SYvO1hcH1bB7NEJCKDH_LOFx3zP1bU5KgI6I4jq8VFZjapfwQGRM0Q0rglQoQ4tDZFFPXZNmcYIvxGmvHVOseCDb0d6eEyde5vQpPVNkjhDuM4WnNR5YW_7axV6LsSt2pWD083Z-criScYzhJG9YyyKRf5GShyuz5-jx6JM6uFWMm')">
                            </div>
                            <div class="absolute top-1 right-1 bg-primary-container text-on-primary-container font-label-sm text-[9px] px-1 py-0.5 font-bold uppercase rounded-DEFAULT">
                                TOP 10
                            </div>
                        </div>
                    </div>
                    <!-- Top 2 Item -->
                    <div class="flex-none flex items-end group cursor-pointer">
                        <div class="relative -mr-6 z-0 select-none">
                            <span class="font-black text-[120px] lg:text-[145px] leading-none text-surface-container-lowest drop-shadow-[0_4px_8px_rgba(0,0,0,0.9)]"
                                  style="-webkit-text-stroke: 4px #5e3f3b;">2</span>
                        </div>
                        <div class="relative z-10 w-36 lg:w-44 aspect-[2/3] rounded-DEFAULT overflow-hidden shadow-2xl transition-transform duration-300 group-hover:scale-105 group-hover:-translate-y-2">
                            <div class="w-full h-full bg-cover bg-center"
                                 data-alt="Vertical cinema action poster showing a rugged protagonist holding a high-tech tactical device surrounded by falling neon city debris and heavy smoke."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD6jNo1oyyh70bOY1IMKn6BzJClhprRSgkPXHoXauYUPCT8xqinpKdimCSCkVZ828t0Vwvk40wwbFHTkdqM-p61pO3eR-H283yhgi38NzlnssgiopRM5CabI-dA2sRcv0RfOnm3tjBxo5yjwWxsuq_xfAiZ2l397L40PZJ-Fe0lvyVGu1nPzmiRKMMpL-cl96zYbJJSZhjTwZivPwWShlUR_XMNca2waVUXNz6Qk_Ih17QXj4ZzSwpZ')">
                            </div>
                            <div class="absolute top-1 right-1 bg-primary-container text-on-primary-container font-label-sm text-[9px] px-1 py-0.5 font-bold uppercase rounded-DEFAULT">
                                TOP 10
                            </div>
                        </div>
                    </div>
                    <!-- Top 3 Item -->
                    <div class="flex-none flex items-end group cursor-pointer">
                        <div class="relative -mr-6 z-0 select-none">
                            <span class="font-black text-[120px] lg:text-[145px] leading-none text-surface-container-lowest drop-shadow-[0_4px_8px_rgba(0,0,0,0.9)]"
                                  style="-webkit-text-stroke: 4px #5e3f3b;">3</span>
                        </div>
                        <div class="relative z-10 w-36 lg:w-44 aspect-[2/3] rounded-DEFAULT overflow-hidden shadow-2xl transition-transform duration-300 group-hover:scale-105 group-hover:-translate-y-2">
                            <div class="w-full h-full bg-cover bg-center"
                                 data-alt="Vertical movie poster of a crime heist thriller featuring silhouette figures planning around an illuminated architectural blueprint of a national vault in Madrid."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBkB_nUFVdcGoQnhMkf8h54YedZH8VR6p2wubzSyYhV_kOOMPxc_30o2xeXwVP_SydW2JEFLBTBjbpgNY-Q68Bfx0976h4euDBZr0iaTwIOoPU08tTuZD9zrXyGFzJMUcVJcJtYk9WbiBDu2YzTryZSMpK3NMvir2LdTFnXkY83_LdGx0V62M-Cqh-hqjfV60qv2tD7bDbhZYyg0Cj-jv3gOnUJer0Ov_vO44_gCPN4Up8bSi6_zP_7')">
                            </div>
                            <div class="absolute top-1 right-1 bg-primary-container text-on-primary-container font-label-sm text-[9px] px-1 py-0.5 font-bold uppercase rounded-DEFAULT">
                                TOP 10
                            </div>
                        </div>
                    </div>
                    <!-- Top 4 Item -->
                    <div class="flex-none flex items-end group cursor-pointer">
                        <div class="relative -mr-6 z-0 select-none">
                            <span class="font-black text-[120px] lg:text-[145px] leading-none text-surface-container-lowest drop-shadow-[0_4px_8px_rgba(0,0,0,0.9)]"
                                  style="-webkit-text-stroke: 4px #5e3f3b;">4</span>
                        </div>
                        <div class="relative z-10 w-36 lg:w-44 aspect-[2/3] rounded-DEFAULT overflow-hidden shadow-2xl transition-transform duration-300 group-hover:scale-105 group-hover:-translate-y-2">
                            <div class="w-full h-full bg-cover bg-center"
                                 data-alt="Vertical movie poster depicting an eerie vintage manor during an eclipse with glowing windows and dark supernatural ravens circling above."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCwLuo3yA0eNNhWujsUOCvCasjZ-xIm9EOTgHCkSK5xIUDNLm9mk3-LNKniT-xkyFuP7zBVDv56Rccgmsp552zSfXWhI3HXKdNHbM7utpi9HCBqFnnm0gvrX_VcUu1jKwk1pYJ1nYm-bA4KlqVObTu6G_sU7u_Gkg17wMLFD09upc7Skrng6l6HRRYWG3j1unxQs7G9U2QPqKCAU9vGa0H7yfUabxkfYNHkjhqq4j4x6UjeOaJoa9aL')">
                            </div>
                            <div class="absolute top-1 right-1 bg-primary-container text-on-primary-container font-label-sm text-[9px] px-1 py-0.5 font-bold uppercase rounded-DEFAULT">
                                TOP 10
                            </div>
                        </div>
                    </div>
                    <!-- Top 5 Item -->
                    <div class="flex-none flex items-end group cursor-pointer">
                        <div class="relative -mr-6 z-0 select-none">
                            <span class="font-black text-[120px] lg:text-[145px] leading-none text-surface-container-lowest drop-shadow-[0_4px_8px_rgba(0,0,0,0.9)]"
                                  style="-webkit-text-stroke: 4px #5e3f3b;">5</span>
                        </div>
                        <div class="relative z-10 w-36 lg:w-44 aspect-[2/3] rounded-DEFAULT overflow-hidden shadow-2xl transition-transform duration-300 group-hover:scale-105 group-hover:-translate-y-2">
                            <div class="w-full h-full bg-cover bg-center"
                                 data-alt="Vertical movie poster of a sleek cyberpunk motorcycle racing at hypersonic speed across an illuminated glass skyway against a glowing scarlet sunset."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDhlK-v-2CIWbTMHQnoVNd4VyUqHJph7y-sMEP-3L4_y3ewESiEJZjPJlBtMMEfCY_Q4OUhr2w0IFzBw9T_TmOuT1jYkC1Okl0ODVlFt-OX_lUS_4ZXskosSld5WrnOaQ3CXfWk779vRlMF0jB9SQJRUqlMpVuyruG0qbevjwZNx3vU_QRjO841O-sU0JocVd7fat74gf694uvT4GthJpByzn8pNaJRvrFX4iYMGsaBD45cu6h0BBa1')">
                            </div>
                            <div class="absolute top-1 right-1 bg-primary-container text-on-primary-container font-label-sm text-[9px] px-1 py-0.5 font-bold uppercase rounded-DEFAULT">
                                TOP 10
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ROW 4: ESTRENOS ACLAMADOS POR LA CRÍTICA -->
            <section class="flex flex-col gap-space-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-primary text-[22px]"
                              style="font-variation-settings: 'FILL' 1;">award_star</span>
                        <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight hover:text-primary transition-colors cursor-pointer">
                            Estrenos aclamados por la crítica
                        </h2>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-gutter">
                    <!-- Critic Film 1 -->
                    <div class="group relative cursor-pointer overflow-hidden rounded-DEFAULT bg-surface-container shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Poignant cinematic portrait of an aging maestro conducting an orchestra in an opulent illuminated theater with golden amber backlight and floating dust particles."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDiDVVmDLgWGgoDH56IopZ6cjagfwh6AnRL3XsVwJMoXmAJrQjQ99KA9czqK-QyXUhgyWJPfTQvwmJsPj9MG_Mr3hlUnNiWrX5EbzDI0mySMCwmigolhJTfj6uMqlBYqgTq40y3at_EZre0Bb1JyEZWKE9dCftfesBn_T_zZsH_FelczuSgJ3LPB3vOt1CY-EQhx7z0WapEMGlbfF3-f0R9-zZ_BBZC4M9tp_4ZgXIlmD_xq-d7unJ1')">
                            </div>
                        </div>
                        <div class="p-2.5 flex flex-col gap-1 bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-label-md text-label-md font-bold">99% Rotten Tomatoes</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">2024</span>
                            </div>
                            <p class="font-title-md text-title-md text-on-surface truncate">El Último Compás</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Ganadora Festival de San
                                Sebastián</p>
                        </div>
                    </div>
                    <!-- Critic Film 2 -->
                    <div class="group relative cursor-pointer overflow-hidden rounded-DEFAULT bg-surface-container shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Atmospheric desert drama with two travelers contemplating a vast starry cosmos under the Milky Way beside a glowing campfire in the dunes."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuABjOHovpM-Bb4Zusa7drYSSFSLabETuc0Lc0xsfZzMwywjZFo2Zdq3w53P2s5qKGBE1L-V-fKgRPLZ_Gh_4ND0bCRve6fcMoRwrmVGGa7FvTGpTioQq5WX1h66Pf5e28M96cDVNLsBJfMTum7Q3wWkrZkHhbEvhdOz9SHUOvvtcZm0i37iWCqnxpx14KpR-f86EiaLHmsllAixNvcX46INqpUbFbuM1OQLs_iXu7ABxNGsCHWP2vMD')">
                            </div>
                        </div>
                        <div class="p-2.5 flex flex-col gap-1 bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-label-md text-label-md font-bold">97% de aprobación</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">2024</span>
                            </div>
                            <p class="font-title-md text-title-md text-on-surface truncate">Polvo y Estrellas</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Premio Goya a Mejor Guión</p>
                        </div>
                    </div>
                    <!-- Critic Film 3 -->
                    <div class="group relative cursor-pointer overflow-hidden rounded-DEFAULT bg-surface-container shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="High stakes financial espionage conference room in Frankfurt with tense executives staring at fluctuating red stock index graphs on glass monitors."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDYVq9IjdIAZU05mRQNo8JTQg-1-Z141O3C_kiaBCDXFsQT0dyAUK2HhoRD4UX-aXl-N_u86-2Gz_XK6DLjuEPqpfwz3FKfdl-GQNaThV60xbLpYcojtAVt2Gd5g31J57D_-FGupiWOHZFfAZsKXFitCOGkW68hhWnsVD3BOuMdqJw4f_sdb2Il0U9xo54-q72ZClKPmIB9I-UwyrusLYyJo43UWunQ2nbhBeVdzwH174uH6q8JJqRp')">
                            </div>
                        </div>
                        <div class="p-2.5 flex flex-col gap-1 bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-label-md text-label-md font-bold">96% Coincidencia</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">2023</span>
                            </div>
                            <p class="font-title-md text-title-md text-on-surface truncate">Efecto Dominó</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Aclamado drama
                                corporativo</p>
                        </div>
                    </div>
                    <!-- Critic Film 4 -->
                    <div class="group relative cursor-pointer overflow-hidden rounded-DEFAULT bg-surface-container shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Lush green botanical laboratory greenhouse in the rainforest where a scientist examines a bioluminescent exotic flower blooming in darkness."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAoQtRWasNaKr6DjTG0GwRulprLjt5mE_Vizhjm9pVoa-TyoLCh2trkeFQjVT51KfwwXI3Drvxgb9AoFmyIxCjIzisp0P-U6RZ9676xZaeMJDIj-UylxRsvcnA8PUJAEjAmIr1hiTVgx7SB2h_3Z8AyWWzmsK1OA8fFe0R7Feas4ooYZrHziuvw8-5LoFo_FkLJyYCBOdtYpBxgBbYcPHkRM6BJau8lUmkDhs0WwG_pnq0KkAe8-YpE')">
                            </div>
                        </div>
                        <div class="p-2.5 flex flex-col gap-1 bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-label-md text-label-md font-bold">98% Coincidencia</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">2024</span>
                            </div>
                            <p class="font-title-md text-title-md text-on-surface truncate">Biósfera Secreta</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Selección Oficial Cannes</p>
                        </div>
                    </div>
                    <!-- Critic Film 5 (Hidden on mobile, visible on desktop) -->
                    <div class="hidden lg:block group relative cursor-pointer overflow-hidden rounded-DEFAULT bg-surface-container shadow-md">
                        <div class="aspect-[16/10] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Deep ocean submersible cockpit approaching an ancient submerged temple with bioluminescent sea creatures lighting up stone monoliths."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAFINUJHxc1ASBAdLnaKyb2w_sZr5aYcuQB2gMSBKOcnEIyrhbP583L7K1lCYFUF-dmOWWk03wDYK2zrdPVCPt5t6oiVpKb1Om-zkhc-g6Sn7lFZXeR2B8vpyZew1GAEIshuyRk7pxTxXQIuEYpn-D2qy-bM9QWnPvHv0qTm7el0jSnlH-8NYlay1qcQC0nOftY3uSjo68D9fp8daH_epqaxGON6Xp0esfq7thLVmdAjxC5BbVFIfnb')">
                            </div>
                        </div>
                        <div class="p-2.5 flex flex-col gap-1 bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="text-secondary font-label-md text-label-md font-bold">94% Coincidencia</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant font-mono">2024</span>
                            </div>
                            <p class="font-title-md text-title-md text-on-surface truncate">Profundidad 9000</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">Premio Mejor Fotografía</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ROW 5: SERIES DE ACCIÓN Y AVENTURA -->
            <section class="flex flex-col gap-space-sm pb-space-lg">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight hover:text-primary transition-colors cursor-pointer flex items-center gap-1 group">
                        Series de acción y aventura
                        <span class="material-symbols-outlined text-primary text-[20px] opacity-0 group-hover:opacity-100 transform -translate-x-2 group-hover:translate-x-0 transition-all">chevron_right</span>
                    </h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter">
                    <!-- Action Item 1 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Military tactical squad repelling down from a stealth helicopter onto an oil rig during a severe stormy sea at midnight."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD0kaFIfRWbqn91eqPe0lQFrs7Ql_40NbRFEhK-gF34AZfsId7gMX5EHzww0X0LdgsGMMFwtiAfL--L4RC4Z2Lf6hEvlIwFDMI2LvKjheYdX5WHpkRk1c1kaNMnEIEwV1PIPdNwhly5QZiBij7OsNM_npKYFpbcH11mi2NWuPlAyIKwbsDBTAbQRHussjHIgSjSVPBTWQpevrmFMUoQHmobAVMu4tcljaZTgGVM5iY5NQkX6Hicr1ci')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Fuerza
                                Especial 6</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">97% de coincidencia</p>
                        </div>
                    </div>
                    <!-- Action Item 2 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Samurai warrior duel in a burning bamboo forest at midnight with sparks and flying embers in dramatic cinematic high contrast."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDg_RgFd80SIfU3KgeISZA8yKHGntp-BcvE7EAQ_ZP3IU2l0Iix_4oVJIfMKHt7RuKjUnNZ5fABZbyNJ9DUvCxwase979m0MU_-WpezgNOuv8k9q3ybJ5i1PATvgZGRTw5VWvOAFlPgbh-pI7h8-IEeC2jmJz_fNr835yncnjUAFlvJ4PdzEAdBmXSj0D3P7OqYbdXxUSSJ45ZBNwI1sqQFCbwzTezX7evcH79TEMQYXrNUFYium1V7')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Cuchillas de
                                Honor</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">99% de coincidencia</p>
                        </div>
                    </div>
                    <!-- Action Item 3 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Archaeologist exploring an ancient crumbling Mayan tomb lit by fiery torches uncovering a golden solar relic."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBQKsTY_87f7dqrEeCsoKFylGMb0Ac5qH-taTxQ5NqZ__4Ua4eLu-ek6Tq25KmBy4pW7IaiqAZ5FVInK8-Mu07D5mgRxs6QU2e19DyP1ZJ1xZuuFPdMtzJ4ROV17jn4kStFoWoqFcCrP_IWD-TuwzqJnYQN-2Lzv-ueaQq9i3tJfGisTJTaJwRSSPYa5g_xqml-lrboz-3KfgG5IHi3prMJD8aruhYqcvJ5SUXAA_CGZ3JgF8_rRtyN')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Reliquia
                                Perdida</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">91% de coincidencia</p>
                        </div>
                    </div>
                    <!-- Action Item 4 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Fighter jet pilots executing a supersonic high altitude maneuver through stormy clouds with afterburners firing in vivid orange."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAwpXvnlgsXBJlpssu22-2ZsUOJOD9VQwVppFrI3ox2nRAh8ehJudWyaUslGNu949IGbLZ9njhPLPDgYT3x81cmQQdr3ISS9N-Do6FtX9EPVhIq3dUtrvrKdNvrTYVuGBW0Vt0zGPMmrupc2tiWPYa__MUU1lKLNm6LlExo99qU4OfDfwPopLXHKX8ybFhSiERfMGfV7NmGQcWdUhzD94D1C8lBkT_cjn-qW7fHFhgs8-7BnAKfGbJD')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Cielo
                                Salvaje</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">93% de coincidencia</p>
                        </div>
                    </div>
                    <!-- Action Item 5 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Cybernetic parkour runner leaping between neon billboards high above a futuristic rain-drenched megacity."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCLYJ3VZaUm8VqhofF5bnznTMtMDtNbPHIZcjKC1dU8EASdm9xJnuPxqv6OeIGU_gAh3-sTR8T4ZUsce9rCtPG3vHnNtLc2zkBHsgbKu3lFv2HXiQUKnfxI5Y5kJdM5AWI06dgQBFMSPzz_n3F4Z-5FAKxXClva5V_GwwMBu6fk7qfOUQPnXByh6oE6uZjIEvmJvjfeUoFP6HPuygujHPP83GSO5CmfInpAovFI5QrQxhwMqb9_3Q15')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Fugitivo
                                2099</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">95% de coincidencia</p>
                        </div>
                    </div>
                    <!-- Action Item 6 -->
                    <div class="group relative cursor-pointer rounded-DEFAULT overflow-hidden bg-surface-container-low shadow-md transition-all duration-300 hover:scale-105 hover:z-20">
                        <div class="aspect-[16/9] w-full overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                 data-alt="Gladiator arena battle in ancient Rome illuminated by torch fire with sand dust swirling in the golden sun rays."
                                 style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAwN2lQ1B_eNhmFtaLJPUZ3k0FjoEme9pTE6zTpEx68FX7uoQAVm5OB8IokmEPva5TaIdaMUIDUj6wA0rMza4Vr9F8Rjti3ELbKgYCd6RoT5k-EA4itVAr2CRGkN76fVcI2zEEe0Lizdy6IJNipNITd0Gl2gnaBkwXrYVJ8oUURcCwDxl0sPoje4JCfX2ySZdnvcr6lW4Q672_YNU_6MwqcClOBl6MWHpQ6G4a7rg85DiGqiEm3HEnr')">
                            </div>
                        </div>
                        <div class="p-2 flex flex-col">
                            <p class="font-label-md text-label-md text-on-surface truncate font-semibold">Imperio de
                                Sangre</p>
                            <p class="font-label-sm text-label-sm text-secondary font-bold">96% de coincidencia</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- INTERACTIVE AUDIO TOGGLE SCRIPT -->
        <script>
            (function initNetflixHomeInteractions() {
                const soundBtn = document.getElementById('hero-sound-toggle');
                if (soundBtn) {
                    soundBtn.addEventListener('click', function () {
                        const icon = this.querySelector('.material-symbols-outlined');
                        if (icon.textContent === 'volume_off') {
                            icon.textContent = 'volume_up';
                            this.setAttribute('aria-label', 'Silenciar audio');
                        } else {
                            icon.textContent = 'volume_off';
                            this.setAttribute('aria-label', 'Activar audio');
                        }
                    });
                }
            })();
        </script>
    </div>
</main>

