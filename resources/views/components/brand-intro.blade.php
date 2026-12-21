<div
    id="kh-brand-intro"
    class="kh-intro-overlay fixed inset-0 z-[100] bg-[#090B10] text-white flex flex-col items-center justify-center px-6"
    role="region"
    aria-label="Pembuka KostHub"
>
    <script>
        (function () {
            try {
                if (sessionStorage.getItem('kh_intro_seen') === '1' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    var el = document.getElementById('kh-brand-intro');
                    if (el) el.remove();
                }
            } catch (e) {}
        })();
    </script>

    <div class="flex flex-col items-center text-center gap-4">
        <div class="inline-flex items-center gap-2 text-4xl sm:text-5xl font-extrabold tracking-tight leading-none select-none">
            <span class="kh-intro-kost text-white">Kost</span>
            <span class="kh-intro-hub inline-flex items-center justify-center bg-[#4482EE] text-black font-extrabold px-3.5 py-1 rounded-xl">hub</span>
        </div>
        <p class="kh-intro-tag text-xs sm:text-sm text-slate-300 font-medium tracking-wide">
            Platform Hunian Kampus Unimal
        </p>
        <button
            type="button"
            data-intro-skip
            class="mt-4 min-h-[44px] px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white border border-slate-700 hover:border-slate-500 rounded-lg transition"
        >
            Lewati
        </button>
    </div>
</div>
