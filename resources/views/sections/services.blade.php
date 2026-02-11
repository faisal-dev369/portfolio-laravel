<section id="services" class="bg-black border-t border-zinc-800">
  <div class="max-w-6xl mx-auto px-4 py-24">

    {{-- Section Title --}}
    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight">
      Services
    </h2>
    <p class="mt-4 text-base text-zinc-300 max-w-2xl leading-relaxed">
     I provide modern Web Design and scalable Web Development services.
    </p>

    {{-- ================= WEB DESIGN ================= --}}
    <div class="mt-20">
      <h3 class="text-3xl font-bold text-white">Web Design</h3>
      <p class="mt-3 text-base text-zinc-300 max-w-2xl leading-relaxed">
        Landing page, portfolio, dashboard UI — modern, responsive ও clean design।
      </p>

      {{-- Design Images --}}
      <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

        {{-- CARD --}}
        <div
          class="group rounded-2xl overflow-hidden
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <div class="aspect-[16/10] bg-black flex items-center justify-center">
            <img
              src="{{ asset('assets/services/web-design/images/image1.jpeg') }}"
              alt="Landing Page UI"
              class="max-w-full max-h-full object-contain
                     transition-transform duration-300
                     group-hover:scale-105">
          </div>

          <div class="p-5">
            <h4 class="font-semibold text-white">Landing Page UI</h4>
            <p class="text-sm text-zinc-400">Modern hero & layout</p>
          </div>
        </div>

        <div
          class="group rounded-2xl overflow-hidden
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <div class="aspect-[16/10] bg-black flex items-center justify-center">
            <img
              src="{{ asset('assets/services/web-design/images/image2.jpeg') }}"
              alt="Dashboard UI"
              class="max-w-full max-h-full object-contain
                     transition-transform duration-300
                     group-hover:scale-105">
          </div>

          <div class="p-5">
            <h4 class="font-semibold text-white">Dashboard UI</h4>
            <p class="text-sm text-zinc-400">Clean admin interface</p>
          </div>
        </div>

        <div
          class="group rounded-2xl overflow-hidden
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <div class="aspect-[16/10] bg-black flex items-center justify-center">
            <img
              src="{{ asset('assets/services/web-design/images/image1.png') }}"
              alt="Portfolio UI"
              class="max-w-full max-h-full object-contain
                     transition-transform duration-300
                     group-hover:scale-105">
          </div>

          <div class="p-5">
            <h4 class="font-semibold text-white">Desktop Application UI</h4>
            <p class="text-sm text-zinc-400">Modern desktop application interface</p>
          </div>
        </div>
      </div>

      {{-- Divider --}}
      <div class="mt-20 h-px bg-gradient-to-r from-transparent via-zinc-700/70 to-transparent"></div>

      {{-- Design Videos --}}
      <div class="mt-24 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

        @foreach ([1,2,3] as $i)
        <div
          class="group p-6 rounded-2xl
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <h5 class="font-semibold text-white mb-4">Design Demo {{ $i }}</h5>

          <div class="rounded-xl overflow-hidden border border-zinc-800 bg-black">
            <div class="aspect-video">
              <video
                controls
                playsinline
                preload="metadata"
                class="w-full h-full object-contain bg-black">
                <source src="{{ asset('assets/services/web-design/videos/dm'.$i.'.mp4') }}" type="video/mp4">
              </video>
            </div>
          </div>

          <p class="mt-3 text-sm text-zinc-400">
            UI & interaction demo
          </p>
        </div>
        @endforeach

      </div>
    </div>

    {{-- ================= WEB DEVELOPMENT ================= --}}
    <div class="mt-32">
      <h3 class="text-3xl font-bold text-white">Web Development</h3>
      <p class="mt-3 text-base text-zinc-300 max-w-2xl leading-relaxed">
        Laravel backend, REST API, authentication, admin panel ও scalable system development।
      </p>

      {{-- Development Images --}}
      <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

        @php
          $devImages = [
            ['model.png','Model','Handles data & business logic'],
            ['view.png','View','Handles UI (what users see)'],
            ['controller.png','Controller','Handles request logic & connects Model + View'],
          ];
        @endphp

        @foreach ($devImages as $img)
        <div
          class="group rounded-2xl overflow-hidden
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <div class="aspect-[16/10] bg-black flex items-center justify-center">
            <img
              src="{{ asset('assets/services/web-development/images/'.$img[0]) }}"
              alt="{{ $img[1] }}"
              class="max-w-full max-h-full object-contain
                     transition-transform duration-300
                     group-hover:scale-105">
          </div>

          <div class="p-5">
            <h4 class="font-semibold text-white">{{ $img[1] }}</h4>
            <p class="text-sm text-zinc-400">{{ $img[2] }}</p>
          </div>
        </div>
        @endforeach

      </div>

      {{-- Divider --}}
      <div class="mt-20 h-px bg-gradient-to-r from-transparent via-zinc-700/70 to-transparent"></div>

      {{-- Development Videos --}}
      <div class="mt-24 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

        @foreach ([1,2,3] as $i)
        <div
          class="group p-6 rounded-2xl
                 border border-zinc-800 bg-zinc-900/40
                 transition-all duration-300
                 hover:border-zinc-600
                 hover:shadow-[0_0_30px_rgba(255,255,255,0.08)]">

          <h5 class="font-semibold text-white mb-4">Development Demo {{ $i }}</h5>

          <div class="rounded-xl overflow-hidden border border-zinc-800 bg-black">
            <div class="aspect-video">
              <video
                controls
                playsinline
                preload="metadata"
                class="w-full h-full object-contain bg-black">
                <source src="{{ asset('assets/services/web-development/videos/ddd'.$i.'.mp4') }}" type="video/mp4">
              </video>
            </div>
          </div>

          <p class="mt-3 text-sm text-zinc-400">
            Backend & system workflow demo
          </p>
        </div>
        @endforeach

      </div>
    </div>

  </div>
</section>
