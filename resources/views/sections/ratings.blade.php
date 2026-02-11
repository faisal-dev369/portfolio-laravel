<section id="ratings" class="bg-zinc-950">
  <div class="max-w-6xl mx-auto px-4 py-24">

    {{-- Title --}}
    <h2 class="text-4xl md:text-5xl font-extrabold text-white animate-fade-up">
      Client Reviews
    </h2>
    <p class="mt-4 text-zinc-300 max-w-2xl animate-fade-up">
      Feedback from clients who have worked with me.
    </p>

    {{-- Rating Cards --}}
    <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

      {{-- Card --}}
      <div class="animate-fade-up rounded-2xl border border-zinc-800 bg-zinc-900/40 p-6
                  transition-all duration-300
                  hover:border-zinc-600
                  hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-emerald-500/20
                      text-emerald-400 flex items-center justify-center font-bold">
            A
          </div>
          <div>
            <h4 class="text-white font-semibold">Ahmed Rahman</h4>
            <p class="text-xs text-zinc-400">Startup Founder</p>
          </div>
        </div>

        {{-- Stars --}}
        <div class="mt-4 flex gap-1">
          @for ($i = 0; $i < 5; $i++)
            <svg class="w-4 h-4 fill-yellow-400" viewBox="0 0 20 20">
              <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 0l2.948 5.955 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
          @endfor
        </div>

        <p class="mt-4 text-zinc-300 text-sm leading-relaxed">
          Faisal delivered a clean and scalable Laravel backend.
          Communication was clear and delivery was on time.
        </p>
      </div>

      {{-- Card --}}
      <div class="animate-fade-up rounded-2xl border border-zinc-800 bg-zinc-900/40 p-6
                  transition-all duration-300
                  hover:border-zinc-600
                  hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-purple-500/20
                      text-purple-400 flex items-center justify-center font-bold">
            S
          </div>
          <div>
            <h4 class="text-white font-semibold">Sarah Khan</h4>
            <p class="text-xs text-zinc-400">UI/UX Designer</p>
          </div>
        </div>

        <div class="mt-4 flex gap-1">
          @for ($i = 0; $i < 5; $i++)
            <svg class="w-4 h-4 fill-yellow-400" viewBox="0 0 20 20">
              <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 0l2.948 5.955 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
          @endfor
        </div>

        <p class="mt-4 text-zinc-300 text-sm leading-relaxed">
          Pixel-perfect UI implementation. Very professional
          and easy to work with.
        </p>
      </div>

      {{-- Card --}}
      <div class="animate-fade-up rounded-2xl border border-zinc-800 bg-zinc-900/40 p-6
                  transition-all duration-300
                  hover:border-zinc-600
                  hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-blue-500/20
                      text-blue-400 flex items-center justify-center font-bold">
            J
          </div>
          <div>
            <h4 class="text-white font-semibold">John Miller</h4>
            <p class="text-xs text-zinc-400">E-commerce Owner</p>
          </div>
        </div>

        <div class="mt-4 flex gap-1">
          @for ($i = 0; $i < 4; $i++)
            <svg class="w-4 h-4 fill-yellow-400" viewBox="0 0 20 20">
              <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 0l2.948 5.955 6.564.955-4.756 4.635 1.122 6.545z"/>
            </svg>
          @endfor
          <svg class="w-4 h-4 fill-zinc-600" viewBox="0 0 20 20">
            <path d="M10 15l-5.878 3.09 1.122-6.545L.488 6.91l6.564-.955L10 0l2.948 5.955 6.564.955-4.756 4.635 1.122 6.545z"/>
          </svg>
        </div>

        <p class="mt-4 text-zinc-300 text-sm leading-relaxed">
          Strong backend structure and clean admin panel.
          Would definitely recommend.
        </p>
      </div>

    </div>

    {{-- Fiverr trust badge --}}
    <div class="mt-20 text-center animate-fade-up">
      <p class="text-sm text-zinc-400">
        ⭐ Rated <span class="text-white font-semibold">5.0</span> on Fiverr —
        <a href="https://www.fiverr.com/dev_faisal2506"
           target="_blank"
           class="text-emerald-400 hover:underline">
          View Profile
        </a>
      </p>
    </div>

  </div>
</section>
