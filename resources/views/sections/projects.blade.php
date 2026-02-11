<section id="projects" class="max-w-6xl mx-auto px-4 py-14 border-t border-zinc-800">
  <h2 class="text-2xl font-bold">Projects</h2>

  <div class="mt-8 grid md:grid-cols-3 gap-6">
    @foreach($projects as $project)
      <div class="p-5 rounded-2xl border border-zinc-800 bg-zinc-900/40 hover:border-emerald-400 transition">
        <h3 class="font-semibold">{{ $project['title'] }}</h3>
        <p class="mt-2 text-sm text-zinc-300">{{ $project['tech'] }}</p>
        <div class="mt-4 flex gap-3 text-sm">
          <a class="text-emerald-400 hover:underline" href="{{ $project['live'] }}">Live</a>
          <a class="text-zinc-300 hover:underline" href="{{ $project['code'] }}">Code</a>
        </div>
      </div>
    @endforeach
  </div>
</section>
