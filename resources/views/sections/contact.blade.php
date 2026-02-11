<section id="contact" class="max-w-6xl mx-auto px-4 py-14 border-t border-zinc-800">
  <h2 class="text-2xl font-bold">Contact</h2>
  <p class="mt-3 text-zinc-300">
    Have a project in mind? Let’s talk! Send me a message below:
  </p>

  <div id="formMessage"></div>

  <form id="contactForm"
        method="POST"
        action="{{ route('contact.store') }}"
        class="mt-8 grid md:grid-cols-2 gap-4">

    @csrf

    <!-- Name -->
    <div>
      <input name="name"
        class="inputField w-full bg-zinc-900/40 border border-zinc-800 rounded-xl p-3 focus:outline-none focus:border-emerald-500"
        placeholder="Your Name">
      <p class="error-text text-red-400 text-sm mt-1"></p>
    </div>

    <!-- Email -->
    <div>
      <input name="email"
        class="inputField w-full bg-zinc-900/40 border border-zinc-800 rounded-xl p-3 focus:outline-none focus:border-emerald-500"
        placeholder="Email">
      <p class="error-text text-red-400 text-sm mt-1"></p>
    </div>

    <!-- Subject -->
    <div class="md:col-span-2">
      <input name="subject"
        class="inputField w-full bg-zinc-900/40 border border-zinc-800 rounded-xl p-3 focus:outline-none focus:border-emerald-500"
        placeholder="Subject (optional)">
      <p class="error-text text-red-400 text-sm mt-1"></p>
    </div>

    <!-- Message -->
    <div class="md:col-span-2">
      <textarea name="message"
        rows="5"
        class="inputField w-full bg-zinc-900/40 border border-zinc-800 rounded-xl p-3 focus:outline-none focus:border-emerald-500"
        placeholder="Message"></textarea>
      <p class="error-text text-red-400 text-sm mt-1"></p>
    </div>

    <button type="submit"
      class="md:col-span-2 px-5 py-3 rounded-xl bg-emerald-500 text-black font-semibold hover:bg-emerald-400 transition duration-300">
      Send Message
    </button>

  </form>
</section>
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("contactForm");
    const messageBox = document.getElementById("formMessage");
    const button = form.querySelector("button");

    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Clear old errors
        document.querySelectorAll(".error-text").forEach(el => el.innerText = "");
        document.querySelectorAll(".inputField").forEach(input => {
            input.classList.remove("border-red-500");
        });

        messageBox.innerHTML = "";

        // Button loading state
        button.disabled = true;
        button.innerText = "Sending...";
        button.classList.add("opacity-70", "cursor-not-allowed");

        let formData = new FormData(form);

        fetch(form.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                "Accept": "application/json"
            },
            body: formData
        })
        .then(async response => {
            if (!response.ok) {
                let data = await response.json();
                throw data;
            }
            return response.json();
        })
        .then(data => {

            messageBox.innerHTML = `
                <div class="mt-6 p-4 rounded-xl border border-emerald-600 bg-emerald-500/10 text-emerald-300 shadow-lg">
                    ✅ Message sent successfully!
                </div>
            `;

            form.reset();

            setTimeout(() => {
                messageBox.innerHTML = "";
            }, 3000);
        })
        .catch(error => {

            if (error.errors) {
                Object.keys(error.errors).forEach(field => {

                    const input = form.querySelector(`[name="${field}"]`);
                    const errorText = input.parentElement.querySelector(".error-text");

                    if (input) {
                        input.classList.add("border-red-500");
                    }

                    if (errorText) {
                        errorText.innerText = error.errors[field][0];
                    }

                });
            }
        })
        .finally(() => {
            button.disabled = false;
            button.innerText = "Send Message";
            button.classList.remove("opacity-70", "cursor-not-allowed");
        });

    });

});

// 🔥 Remove error instantly when typing
document.querySelectorAll(".inputField").forEach(input => {
    input.addEventListener("input", function () {
        this.classList.remove("border-red-500");

        const errorText = this.parentElement.querySelector(".error-text");
        if (errorText) {
            errorText.innerText = "";
        }
    });
});

</script>
@endpush
