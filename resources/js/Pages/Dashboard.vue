<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

const stats = [
    {
        title: 'Clients',
        value: '128',
        color: 'from-cyan-500 to-blue-500',
    },
    {
        title: 'Prospects',
        value: '42',
        color: 'from-purple-500 to-pink-500',
    },
    {
        title: 'Conversion',
        value: '91%',
        color: 'from-green-500 to-emerald-500',
    },
    {
        title: 'Revenus',
        value: '24K',
        color: 'from-orange-500 to-red-500',
    },
]

const clients = [
    {
        name: 'Daoud Doghmane',
        company: 'France SAS',
        status: 'Actif',
    },
    {
        name: 'Sarah Martin',
        company: 'Tesla',
        status: 'Prospect',
    },
    {
        name: 'Mohamed Ali',
        company: 'Microsoft',
        status: 'Actif',
    },
]
</script>

<template>
    <Head title="CRM Dashboard" />

    <AuthenticatedLayout>

        <div class="min-h-screen bg-slate-950">

            <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-600/20 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-600/20 blur-3xl"></div>

            <div class="relative p-8">

                <!-- HEADER -->

                <div class="mb-10">

                    <h1
                        class="text-5xl font-black text-white mb-3"
                    >
                        CRM NEXT
                    </h1>

                    <p class="text-slate-400">
                        Laravel • Vue 3 • Inertia
                    </p>

                </div>

                <!-- KPI -->

                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10"
                >
                    <div
                        v-for="item in stats"
                        :key="item.title"
                        class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6 backdrop-blur-xl"
                    >

                        <p class="text-slate-400">
                            {{ item.title }}
                        </p>

                        <h2
                            class="text-5xl font-black mt-4 text-white"
                        >
                            {{ item.value }}
                        </h2>

                        <div
                            :class="item.color"
                            class="h-2 rounded-full mt-6 bg-gradient-to-r"
                        ></div>

                    </div>
                </div>

                <!-- CONTENT -->

                <div
                    class="grid lg:grid-cols-3 gap-8"
                >

                    <!-- Clients -->

                    <div
                        class="lg:col-span-2 bg-slate-900/70 border border-slate-800 rounded-3xl p-6"
                    >

                        <div
                            class="flex justify-between items-center mb-6"
                        >

                            <h2
                                class="text-2xl text-white font-bold"
                            >
                                Clients récents
                            </h2>

                            <button
                                class="bg-cyan-500 hover:bg-cyan-600 text-white px-5 py-3 rounded-xl"
                            >
                                Ajouter
                            </button>

                        </div>

                        <div
                            class="space-y-4"
                        >
                            <div
                                v-for="client in clients"
                                :key="client.name"
                                class="bg-slate-800 rounded-2xl p-5 flex items-center justify-between"
                            >

                                <div
                                    class="flex items-center gap-4"
                                >

                                    <div
                                        class="w-12 h-12 rounded-full bg-gradient-to-r from-cyan-500 to-purple-500 flex items-center justify-center font-bold text-white"
                                    >
                                        {{ client.name[0] }}
                                    </div>

                                    <div>

                                        <h3
                                            class="text-white font-semibold"
                                        >
                                            {{ client.name }}
                                        </h3>

                                        <p
                                            class="text-slate-400"
                                        >
                                            {{ client.company }}
                                        </p>

                                    </div>

                                </div>

                                <span
                                    class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm"
                                >
                                    {{ client.status }}
                                </span>

                            </div>
                        </div>

                    </div>

                    <!-- SIDE PANEL -->

                    <div
                        class="bg-slate-900/70 border border-slate-800 rounded-3xl p-6"
                    >

                        <h2
                            class="text-2xl text-white font-bold mb-6"
                        >
                            Activité
                        </h2>

                        <div
                            class="space-y-4"
                        >

                            <div
                                class="bg-slate-800 p-4 rounded-2xl"
                            >
                                Nouveau client ajouté
                            </div>

                            <div
                                class="bg-slate-800 p-4 rounded-2xl"
                            >
                                Prospect converti
                            </div>

                            <div
                                class="bg-slate-800 p-4 rounded-2xl"
                            >
                                Contrat signé
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </AuthenticatedLayout>
</template>
