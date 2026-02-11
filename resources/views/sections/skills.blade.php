<section id="skills" class="bg-zinc-950">
  <div class="max-w-6xl mx-auto px-4 py-24">

    {{-- Title --}}
    <h2 class="text-4xl md:text-5xl font-extrabold text-white">
      Programming Skills
    </h2>
    <p class="mt-4 text-zinc-300 max-w-2xl">
      Programming languages ও web technologies যেগুলো দিয়ে আমি নিয়মিত কাজ করি।
    </p>

    <div class="mt-16 grid lg:grid-cols-2 gap-16">

      {{-- ================= Core Programming ================= --}}
      <div>
        <h3 class="text-2xl font-bold text-white mb-6">Core Programming</h3>

        {{-- Skill --}}
        <div class="mb-6">
          <div class="flex justify-between text-sm text-zinc-300 mb-2">
            <span>C</span>
            <span>90%</span>
          </div>
          <div class="h-2 rounded bg-zinc-800">
            <div class="h-2 rounded bg-emerald-500" style="width:90%"></div>
          </div>
        </div>

        <div class="mb-6">
          <div class="flex justify-between text-sm text-zinc-300 mb-2">
            <span>C++</span>
            <span>80%</span>
          </div>
          <div class="h-2 rounded bg-zinc-800">
            <div class="h-2 rounded bg-emerald-500" style="width:80%"></div>
          </div>
        </div>

        <div class="mb-6">
          <div class="flex justify-between text-sm text-zinc-300 mb-2">
            <span>Java</span>
            <span>70%</span>
          </div>
          <div class="h-2 rounded bg-zinc-800">
            <div class="h-2 rounded bg-emerald-500" style="width:70%"></div>
          </div>
        </div>
      </div>

      {{-- ================= Web Development ================= --}}
      <div>
        <h3 class="text-2xl font-bold text-white mb-6">Web Development</h3>

        @php
          $webSkills = [
            ['HTML', 95],
            ['CSS', 90],
            ['JavaScript', 85],
            ['jQuery', 80],
            ['PHP', 90],
            ['Laravel', 90],
            ['Node.js', 70],
            ['Bootstrap', 85],
          ];
        @endphp

        @foreach ($webSkills as $skill)
          <div class="mb-6">
            <div class="flex justify-between text-sm text-zinc-300 mb-2">
              <span>{{ $skill[0] }}</span>
              <span>{{ $skill[1] }}%</span>
            </div>
            <div class="h-2 rounded bg-zinc-800">
              <div class="h-2 rounded bg-emerald-500" style="width:{{ $skill[1] }}%"></div>
            </div>
          </div>
        @endforeach
      </div>

    </div>

    {{-- ================= Stats ================= --}}
    <div class="mt-24 grid sm:grid-cols-3 gap-8 text-center">

      <div class="p-6 rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <h4 class="text-4xl font-extrabold text-white">25+</h4>
        <p class="mt-2 text-zinc-400">Completed Projects</p>
      </div>

      <div class="p-6 rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <h4 class="text-4xl font-extrabold text-white">3+</h4>
        <p class="mt-2 text-zinc-400">Years Experience</p>
      </div>

      <div class="p-6 rounded-2xl border border-zinc-800 bg-zinc-900/40">
        <h4 class="text-4xl font-extrabold text-white">100%</h4>
        <p class="mt-2 text-zinc-400">Client Satisfaction</p>
      </div>

    </div>

  </div>
</section>
