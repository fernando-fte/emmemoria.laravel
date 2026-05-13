<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Em Memória</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Lora', 'serif'],
                    },
                    colors: {
                        page: '#eef4f7',
                        text: '#2f4356',
                        muted: '#6f8192',
                    }
                }
            }
        }
    </script>

    <style>
        [v-cloak] {
            display: none;
        }

        .layout-toggle {
            color: #c8d6e0;
            transition: color 220ms ease, opacity 220ms ease, transform 220ms ease;
        }

        .layout-toggle:hover {
            opacity: .72;
            transform: translateY(-1px);
        }

        .layout-toggle.is-active {
            color: #2f4356;
        }

        .result-shell {
            transition: opacity 260ms ease, transform 260ms ease;
        }

        .result-shell.is-switching {
            opacity: .25;
            transform: translateY(8px);
        }

        .result-shell.is-center {
            text-align: center;
        }

        .result-shell.is-left {
            text-align: left;
        }

        .name-button {
            position: relative;
            display: inline-block;
            transition: opacity 220ms ease, transform 220ms ease;
            transform-origin: center;
        }

        .name-button:hover {
            transform: scale(1.08);
        }

        .result-shell.is-left .name-button {
            transform-origin: left center;
        }

        .name-heart {
            position: absolute;
            top: 50%;
            left: calc(100% + 18px);
            transform: translate(-5px, -50%) scale(.96);
            opacity: 0;
            transition: opacity 220ms ease, transform 220ms ease;
            pointer-events: none;
        }

        .name-button:hover .name-heart,
        .name-button:focus-visible .name-heart {
            opacity: 1;
            transform: translate(0, -50%) scale(1);
        }

        .search-line {
            transition: left 220ms ease, right 220ms ease, background-color 220ms ease;
        }

        .fade-enter-active,
        .fade-leave-active {
            transition: opacity 220ms ease, transform 220ms ease;
        }

        .fade-enter-from,
        .fade-leave-to {
            opacity: 0;
            transform: translateY(8px);
        }
    </style>
</head>

