<section
    class="relative bg-gradient-to-br from-slate-950 via-slate-900 to-black text-white py-24 overflow-hidden"
    x-data="liveCoding()"
>

    <!-- Background glow -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-600/20 blur-3xl rounded-full"></div>
        <div class="absolute top-1/2 -right-32 w-96 h-96 bg-emerald-500/10 blur-3xl rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold tracking-tight mb-4">
                Live Coding & Software Engineering
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto">
                OOP concepts with real-world implementation & professional workflow
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

            <!-- LEFT MENU -->
            <div class="space-y-4">
                <template x-for="item in ['inheritance','encapsulation','polymorphism']">
                    <button
                        @click="active = item"
                        class="w-full px-5 py-4 rounded-xl text-left font-medium transition-all duration-300"
                        :class="active === item
                            ? 'bg-blue-600 shadow-lg shadow-blue-600/30 scale-[1.02]'
                            : 'bg-slate-800/70 hover:bg-slate-700/80'"
                    >
                        <span class="capitalize" x-text="item"></span>
                    </button>
                </template>
            </div>

            <!-- CODE AREA -->
            <div
                class="md:col-span-3 rounded-2xl bg-slate-900/80 backdrop-blur-xl shadow-2xl border border-white/5 p-6"
            >

                <!-- Language Tabs -->
                <div class="flex gap-3 mb-6">
                    <template x-for="lang in languages">
                        <button
                            @click="language = lang"
                            class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-300"
                            :class="language === lang
                                ? 'bg-emerald-600 shadow-md shadow-emerald-600/30'
                                : 'bg-slate-700 hover:bg-slate-600'"
                        >
                            <span x-text="lang"></span>
                        </button>
                    </template>
                </div>

                <!-- Code Editor -->
                <div class="relative rounded-xl overflow-hidden border border-white/5">
                    <div class="absolute inset-x-0 top-0 h-10 bg-slate-800 flex items-center gap-2 px-4">
                        <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        <span class="ml-3 text-xs text-slate-400">live-coding</span>
                    </div>

                    <pre class="bg-black text-green-400 p-6 pt-14 text-sm leading-relaxed min-h-[340px] overflow-x-auto font-mono">
<code x-text="displayedCode"></code>
                    </pre>
                </div>

                <!-- Explanation -->
                <div class="mt-8 bg-slate-800/70 p-5 rounded-xl border-l-4 border-blue-500 shadow-md">
                    <p class="text-slate-300 leading-relaxed"
                       x-text="descriptions[active]"></p>
                </div>
            </div>
        </div>
    </div>
</section>
