// public/js/court-switcher.js

function switchCourt(type) {
    const btnIndoor = document.getElementById('btn-indoor');
    const btnOutdoor = document.getElementById('btn-outdoor');
    const title1 = document.getElementById('court-title-1');
    const badge1 = document.getElementById('court-badge-1');

    // Pastikan elemen ditemukan sebelum memanipulasi DOM
    if (!btnIndoor || !btnOutdoor || !title1 || !badge1) return;

    if (type === 'indoor') {
        btnIndoor.className = "px-4 py-2 bg-black text-white rounded-lg transition-all";
        btnOutdoor.className = "px-4 py-2 text-black rounded-lg transition-all";
        title1.innerText = "Panoramic Glass V1";
        badge1.innerText = "Air Circulation";
        badge1.className = "px-2 py-1 bg-indigo-100 border border-black rounded text-[10px] font-bold uppercase";
    } else {
        btnIndoor.className = "px-4 py-2 text-black rounded-lg transition-all";
        btnOutdoor.className = "px-4 py-2 bg-black text-white rounded-lg transition-all";
        title1.innerText = "Sunset Outdoor Court";
        badge1.innerText = "High-Power LED Night";
        badge1.className = "px-2 py-1 bg-amber-100 border border-black rounded text-[10px] font-bold uppercase";
    }
}
