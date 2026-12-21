<div
    id="kh-presenter-dock"
    class="hidden fixed bottom-4 right-4 z-50 bg-[#090B10] text-white border border-slate-700 rounded-2xl shadow-2xl px-3.5 py-2.5 flex items-center gap-2 flex-wrap max-w-[calc(100vw-2rem)]"
    role="region"
    aria-label="Navigasi Mode Presentasi"
>
    <div class="flex items-center gap-2 pr-1">
        <span class="inline-flex items-center justify-center bg-[#4482EE] text-black font-extrabold text-[11px] px-2 py-0.5 rounded-md leading-none">
            hub
        </span>
        <span id="kh-dock-label" class="text-xs font-bold text-slate-200 whitespace-nowrap">
            Presentasi • Slide 1
        </span>
    </div>

    <a
        id="kh-dock-back"
        href="{{ route('presentation') }}"
        class="min-h-[40px] inline-flex items-center px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg border border-slate-700 transition whitespace-nowrap"
    >
        Kembali ke Slide
    </a>

    <a
        id="kh-dock-next"
        href="{{ route('presentation') }}"
        class="min-h-[40px] inline-flex items-center px-3 py-1.5 bg-[#4482EE] hover:bg-blue-500 text-black text-xs font-extrabold rounded-lg transition whitespace-nowrap"
    >
        Slide Berikutnya
    </a>

    <button
        type="button"
        id="kh-dock-close"
        aria-label="Akhiri mode presentasi"
        title="Sembunyikan dock presentasi"
        class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center rounded-lg border border-slate-700 text-slate-300 hover:text-white hover:bg-slate-800 text-xs font-bold transition"
    >
        ✕
    </button>

    <script>
        (function () {
            try {
                if (window.self !== window.top) return;
                var slideRaw = sessionStorage.getItem('kh_presenter_slide');
                if (!slideRaw) return;
                var slideNum = parseInt(slideRaw, 10);
                if (!slideNum || slideNum < 1 || slideNum > 10) return;

                var dock = document.getElementById('kh-presenter-dock');
                var label = document.getElementById('kh-dock-label');
                var backBtn = document.getElementById('kh-dock-back');
                var nextBtn = document.getElementById('kh-dock-next');
                var closeBtn = document.getElementById('kh-dock-close');
                var baseUrl = @json(route('presentation'));

                if (!dock) return;
                label.textContent = 'Presentasi • Slide ' + slideNum;
                backBtn.href = baseUrl + '#slide-' + slideNum;
                if (slideNum < 10) {
                    nextBtn.href = baseUrl + '#slide-' + (slideNum + 1);
                    nextBtn.textContent = 'Slide ' + (slideNum + 1);
                } else {
                    nextBtn.classList.add('hidden');
                }

                dock.classList.remove('hidden');

                closeBtn?.addEventListener('click', function () {
                    sessionStorage.removeItem('kh_presenter_slide');
                    dock.classList.add('hidden');
                });
            } catch (e) {}
        })();
    </script>
</div>