<body class="min-h-screen bg-page font-serif text-text antialiased">

    <div id="app" v-cloak data-search-endpoint="{{ url('/api/persons/search') }}">
        <main class="min-h-screen flex flex-col items-center px-6 pb-16">

            <section class="w-full max-w-3xl text-center pt-8 md:pt-10">
                <h1 class="text-[16px] font-bold tracking-tight mb-6">Em Memória</h1>

                <p class="max-w-1xl mx-auto text-[16px] leading-6 text-text/80">Um espaço criado para ajudar famílias a reencontrarem, de forma simples e acolhedora, lembranças de seus entes queridos, permitindo pesquisar nomes e acompanhar registros disponíveis.</p>
            </section>

            <section class="w-full max-w-[760px] mt-20 md:mt-24 mx-auto">
                <div class="mt-14 max-w-[620px] mx-auto">
                    <div class="group relative h-[72px]">
                        <input type="text" placeholder="Seu ente querido" v-model="search" @input="onLocalSearch" @keyup.enter="fetchPersonsFromEndpoint" class="w-full h-full px-8 pb-3 bg-transparent text-center text-[24px] text-text placeholder:text-slate-300 focus:outline-none">
                        <span class="search-line absolute left-10 right-10 bottom-4 h-[2px] rounded-full bg-text/25 group-focus-within:left-6 group-focus-within:right-6 group-focus-within:bg-text/55"></span>
                    </div>
                </div>

                <div class="flex justify-center gap-6 mb-9">
                    <button type="button" @click="setLayout('center')" class="layout-toggle" :class="{ 'is-active': layout === 'center' }" aria-label="Alinhar centralizado" >
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                            <path d="M5 7H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M8 12H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M5 17H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <button type="button" @click="setLayout('left')" class="layout-toggle" :class="{ 'is-active': layout === 'left' }" aria-label="Alinhar à esquerda" >
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                            <path d="M5 7H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M5 12H14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M5 17H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <div class="result-shell w-full min-h-[320px] px-4 md:px-10 py-2" 
                    :class="[
                        layout === 'left' ? 'is-left' : 'is-center',
                        isSwitching ? 'is-switching' : '' 
                    ]"
                    >
                    <p class="text-[13px] font-semibold text-muted mb-6">
                        Placa de identificação encontrada.
                    </p>

                    <p
                        v-if="loading"
                        class="text-[18px] text-muted"
                    >
                        Buscando registros...
                    </p>

                    <p
                        v-else-if="!hasResults"
                        class="text-[22px] md:text-[26px] leading-relaxed text-text/80"
                    >
                        Não encontramos ninguem por esse nome
                    </p>

                    <template v-else>
                        <transition-group
                            name="fade"
                            tag="div"
                            class="space-y-7 md:space-y-8"
                        >
                            <button
                                v-for="person in visiblePersons"
                                :key="person.id"
                                type="button"
                                class="name-button"
                            >
                                <span
                                    class="block text-[38px] md:text-[44px] leading-none tracking-[-0.035em] text-text"
                                    v-text="person.name"
                                ></span>

                                <svg class="name-heart w-6 h-6 md:w-7 md:h-7 text-text" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </button>
                        </transition-group>

                        <div
                            v-if="canShowToggle"
                            class="mt-10"
                            :class="layout === 'left' ? 'text-left' : 'text-center'"
                        >
                            <button
                                type="button"
                                @click="toggleShowAll"
                                class="text-[14px] font-semibold text-muted hover:text-text transition-colors duration-200"
                            >
                                <span v-text="showAll ? 'Mostrar menos' : 'Ver todos'"></span>
                            </button>
                        </div>
                    </template>

                </div>

            </section>

        </main>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>

    <script>
        window.initialPersons = @json($persons ?? []);
    </script>

    <script>
        const PersonNormalizer = {
            normalize(person, index) {
                return {
                    id: person.id ?? `person-${index}-${String(person.name ?? '').toLowerCase().replace(/\s+/g, '-')}`,
                    name: String(person.name ?? '').trim(),
                    losted: Number(person.losted ?? 0),
                };
            },

            normalizeMany(persons) {
                if (!Array.isArray(persons)) {
                    return [];
                }

                return persons
                    .map((person, index) => this.normalize(person, index))
                    .filter(person => person.name.length > 0);
            }
        };

        const PersonRepository = {
            async search(endpoint, search) {
                const url = new URL(endpoint, window.location.origin);

                if (search) {
                    url.searchParams.set('search', search);
                }

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    }
                });

                if (!response.ok) {
                    throw new Error('Não foi possível buscar os registros.');
                }

                const data = await response.json();

                return data.persons ?? data;
            }
        };

        const { createApp } = Vue;

        const emMemoriaApp = createApp({
            data() {
                return {
                    search: '',
                    persons: [],
                    layout: 'center',
                    showAll: false,
                    loading: false,
                    isSwitching: false,
                    searchEndpoint: '',
                };
            },

            computed: {
                filteredPersons() {
                    const search = this.normalizeText(this.search);

                    if (!search) {
                        return this.persons;
                    }

                    return this.persons.filter(person => {
                        return this.normalizeText(person.name).includes(search);
                    });
                },

                visiblePersons() {
                    if (this.showAll) {
                        return this.filteredPersons;
                    }

                    return this.filteredPersons.slice(0, 3);
                },

                hasResults() {
                    return this.filteredPersons.length > 0;
                },

                canShowToggle() {
                    return this.filteredPersons.length > 3;
                }
            },

            mounted() {
                this.searchEndpoint = this.$el.dataset.searchEndpoint;
                this.updatePersons(window.initialPersons);
            },

            methods: {
                updatePersons(persons) {
                    this.persons = PersonNormalizer.normalizeMany(persons);
                    this.showAll = false;
                },

                addPerson(person) {
                    this.updatePersons([
                        ...this.persons,
                        person
                    ]);
                },

                async fetchPersonsFromEndpoint() {
                    this.loading = true;

                    try {
                        const persons = await PersonRepository.search(
                            this.searchEndpoint,
                            this.search
                        );

                        this.updatePersons(persons);
                    } catch (error) {
                        console.error(error);
                        this.updatePersons([]);
                    } finally {
                        this.loading = false;
                    }
                },

                onLocalSearch() {
                    this.showAll = false;
                },

                toggleShowAll() {
                    this.showAll = !this.showAll;
                },

                setLayout(type) {
                    if (type === this.layout) {
                        return;
                    }

                    this.isSwitching = true;

                    setTimeout(() => {
                        this.layout = type;

                        requestAnimationFrame(() => {
                            this.isSwitching = false;
                        });
                    }, 160);
                },

                normalizeText(value) {
                    return String(value ?? '')
                        .toLowerCase()
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .trim();
                }
            }
        }).mount('#app');

        window.EmMemoria = {
            addPerson(person) {
                emMemoriaApp.addPerson(person);
            },

            updatePersons(persons) {
                emMemoriaApp.updatePersons(persons);
            },

            list() {
                return emMemoriaApp.persons;
            },

            search(name) {
                emMemoriaApp.search = name;
                emMemoriaApp.onLocalSearch();
            },

            fetch() {
                return emMemoriaApp.fetchPersonsFromEndpoint();
            },

            clear() {
                emMemoriaApp.updatePersons([]);
            },

            showAll() {
                emMemoriaApp.showAll = true;
            },

            showLess() {
                emMemoriaApp.showAll = false;
            },

            setLayout(type) {
                emMemoriaApp.setLayout(type);
            },

            instance() {
                return emMemoriaApp;
            }
        };
    </script>

</body>
</html>