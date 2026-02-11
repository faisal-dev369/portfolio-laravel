<section
    class="relative bg-gradient-to-br from-black via-slate-950 to-slate-900 text-white py-28 overflow-hidden"
    x-data="{ activeStep: 1 }"
>

    <!-- soft glow -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-24 right-1/4 w-96 h-96 bg-indigo-500/10 blur-3xl rounded-full"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-cyan-500/10 blur-3xl rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <!-- Header -->
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                System Analysis & Agile Workflow
            </h2>
            <p class="text-slate-400 max-w-2xl mx-auto">
                From understanding the problem to delivering scalable solutions
            </p>
        </div>

        <!-- ================= SYSTEM ANALYSIS ================= -->
        <div class="mb-28">

            <h3 class="text-2xl font-semibold mb-10 text-center">
                System Analysis Process
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

                <!-- Step Card -->
                <template x-for="(step, index) in [
                    'Requirement Analysis',
                    'Feasibility Study',
                    'System Design',
                    'Implementation',
                    'Testing & Maintenance'
                ]">
                    <div
                        @mouseenter="activeStep = index + 1"
                        class="relative bg-slate-900/70 backdrop-blur-xl border border-white/5 rounded-2xl p-6 text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-blue-600/20"
                        :class="activeStep === index + 1 ? 'ring-2 ring-blue-500/60' : ''"
                    >
                        <div class="text-3xl font-bold text-blue-500 mb-2">
                            <span x-text="index + 1"></span>
                        </div>
                        <p class="font-medium" x-text="step"></p>
                    </div>
                </template>

            </div>

            <p class="mt-10 text-center text-slate-400 max-w-3xl mx-auto">
                I analyze the system thoroughly before writing code to ensure scalability,
                maintainability, and business alignment.
            </p>
        </div>

        <!-- ================= AGILE MODEL ================= -->
        <div>

            <h3 class="text-2xl font-semibold mb-14 text-center">
                Agile Development Cycle
            </h3>

            <!-- Circle -->
            <div class="relative w-[320px] h-[320px] mx-auto">

                <!-- rotating ring -->
                <div class="absolute inset-0 rounded-full border border-cyan-500/30 animate-spin-slow"></div>

                <!-- steps -->
                <template x-for="(phase, i) in [
                    'Plan',
                    'Design',
                    'Develop',
                    'Test',
                    'Deploy',
                    'Review'
                ]">
                    <div
                        class="absolute w-20 h-20 bg-slate-900/80 backdrop-blur-xl rounded-full flex items-center justify-center text-sm font-semibold shadow-lg border border-white/5 transition-all duration-300 hover:scale-110 hover:bg-cyan-600"
                        :style="`
                            top: 50%;
                            left: 50%;
                            transform:
                                rotate(${i * 60}deg)
                                translate(130px)
                                rotate(-${i * 60}deg);
                        `"
                    >
                        <span x-text="phase"></span>
                    </div>
                </template>

            </div>

            <p class="mt-12 text-center text-slate-400 max-w-2xl mx-auto">
                Agile helps me deliver fast, adapt to change, and continuously improve
                through iterative development.
            </p>
        </div>

    </div>
</section>
